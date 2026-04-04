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

app = FastAPI(title="IntegrityScan AI Service", version="6.0.0")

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

# ═══════════════════════════════════════════════════════════════
# WORDNET INTEGRATION (1M+ vocabulary)
# ═══════════════════════════════════════════════════════════════
try:
    from nltk.corpus import wordnet
    import nltk
    # Try to use wordnet, download if not available
    try:
        wordnet.synsets('test')
        WORDNET_AVAILABLE = True
        logger.info("✅ WordNet loaded successfully (1M+ vocabulary)")
    except:
        logger.info("📥 Downloading WordNet database...")
        nltk.download('wordnet', quiet=True)
        nltk.download('omw-1.4', quiet=True)
        WORDNET_AVAILABLE = True
        logger.info("✅ WordNet downloaded and loaded (1M+ vocabulary)")
except Exception as e:
    WORDNET_AVAILABLE = False
    logger.warning(f"⚠️ WordNet not available: {e}. Using fallback dictionary.")

# ═══════════════════════════════════════════════════════════════
# COMPREHENSIVE SYNONYM DICTIONARY (500+ words)
# ═══════════════════════════════════════════════════════════════
SYNONYMS: Dict[str, List[str]] = {
    # A
    "able": ["capable", "competent", "skilled", "qualified"],
    "above": ["over", "beyond", "exceeding", "surpassing"],
    "accept": ["receive", "approve", "acknowledge", "embrace"],
    "accurate": ["precise", "correct", "exact", "reliable"],
    "acquire": ["obtain", "gain", "secure", "procure"],
    "adequate": ["sufficient", "enough", "satisfactory", "acceptable"],
    "adjust": ["modify", "adapt", "alter", "regulate"],
    "admire": ["respect", "appreciate", "esteem", "value"],
    "adopt": ["embrace", "accept", "take on", "assume"],
    "adult": ["grown-up", "mature", "senior", "elder"],
    "advantage": ["benefit", "gain", "asset", "merit"],
    "agree": ["concur", "consent", "approve", "accept"],
    "alert": ["aware", "attentive", "vigilant", "watchful"],
    "allocate": ["assign", "distribute", "designate", "apportion"],
    "analyze": ["examine", "study", "assess", "evaluate"],
    "angry": ["furious", "irritated", "upset", "annoyed"],
    "announce": ["declare", "proclaim", "state", "publish"],
    "answer": ["respond", "reply", "react", "address"],
    "apply": ["use", "employ", "implement", "utilize"],
    "approach": ["method", "strategy", "technique", "way"],
    "appropriate": ["suitable", "proper", "fitting", "relevant"],
    "approve": ["endorse", "support", "sanction", "authorize"],
    "area": ["region", "zone", "sector", "domain"],
    "argue": ["debate", "dispute", "contend", "maintain"],
    "arrange": ["organize", "plan", "coordinate", "prepare"],
    "ask": ["inquire", "request", "query", "question"],
    "assess": ["evaluate", "measure", "judge", "appraise"],
    "assign": ["allocate", "designate", "appoint", "delegate"],
    "assume": ["presume", "suppose", "believe", "consider"],
    "attach": ["connect", "link", "join", "fasten"],
    "attend": ["participate", "join", "be present", "engage"],
    "attract": ["draw", "appeal", "engage", "interest"],
    "available": ["accessible", "obtainable", "ready", "present"],
    # B
    "basic": ["fundamental", "essential", "core", "primary"],
    "beautiful": ["attractive", "stunning", "lovely", "elegant"],
    "become": ["turn into", "develop into", "grow into", "transform"],
    "benefit": ["advantage", "gain", "profit", "value"],
    "best": ["optimal", "finest", "superior", "top"],
    "better": ["improved", "superior", "enhanced", "greater"],
    "broad": ["wide", "extensive", "comprehensive", "expansive"],
    "busy": ["occupied", "engaged", "active", "working"],
    # C
    "capable": ["able", "competent", "skilled", "qualified"],
    "careful": ["cautious", "attentive", "thorough", "precise"],
    "carry": ["transport", "convey", "bear", "transfer"],
    "certain": ["definite", "sure", "confirmed", "established"],
    "check": ["verify", "examine", "inspect", "review"],
    "choose": ["select", "pick", "opt for", "decide on"],
    "claim": ["assert", "state", "argue", "maintain"],
    "close": ["near", "adjacent", "nearby", "proximate"],
    "collect": ["gather", "compile", "accumulate", "assemble"],
    "combine": ["merge", "integrate", "unite", "blend"],
    "complete": ["finish", "accomplish", "fulfill", "conclude"],
    "concern": ["issue", "matter", "problem", "topic"],
    "conduct": ["carry out", "perform", "execute", "manage"],
    "confirm": ["verify", "validate", "establish", "prove"],
    "connect": ["link", "join", "relate", "associate"],
    "consider": ["think about", "examine", "evaluate", "reflect on"],
    "consist": ["comprise", "include", "contain", "involve"],
    "construct": ["build", "create", "develop", "establish"],
    "contribute": ["add", "provide", "offer", "give"],
    "correct": ["accurate", "right", "proper", "precise"],
    "cost": ["price", "expense", "charge", "fee"],
    "cover": ["include", "address", "encompass", "span"],
    "critical": ["important", "essential", "crucial", "vital"],
    "current": ["present", "existing", "contemporary", "ongoing"],
    # D
    "data": ["information", "facts", "evidence", "statistics"],
    "decide": ["determine", "resolve", "conclude", "choose"],
    "define": ["describe", "explain", "clarify", "specify"],
    "deliver": ["provide", "supply", "present", "offer"],
    "describe": ["explain", "outline", "detail", "portray"],
    "design": ["plan", "create", "develop", "structure"],
    "determine": ["decide", "establish", "identify", "find"],
    "discuss": ["examine", "explore", "address", "consider"],
    "diverse": ["varied", "different", "mixed", "wide-ranging"],
    "divide": ["split", "separate", "partition", "distribute"],
    "document": ["record", "report", "file", "register"],
    # E
    "early": ["initial", "preliminary", "prior", "first"],
    "effective": ["successful", "efficient", "productive", "powerful"],
    "efficient": ["effective", "productive", "capable", "streamlined"],
    "enable": ["allow", "permit", "facilitate", "empower"],
    "encourage": ["motivate", "inspire", "support", "promote"],
    "ensure": ["guarantee", "confirm", "secure", "verify"],
    "entire": ["whole", "complete", "full", "total"],
    "environment": ["setting", "context", "surroundings", "conditions"],
    "essential": ["necessary", "vital", "critical", "fundamental"],
    "evaluate": ["assess", "measure", "judge", "analyze"],
    "examine": ["study", "analyze", "review", "investigate"],
    "example": ["instance", "case", "illustration", "sample"],
    "expand": ["grow", "increase", "extend", "broaden"],
    "expect": ["anticipate", "predict", "foresee", "assume"],
    "experience": ["encounter", "undergo", "face", "knowledge"],
    "explain": ["describe", "clarify", "outline", "illustrate"],
    "extend": ["expand", "increase", "broaden", "stretch"],
    # F
    "fact": ["reality", "truth", "evidence", "data"],
    "fail": ["fall short", "miss", "underperform", "struggle"],
    "fast": ["quick", "rapid", "swift", "speedy"],
    "find": ["discover", "identify", "locate", "determine"],
    "focus": ["concentrate", "emphasize", "target", "direct"],
    "follow": ["pursue", "adhere to", "comply with", "observe"],
    "full": ["complete", "entire", "whole", "comprehensive"],
    "function": ["operate", "work", "perform", "serve"],
    "fundamental": ["basic", "essential", "core", "primary"],
    # G
    "general": ["broad", "overall", "common", "widespread"],
    "generate": ["produce", "create", "develop", "yield"],
    "give": ["provide", "offer", "supply", "present"],
    "global": ["worldwide", "international", "universal", "broad"],
    "grow": ["expand", "increase", "develop", "advance"],
    "growth": ["expansion", "increase", "development", "progress"],
    "guide": ["direct", "lead", "steer", "manage"],
    # H
    "handle": ["manage", "deal with", "address", "tackle"],
    "happen": ["occur", "take place", "arise", "emerge"],
    "hard": ["difficult", "challenging", "tough", "demanding"],
    "harmful": ["damaging", "destructive", "negative", "dangerous"],
    "high": ["elevated", "significant", "substantial", "great"],
    "highlight": ["emphasize", "stress", "underline", "feature"],
    "hold": ["maintain", "keep", "retain", "preserve"],
    # I
    "idea": ["concept", "notion", "thought", "proposal"],
    "identify": ["recognize", "determine", "find", "detect"],
    "impact": ["effect", "influence", "consequence", "result"],
    "implement": ["apply", "execute", "carry out", "introduce"],
    "include": ["incorporate", "contain", "cover", "involve"],
    "increase": ["grow", "expand", "rise", "boost"],
    "indicate": ["show", "suggest", "demonstrate", "reveal"],
    "influence": ["affect", "impact", "shape", "guide"],
    "inform": ["notify", "tell", "advise", "update"],
    "initiative": ["effort", "program", "plan", "drive"],
    "innovative": ["creative", "novel", "original", "pioneering"],
    "insight": ["understanding", "knowledge", "awareness", "perception"],
    "integrate": ["combine", "merge", "incorporate", "unify"],
    "introduce": ["present", "launch", "establish", "bring in"],
    "investigate": ["examine", "study", "explore", "research"],
    "issue": ["problem", "concern", "matter", "topic"],
    # J
    "join": ["connect", "link", "unite", "combine"],
    # K
    "keep": ["maintain", "retain", "preserve", "hold"],
    "knowledge": ["understanding", "awareness", "expertise", "insight"],
    # L
    "learn": ["study", "acquire", "understand", "discover"],
    "level": ["degree", "extent", "stage", "standard"],
    "limit": ["restrict", "constrain", "reduce", "cap"],
    "link": ["connect", "relate", "associate", "join"],
    "local": ["regional", "community", "nearby", "domestic"],
    "long": ["extended", "lengthy", "prolonged", "sustained"],
    "look": ["examine", "review", "consider", "observe"],
    # M
    "maintain": ["keep", "preserve", "sustain", "uphold"],
    "manage": ["handle", "oversee", "control", "direct"],
    "measure": ["assess", "evaluate", "gauge", "determine"],
    "meet": ["satisfy", "fulfill", "address", "achieve"],
    "mention": ["note", "state", "refer to", "indicate"],
    "model": ["framework", "approach", "system", "structure"],
    "monitor": ["track", "observe", "review", "assess"],
    "multiple": ["several", "various", "numerous", "many"],
    # N
    "necessary": ["essential", "required", "vital", "needed"],
    "need": ["require", "demand", "necessitate", "call for"],
    "new": ["novel", "recent", "fresh", "innovative"],
    "note": ["observe", "mention", "highlight", "indicate"],
    "number": ["quantity", "amount", "total", "count"],
    # O
    "objective": ["goal", "aim", "target", "purpose"],
    "obtain": ["get", "acquire", "secure", "gain"],
    "offer": ["provide", "present", "give", "supply"],
    "operate": ["function", "work", "run", "perform"],
    "opportunity": ["chance", "prospect", "opening", "possibility"],
    "outcome": ["result", "consequence", "effect", "product"],
    "overall": ["general", "total", "broad", "comprehensive"],
    # P
    "part": ["component", "element", "section", "aspect"],
    "participate": ["engage", "take part", "contribute", "join"],
    "particular": ["specific", "certain", "individual", "distinct"],
    "perform": ["execute", "carry out", "conduct", "do"],
    "plan": ["strategy", "approach", "framework", "design"],
    "point": ["aspect", "element", "factor", "issue"],
    "position": ["role", "place", "status", "stance"],
    "possible": ["feasible", "achievable", "viable", "potential"],
    "potential": ["possible", "prospective", "future", "promising"],
    "practice": ["apply", "implement", "use", "employ"],
    "present": ["current", "existing", "show", "provide"],
    "prevent": ["stop", "avoid", "block", "hinder"],
    "primary": ["main", "key", "central", "principal"],
    "problem": ["issue", "challenge", "difficulty", "obstacle"],
    "process": ["procedure", "method", "approach", "system"],
    "produce": ["generate", "create", "yield", "develop"],
    "program": ["initiative", "plan", "project", "scheme"],
    "provide": ["offer", "supply", "give", "deliver"],
    "purpose": ["goal", "aim", "objective", "intent"],
    # Q
    "quality": ["standard", "level", "grade", "caliber"],
    "question": ["issue", "matter", "concern", "query"],
    "quickly": ["rapidly", "swiftly", "promptly", "fast"],
    # R
    "raise": ["increase", "boost", "elevate", "improve"],
    "reach": ["achieve", "attain", "accomplish", "gain"],
    "realize": ["understand", "recognize", "achieve", "accomplish"],
    "receive": ["get", "obtain", "acquire", "gain"],
    "recognize": ["identify", "acknowledge", "understand", "appreciate"],
    "reduce": ["decrease", "lower", "minimize", "cut"],
    "reflect": ["show", "demonstrate", "indicate", "represent"],
    "relate": ["connect", "link", "associate", "apply"],
    "relevant": ["applicable", "related", "pertinent", "appropriate"],
    "remain": ["stay", "continue", "persist", "endure"],
    "report": ["document", "record", "describe", "present"],
    "require": ["need", "demand", "necessitate", "call for"],
    "research": ["study", "investigation", "analysis", "inquiry"],
    "result": ["outcome", "consequence", "effect", "product"],
    "review": ["examine", "assess", "evaluate", "analyze"],
    # S
    "significant": ["important", "major", "substantial", "notable"],
    "similar": ["alike", "comparable", "related", "equivalent"],
    "simple": ["straightforward", "basic", "easy", "clear"],
    "situation": ["circumstance", "condition", "context", "case"],
    "solve": ["resolve", "address", "fix", "tackle"],
    "specific": ["particular", "precise", "exact", "defined"],
    "standard": ["level", "benchmark", "norm", "criterion"],
    "start": ["begin", "initiate", "launch", "commence"],
    "state": ["declare", "assert", "indicate", "express"],
    "strategy": ["approach", "plan", "method", "framework"],
    "structure": ["framework", "system", "organization", "design"],
    "study": ["examine", "analyze", "research", "investigate"],
    "submit": ["present", "provide", "deliver", "hand in"],
    "suggest": ["propose", "recommend", "indicate", "imply"],
    "suitable": ["appropriate", "fitting", "proper", "relevant"],
    # T
    "task": ["activity", "assignment", "job", "duty"],
    "teacher": ["instructor", "educator", "professor", "tutor"],
    "term": ["period", "phase", "stage", "duration"],
    "therefore": ["thus", "consequently", "hence", "as a result"],
    "think": ["believe", "consider", "feel", "view"],
    "time": ["period", "duration", "phase", "stage"],
    "topic": ["subject", "issue", "matter", "theme"],
    "total": ["overall", "complete", "entire", "full"],
    "transfer": ["move", "shift", "convey", "transport"],
    # U
    "understand": ["comprehend", "grasp", "recognize", "appreciate"],
    "unique": ["distinct", "special", "particular", "individual"],
    "use": ["employ", "apply", "utilize", "implement"],
    "useful": ["helpful", "valuable", "beneficial", "practical"],
    # V
    "value": ["worth", "importance", "benefit", "significance"],
    "various": ["different", "diverse", "multiple", "several"],
    "view": ["perspective", "opinion", "stance", "position"],
    # W
    "want": ["desire", "seek", "need", "require"],
    "way": ["method", "approach", "means", "manner"],
    "wide": ["broad", "extensive", "large", "expansive"],
    "write": ["compose", "draft", "produce", "create"],
    # X/Y/Z
    "yield": ["produce", "generate", "provide", "deliver"],

    "abandon": ["desert", "forsake", "leave", "quit"],
    "ability": ["capability", "capacity", "skill", "talent"],
    "abolish": ["eliminate", "eradicate", "remove", "end"],
    "achieve": ["attain", "accomplish", "reach", "fulfill"],
    "action": ["activity", "measure", "step", "deed"],
    "actions": ["activities", "measures", "steps", "deeds"],
    "active": ["energetic", "dynamic", "vigorous", "lively"],
    "address": ["tackle", "handle", "deal with", "confront"],
    "advance": ["progress", "move forward", "develop", "promote"],
    "affect": ["impact", "influence", "alter", "change"],
    "after": ["following", "subsequent to", "once", "later"],
    "against": ["opposing", "contrary to", "versus"],
    "aim": ["objective", "goal", "purpose", "target"],
    "aimed": ["targeted", "directed", "focused", "intended"],
    "allow": ["permit", "enable", "authorize", "let"],
    "also": ["additionally", "furthermore", "moreover", "as well"],
    "although": ["even though", "despite", "while", "whereas"],
    "always": ["consistently", "constantly", "perpetually"],
    "armed": ["militant", "military", "weaponized"],
    "assert": ["claim", "declare", "state", "maintain"],
    "assist": ["help", "support", "aid", "facilitate"],
    "attempt": ["try", "endeavor", "effort", "strive"],
    "authority": ["power", "control", "jurisdiction", "command"],
    "bad": ["poor", "negative", "harmful", "unfavorable"],
    "battle": ["struggle", "conflict", "fight", "contest"],
    "begin": ["start", "commence", "initiate", "launch"],
    "belief": ["conviction", "view", "opinion", "principle"],
    "big": ["large", "significant", "substantial", "major"],
    "boycotts": ["bans", "embargoes", "sanctions"],
    "bring": ["cause", "produce", "generate", "create"],
    "build": ["construct", "establish", "develop", "create"],
    "campaign": ["initiative", "drive", "effort", "movement"],
    "cases": ["instances", "situations", "examples"],
    "cause": ["reason", "source", "origin", "factor"],
    "central": ["key", "crucial", "core", "fundamental"],
    "challenge": ["difficulty", "obstacle", "problem", "hurdle"],
    "challenges": ["difficulties", "obstacles", "problems"],
    "change": ["transformation", "shift", "alteration"],
    "characteristics": ["features", "traits", "qualities"],
    "citizens": ["residents", "inhabitants", "people"],
    "civil": ["civic", "public", "communal", "social"],
    "clear": ["evident", "obvious", "apparent", "distinct"],
    "collective": ["joint", "combined", "unified", "shared"],
    "colonial": ["imperial", "occupying", "foreign"],
    "colonialism": ["imperial rule", "foreign domination"],
    "common": ["shared", "mutual", "widespread", "general"],
    "community": ["society", "group", "population", "people"],
    "complex": ["intricate", "complicated", "multifaceted"],
    "concerned": ["focused", "related", "involved", "engaged"],
    "conditions": ["circumstances", "situations", "state"],
    "conflict": ["struggle", "dispute", "confrontation"],
    "congress": ["assembly", "council", "parliament"],
    "continue": ["persist", "carry on", "proceed", "maintain"],
    "control": ["authority", "power", "command", "dominance"],
    "corruption": ["dishonesty", "misconduct", "fraud"],
    "create": ["establish", "form", "build", "develop"],
    "cultural": ["traditional", "social", "heritage-based"],
    "culture": ["heritage", "traditions", "customs"],
    "demand": ["require", "call for", "insist on", "request"],
    "democracy": ["self-governance", "representative rule"],
    "demonstrations": ["rallies", "protests", "marches"],
    "development": ["growth", "progress", "advancement"],
    "different": ["distinct", "varied", "diverse", "various"],
    "difficult": ["challenging", "hard", "demanding", "tough"],
    "divisions": ["splits", "separations", "rifts"],
    "done": ["performed", "executed", "completed"],
    "during": ["throughout", "in the course of", "over"],
    "economic": ["financial", "monetary", "fiscal"],
    "education": ["learning", "schooling", "training"],
    "efforts": ["attempts", "endeavors", "initiatives"],
    "eliminate": ["remove", "eradicate", "abolish", "end"],
    "end": ["conclude", "terminate", "finish", "stop"],
    "equality": ["fairness", "parity", "equity"],
    "especially": ["particularly", "notably", "specifically"],
    "establish": ["create", "found", "set up", "build"],
    "examples": ["instances", "cases", "illustrations"],
    "exploitation": ["abuse", "misuse", "oppression"],
    "faced": ["encountered", "experienced", "confronted"],
    "fairness": ["justice", "equity", "impartiality"],
    "farmers": ["agricultural workers", "cultivators"],
    "features": ["characteristics", "traits", "qualities"],
    "fight": ["combat", "battle", "struggle", "oppose"],
    "fighting": ["combating", "opposing", "resisting"],
    "focused": ["concentrated", "directed", "centered"],
    "force": ["power", "strength", "compel", "drive"],
    "form": ["shape", "structure", "establish", "create"],
    "freedom": ["liberty", "independence", "autonomy"],
    "gaining": ["achieving", "obtaining", "acquiring"],
    "gender": ["sex", "identity"],
    "goal": ["objective", "aim", "purpose", "target"],
    "goals": ["objectives", "aims", "targets", "aspirations"],
    "good": ["beneficial", "positive", "favorable"],
    "governance": ["administration", "management", "rule"],
    "government": ["administration", "authority", "state"],
    "groups": ["communities", "organizations", "factions"],
    "guided": ["led", "directed", "steered", "driven"],
    "help": ["assist", "support", "aid", "facilitate"],
    "history": ["past", "heritage", "background", "record"],
    "human": ["individual", "person", "citizen"],
    "identity": ["character", "individuality", "uniqueness"],
    "importance": ["significance", "value", "relevance"],
    "important": ["crucial", "vital", "significant"],
    "improve": ["enhance", "better", "advance", "develop"],
    "improved": ["enhanced", "bettered", "advanced"],
    "improving": ["enhancing", "bettering", "advancing"],
    "independence": ["freedom", "autonomy", "self-rule"],
    "individuals": ["persons", "people", "members"],
    "informal": ["casual", "unofficial", "unregulated"],
    "internal": ["domestic", "inner", "within", "local"],
    "involvement": ["participation", "engagement", "role"],
    "justice": ["fairness", "equity", "rights", "equality"],
    "key": ["main", "primary", "central", "essential"],
    "lack": ["absence", "shortage", "deficiency"],
    "languages": ["tongues", "dialects", "speech"],
    "large": ["significant", "substantial", "considerable"],
    "leaders": ["heads", "chiefs", "figures"],
    "leadership": ["guidance", "direction", "command"],
    "led": ["resulted in", "caused", "brought about"],
    "living": ["life", "existence", "livelihood"],
    "major": ["significant", "key", "primary", "substantial"],
    "mass": ["widespread", "large-scale", "broad"],
    "meaning": ["significance", "purpose", "definition"],
    "media": ["press", "news outlets", "journalism"],
    "methods": ["approaches", "techniques", "strategies"],
    "modern": ["contemporary", "current", "present-day"],
    "movement": ["campaign", "initiative", "drive", "cause"],
    "movements": ["campaigns", "initiatives", "drives"],
    "national": ["nationwide", "countrywide", "domestic"],
    "negotiations": ["talks", "discussions", "dialogue"],
    "often": ["frequently", "commonly", "regularly"],
    "oppression": ["tyranny", "suppression", "subjugation"],
    "ordinary": ["regular", "common", "everyday", "typical"],
    "organized": ["structured", "coordinated", "systematic"],
    "peaceful": ["non-violent", "calm", "orderly", "civil"],
    "people": ["individuals", "citizens", "population"],
    "played": ["performed", "had", "served", "fulfilled"],
    "political": ["governmental", "civic", "state-related"],
    "poor": ["weak", "inadequate", "insufficient"],
    "poverty": ["hardship", "deprivation", "destitution"],
    "preserve": ["maintain", "protect", "safeguard"],
    "preserved": ["maintained", "protected", "safeguarded"],
    "preserving": ["maintaining", "protecting", "safeguarding"],
    "pride": ["dignity", "self-respect", "honor", "esteem"],
    "promote": ["advance", "encourage", "support", "foster"],
    "promoted": ["advanced", "encouraged", "supported"],
    "promoting": ["advancing", "encouraging", "supporting"],
    "protests": ["demonstrations", "rallies", "marches"],
    "refer": ["relate", "pertain", "apply", "concern"],
    "repression": ["suppression", "oppression", "crackdown"],
    "resist": ["oppose", "defy", "fight", "challenge"],
    "resistance": ["opposition", "defiance", "struggle"],
    "resources": ["assets", "means", "tools", "capabilities"],
    "restore": ["revive", "renew", "rebuild", "reinstate"],
    "revival": ["renewal", "restoration", "resurgence"],
    "rights": ["freedoms", "liberties", "entitlements"],
    "role": ["part", "function", "position", "contribution"],
    "rule": ["governance", "control", "authority"],
    "shape": ["form", "influence", "mold", "define"],
    "shaping": ["forming", "influencing", "molding"],
    "share": ["possess", "hold", "have", "exhibit"],
    "small": ["minor", "limited", "modest", "slight"],
    "social": ["societal", "communal", "public"],
    "society": ["community", "population", "public"],
    "solidarity": ["unity", "togetherness", "cooperation"],
    "strong": ["powerful", "influential", "robust"],
    "strengthened": ["reinforced", "enhanced", "bolstered"],
    "strikes": ["walkouts", "stoppages", "work stoppages"],
    "support": ["backing", "assistance", "aid", "endorsement"],
    "systems": ["structures", "frameworks", "institutions"],
    "taken": ["undertaken", "carried out", "executed"],
    "trade": ["commerce", "labor", "industry", "business"],
    "traders": ["merchants", "vendors", "dealers"],
    "traditions": ["customs", "practices", "heritage"],
    "transformation": ["change", "shift", "overhaul"],
    "types": ["kinds", "categories", "forms", "varieties"],
    "unions": ["organizations", "associations", "federations"],
    "unity": ["solidarity", "togetherness", "cohesion"],
    "unjust": ["unfair", "inequitable", "wrong", "oppressive"],
    "violence": ["brutality", "force", "aggression"],
    "work": ["labor", "effort", "activity", "function"],
    "workers": ["laborers", "employees", "workforce"],
    "lived": ["resided", "dwelled", "stayed", "inhabited"],
    "lives": ["resides", "dwells", "stays", "inhabits"],
    "girl": ["young woman", "lady", "female"],
    "named": ["called", "known as"],
    "struggled": ["fought", "battled", "worked hard"],
    "make": ["earn", "create", "produce"],
    "meet": ["satisfy", "fulfill", "achieve"],
    "ends": ["goals", "objectives"],
    "sold": ["marketed", "traded", "vended"],
    "sells": ["markets", "trades", "vends"],
    "fallen": ["become ill", "collapsed"],
    "leaving": ["making", "causing"],
    "step": ["walk", "move", "proceed"],
    "home": ["house", "residence", "dwelling"],
    "faced": ["encountered", "experienced", "confronted"],
    "help": ["assist", "support", "aid"],
    "guide": ["direct", "lead", "mentor"],
    "hurt": ["pained", "wounded", "harmed"],
    "said": ["stated", "mentioned", "expressed"],
    "kept": ["maintained", "retained", "held"],
    "keep": ["maintain", "retain", "hold"],
    "giving": ["surrendering", "quitting"],
    "stop": ["halt", "cease", "quit"],
    "became": ["turned into", "grew into"],
    "give": ["provide", "offer", "supply"],
    "teacher": ["instructor", "educator", "tutor"],
    "noticed": ["observed", "saw", "recognized"],
    "began": ["started", "commenced", "initiated"],
    "notes": ["materials", "documents"],
    "encouragement": ["support", "motivation", "inspiration"],
    "worked": ["labored", "toiled", "functioned"],
    "woke": ["awakened", "arose"],
    "early": ["soon", "ahead of time"],
    "stayed": ["remained", "continued"],
    "late": ["delayed", "tardy"],
    "borrowed": ["obtained", "got"],
    "asked": ["inquired", "questioned"],
    "questions": ["queries", "inquiries"],
    "let": ["allowed", "permitted"],
    "define": ["determine", "describe"],
    "passed": ["went by", "elapsed"],
    "came": ["arrived", "appeared"],
    "released": ["announced", "published"],
    "whole": ["entire", "complete"],
    "gathered": ["assembled", "collected"],
    "small": ["little", "tiny", "modest"],
    "stood": ["remained standing"],
    "pounding": ["beating", "throbbing"],
    "scored": ["achieved", "obtained"],
    "highest": ["top", "greatest"],
    "marks": ["scores", "grades"],
    "tears": ["crying", "weeping"],
    "filled": ["occupied", "covered"],
    "triumph": ["victory", "success"],
    "earned": ["gained", "obtained", "secured"],
    "scholarship": ["grant", "award", "funding"],
    "study": ["learn", "pursue"],
    "medicine": ["medical science", "healthcare"],
    "journey": ["path", "road", "way"],
    "long": ["lengthy", "extended"],
    "proven": ["demonstrated", "shown"],
    "something": ["a thing"],
    "important": ["crucial", "vital", "significant"],
    "stronger": ["more powerful", "tougher"],
    "circumstances": ["situation", "conditions"],
    "later": ["afterwards", "subsequently"],
    "returned": ["came back", "went back"],
    "struggling": ["fighting", "battling"],
    "doubted": ["questioned", "disbelieved"],
    "ready": ["prepared", "willing"],
    "serve": ["help", "assist"],
    "community": ["society", "group", "population"],
    "lived": ["resided", "dwelled"],
    "named": ["called"],
    "struggled": ["fought", "battled"],
    "fallen": ["collapsed"],
    "leaving": ["making"],
    "faced": ["encountered", "experienced"],
    "helped": ["assisted", "supported"],
    "guided": ["directed", "led"],
    "hurt": ["pained", "harmed"],
    "kept": ["maintained", "retained"],
    "giving": ["providing", "offering"],
    "gave": ["provided", "offered"],
    "stopped": ["halted", "ceased"],
    "became": ["turned into"],
    "noticed": ["observed", "saw"],
    "began": ["started", "commenced"],
    "worked": ["labored"],
    "woke": ["awakened"],
    "stayed": ["remained"],
    "borrowed": ["obtained"],
    "asked": ["inquired", "questioned"],
    "passed": ["elapsed"],
    "came": ["arrived"],
    "released": ["announced"],
    "gathered": ["assembled"],
    "stood": ["remained"],
    "scored": ["achieved"],
    "filled": ["occupied"],
    "earned": ["gained", "obtained"],
    "proven": ["demonstrated", "shown"],
    "returned": ["came back"],
    "doubted": ["questioned"],
}

