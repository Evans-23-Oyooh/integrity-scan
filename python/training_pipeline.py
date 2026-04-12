"""
CONTINUOUS RETRAINING PIPELINE
================================
Automatically collects new AI/human text samples from:
  - User feedback (confirmed labels from the app)
  - Free public datasets (no license required)
  - arXiv papers (human text)
  - Wikipedia articles (human text)
  - Synthetic AI samples generated locally

Then fine-tunes the classifier on the accumulated dataset.

Run manually:   python training_pipeline.py --train
Run as cron:    python training_pipeline.py --collect   (daily)
                python training_pipeline.py --train     (weekly)
"""

from __future__ import annotations

import argparse
import json
import logging
import os
import random
import re
import sqlite3
import time
from datetime import datetime
from pathlib import Path
from typing import List, Tuple, Optional

import httpx
import torch
from transformers import (
    AutoModelForSequenceClassification,
    AutoTokenizer,
    Trainer,
    TrainingArguments,
    pipeline,
)
from torch.utils.data import Dataset

logging.basicConfig(level=logging.INFO, format="%(asctime)s %(levelname)s %(message)s")
logger = logging.getLogger(__name__)

# ── Paths ─────────────────────────────────────────────────────────────────────

BASE_DIR      = Path(__file__).parent
DATA_DIR      = BASE_DIR / "training_data"
MODEL_DIR     = BASE_DIR / "fine_tuned_detector"
DB_PATH       = DATA_DIR / "samples.db"
DATA_DIR.mkdir(exist_ok=True)

# ── Base model to fine-tune ───────────────────────────────────────────────────
# We fine-tune on top of the existing chatgpt-detector — it already has
# good priors, so we need far less data to improve it.
BASE_MODEL = "Hello-SimpleAI/chatgpt-detector-roberta"

# ── Database ──────────────────────────────────────────────────────────────────

def init_db():
    """Create the samples database if it doesn't exist."""
    conn = sqlite3.connect(DB_PATH)
    conn.execute("""
        CREATE TABLE IF NOT EXISTS samples (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            text        TEXT NOT NULL,
            label       INTEGER NOT NULL,   -- 1 = AI, 0 = Human
            source      TEXT,               -- 'user_feedback', 'arxiv', 'wikipedia', 'synthetic'
            model       TEXT,               -- which LLM generated it (if AI)
            confidence  REAL DEFAULT 1.0,   -- how confident we are in the label
            used        INTEGER DEFAULT 0,  -- 1 = already used in training
            created_at  TEXT DEFAULT (datetime('now'))
        )
    """)
    conn.execute("CREATE INDEX IF NOT EXISTS idx_label ON samples(label)")
    conn.execute("CREATE INDEX IF NOT EXISTS idx_used  ON samples(used)")
    conn.commit()
    conn.close()
    logger.info(f"Database ready: {DB_PATH}")


def add_sample(text: str, label: int, source: str, model: str = "", confidence: float = 1.0):
    """Add a single sample to the database."""
    text = text.strip()
    if len(text.split()) < 30:
        return  # too short to be useful
    conn = sqlite3.connect(DB_PATH)
    conn.execute(
        "INSERT INTO samples (text, label, source, model, confidence) VALUES (?,?,?,?,?)",
        (text[:4000], label, source, model, confidence)
    )
    conn.commit()
    conn.close()


def get_stats() -> dict:
    conn = sqlite3.connect(DB_PATH)
    cur  = conn.cursor()
    cur.execute("SELECT label, COUNT(*) FROM samples GROUP BY label")
    rows = dict(cur.fetchall())
    cur.execute("SELECT COUNT(*) FROM samples WHERE used=0")
    unused = cur.fetchone()[0]
    conn.close()
    return {
        "total_ai":    rows.get(1, 0),
        "total_human": rows.get(0, 0),
        "unused":      unused,
    }


def get_training_samples(min_per_class: int = 50) -> Tuple[List[str], List[int]]:
    """Fetch balanced samples for training."""
    conn = sqlite3.connect(DB_PATH)
    cur  = conn.cursor()

    cur.execute(
        "SELECT text, label FROM samples WHERE confidence >= 0.8 ORDER BY RANDOM() LIMIT ?",
        (min_per_class * 2 * 4,)   # fetch extra, then balance
    )
    rows = cur.fetchall()
    conn.close()

    ai_samples    = [(t, l) for t, l in rows if l == 1]
    human_samples = [(t, l) for t, l in rows if l == 0]

    # Balance classes
    n = min(len(ai_samples), len(human_samples))
    if n < min_per_class:
        logger.warning(f"Only {n} samples per class — need at least {min_per_class} to train")
        return [], []

    balanced = ai_samples[:n] + human_samples[:n]
    random.shuffle(balanced)
    texts  = [t for t, _ in balanced]
    labels = [l for _, l in balanced]
    return texts, labels


