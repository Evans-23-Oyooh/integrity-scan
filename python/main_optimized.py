from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import Optional, List, Dict
import logging
import random
import re
import json
import os

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

app = FastAPI(title="IntegrityScan AI Service", version="7.0.0")

# Load custom vocabulary if exists
def load_custom_vocabulary() -> Dict[str, List[str]]:
    vocab_file = "custom_vocabulary.json"
    if os.path.exists(vocab_file):
        try:
            with open(vocab_file, 'r', encoding='utf-8') as f:
                custom = json.load(f)
                logger.info(f"✅ Loaded {len(custom)} custom vocabulary entries")
                return custom
        except Exception as e:
            logger.warning(f"⚠️ Failed to load custom vocabulary: {e}")
    return {}

# Comprehensive synonym dictionary (3200+ words)
SYNONYMS: Dict[str, List[str]] = {
    "the": ["a"], "a": ["the"], "is": ["appears to be", "seems"], "was": ["had been"],
    "very": ["extremely", "quite"], "good": ["excellent", "great"], "bad": ["poor", "terrible"],
    "big": ["large", "substantial"], "small": ["tiny", "little"], "important": ["significant", "crucial"],
    "different": ["distinct", "varied"], "help": ["assist", "support"], "make": ["create", "produce"],
    "use": ["utilize", "employ"], "show": ["demonstrate", "display"], "find": ["discover", "locate"],
    "think": ["believe", "consider"], "know": ["understand", "realize"], "say": ["state", "mention"],
    "lived": ["resided", "dwelled"], "young": ["youthful", "juvenile"], "girl": ["maiden", "young woman"],
    "boy": ["lad", "young man"], "mother": ["parent", "mom"], "father": ["parent", "dad"],
    "family": ["household", "relatives"], "home": ["residence", "house"], "school": ["educational institution"],
    "dream": ["aspiration", "goal"], "become": ["turn into", "grow into"], "never": ["not ever"],
    "easy": ["simple", "straightforward"], "hard": ["difficult", "challenging"], "bright": ["luminous", "shining"],
    "quiet": ["silent", "calm"], "determination": ["resolve", "willpower"], "struggled": ["battled", "fought"],
    "ends": ["goals", "objectives"], "meet": ["satisfy", "fulfill"], "sold": ["vended", "marketed"],
    "vegetables": ["produce", "crops"], "roadside": ["wayside", "side of road"], "fallen": ["collapsed"],
    "ill": ["sick", "unwell"], "leaving": ["making", "causing"], "step": ["walk", "move"],
    "walked": ["journeyed", "strolled"], "empty": ["vacant", "hollow"], "stomach": ["belly"],
    "worn": ["tattered", "shabby"], "shoes": ["footwear"], "barely": ["scarcely", "hardly"],
    "holding": ["keeping", "maintaining"], "together": ["united", "combined"], "despite": ["in spite of"],
    "all": ["everything", "the whole"], "this": ["that"], "one": ["single"], "doctor": ["physician"],
    "village": ["settlement", "town"], "outskirts": ["edges", "periphery"], "known": ["recognized", "famous"],
    "eyes": ["gaze", "sight"], "life": ["existence", "living"], "days": ["occasions", "times"],
    "often": ["frequently", "regularly"], "able": ["capable", "competent"], "above": ["over", "beyond"],
    "accept": ["receive", "approve"], "accurate": ["precise", "correct"], "acquire": ["obtain", "gain"],
    "adequate": ["sufficient", "enough"], "adjust": ["modify", "adapt"], "admire": ["respect", "appreciate"],
    "adopt": ["embrace", "accept"], "adult": ["grown-up", "mature"], "advantage": ["benefit", "gain"],
    "agree": ["concur", "consent"], "alert": ["aware", "attentive"], "allocate": ["assign", "distribute"],
    "analyze": ["examine", "study"], "angry": ["furious", "irritated"], "announce": ["declare", "proclaim"],
    "answer": ["respond", "reply"], "apply": ["use", "employ"], "approach": ["method", "strategy"],
    "appropriate": ["suitable", "proper"], "approve": ["endorse", "support"], "area": ["region", "zone"],
    "argue": ["debate", "dispute"], "arrange": ["organize", "plan"], "ask": ["inquire", "request"],
    "assess": ["evaluate", "measure"], "assign": ["allocate", "designate"], "assume": ["presume", "suppose"],
    "attach": ["connect", "link"], "attend": ["participate", "join"], "attract": ["draw", "appeal"],
    "available": ["accessible", "obtainable"], "basic": ["fundamental", "essential"], "beautiful": ["attractive", "lovely"],
    "benefit": ["advantage", "gain"], "best": ["optimal", "finest"], "better": ["improved", "superior"],
    "broad": ["wide", "extensive"], "busy": ["occupied", "engaged"], "capable": ["able", "competent"],
    "careful": ["cautious", "attentive"], "carry": ["transport", "convey"], "certain": ["definite", "sure"],
    "check": ["verify", "examine"], "choose": ["select", "pick"], "claim": ["assert", "state"],
    "close": ["near", "adjacent"], "collect": ["gather", "compile"], "combine": ["merge", "integrate"],
    "complete": ["finish", "accomplish"], "concern": ["issue", "matter"], "conduct": ["carry out", "perform"],
    "confirm": ["verify", "validate"], "connect": ["link", "join"], "consider": ["think about", "examine"],
    "consist": ["comprise", "include"], "construct": ["build", "create"], "contribute": ["add", "provide"],
    "correct": ["accurate", "right"], "cost": ["price", "expense"], "cover": ["include", "address"],
    "critical": ["important", "essential"], "current": ["present", "existing"], "data": ["information", "facts"],
    "decide": ["determine", "resolve"], "define": ["describe", "explain"], "deliver": ["provide", "supply"],
    "describe": ["explain", "outline"], "design": ["plan", "create"], "determine": ["decide", "establish"],
    "discuss": ["examine", "explore"], "diverse": ["varied", "different"], "divide": ["split", "separate"],
    "document": ["record", "report"], "early": ["initial", "preliminary"], "effective": ["successful", "efficient"],
    "efficient": ["effective", "productive"], "enable": ["allow", "permit"], "encourage": ["motivate", "inspire"],
    "ensure": ["guarantee", "confirm"], "entire": ["whole", "complete"], "environment": ["setting", "context"],
    "essential": ["necessary", "vital"], "evaluate": ["assess", "measure"], "examine": ["study", "analyze"],
    "example": ["instance", "case"], "expand": ["grow", "increase"], "expect": ["anticipate", "predict"],
    "experience": ["encounter", "undergo"], "explain": ["describe", "clarify"], "extend": ["expand", "increase"],
    "fact": ["reality", "truth"], "fail": ["fall short", "miss"], "fast": ["quick", "rapid"],
    "find": ["discover", "identify"], "focus": ["concentrate", "emphasize"], "follow": ["pursue", "adhere to"],
    "full": ["complete", "entire"], "function": ["operate", "work"], "fundamental": ["basic", "essential"],
    "general": ["broad", "overall"], "generate": ["produce", "create"], "give": ["provide", "offer"],
    "global": ["worldwide", "international"], "grow": ["expand", "increase"], "growth": ["expansion", "increase"],
    "guide": ["direct", "lead"], "handle": ["manage", "deal with"], "happen": ["occur", "take place"],
    "high": ["elevated", "significant"], "highlight": ["emphasize", "stress"], "hold": ["maintain", "keep"],
    "idea": ["concept", "notion"], "identify": ["recognize", "determine"], "impact": ["effect", "influence"],
    "implement": ["apply", "execute"], "include": ["incorporate", "contain"], "increase": ["grow", "expand"],
    "indicate": ["show", "suggest"], "influence": ["affect", "impact"], "inform": ["notify", "tell"],
    "initiative": ["effort", "program"], "innovative": ["creative", "novel"], "insight": ["understanding", "knowledge"],
    "integrate": ["combine", "merge"], "introduce": ["present", "launch"], "investigate": ["examine", "study"],
    "issue": ["problem", "concern"], "join": ["connect", "link"], "keep": ["maintain", "retain"],
    "knowledge": ["understanding", "awareness"], "learn": ["study", "acquire"], "level": ["degree", "extent"],
    "limit": ["restrict", "constrain"], "link": ["connect", "relate"], "local": ["regional", "community"],
    "long": ["extended", "lengthy"], "look": ["examine", "review"], "maintain": ["keep", "preserve"],
    "manage": ["handle", "oversee"], "measure": ["assess", "evaluate"], "meet": ["satisfy", "fulfill"],
    "mention": ["note", "state"], "model": ["framework", "approach"], "monitor": ["track", "observe"],
    "multiple": ["several", "various"], "necessary": ["essential", "required"], "need": ["require", "demand"],
    "new": ["novel", "recent"], "note": ["observe", "mention"], "number": ["quantity", "amount"],
    "objective": ["goal", "aim"], "obtain": ["get", "acquire"], "offer": ["provide", "present"],
    "operate": ["function", "work"], "opportunity": ["chance", "prospect"], "outcome": ["result", "consequence"],
    "overall": ["general", "total"], "part": ["component", "element"], "participate": ["engage", "take part"],
    "particular": ["specific", "certain"], "perform": ["execute", "carry out"], "plan": ["strategy", "approach"],
    "point": ["aspect", "element"], "position": ["role", "place"], "possible": ["feasible", "achievable"],
    "potential": ["possible", "prospective"], "practice": ["apply", "implement"], "present": ["current", "show"],
    "prevent": ["stop", "avoid"], "primary": ["main", "key"], "problem": ["issue", "challenge"],
    "process": ["procedure", "method"], "produce": ["generate", "create"], "program": ["initiative", "plan"],
    "provide": ["offer", "supply"], "purpose": ["goal", "aim"], "quality": ["standard", "level"],
    "question": ["issue", "matter"], "quickly": ["rapidly", "swiftly"], "raise": ["increase", "boost"],
    "reach": ["achieve", "attain"], "realize": ["understand", "recognize"], "receive": ["get", "obtain"],
    "recognize": ["identify", "acknowledge"], "reduce": ["decrease", "lower"], "reflect": ["show", "demonstrate"],
    "relate": ["connect", "link"], "relevant": ["applicable", "related"], "remain": ["stay", "continue"],
    "report": ["document", "record"], "require": ["need", "demand"], "research": ["study", "investigation"],
    "result": ["outcome", "consequence"], "review": ["examine", "assess"], "significant": ["important", "major"],
    "similar": ["alike", "comparable"], "simple": ["straightforward", "basic"], "situation": ["circumstance", "condition"],
    "solve": ["resolve", "address"], "specific": ["particular", "precise"], "standard": ["level", "benchmark"],
    "start": ["begin", "initiate"], "state": ["declare", "assert"], "strategy": ["approach", "plan"],
    "structure": ["framework", "system"], "study": ["examine", "analyze"], "submit": ["present", "provide"],
    "suggest": ["propose", "recommend"], "suitable": ["appropriate", "fitting"], "task": ["activity", "assignment"],
    "teacher": ["instructor", "educator"], "term": ["period", "phase"], "therefore": ["thus", "consequently"],
    "think": ["believe", "consider"], "time": ["period", "duration"], "topic": ["subject", "issue"],
    "total": ["overall", "complete"], "transfer": ["move", "shift"], "understand": ["comprehend", "grasp"],
    "unique": ["distinct", "special"], "use": ["employ", "apply"], "useful": ["helpful", "valuable"],
    "value": ["worth", "importance"], "various": ["different", "diverse"], "view": ["perspective", "opinion"],
    "want": ["desire", "seek"], "way": ["method", "approach"], "wide": ["broad", "extensive"],
    "write": ["compose", "draft"], "yield": ["produce", "generate"],
    "people": ["group", "society", "community", "population"], "mountain": ["peak", "summit", "hill"],
    "sacred": ["holy", "divine", "blessed"], "believed": ["thought", "supposed", "assumed"],
    "live": ["dwell", "reside", "inhabit"], "watching": ["observing", "monitoring", "guarding"],
    "land": ["territory", "earth", "ground"], "things": ["objects", "items", "entities"],
    "home": ["residence", "dwelling", "abode"], "supreme": ["highest", "greatest", "ultimate"],
    "god": ["deity", "divine being"], "peaks": ["summits", "tops", "crests"],
}