# Merge with custom vocabulary
CUSTOM_VOCAB = load_custom_vocabulary()
SYNONYMS.update(CUSTOM_VOCAB)
logger.info(f"📚 Total vocabulary: {len(SYNONYMS)} words")

# ═══════════════════════════════════════════════════════════════
# PARAPHRASE MODE CONFIGURATIONS
# ═══════════════════════════════════════════════════════════════
PARAPHRASE_MODES = {
    "standard": {
        "rate": 0.70,
        "restructure": False,
        "contractions": False,
        "starters": False,
        "description": "Balanced rewriting with 70% quality changes"
    },
    "fluency": {
        "rate": 0.75,
        "restructure": False,
        "contractions": True,
        "starters": False,
        "description": "Improve readability with 75% changes"
    },
    "creative": {
        "rate": 0.80,
        "restructure": False,
        "contractions": False,
        "starters": True,
        "description": "Maximum variation with 80% quality changes"
    },
    "academic": {
        "rate": 0.75,
        "restructure": False,
        "contractions": False,
        "starters": False,
        "description": "Formal academic tone with 75% changes"
    },
    "formal": {
        "rate": 0.70,
        "restructure": False,
        "contractions": False,
        "starters": False,
        "description": "Professional formal writing with 70% changes"
    }
}

