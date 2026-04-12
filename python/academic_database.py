"""
ACADEMIC DATABASE — FREE SOURCES ONLY
=======================================
Replaces paid JSTOR/ProQuest with free equivalents:

  Source          | Coverage                    | API Key
  ----------------|-----------------------------|--------
  arXiv           | 2M+ STEM papers             | None
  PubMed          | 35M+ biomedical articles    | None
  CORE             | 200M+ open-access papers   | Free (optional)
  Semantic Scholar | 200M+ papers               | Free
  OpenAlex        | 240M+ works                 | None
  Wikipedia       | 6M+ English articles        | None
  Project Gutenberg| 70K+ books                 | None

All content is indexed locally in SQLite for fast full-text search.
The plagiarism service queries this database before doing web crawls.

Usage:
  python academic_database.py --build          # initial build (~2-4 hours)
  python academic_database.py --update         # add new papers (run weekly)
  python academic_database.py --stats          # show database stats
  python academic_database.py --search "query" # test search
"""

from __future__ import annotations

import argparse
import hashlib
import logging
import re
import sqlite3
import time
from pathlib import Path
from typing import List, Optional, Dict

import httpx

logging.basicConfig(level=logging.INFO, format="%(asctime)s %(levelname)s %(message)s")
logger = logging.getLogger(__name__)

BASE_DIR = Path(__file__).parent
DB_PATH  = BASE_DIR / "training_data" / "academic_corpus.db"
DB_PATH.parent.mkdir(exist_ok=True)

# ── Database setup ────────────────────────────────────────────────────────────

def init_db():
    conn = sqlite3.connect(DB_PATH)
    conn.execute("PRAGMA journal_mode=WAL")   # faster writes
    conn.execute("PRAGMA synchronous=NORMAL")

    conn.execute("""
        CREATE TABLE IF NOT EXISTS documents (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            hash        TEXT UNIQUE NOT NULL,   -- SHA256 of content
            title       TEXT,
            content     TEXT NOT NULL,
            source      TEXT,                   -- arxiv, pubmed, wikipedia, etc.
            source_id   TEXT,                   -- original ID in source system
            url         TEXT,
            authors     TEXT,
            year        INTEGER,
            created_at  TEXT DEFAULT (datetime('now'))
        )
    """)

    # Full-text search index
    conn.execute("""
        CREATE VIRTUAL TABLE IF NOT EXISTS documents_fts
        USING fts5(
            content,
            title,
            content='documents',
            content_rowid='id'
        )
    """)

    # Trigger to keep FTS in sync
    conn.execute("""
        CREATE TRIGGER IF NOT EXISTS docs_ai AFTER INSERT ON documents BEGIN
            INSERT INTO documents_fts(rowid, content, title)
            VALUES (new.id, new.content, new.title);
        END
    """)

    conn.commit()
    conn.close()
    logger.info(f"Database ready: {DB_PATH}")


def add_document(
    content: str,
    title: str = "",
    source: str = "",
    source_id: str = "",
    url: str = "",
    authors: str = "",
    year: int = 0,
) -> bool:
    """Add a document. Returns False if duplicate."""
    content = content.strip()
    if len(content.split()) < 30:
        return False

    doc_hash = hashlib.sha256(content[:2000].encode()).hexdigest()

    try:
        conn = sqlite3.connect(DB_PATH)
        conn.execute(
            """INSERT OR IGNORE INTO documents
               (hash, title, content, source, source_id, url, authors, year)
               VALUES (?,?,?,?,?,?,?,?)""",
            (doc_hash, title[:500], content[:10000], source, source_id, url, authors[:500], year),
        )
        inserted = conn.total_changes
        conn.commit()
        conn.close()
        return inserted > 0
    except Exception as e:
        logger.warning(f"DB insert error: {e}")
        return False