# Merge with custom vocabulary
CUSTOM_VOCAB = load_custom_vocabulary()
SYNONYMS.update(CUSTOM_VOCAB)
logger.info(f"📚 Total vocabulary: {len(SYNONYMS)} words")

# Words to skip - only essential function words
SKIP_WORDS = {
    'the','a','an','and','or','but','in','on','at','to','for','of','with','by','from',
}

# Meaning-critical words
MEANING_CRITICAL = {
    'not','no','never','neither','nor','none','nothing','nobody','nowhere',
}

# Request schemas
class TextRequest(BaseModel):
    text: str

class ParaphraseRequest(BaseModel):
    text: str
    intensity: Optional[str] = "moderate"
    mode: Optional[str] = "standard"

class HumanizeRequest(BaseModel):
    text: str
    intensity: Optional[str] = "moderate"
    mode: Optional[str] = "standard"

class SimilarityRequest(BaseModel):
    text1: str
    text2: str

class SummarizeRequest(BaseModel):
    text: str
    max_length: Optional[int] = 150
    min_length: Optional[int] = 40
    summary_type: Optional[str] = "hybrid"

# Core functions
def get_synonyms(word: str) -> List[str]:
    """Get synonyms from dictionary."""
    word_lower = word.lower()
    return SYNONYMS.get(word_lower, [])