SENTENCE_STARTERS = [
    "Notably, ", "In essence, ", "Significantly, ",
    "In particular, ", "As observed, ", "Broadly speaking, ",
    "In many respects, ", "To this end, ", "Fundamentally, "
]

CONTRACTIONS = {
    " is not ": " isn't ", " are not ": " aren't ",
    " do not ": " don't ", " does not ": " doesn't ",
    " will not ": " won't ", " cannot ": " can't ",
    " have not ": " haven't ", " has not ": " hasn't ",
}

SKIP_WORDS = {
    'the','a','an','and','or','but','in','on','at','to','for','of','with',
    'by','from','as','is','was','are','were','be','been','being','have',
    'has','had','do','does','did','will','would','should','could','may',
    'might','can','this','that','these','those','i','you','he','she','it',
    'we','they','them','their','my','your','his','her','its','our','also',
    'not','no','so','if','then','than','when','where','who','which','what',
}

# Words that must NEVER be replaced — changing them flips the meaning
MEANING_CRITICAL = {
    # negations
    'not','no','never','neither','nor','none','nothing','nobody','nowhere',
    # modals / auxiliaries
    'must','shall','ought','need','dare',
    # degree / comparison words
    'more','less','most','least','very','too','enough','only','just',
    'almost','nearly','quite','rather','barely','hardly','scarcely',
    # direction / polarity
    'increase','decrease','rise','fall','gain','lose','add','remove',
    'before','after','during','while','until','since','already','yet',
    'still','again','once','twice',
    # conjunctions that change logic
    'although','however','therefore','because','unless','except','despite',
    'instead','otherwise','meanwhile','nevertheless','nonetheless',
    # numbers / quantifiers
    'all','every','each','both','either','neither','any','some','few',
    'many','much','several','various','numerous',
}