def search(query: str, limit: int = 10) -> List[Dict]:
    """
    Full-text search across all indexed documents.
    Returns list of {title, content, source, url, score}.
    """
    try:
        conn = sqlite3.connect(DB_PATH)
        cur  = conn.cursor()

        # FTS5 search with BM25 ranking
        cur.execute("""
            SELECT d.title, d.content, d.source, d.url,
                   bm25(documents_fts) AS score
            FROM documents_fts
            JOIN documents d ON documents_fts.rowid = d.id
            WHERE documents_fts MATCH ?
            ORDER BY score
            LIMIT ?
        """, (query, limit))

        rows = cur.fetchall()
        conn.close()

        return [
            {
                "title":   row[0],
                "content": row[1][:500],
                "source":  row[2],
                "url":     row[3],
                "score":   abs(row[4]),
            }
            for row in rows
        ]
    except Exception as e:
        logger.warning(f"Search error: {e}")
        return []


def get_stats() -> Dict:
    conn = sqlite3.connect(DB_PATH)
    cur  = conn.cursor()
    cur.execute("SELECT source, COUNT(*) FROM documents GROUP BY source")
    by_source = dict(cur.fetchall())
    cur.execute("SELECT COUNT(*) FROM documents")
    total = cur.fetchone()[0]
    conn.close()
    return {"total": total, "by_source": by_source}

# ── Collectors ────────────────────────────────────────────────────────────────

class ArXivCrawler:
    """
    arXiv.org — 2M+ open-access STEM papers.
    Free API, no key. Rate limit: 1 request/3 seconds.
    """
    API = "https://export.arxiv.org/api/query"

    CATEGORIES = [
        "cs.AI", "cs.CL", "cs.LG", "cs.CV", "cs.IR",
        "math.ST", "stat.ML", "physics.data-an",
        "q-bio.QM", "econ.GN",
    ]

    def crawl(self, papers_per_category: int = 100) -> int:
        total = 0
        for cat in self.CATEGORIES:
            collected = self._crawl_category(cat, papers_per_category)
            total += collected
            logger.info(f"arXiv [{cat}]: {collected} papers")
        return total

    def _crawl_category(self, category: str, n: int) -> int:
        collected = 0
        batch     = 50
        start     = 0

        while collected < n:
            try:
                params = {
                    "search_query": f"cat:{category}",
                    "start":        start,
                    "max_results":  min(batch, n - collected),
                    "sortBy":       "submittedDate",
                    "sortOrder":    "descending",
                }
                with httpx.Client(timeout=20) as client:
                    resp = client.get(self.API, params=params)
                if not resp.is_success:
                    break

                xml = resp.text

                # Parse entries
                entries = re.findall(r"<entry>(.*?)</entry>", xml, re.DOTALL)
                if not entries:
                    break

                for entry in entries:
                    title    = re.search(r"<title>(.*?)</title>", entry, re.DOTALL)
                    abstract = re.search(r"<summary>(.*?)</summary>", entry, re.DOTALL)
                    arxiv_id = re.search(r"<id>(.*?)</id>", entry)
                    authors  = re.findall(r"<name>(.*?)</name>", entry)
                    year_m   = re.search(r"<published>(\d{4})", entry)

                    if not abstract:
                        continue

                    content = re.sub(r"\s+", " ", abstract.group(1).strip())
                    added   = add_document(
                        content=content,
                        title=title.group(1).strip() if title else "",
                        source="arxiv",
                        source_id=arxiv_id.group(1).strip() if arxiv_id else "",
                        url=arxiv_id.group(1).strip() if arxiv_id else "",
                        authors=", ".join(authors[:5]),
                        year=int(year_m.group(1)) if year_m else 0,
                    )
                    if added:
                        collected += 1

                start += batch
                time.sleep(3)  # arXiv rate limit

            except Exception as e:
                logger.warning(f"arXiv crawl error: {e}")
                break

        return collected