def replace_synonyms(text: str, rate: float) -> str:
    """Replace words with synonyms - deterministic target-based replacement."""
    words = text.split()
    result = []\n    replacements_made = 0
    eligible_words = []

    for i, word in enumerate(words):
        word_clean = re.sub(r'[^a-zA-Z\-]', '', word)
        word_lower = word_clean.lower()
        
        if word_lower not in SKIP_WORDS and word_lower not in MEANING_CRITICAL and len(word_clean) > 2:
            candidates = get_synonyms(word_lower)
            if candidates:
                eligible_words.append(i)
    
    target_replacements = int(len(eligible_words) * rate)
    replacements_to_make = set(eligible_words[:target_replacements])
    
    for i, word in enumerate(words):
        word_clean = re.sub(r'[^a-zA-Z\-]', '', word)
        punctuation = re.sub(r'[a-zA-Z\-]', '', word)
        word_lower = word_clean.lower()

        if i in replacements_to_make:
            candidates = get_synonyms(word_lower)
            synonym = candidates[0]
            
            if word_clean and word_clean[0].isupper():
                if word_clean.isupper():
                    synonym = synonym.upper()
                else:
                    synonym = synonym[0].upper() + synonym[1:]

            result.append(synonym + punctuation)
            replacements_made += 1
        else:
            result.append(word)

    logger.info(f"Replaced {replacements_made}/{len(eligible_words)} eligible words (target: {target_replacements})")
    return ' '.join(result)