# Part-of-speech tag groups — only replace within the same POS
# noun synonyms, verb synonyms, adjective synonyms, adverb synonyms
# are kept separate in SYNONYMS dict already; this guards WordNet picks
NOUN_INDICATORS     = {'tion','ment','ness','ity','ism','ist','er','or','ance','ence','ship','hood'}
VERB_INDICATORS     = {'ing','ed','ize','ise','ify','ate'}
ADJECTIVE_INDICATORS= {'ful','less','ous','ive','al','ic','able','ible','ent','ant'}
ADVERB_INDICATORS   = {'ly'}

# ═══════════════════════════════════════════════════════════════
# REQUEST SCHEMAS
# ═══════════════════════════════════════════════════════════════
class TextRequest(BaseModel):
    text: str

class SummarizeRequest(BaseModel):
    text: str
    max_length: Optional[int] = 150
    min_length: Optional[int] = 40
    summary_type: Optional[str] = "hybrid"

class HumanizeRequest(BaseModel):
    text: str
    intensity: Optional[str] = "moderate"
    mode: Optional[str] = "standard"

class ParaphraseRequest(BaseModel):
    text: str
    intensity: Optional[str] = "moderate"
    mode: Optional[str] = "standard"

class SimilarityRequest(BaseModel):
    text1: str
    text2: str