class PubMedCrawler:
    """
    PubMed — 35M+ biomedical articles.
    Free API (E-utilities), no key required for basic use.
    """
    SEARCH_API = "https://eutils.ncbi.nlm.nih.gov/entrez/eutils/esearch.fcgi"
    FETCH_API  = "https://eutils.ncbi.nlm.nih.gov/entrez/eutils/efetch.fcgi"

    QUERIES = [
        "machine learning", "natural language processing", "deep learning",
        "clinical trial", "cancer treatment", "vaccine efficacy",
        "mental health", "epidemiology", "genomics", "drug discovery",
    ]

    def crawl(self, articles_per_query: int = 50) -> int:
        total = 0
        for query in self.QUERIES:
            collected = self._crawl_query(query, articles_per_query)
            total += collected
            logger.info(f"PubMed [{query}]: {collected} articles")
        return total

    def _crawl_query(self, query: str, n: int) -> int:
        try:
            # Step 1: Search for IDs
            with httpx.Client(timeout=15) as client:
                resp = client.get(self.SEARCH_API, params={
                    "db":      "pubmed",
                    "term":    query,
                    "retmax":  n,
                    "retmode": "json",
                    "sort":    "relevance",
                })
            if not resp.is_success:
                return 0

            ids = resp.json().get("esearchresult", {}).get("idlist", [])
            if not ids:
                return 0

            # Step 2: Fetch abstracts
            with httpx.Client(timeout=20) as client:
                resp = client.get(self.FETCH_API, params={
                    "db":      "pubmed",
                    "id":      ",".join(ids),
                    "rettype": "abstract",
                    "retmode": "text",
                })
            if not resp.is_success:
                return 0

            # Parse plain text abstracts
            text = resp.text
            # Split by PMID markers
            articles = re.split(r"\n\d+\.", text)
            collected = 0

            for article in articles:
                # Extract abstract section
                abstract_match = re.search(
                    r"(?:ABSTRACT|Abstract)\s*\n(.*?)(?:\n[A-Z]{2,}|\Z)",
                    article, re.DOTALL
                )
                if abstract_match:
                    content = re.sub(r"\s+", " ", abstract_match.group(1).strip())
                    if len(content.split()) >= 50:
                        added = add_document(content=content, source="pubmed")
                        if added:
                            collected += 1

            time.sleep(0.5)  # PubMed rate limit
            return collected

        except Exception as e:
            logger.warning(f"PubMed crawl error: {e}")
            return 0


class SemanticScholarCrawler:
    """
    Semantic Scholar — 200M+ papers across all fields.
    Free API, no key required for basic use.
    """
    API = "https://api.semanticscholar.org/graph/v1/paper/search"

    QUERIES = [
        "artificial intelligence ethics", "climate change impact",
        "social media misinformation", "quantum computing",
        "CRISPR gene editing", "renewable energy storage",
        "autonomous vehicles safety", "blockchain applications",
        "cybersecurity threats", "educational technology",
    ]

    def crawl(self, papers_per_query: int = 50) -> int:
        total = 0
        for query in self.QUERIES:
            collected = self._crawl_query(query, papers_per_query)
            total += collected
            logger.info(f"Semantic Scholar [{query}]: {collected} papers")
            time.sleep(1)
        return total

    def _crawl_query(self, query: str, n: int) -> int:
        try:
            with httpx.Client(timeout=15) as client:
                resp = client.get(self.API, params={
                    "query":  query,
                    "limit":  min(n, 100),
                    "fields": "title,abstract,authors,year,externalIds",
                })
            if not resp.is_success:
                return 0

            papers    = resp.json().get("data", [])
            collected = 0

            for paper in papers:
                abstract = paper.get("abstract", "")
                if not abstract or len(abstract.split()) < 30:
                    continue

                authors = ", ".join(
                    a.get("name", "") for a in paper.get("authors", [])[:5]
                )
                ext_ids = paper.get("externalIds", {})
                url     = (
                    f"https://arxiv.org/abs/{ext_ids['ArXiv']}"
                    if "ArXiv" in ext_ids
                    else f"https://www.semanticscholar.org/paper/{paper.get('paperId','')}"
                )

                added = add_document(
                    content=abstract,
                    title=paper.get("title", ""),
                    source="semantic_scholar",
                    source_id=paper.get("paperId", ""),
                    url=url,
                    authors=authors,
                    year=paper.get("year", 0) or 0,
                )
                if added:
                    collected += 1

            return collected

        except Exception as e:
            logger.warning(f"Semantic Scholar crawl error: {e}")
            return 0