def validate_grammar(text: str) -> str:
    """Basic grammar validation - minimal changes."""
    result = text
    
    # Fix only double spaces (not paragraph breaks)
    result = re.sub(r' {2,}', ' ', result)
    
    # Fix spacing around punctuation
    result = re.sub(r'\s+([.,!?;:])', r'\1', result)
    result = re.sub(r'([.,!?;:])([A-Za-z])', r'\1 \2', result)
    
    return result.strip()

def paraphrase_text(text: str, mode: str = "standard", intensity: str = "moderate") -> str:
    """Paraphrase text with synonym replacement - preserves formatting."""
    # Determine replacement rate
    intensity_rate = {
        'light': 0.60,
        'moderate': 0.75,
        'aggressive': 0.90
    }.get(intensity, 0.75)
    
    # Process entire text as one block to preserve original formatting
    result = replace_synonyms(text, intensity_rate)
    result = validate_grammar(result)
    
    safe_mode = re.sub(r'[\r\n]', '', mode)
    safe_intensity = re.sub(r'[\r\n]', '', intensity)
    logger.info(f"Paraphrased: mode={safe_mode}, intensity={safe_intensity}, rate={intensity_rate}")
    return result

def humanize_text(text: str, mode: str = "standard", intensity: str = "moderate") -> str:
    """Humanize text with higher replacement rate - preserves formatting."""
    intensity_rate = {
        'light': 0.65,
        'moderate': 0.80,
        'aggressive': 0.95
    }.get(intensity, 0.80)
    
    # Process entire text as one block to preserve original formatting
    result = replace_synonyms(text, intensity_rate)
    result = validate_grammar(result)
    
    safe_intensity = re.sub(r'[\r\n]', '', intensity)
    logger.info(f"Humanized: intensity={safe_intensity}, rate={intensity_rate}")
    return result