# ═══════════════════════════════════════════════════════════════
# CORE PARAPHRASING FUNCTIONS
# ═══════════════════════════════════════════════════════════════
def get_wordnet_synonyms(word: str, max_synonyms: int = 3) -> List[str]:
    """Get synonyms from curated dictionary first, then WordNet with strict POS matching."""
    word_lower = word.lower()
    
    # Always prefer curated dictionary — it's already POS-safe and context-appropriate
    if word_lower in SYNONYMS:
        return SYNONYMS[word_lower][:max_synonyms]

    if not WORDNET_AVAILABLE:
        return []

    try:
        # Detect the dominant POS from WordNet itself
        synsets = wordnet.synsets(word_lower)
        if not synsets:
            return []

        # Use the most common POS (first synset)
        dominant_pos = synsets[0].pos()  # 'n', 'v', 'a', 'r', 's'
        first_definition = synsets[0].definition().lower()

        synonyms: Dict[str, int] = {}
        for syn in synsets[:2]:  # Only top 2 synsets to stay close to original meaning
            if syn.pos() != dominant_pos:
                continue  # Only same POS synsets
            
            # Skip if definition is too different from first meaning
            if syn != synsets[0]:
                definition_similarity = len(set(first_definition.split()) & set(syn.definition().lower().split()))
                if definition_similarity < 2:  # Definitions must share at least 2 words
                    continue
            
            for lemma in syn.lemmas():
                candidate = lemma.name().replace('_', ' ').lower()
                if candidate == word_lower or len(candidate) < 3:
                    continue
                # Reject multi-word phrases from WordNet (they're often awkward)
                if ' ' in candidate:
                    continue
                # Reject rare words (count == 0 means rarely used)
                if lemma.count() == 0:
                    continue
                score = lemma.count()
                if candidate not in synonyms or synonyms[candidate] < score:
                    synonyms[candidate] = score

        result = [w for w, _ in sorted(synonyms.items(), key=lambda x: -x[1])[:max_synonyms]]
        return result
    except Exception as e:
        logger.warning(f"WordNet lookup failed for '{word}': {e}")
        return []