def mark_used(texts: List[str]):
    conn = sqlite3.connect(DB_PATH)
    for text in texts:
        conn.execute("UPDATE samples SET used=1 WHERE text=?", (text[:4000],))
    conn.commit()
    conn.close()

# ── Data collectors ───────────────────────────────────────────────────────────

class ArXivCollector:
    """
    Fetches real human-written academic papers from arXiv.
    Free API, no key required. 2M+ papers available.
    """
    API = "https://export.arxiv.org/api/query"

    def collect(self, n: int = 50) -> int:
        """Collect n human-written abstracts from arXiv."""
        categories = ["cs.AI", "cs.CL", "cs.LG", "physics", "math", "q-bio", "econ"]
        collected  = 0

        for cat in categories:
            if collected >= n:
                break
            try:
                params = {
                    "search_query": f"cat:{cat}",
                    "start":        random.randint(0, 5000),
                    "max_results":  min(20, n - collected),
                }
                with httpx.Client(timeout=15) as client:
                    resp = client.get(self.API, params=params)
                if not resp.is_success:
                    continue

                # Parse Atom XML
                abstracts = re.findall(
                    r"<summary>(.*?)</summary>", resp.text, re.DOTALL
                )
                for abstract in abstracts:
                    text = re.sub(r"\s+", " ", abstract.strip())
                    if len(text.split()) >= 50:
                        add_sample(text, label=0, source="arxiv")
                        collected += 1

                time.sleep(1)  # be polite to arXiv

            except Exception as e:
                logger.warning(f"arXiv collect error: {e}")

        logger.info(f"arXiv: collected {collected} human samples")
        return collected


class WikipediaCollector:
    """
    Fetches random Wikipedia article sections.
    Free API, no key required. 6M+ English articles.
    """
    API = "https://en.wikipedia.org/api/rest_v1/page/random/summary"

    def collect(self, n: int = 50) -> int:
        collected = 0
        attempts  = 0

        while collected < n and attempts < n * 3:
            attempts += 1
            try:
                with httpx.Client(timeout=10) as client:
                    resp = client.get(self.API)
                if not resp.is_success:
                    continue

                data    = resp.json()
                extract = data.get("extract", "")
                if len(extract.split()) >= 50:
                    add_sample(extract, label=0, source="wikipedia")
                    collected += 1

                time.sleep(0.3)

            except Exception as e:
                logger.warning(f"Wikipedia collect error: {e}")

        logger.info(f"Wikipedia: collected {collected} human samples")
        return collected


class OpenWebTextCollector:
    """
    Downloads samples from HuggingFace datasets (free, no key).
    Uses the 'openwebtext' dataset — real human web text.
    """

    def collect(self, n: int = 100) -> int:
        try:
            from datasets import load_dataset
            logger.info("Loading openwebtext dataset (streaming)…")
            ds = load_dataset("openwebtext", split="train", streaming=True, trust_remote_code=True)
            collected = 0
            for item in ds:
                text = item.get("text", "")
                words = text.split()
                if 50 <= len(words) <= 500:
                    # Take a random 100-300 word chunk
                    start = random.randint(0, max(0, len(words) - 100))
                    chunk = " ".join(words[start:start + random.randint(100, 300)])
                    add_sample(chunk, label=0, source="openwebtext")
                    collected += 1
                if collected >= n:
                    break
            logger.info(f"OpenWebText: collected {collected} human samples")
            return collected
        except Exception as e:
            logger.warning(f"OpenWebText collect error: {e}")
            return 0