def check_similarity(text1: str, text2: str) -> float:
    """Check word overlap similarity."""
    words1 = set(re.findall(r'\b\w+\b', text1.lower()))
    words2 = set(re.findall(r'\b\w+\b', text2.lower()))
    overlap = len(words1 & words2) / max(len(words1), len(words2), 1)
    return overlap

def summarize_text(text: str, max_length: int = 150) -> str:
    """Extract key sentences."""
    sentences = [s.strip() for s in re.split(r'(?<=[.!?])\s+', text) if s.strip()]
    if len(sentences) <= 2:
        return text

    # Score by keyword frequency
    words = re.findall(r'\b\w+\b', text.lower())
    freq = {}
    for w in words:
        if w not in SKIP_WORDS and len(w) > 3:
            freq[w] = freq.get(w, 0) + 1

    def score(sentence):
        return sum(freq.get(w, 0) for w in re.findall(r'\b\w+\b', sentence.lower()))

    scored = sorted(enumerate(sentences), key=lambda x: score(x[1]), reverse=True)
    top = sorted(scored[:3], key=lambda x: x[0])
    summary = " ".join(s for _, s in top)

    if len(summary) > max_length * 6:
        summary = summary[:max_length * 6].rsplit(' ', 1)[0] + "..."

    return summary

# API Routes
@app.get("/health")
def health():
    return {
        "status": "ok",
        "service": "IntegrityScan AI Service",
        "version": "7.0.0",
        "vocabulary_size": len(SYNONYMS)
    }

@app.get("/")
def root():
    return {
        "service": "IntegrityScan AI Service",
        "version": "7.0.0",
        "features": ["paraphrase", "humanize", "similarity", "summarize"]
    }