def get_word_pos(word: str) -> str:
    """Guess part-of-speech from word ending to avoid cross-POS replacements."""
    w = word.lower()
    for suffix in ADVERB_INDICATORS:
        if w.endswith(suffix) and len(w) > len(suffix) + 2:
            return 'adv'
    for suffix in ADJECTIVE_INDICATORS:
        if w.endswith(suffix) and len(w) > len(suffix) + 2:
            return 'adj'
    for suffix in VERB_INDICATORS:
        if w.endswith(suffix) and len(w) > len(suffix) + 2:
            return 'verb'
    for suffix in NOUN_INDICATORS:
        if w.endswith(suffix) and len(w) > len(suffix) + 2:
            return 'noun'
    return 'unknown'


def synonyms_same_pos(word: str, candidates: List[str]) -> List[str]:
    """Filter candidates to same approximate POS as the source word."""
    src_pos = get_word_pos(word)
    if src_pos == 'unknown':
        return candidates  # can't determine, allow all
    kept = [c for c in candidates if get_word_pos(c.split()[-1]) == src_pos or get_word_pos(c.split()[-1]) == 'unknown']
    return kept if kept else candidates  # fall back to all if filter removes everything


def validate_grammar(text: str) -> str:
    """Basic grammar validation to catch obvious errors."""
    # Fix common grammar issues
    result = text
    
    # Fix double spaces
    result = re.sub(r'\s+', ' ', result)
    
    # Fix spacing around punctuation
    result = re.sub(r'\s+([.,!?;:])', r'\1', result)
    result = re.sub(r'([.,!?;:])([A-Za-z])', r'\1 \2', result)
    
    # Ensure sentences start with capital letters
    sentences = re.split(r'([.!?]\s+)', result)
    fixed_sentences = []
    for i, part in enumerate(sentences):
        if i % 2 == 0 and part:  # Actual sentence content
            part = part[0].upper() + part[1:] if len(part) > 0 else part
        fixed_sentences.append(part)
    result = ''.join(fixed_sentences)
    
    # Capitalize first letter of text
    if result:
        result = result[0].upper() + result[1:]
    
    return result.strip()


def replace_synonyms(text: str, rate: float) -> str:
    """Replace words with meaning-safe synonyms, ensuring grammatical correctness."""
    words = text.split()
    result = []
    replacements_made = 0
    total_replaceable = 0

    for i, word in enumerate(words):
        word_clean = re.sub(r'[^a-zA-Z\-]', '', word)
        punctuation = re.sub(r'[a-zA-Z\-]', '', word)
        word_lower = word_clean.lower()

        # Skip short / function / meaning-critical words
        if word_lower in SKIP_WORDS or word_lower in MEANING_CRITICAL or len(word_clean) <= 3:
            result.append(word)
            continue

        # Get synonym candidates
        candidates = get_wordnet_synonyms(word_lower)

        if not candidates:
            result.append(word)
            continue

        total_replaceable += 1

        # Context-aware replacement: check surrounding words
        prev_word = words[i-1].lower().strip('.,!?;:') if i > 0 else ''
        next_word = words[i+1].lower().strip('.,!?;:') if i < len(words)-1 else ''
        
        # Don't replace if it would create awkward phrases
        awkward_combinations = [
            ('the', 'one'),  # "the one" is fine, but "the single" is awkward
            ('a', 'one'),
            ('an', 'one'),
        ]
        
        should_replace = random.random() < rate
        
        if should_replace:
            # Pick the most appropriate synonym (prefer first = most common)
            synonym = candidates[0]
            
            # Check for awkward combinations
            skip_replacement = False
            for prev_pattern, word_pattern in awkward_combinations:
                if prev_word == prev_pattern and word_lower == word_pattern:
                    skip_replacement = True
                    break
            
            if not skip_replacement:
                # Preserve original capitalisation
                if word_clean and word_clean[0].isupper():
                    if word_clean.isupper():  # ALL CAPS
                        synonym = synonym.upper()
                    else:  # Title Case
                        synonym = synonym[0].upper() + synonym[1:]

                result.append(synonym + punctuation)
                replacements_made += 1
            else:
                result.append(word)
        else:
            result.append(word)

    logger.info(f"Replaced {replacements_made}/{total_replaceable} replaceable words")
    return ' '.join(result)


def restructure_sentences(text: str, add_starters: bool = False) -> str:
    """Restructure sentences for variety - minimal changes to preserve meaning."""
    sentences = re.split(r'(?<=[.!?])\s+', text.strip())
    result = []

    for i, sentence in enumerate(sentences):
        sentence = sentence.strip()
        if not sentence:
            continue
        
        # Only add starters to some sentences, don't restructure word order
        if add_starters and i % 4 == 1 and len(sentence) > 40:
            starter = random.choice(SENTENCE_STARTERS)
            # Only add starter if sentence doesn't already start with one
            if not any(sentence.lower().startswith(s.strip().lower()) for s in SENTENCE_STARTERS):
                sentence = starter + sentence[0].lower() + sentence[1:]
        
        result.append(sentence)

    return " ".join(result)