class SyntheticAICollector:
    """
    Generates synthetic AI-labelled samples using the local GPT-2 model.
    These are clearly AI-generated (by GPT-2) so labels are 100% reliable.

    For better coverage of modern LLMs, also loads samples from the
    HuggingFace 'Hello-SimpleAI/HC3' dataset which contains real
    ChatGPT responses paired with human answers.
    """

    def collect_hc3(self, n: int = 200) -> int:
        """
        HC3 (Human ChatGPT Comparison Corpus) — free HuggingFace dataset.
        Contains real ChatGPT answers (label=1) and human answers (label=0).
        This is the gold standard training data for AI detection.
        """
        try:
            from datasets import load_dataset
            logger.info("Loading HC3 dataset…")
            ds = load_dataset("Hello-SimpleAI/HC3", "all", split="train", trust_remote_code=True)
            collected_ai    = 0
            collected_human = 0
            target = n // 2

            for item in ds:
                # AI answers
                for ans in item.get("chatgpt_answers", []):
                    if collected_ai < target and len(ans.split()) >= 30:
                        add_sample(ans, label=1, source="hc3", model="chatgpt", confidence=1.0)
                        collected_ai += 1

                # Human answers
                for ans in item.get("human_answers", []):
                    if collected_human < target and len(ans.split()) >= 30:
                        add_sample(ans, label=0, source="hc3", confidence=1.0)
                        collected_human += 1

                if collected_ai >= target and collected_human >= target:
                    break

            total = collected_ai + collected_human
            logger.info(f"HC3: collected {collected_ai} AI + {collected_human} human samples")
            return total

        except Exception as e:
            logger.warning(f"HC3 collect error: {e}")
            return 0

    def collect_gpt4_dataset(self, n: int = 100) -> int:
        """
        Load GPT-4 generated text from free HuggingFace datasets.
        'aeslc' and 'gpteacher' contain GPT-4 outputs.
        """
        datasets_to_try = [
            ("Hello-SimpleAI/chatgpt-comparison-detection", "text", 1),
            ("artem9k/ai-text-detection-pile", "text", None),  # has label column
        ]
        collected = 0
        for ds_name, text_col, fixed_label in datasets_to_try:
            if collected >= n:
                break
            try:
                from datasets import load_dataset
                ds = load_dataset(ds_name, split="train", streaming=True, trust_remote_code=True)
                for item in ds:
                    text  = item.get(text_col, "")
                    label = fixed_label if fixed_label is not None else item.get("label", None)
                    if label is None or text is None:
                        continue
                    if len(text.split()) >= 30:
                        add_sample(text, label=int(label), source=ds_name, confidence=0.9)
                        collected += 1
                    if collected >= n:
                        break
            except Exception as e:
                logger.warning(f"Dataset {ds_name} error: {e}")

        logger.info(f"GPT-4 datasets: collected {collected} samples")
        return collected


# ── User feedback ingestion ───────────────────────────────────────────────────

class UserFeedbackIngester:
    """
    Reads confirmed labels from the Laravel app's feedback file.
    The Laravel app writes to training_data/feedback.jsonl when users
    confirm or correct a detection result.
    """
    FEEDBACK_FILE = DATA_DIR / "feedback.jsonl"

    def ingest(self) -> int:
        if not self.FEEDBACK_FILE.exists():
            return 0

        ingested = 0
        lines    = self.FEEDBACK_FILE.read_text().strip().splitlines()

        for line in lines:
            try:
                item = json.loads(line)
                text  = item.get("text", "")
                label = item.get("label")   # 1 = AI, 0 = Human
                model = item.get("model", "unknown")
                conf  = item.get("confidence", 0.9)

                if text and label is not None:
                    add_sample(text, label=int(label), source="user_feedback",
                               model=model, confidence=float(conf))
                    ingested += 1
            except Exception:
                pass

        # Clear processed feedback
        if ingested > 0:
            self.FEEDBACK_FILE.write_text("")
            logger.info(f"User feedback: ingested {ingested} samples")

        return ingested

# ── Fine-tuning ───────────────────────────────────────────────────────────────

class TextDataset(Dataset):
    def __init__(self, texts: List[str], labels: List[int], tokenizer, max_len: int = 512):
        self.encodings = tokenizer(
            texts,
            truncation=True,
            padding=True,
            max_length=max_len,
            return_tensors="pt",
        )
        self.labels = torch.tensor(labels, dtype=torch.long)

    def __len__(self):
        return len(self.labels)

    def __getitem__(self, idx):
        return {
            "input_ids":      self.encodings["input_ids"][idx],
            "attention_mask": self.encodings["attention_mask"][idx],
            "labels":         self.labels[idx],
        }