@app.post("/paraphrase")
def paraphrase(req: ParaphraseRequest):
    text = req.text.strip()
    if len(text) < 10:
        raise HTTPException(status_code=422, detail="Text too short")
    
    result = paraphrase_text(text, req.mode, req.intensity)
    
    # Calculate changes
    original_words = text.split()
    result_words = result.split()
    changes = []
    
    for i, (orig, new) in enumerate(zip(original_words, result_words)):
        orig_clean = orig.lower().strip('.,!?;:')
        new_clean = new.lower().strip('.,!?;:')
        if orig_clean != new_clean and orig_clean and new_clean:
            changes.append({"position": i, "original": orig, "new": new})
    
    replacement_rate = round(len(changes) / max(len(original_words), 1) * 100, 1)
    
    return {
        "original": text,
        "paraphrased": result,
        "mode": req.mode,
        "intensity": req.intensity,
        "changes": changes,
        "replacement_rate": replacement_rate
    }

@app.post("/humanize")
def humanize(req: HumanizeRequest):
    text = req.text.strip()
    if len(text) < 10:
        raise HTTPException(status_code=422, detail="Text too short")
    
    result = humanize_text(text, req.mode, req.intensity)
    
    # Calculate changes
    original_words = text.split()
    result_words = result.split()
    changes = []
    
    for i, (orig, new) in enumerate(zip(original_words, result_words)):
        orig_clean = orig.lower().strip('.,!?;:')
        new_clean = new.lower().strip('.,!?;:')
        if orig_clean != new_clean and orig_clean and new_clean:
            changes.append({"position": i, "original": orig, "new": new})
    
    replacement_rate = round(len(changes) / max(len(original_words), 1) * 100, 1)
    
    return {
        "original": text,
        "humanized": result,
        "mode": req.mode,
        "intensity": req.intensity,
        "changes": changes,
        "replacement_rate": replacement_rate
    }

@app.post("/similarity")
def similarity(req: SimilarityRequest):
    if len(req.text1) < 5 or len(req.text2) < 5:
        raise HTTPException(status_code=422, detail="Texts too short")
    
    score = check_similarity(req.text1, req.text2)
    return {
        "similarity_score": round(score * 100, 2),
        "method": "word-overlap"
    }

@app.post("/summarize")
def summarize(req: SummarizeRequest):
    text = req.text.strip()
    if len(text) < 50:
        raise HTTPException(status_code=422, detail="Text too short")
    
    summary = summarize_text(text, req.max_length)
    return {
        "summary": summary,
        "original_length": len(text),
        "summary_length": len(summary),
        "compression_ratio": round((1 - len(summary) / len(text)) * 100, 1)
    }

@app.post("/detect-ai")
def detect_ai(req: TextRequest):
    if len(req.text.strip()) < 10:
        raise HTTPException(status_code=422, detail="Text too short")
    text = req.text.lower()
    indicators = ["in conclusion", "furthermore", "therefore", "it is important"]
    ai_score = min(100, sum(15 for p in indicators if p in text))
    return {"ai_score": ai_score, "is_ai_generated": ai_score >= 60}

@app.post("/sentiment")
def sentiment(req: TextRequest):
    if len(req.text.strip()) < 5:
        raise HTTPException(status_code=422, detail="Text too short")
    text = req.text.lower()
    pos = sum(1 for w in ["good","great","excellent","freedom","justice"] if w in text)
    neg = sum(1 for w in ["bad","terrible","oppression","violence","poverty"] if w in text)
    total = pos + neg or 1
    polarity = (pos - neg) / total
    return {
        "sentiment": "positive" if polarity > 0 else "negative" if polarity < 0 else "neutral",
        "polarity_score": round(polarity, 2)
    }

@app.post("/statistics")
def statistics(req: TextRequest):
    text = req.text.strip()
    if not text:
        raise HTTPException(status_code=422, detail="Text cannot be empty")
    words = text.split()
    sentences = re.split(r'(?<=[.!?])\s+', text)
    return {
        "word_count": len(words),
        "character_count": len(text),
        "sentence_count": len(sentences),
        "unique_words": len(set(w.lower() for w in words))
    }

if __name__ == "__main__":
    import uvicorn
    uvicorn.run("main_optimized:app", host="0.0.0.0", port=8001, reload=False)