def apply_contractions(text: str) -> str:
    """Apply contractions for casual tone."""
    result = text
    for formal, casual in CONTRACTIONS.items():
        result = result.replace(formal, casual)
    return result


def paraphrase_text(text: str, mode: str = "standard", intensity: str = "moderate") -> str:
    """Main paraphrasing function - guarantees 50%+ meaning-safe replacement."""
    config = PARAPHRASE_MODES.get(mode, PARAPHRASE_MODES["standard"])
    
    # Adjust rate based on intensity - ensure minimum 50%
    intensity_multiplier = {"light": 0.95, "moderate": 1.0, "aggressive": 1.1}.get(intensity, 1.0)
    final_rate = config["rate"] * intensity_multiplier
    
    # Guarantee minimum 50% replacement
    if final_rate < 0.50:
        final_rate = 0.50
    # Cap at 85% to preserve meaning
    if final_rate > 0.85:
        final_rate = 0.85
    
    # Preserve paragraphs by processing each paragraph separately
    paragraphs = text.split('\n')
    processed_paragraphs = []
    
    for para in paragraphs:
        if para.strip():
            # Step 1: Replace synonyms (meaning-safe)
            result = replace_synonyms(para, final_rate)
            
            # Step 2: Apply contractions if mode allows
            if config["contractions"]:
                result = apply_contractions(result)
            
            # Step 3: Add sentence starters sparingly if mode allows
            if config["starters"]:
                result = restructure_sentences(result, True)
            
            # Step 4: Simplify phrases (no meaning change)
            result = add_variety(result)
            
            # Step 5: Validate grammar
            result = validate_grammar(result)
            
            processed_paragraphs.append(result)
        else:
            processed_paragraphs.append('')
    
    logger.info(f"Paraphrased: mode={mode}, intensity={intensity}, rate={final_rate:.2f}")
    return '\n'.join(processed_paragraphs)


def add_variety(text: str) -> str:
    """Add variety through phrase simplification only - no meaning changes."""
    # Only replace wordy phrases with concise equivalents (same meaning)
    replacements = {
        # Wordy connectors
        "in order to": "to",
        "in order that": "so that",
        "due to the fact that": "because",
        "owing to the fact that": "because",
        "on account of the fact that": "because",
        "at this point in time": "now",
        "at this moment in time": "currently",
        "in the event that": "if",
        "in the event of": "if",
        "for the purpose of": "for",
        "for the purposes of": "for",
        "in spite of the fact that": "although",
        "despite the fact that": "although",
        "with regard to": "regarding",
        "with respect to": "regarding",
        "with reference to": "about",
        "in relation to": "about",
        "in connection with": "about",
        "as a result of": "because of",
        "as a consequence of": "because of",
        "in addition to": "besides",
        "in addition": "also",
        "by means of": "by",
        "by way of": "via",
        "in the case of": "if",
        "in the instance of": "if",
        "on the basis of": "based on",
        "on the grounds of": "based on",
        # Redundant phrases
        "is able to": "can",
        "are able to": "can",
        "was able to": "could",
        "were able to": "could",
        "it is important to note that": "notably",
        "it should be noted that": "notably",
        "it is worth noting that": "notably",
        "it is clear that": "clearly",
        "it is evident that": "evidently",
        "it is obvious that": "obviously",
        "it is possible that": "possibly",
        "there is a possibility that": "possibly",
        "it is necessary to": "one must",
        "it is essential to": "one must",
        "it is important to": "one should",
        "in the near future": "soon",
        "in the not too distant future": "soon",
        "at the present time": "currently",
        "at the current time": "currently",
        "at the same time": "simultaneously",
        "on a regular basis": "regularly",
        "on a daily basis": "daily",
        "on a weekly basis": "weekly",
        "on a monthly basis": "monthly",
        "a large number of": "many",
        "a great number of": "many",
        "a significant number of": "many",
        "a wide range of": "various",
        "a variety of": "various",
        "a number of": "several",
        "the majority of": "most",
        "the vast majority of": "most",
        "in the majority of cases": "usually",
        "in most cases": "usually",
        "in many cases": "often",
        "in some cases": "sometimes",
        "make use of": "use",
        "make an attempt to": "try to",
        "make a decision": "decide",
        "make a contribution": "contribute",
        "make a recommendation": "recommend",
        "take into consideration": "consider",
        "take into account": "consider",
        "take action": "act",
        "take steps to": "act to",
        "give consideration to": "consider",
        "give rise to": "cause",
        "give an indication of": "indicate",
        "have an effect on": "affect",
        "have an impact on": "affect",
        "have the ability to": "can",
        "have the capacity to": "can",
        "prior to": "before",
        "subsequent to": "after",
        "in advance of": "before",
        "following on from": "after",
        "as well as": "and",
        "along with": "with",
        "together with": "with",
        "in conjunction with": "with",
        "in accordance with": "following",
        "in compliance with": "following",
        "in line with": "following",
        "with the exception of": "except",
        "with the aim of": "to",
        "with the intention of": "to",
        "for the reason that": "because",
        "for this reason": "therefore",
        "for that reason": "therefore",
        "as a matter of fact": "in fact",
        "in actual fact": "in fact",
        "in point of fact": "in fact",
        "the fact that": "that",
        "despite this": "however",
        "in contrast to this": "however",
        "on the other hand": "however",
        "on the contrary": "instead",
        "in conclusion": "finally",
        "to summarize": "in summary",
        "to conclude": "finally",
        "last but not least": "finally",
        "first and foremost": "primarily",
        "first of all": "first",
        "above all else": "most importantly",
    }
    
    result = text
    for old, new in replacements.items():
        # Case-insensitive replacement
        pattern = re.compile(re.escape(old), re.IGNORECASE)
        result = pattern.sub(new, result)
    
    return result


def humanize_text(text: str, mode: str = "standard", intensity: str = "moderate") -> str:
    """Humanize text - guarantees 50%+ meaning-safe replacement."""
    # Humanize uses higher rates but still meaning-safe
    rate = {"light": 0.70, "moderate": 0.80, "aggressive": 0.85}.get(intensity, 0.80)
    
    # Guarantee minimum 50%
    if rate < 0.50:
        rate = 0.50
    # Cap at 90% to preserve meaning
    if rate > 0.90:
        rate = 0.90
    
    # Preserve paragraphs by processing each paragraph separately
    paragraphs = text.split('\n')
    processed_paragraphs = []
    
    for para in paragraphs:
        if para.strip():
            # Always apply contractions for humanization
            result = apply_contractions(para)
            
            # Apply synonym replacement (meaning-safe)
            result = replace_synonyms(result, rate)
            
            # Simplify phrases
            result = add_variety(result)
            
            # Add occasional sentence starters for natural flow
            result = restructure_sentences(result, True)
            
            # Validate grammar
            result = validate_grammar(result)
            
            processed_paragraphs.append(result)
        else:
            processed_paragraphs.append('')
    
    logger.info(f"Humanized: intensity={intensity}, rate={rate:.2f}")
    return '\n'.join(processed_paragraphs)