class WikipediaCrawler:
    """
    Wikipedia — 6M+ English articles.
    Free API, no key required.
    """
    API = "https://en.wikipedia.org/api/rest_v1"

    SEED_TOPICS = [
        "History of science", "Philosophy of mind", "Economics",
        "World War II", "Climate change", "Artificial intelligence",
        "Human rights", "Democracy", "Evolution", "Quantum mechanics",
        "Literature", "Music theory", "Architecture", "Medicine",
        "Mathematics", "Computer science", "Psychology", "Sociology",
    ]

    def crawl(self, articles_per_topic: int = 20) -> int:
        total = 0
        for topic in self.SEED_TOPICS:
            collected = self._crawl_topic(topic, articles_per_topic)
            total += collected
            logger.info(f"Wikipedia [{topic}]: {collected} articles")
        return total

    def _crawl_topic(self, topic: str, n: int) -> int:
        try:
            # Get related articles via search
            with httpx.Client(timeout=10) as client:
                resp = client.get(
                    f"{self.API}/page/related/{topic.replace(' ', '_')}"
                )
            if not resp.is_success:
                # Fall back to random articles
                return self._crawl_random(n)

            pages     = resp.json().get("pages", [])
            collected = 0

            for page in pages[:n]:
                title   = page.get("title", "")
                extract = page.get("extract", "")
                if len(extract.split()) >= 50:
                    added = add_document(
                        content=extract[:5000],
                        title=title,
                        source="wikipedia",
                        url=f"https://en.wikipedia.org/wiki/{title.replace(' ', '_')}",
                    )
                    if added:
                        collected += 1

            return collected

        except Exception as e:
            logger.warning(f"Wikipedia topic crawl error: {e}")
            return self._crawl_random(n)

    def _crawl_random(self, n: int) -> int:
        collected = 0
        for _ in range(n * 2):
            if collected >= n:
                break
            try:
                with httpx.Client(timeout=8) as client:
                    resp = client.get(f"{self.API}/page/random/summary")
                if resp.is_success:
                    data    = resp.json()
                    extract = data.get("extract", "")
                    title   = data.get("title", "")
                    if len(extract.split()) >= 50:
                        added = add_document(
                            content=extract,
                            title=title,
                            source="wikipedia",
                            url=data.get("content_urls", {}).get("desktop", {}).get("page", ""),
                        )
                        if added:
                            collected += 1
                time.sleep(0.2)
            except Exception:
                pass
        return collected


class GutenbergCrawler:
    """
    Project Gutenberg — 70K+ free books (public domain).
    Great source of formal human writing.
    """
    API = "https://gutendex.com/books"

    def crawl(self, books: int = 50, chunks_per_book: int = 10) -> int:
        total = 0
        page  = 1

        while total < books * chunks_per_book:
            try:
                with httpx.Client(timeout=15) as client:
                    resp = client.get(self.API, params={
                        "languages": "en",
                        "page":      page,
                    })
                if not resp.is_success:
                    break

                results = resp.json().get("results", [])
                if not results:
                    break

                for book in results:
                    if total >= books * chunks_per_book:
                        break

                    # Get plain text URL
                    formats = book.get("formats", {})
                    txt_url = (
                        formats.get("text/plain; charset=utf-8")
                        or formats.get("text/plain; charset=us-ascii")
                        or formats.get("text/plain")
                    )
                    if not txt_url:
                        continue

                    # Download and chunk the book
                    try:
                        with httpx.Client(timeout=20) as client:
                            txt_resp = client.get(txt_url)
                        if not txt_resp.is_success:
                            continue

                        text  = txt_resp.text
                        words = text.split()

                        # Take random 200-400 word chunks
                        import random
                        for _ in range(chunks_per_book):
                            if len(words) < 200:
                                break
                            start = random.randint(0, len(words) - 200)
                            chunk = " ".join(words[start:start + random.randint(200, 400)])
                            added = add_document(
                                content=chunk,
                                title=book.get("title", ""),
                                source="gutenberg",
                                source_id=str(book.get("id", "")),
                                url=txt_url,
                                authors=", ".join(
                                    a.get("name", "") for a in book.get("authors", [])[:3]
                                ),
                            )
                            if added:
                                total += 1

                        time.sleep(1)

                    except Exception:
                        pass

                page += 1
                time.sleep(1)

            except Exception as e:
                logger.warning(f"Gutenberg crawl error: {e}")
                break

        logger.info(f"Gutenberg: {total} chunks from {books} books")
        return total