def fine_tune(min_samples_per_class: int = 100):
    """
    Fine-tune the classifier on accumulated samples.
    Saves the model to MODEL_DIR for use by ai_detection.py.
    """
    texts, labels = get_training_samples(min_per_class=min_samples_per_class)

    if not texts:
        logger.warning("Not enough samples to train. Run --collect first.")
        return False

    n_ai    = sum(1 for l in labels if l == 1)
    n_human = sum(1 for l in labels if l == 0)
    logger.info(f"Training on {n_ai} AI + {n_human} human samples")

    # Split 80/20 train/eval
    split = int(len(texts) * 0.8)
    train_texts, eval_texts   = texts[:split], texts[split:]
    train_labels, eval_labels = labels[:split], labels[split:]

    logger.info(f"Loading base model: {BASE_MODEL}")
    tokenizer = AutoTokenizer.from_pretrained(BASE_MODEL)
    model     = AutoModelForSequenceClassification.from_pretrained(
        BASE_MODEL, num_labels=2, ignore_mismatched_sizes=True
    )

    train_ds = TextDataset(train_texts, train_labels, tokenizer)
    eval_ds  = TextDataset(eval_texts,  eval_labels,  tokenizer)

    # Training args — conservative to avoid catastrophic forgetting
    args = TrainingArguments(
        output_dir=str(MODEL_DIR),
        num_train_epochs=3,
        per_device_train_batch_size=8,
        per_device_eval_batch_size=8,
        warmup_steps=50,
        weight_decay=0.01,
        learning_rate=2e-5,          # low LR to preserve existing knowledge
        evaluation_strategy="epoch",
        save_strategy="epoch",
        load_best_model_at_end=True,
        metric_for_best_model="eval_loss",
        logging_steps=20,
        fp16=torch.cuda.is_available(),
        report_to="none",            # no wandb/tensorboard
    )

    trainer = Trainer(
        model=model,
        args=args,
        train_dataset=train_ds,
        eval_dataset=eval_ds,
    )

    logger.info("Starting fine-tuning…")
    trainer.train()

    # Save fine-tuned model
    MODEL_DIR.mkdir(exist_ok=True)
    trainer.save_model(str(MODEL_DIR))
    tokenizer.save_pretrained(str(MODEL_DIR))

    # Save training metadata
    meta = {
        "trained_at":    datetime.now().isoformat(),
        "base_model":    BASE_MODEL,
        "n_ai":          n_ai,
        "n_human":       n_human,
        "total_samples": len(texts),
    }
    (MODEL_DIR / "training_meta.json").write_text(json.dumps(meta, indent=2))

    # Mark samples as used
    mark_used(texts)

    logger.info(f"Fine-tuned model saved to {MODEL_DIR}")
    return True

# ── CLI ───────────────────────────────────────────────────────────────────────

def collect_all(quick: bool = False):
    """Run all collectors to build up the training dataset."""
    init_db()

    stats_before = get_stats()
    logger.info(f"Before collection: {stats_before}")

    # User feedback first (highest quality labels)
    UserFeedbackIngester().ingest()

    # HC3 dataset — best source for ChatGPT vs human pairs
    SyntheticAICollector().collect_hc3(n=500 if not quick else 100)

    # GPT-4 era datasets
    SyntheticAICollector().collect_gpt4_dataset(n=200 if not quick else 50)

    # Human text sources
    ArXivCollector().collect(n=100 if not quick else 30)
    WikipediaCollector().collect(n=100 if not quick else 30)

    if not quick:
        OpenWebTextCollector().collect(n=200)

    stats_after = get_stats()
    logger.info(f"After collection: {stats_after}")
    added = {
        "ai":    stats_after["total_ai"]    - stats_before["total_ai"],
        "human": stats_after["total_human"] - stats_before["total_human"],
    }
    logger.info(f"Added: {added['ai']} AI samples, {added['human']} human samples")


def main():
    parser = argparse.ArgumentParser(description="AI Detection Training Pipeline")
    parser.add_argument("--collect",  action="store_true", help="Collect new training data")
    parser.add_argument("--train",    action="store_true", help="Fine-tune the model")
    parser.add_argument("--stats",    action="store_true", help="Show dataset statistics")
    parser.add_argument("--quick",    action="store_true", help="Quick mode (fewer samples)")
    parser.add_argument("--min-samples", type=int, default=100,
                        help="Minimum samples per class before training (default: 100)")
    args = parser.parse_args()

    init_db()

    if args.stats:
        stats = get_stats()
        print(f"\nDataset statistics:")
        print(f"  AI samples:    {stats['total_ai']}")
        print(f"  Human samples: {stats['total_human']}")
        print(f"  Unused:        {stats['unused']}")
        return

    if args.collect:
        collect_all(quick=args.quick)

    if args.train:
        success = fine_tune(min_samples_per_class=args.min_samples)
        if success:
            print("\nModel fine-tuned successfully.")
            print(f"Update ai_detection.py to load from: {MODEL_DIR}")
        else:
            print("\nNot enough data. Run --collect first.")


if __name__ == "__main__":
    main()