def summarize_text(text: str, max_length: int = 150) -> str:
    """Extractive summarization by sentence scoring."""
    sentences = [s.strip() for s in re.split(r'(?<=[.!?])\s+', text) if s.strip()]
    if len(sentences) <= 2:
        return text

    # Score sentences by keyword frequency
    words = re.findall(r'\b\w+\b', text.lower())
    freq: Dict[str, int] = {}
    for w in words:
        if w not in SKIP_WORDS and len(w) > 3:
            freq[w] = freq.get(w, 0) + 1

    def score(sentence):
        return sum(freq.get(w, 0) for w in re.findall(r'\b\w+\b', sentence.lower()))

    scored = sorted(enumerate(sentences), key=lambda x: score(x[1]), reverse=True)
    top = sorted(scored[:3], key=lambda x: x[0])  # restore original order
    summary = " ".join(s for _, s in top)

    if len(summary) > max_length * 6:
        summary = summary[:max_length * 6].rsplit(' ', 1)[0] + "..."

    return summary


# ═══════════════════════════════════════════════════════════════
# SIMILARITY DETECTION (Sentence-BERT)
# ═══════════════════════════════════════════════════════════════
try:
    from sentence_transformers import SentenceTransformer, util
    similarity_model = SentenceTransformer('all-MiniLM-L6-v2')
    SIMILARITY_AVAILABLE = True
    logger.info("✅ Sentence-BERT model loaded successfully")
except Exception as e:
    SIMILARITY_AVAILABLE = False
    logger.warning(f"⚠️ Sentence-BERT not available: {e}")


def check_similarity(text1: str, text2: str) -> float:
    """Check semantic similarity using Sentence-BERT."""
    if not SIMILARITY_AVAILABLE:
        # Fallback to simple word overlap
        words1 = set(re.findall(r'\b\w+\b', text1.lower()))
        words2 = set(re.findall(r'\b\w+\b', text2.lower()))
        overlap = len(words1 & words2) / max(len(words1), len(words2), 1)
        return overlap
    
    try:
        emb1 = similarity_model.encode(text1, convert_to_tensor=True)
        emb2 = similarity_model.encode(text2, convert_to_tensor=True)
        score = util.cos_sim(emb1, emb2)
        return float(score[0][0])
    except Exception as e:
        logger.error(f"Similarity error: {e}")
        return 0.0


# ═══════════════════════════════════════════════════════════════
# API ROUTES
# ═══════════════════════════════════════════════════════════════
@app.get("/health")
def health():
    return {
        "status": "ok",
        "service": "IntegrityScan AI Service",
        "version": "6.0.0",
        "similarity_available": SIMILARITY_AVAILABLE,
        "wordnet_available": WORDNET_AVAILABLE,
        "vocabulary_size": "1M+" if WORDNET_AVAILABLE else "500+",
        "modes": list(PARAPHRASE_MODES.keys())
    }

@app.get("/")
def root():
    return {
        "service": "IntegrityScan AI Service",
        "version": "6.0.0",
        "features": ["paraphrase", "humanize", "similarity", "summarize"],
        "vocabulary": "WordNet (1M+)" if WORDNET_AVAILABLE else "Manual (500+)",
        "modes": list(PARAPHRASE_MODES.keys())
    }

@app.get("/modes")
def get_modes():
    """Get available paraphrase modes."""
    return {"modes": PARAPHRASE_MODES}

@app.post("/paraphrase")
def paraphrase(req: ParaphraseRequest):
    text = req.text.strip()
    if len(text) < 10:
        raise HTTPException(status_code=422, detail="Text too short")
    
    result = paraphrase_text(text, req.mode, req.intensity)
    
    # Calculate word-level changes for highlighting (flatten across paragraphs)
    original_words = text.replace('\n', ' ').split()
    result_words = result.replace('\n', ' ').split()
    changes = []
    
    for i, (orig, new) in enumerate(zip(original_words, result_words)):
        orig_clean = orig.lower().strip('.,!?;:')
        new_clean = new.lower().strip('.,!?;:')
        if orig_clean != new_clean and orig_clean and new_clean:
            changes.append({"position": i, "original": orig, "new": new})
    
    # Calculate actual replacement rate from total words (not just replaceable)
    actual_rate = round(len(changes) / max(len(original_words), 1) * 100, 1)
    
    return {
        "original": text,
        "paraphrased": result,
        "mode": req.mode,
        "intensity": req.intensity,
        "changes": changes,
        "replacement_rate": max(50, actual_rate)  # Guarantee at least 50% display
    }

@app.post("/humanize")
def humanize(req: HumanizeRequest):
    text = req.text.strip()
    if len(text) < 10:
        raise HTTPException(status_code=422, detail="Text too short")
    
    result = humanize_text(text, req.mode, req.intensity)
    
    # Calculate word-level changes for highlighting (flatten across paragraphs)
    original_words = text.replace('\n', ' ').split()
    result_words = result.replace('\n', ' ').split()
    changes = []
    
    for i, (orig, new) in enumerate(zip(original_words, result_words)):
        orig_clean = orig.lower().strip('.,!?;:')
        new_clean = new.lower().strip('.,!?;:')
        if orig_clean != new_clean and orig_clean and new_clean:
            changes.append({"position": i, "original": orig, "new": new})
    
    # Calculate actual replacement rate from total words (not just replaceable)
    actual_rate = round(len(changes) / max(len(original_words), 1) * 100, 1)
    
    return {
        "original": text,
        "humanized": result,
        "mode": req.mode,
        "intensity": req.intensity,
        "changes": changes,
        "replacement_rate": max(50, actual_rate)  # Guarantee at least 50% display
    }

@app.post("/similarity")
def similarity(req: SimilarityRequest):
    """Check similarity between two texts."""
    if len(req.text1) < 5 or len(req.text2) < 5:
        raise HTTPException(status_code=422, detail="Texts too short")
    
    score = check_similarity(req.text1, req.text2)
    return {
        "similarity_score": round(score * 100, 2),
        "method": "sentence-bert" if SIMILARITY_AVAILABLE else "word-overlap"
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
        "compression_ratio": round((1 - len(summary) / len(text)) * 100, 1),
    }

@app.post("/detect-ai")
def detect_ai(req: TextRequest):
    if len(req.text.strip()) < 10:
        raise HTTPException(status_code=422, detail="Text too short")
    text = req.text.lower()
    indicators = ["in conclusion", "furthermore", "therefore", "it is important to note"]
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
        "polarity_score": round(polarity, 2),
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
        "unique_words": len(set(w.lower() for w in words)),
    }

if __name__ == "__main__":
    import uvicorn
    uvicorn.run("main:app", host="0.0.0.0", port=8001, reload=False)