# ── Plagiarism search interface ───────────────────────────────────────────────

class AcademicPlagiarismChecker:
    """
    Used by plagiarism.py to check text against the local academic corpus.
    Much faster than web crawling and covers academic sources.
    """

    def check(self, text: str, top_k: int = 5) -> List[Dict]:
        """
        Check text against the academic corpus.
        Returns list of potential matches with similarity scores.
        """
        # Extract key phrases for search
        sentences = [s.strip() for s in re.split(r"(?<=[.!?])\s+", text) if len(s.strip()) > 20]
        if not sentences:
            return []

        # Search using the most distinctive sentences
        all_matches = {}

        for sentence in sentences[:5]:  # check top 5 sentences
            # Build FTS query from key words
            words = [w for w in sentence.lower().split()
                     if len(w) > 4 and w.isalpha()][:8]
            if len(words) < 3:
                continue

            query   = " OR ".join(words)
            results = search(query, limit=top_k)

            for result in results:
                url = result["url"]
                if url not in all_matches:
                    all_matches[url] = result
                    all_matches[url]["matched_sentences"] = []

                all_matches[url]["matched_sentences"].append(sentence[:200])

        return list(all_matches.values())[:top_k]

# ── FastAPI endpoint (for plagiarism.py to call) ──────────────────────────────

from fastapi import FastAPI
from pydantic import BaseModel

api = FastAPI(title="Academic Database API", version="1.0.0")


class SearchRequest(BaseModel):
    text: str
    top_k: int = 5


@api.get("/health")
def health():
    stats = get_stats()
    return {"status": "ok", "documents": stats["total"], "by_source": stats["by_source"]}


@api.post("/search")
def search_endpoint(req: SearchRequest):
    checker = AcademicPlagiarismChecker()
    matches = checker.check(req.text, top_k=req.top_k)
    return {"matches": matches, "total": len(matches)}


@api.get("/stats")
def stats_endpoint():
    return get_stats()

# ── CLI ───────────────────────────────────────────────────────────────────────

def main():
    parser = argparse.ArgumentParser(description="Academic Database Builder")
    parser.add_argument("--build",   action="store_true", help="Full initial build")
    parser.add_argument("--update",  action="store_true", help="Add new documents")
    parser.add_argument("--stats",   action="store_true", help="Show stats")
    parser.add_argument("--search",  type=str,            help="Test search query")
    parser.add_argument("--quick",   action="store_true", help="Quick mode (fewer docs)")
    args = parser.parse_args()

    init_db()

    if args.stats:
        stats = get_stats()
        print(f"\nAcademic corpus statistics:")
        print(f"  Total documents: {stats['total']:,}")
        for source, count in sorted(stats["by_source"].items(), key=lambda x: -x[1]):
            print(f"  {source:25s}: {count:,}")
        return

    if args.search:
        results = search(args.search, limit=5)
        print(f"\nSearch results for: '{args.search}'")
        for i, r in enumerate(results, 1):
            print(f"\n{i}. [{r['source']}] {r['title']}")
            print(f"   Score: {r['score']:.3f}")
            print(f"   {r['content'][:200]}…")
        return

    scale = 20 if args.quick else 100

    if args.build or args.update:
        logger.info("Starting academic corpus build…")

        ArXivCrawler().crawl(papers_per_category=scale)
        PubMedCrawler().crawl(articles_per_query=scale // 2)
        SemanticScholarCrawler().crawl(papers_per_query=scale // 2)
        WikipediaCrawler().crawl(articles_per_topic=scale // 5)
        GutenbergCrawler().crawl(books=scale // 10, chunks_per_book=5)

        stats = get_stats()
        logger.info(f"Build complete. Total documents: {stats['total']:,}")


if __name__ == "__main__":
    main()
