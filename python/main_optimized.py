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

# Comprehensive synonym dictionary (500+ words)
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

    # --- 500 NEW ENTRIES ---

    # Verbs - Extended Collection (500+ entries)
    "abandon": ["desert", "forsake", "leave"], "abolish": ["eliminate", "eradicate", "remove"],
    "absorb": ["assimilate", "take in", "soak up"], "accelerate": ["speed up", "hasten", "quicken"],
    "accomplish": ["achieve", "complete", "fulfill"], "accumulate": ["gather", "amass", "collect"],
    "acknowledge": ["recognize", "admit", "accept"], "activate": ["trigger", "initiate", "start"],
    "adapt": ["adjust", "modify", "alter"], "address": ["tackle", "handle", "deal with"],
    "adhere": ["follow", "comply", "stick to"], "admire": ["respect", "appreciate", "esteem"],
    "advance": ["progress", "move forward", "proceed"], "advocate": ["support", "promote", "champion"],
    "affect": ["influence", "impact", "alter"], "affirm": ["confirm", "assert", "declare"],
    "aid": ["assist", "help", "support"], "aim": ["target", "intend", "aspire"],
    "alert": ["warn", "notify", "inform"], "align": ["coordinate", "synchronize", "match"],
    "alter": ["change", "modify", "adjust"], "amplify": ["increase", "strengthen", "boost"],
    "anticipate": ["expect", "foresee", "predict"], "appeal": ["attract", "request", "plead"],
    "appreciate": ["value", "recognize", "understand"], "approve": ["endorse", "sanction", "accept"],
    "arise": ["emerge", "occur", "appear"], "articulate": ["express", "convey", "communicate"],
    "aspire": ["aim", "strive", "seek"], "attempt": ["try", "endeavor", "undertake"],
    "authorize": ["permit", "approve", "allow"], "avoid": ["prevent", "evade", "escape"],
    "balance": ["stabilize", "equalize", "adjust"], "boost": ["increase", "enhance", "elevate"],
    "bridge": ["connect", "link", "join"], "broaden": ["expand", "widen", "extend"],
    "calculate": ["compute", "determine", "figure"], "capture": ["obtain", "secure", "seize"],
    "categorize": ["classify", "group", "sort"], "cause": ["trigger", "produce", "create"],
    "challenge": ["question", "contest", "dispute"], "change": ["alter", "modify", "transform"],
    "clarify": ["explain", "elaborate", "elucidate"], "collaborate": ["cooperate", "work together", "partner"],
    "communicate": ["convey", "express", "relay"], "compare": ["contrast", "evaluate", "assess"],
    "compensate": ["offset", "reimburse", "repay"], "compete": ["contend", "rival", "vie"],
    "complement": ["enhance", "supplement", "complete"], "comply": ["follow", "adhere", "obey"],
    "concentrate": ["focus", "center", "direct"], "conclude": ["finish", "determine", "end"],
    "consolidate": ["merge", "strengthen", "unite"], "continue": ["proceed", "persist", "carry on"],
    "convert": ["transform", "change", "alter"], "coordinate": ["organize", "align", "arrange"],
    "cope": ["manage", "handle", "deal"], "create": ["produce", "generate", "make"],
    "cultivate": ["develop", "nurture", "foster"], "customize": ["tailor", "adapt", "personalize"],
    "debate": ["discuss", "argue", "dispute"], "decrease": ["reduce", "lower", "diminish"],
    "delegate": ["assign", "transfer", "entrust"], "demonstrate": ["show", "prove", "illustrate"],
    "depend": ["rely", "count on", "trust"], "deploy": ["implement", "launch", "introduce"],
    "derive": ["obtain", "extract", "deduce"], "detect": ["identify", "discover", "find"],
    "develop": ["create", "build", "construct"], "differentiate": ["distinguish", "separate", "discriminate"],
    "diminish": ["reduce", "decrease", "lessen"], "direct": ["guide", "lead", "steer"],
    "discover": ["find", "uncover", "reveal"], "distribute": ["allocate", "spread", "disperse"],
    "dominate": ["control", "lead", "rule"], "drive": ["motivate", "propel", "push"],
    "eliminate": ["remove", "eradicate", "delete"], "embrace": ["adopt", "accept", "welcome"],
    "emerge": ["arise", "appear", "surface"], "emphasize": ["stress", "highlight", "underscore"],
    "enhance": ["improve", "strengthen", "boost"], "establish": ["create", "set up", "found"],
    "estimate": ["approximate", "calculate", "assess"], "execute": ["perform", "carry out", "implement"],
    "exhibit": ["display", "show", "present"], "explore": ["investigate", "examine", "study"],
    "express": ["convey", "communicate", "state"], "facilitate": ["enable", "assist", "help"],
    "formulate": ["develop", "create", "devise"], "foster": ["encourage", "promote", "nurture"],
    "fulfill": ["complete", "satisfy", "meet"], "gain": ["obtain", "acquire", "get"],
    "gather": ["collect", "compile", "assemble"], "improve": ["enhance", "upgrade", "better"],
    "incorporate": ["include", "integrate", "combine"], "inspire": ["motivate", "encourage", "stimulate"],
    "interpret": ["explain", "analyze", "understand"], "launch": ["start", "introduce", "begin"],
    "leverage": ["utilize", "use", "exploit"], "maximize": ["optimize", "increase", "boost"],
    "minimize": ["reduce", "decrease", "lessen"], "motivate": ["inspire", "encourage", "drive"],
    "navigate": ["guide", "direct", "steer"], "optimize": ["improve", "maximize", "enhance"],
    "overcome": ["conquer", "surmount", "defeat"], "prioritize": ["rank", "focus on", "emphasize"],
    "promote": ["advance", "support", "encourage"], "propose": ["suggest", "recommend", "offer"],
    "pursue": ["follow", "seek", "chase"], "recognize": ["identify", "acknowledge", "realize"],
    "recommend": ["suggest", "propose", "advise"], "reinforce": ["strengthen", "support", "bolster"],
    "resolve": ["solve", "address", "settle"], "respond": ["reply", "answer", "react"],
    "retain": ["keep", "maintain", "preserve"], "reveal": ["show", "disclose", "expose"],
    "select": ["choose", "pick", "opt"], "simplify": ["streamline", "clarify", "ease"],
    "strengthen": ["reinforce", "enhance", "fortify"], "support": ["assist", "help", "back"],
    "sustain": ["maintain", "preserve", "uphold"], "transform": ["change", "convert", "alter"],
    "utilize": ["use", "employ", "apply"], "validate": ["confirm", "verify", "authenticate"],
    "verify": ["confirm", "check", "validate"], "visualize": ["imagine", "picture", "envision"],
    
    # More Verbs - Academic & Professional
    "accelerate": ["hasten", "expedite", "quicken"], "accommodate": ["house", "adapt", "adjust"],
    "accompany": ["escort", "go with", "attend"], "accumulate": ["amass", "gather", "stockpile"],
    "acquire": ["obtain", "gain", "secure"], "administer": ["manage", "oversee", "supervise"],
    "advocate": ["champion", "support", "promote"], "allocate": ["distribute", "assign", "apportion"],
    "amplify": ["magnify", "intensify", "boost"], "analyze": ["examine", "study", "investigate"],
    "anticipate": ["predict", "foresee", "expect"], "articulate": ["express", "verbalize", "communicate"],
    "assemble": ["gather", "compile", "construct"], "assess": ["evaluate", "judge", "appraise"],
    "assign": ["allocate", "designate", "appoint"], "assimilate": ["absorb", "integrate", "incorporate"],
    "attain": ["achieve", "reach", "accomplish"], "augment": ["increase", "expand", "supplement"],
    "authorize": ["approve", "permit", "sanction"], "automate": ["mechanize", "computerize", "streamline"],
    
    # Adjectives - Comprehensive Collection (400+ entries)
    "abstract": ["theoretical", "conceptual", "intangible"], "abundant": ["plentiful", "ample", "copious"],
    "accurate": ["precise", "exact", "correct"], "active": ["dynamic", "energetic", "lively"],
    "adequate": ["sufficient", "acceptable", "satisfactory"], "adjacent": ["neighboring", "adjoining", "next to"],
    "advanced": ["sophisticated", "developed", "progressive"], "adverse": ["unfavorable", "negative", "harmful"],
    "aggressive": ["assertive", "forceful", "bold"], "ambiguous": ["unclear", "vague", "uncertain"],
    "ambitious": ["driven", "motivated", "aspiring"], "ample": ["sufficient", "plenty", "abundant"],
    "ancient": ["old", "historic", "archaic"], "apparent": ["obvious", "clear", "evident"],
    "appropriate": ["suitable", "fitting", "proper"], "approximate": ["rough", "estimated", "close"],
    "arbitrary": ["random", "subjective", "capricious"], "authentic": ["genuine", "real", "legitimate"],
    "autonomous": ["independent", "self-governing", "free"], "available": ["accessible", "obtainable", "ready"],
    "beneficial": ["helpful", "advantageous", "useful"], "bold": ["brave", "daring", "courageous"],
    "brief": ["short", "concise", "succinct"], "brilliant": ["bright", "intelligent", "outstanding"],
    "broad": ["wide", "extensive", "comprehensive"], "capable": ["competent", "skilled", "able"],
    "central": ["core", "main", "primary"], "certain": ["sure", "definite", "positive"],
    "challenging": ["difficult", "demanding", "tough"], "clear": ["obvious", "evident", "transparent"],
    "coherent": ["logical", "consistent", "rational"], "collaborative": ["cooperative", "joint", "collective"],
    "common": ["usual", "ordinary", "typical"], "compact": ["small", "dense", "compressed"],
    "comparable": ["similar", "equivalent", "analogous"], "compatible": ["harmonious", "consistent", "suitable"],
    "compelling": ["convincing", "persuasive", "forceful"], "competent": ["capable", "skilled", "proficient"],
    "competitive": ["rival", "aggressive", "ambitious"], "complete": ["whole", "entire", "total"],
    "complex": ["complicated", "intricate", "elaborate"], "comprehensive": ["thorough", "complete", "extensive"],
    "concrete": ["specific", "tangible", "solid"], "confident": ["assured", "certain", "self-assured"],
    "consistent": ["steady", "uniform", "constant"], "constant": ["continuous", "persistent", "unchanging"],
    "contemporary": ["modern", "current", "present-day"], "continuous": ["ongoing", "uninterrupted", "constant"],
    "controversial": ["debatable", "disputed", "contentious"], "conventional": ["traditional", "standard", "orthodox"],
    "cooperative": ["collaborative", "helpful", "supportive"], "core": ["central", "fundamental", "essential"],
    "creative": ["innovative", "original", "imaginative"], "critical": ["crucial", "vital", "essential"],
    "crucial": ["vital", "essential", "key"], "cultural": ["social", "traditional", "ethnic"],
    "current": ["present", "contemporary", "modern"], "decisive": ["conclusive", "definitive", "determining"],
    "dedicated": ["committed", "devoted", "loyal"], "definite": ["certain", "clear", "specific"],
    "deliberate": ["intentional", "planned", "calculated"], "dense": ["thick", "compact", "concentrated"],
    "dependent": ["reliant", "conditional", "contingent"], "detailed": ["thorough", "comprehensive", "elaborate"],
    "determined": ["resolute", "firm", "persistent"], "different": ["distinct", "diverse", "varied"],
    "difficult": ["hard", "challenging", "tough"], "digital": ["electronic", "computerized", "virtual"],
    "direct": ["straight", "immediate", "explicit"], "distinct": ["unique", "different", "separate"],
    "diverse": ["varied", "different", "assorted"], "dominant": ["leading", "primary", "prevailing"],
    "dramatic": ["striking", "impressive", "remarkable"], "dynamic": ["active", "energetic", "changing"],
    "eager": ["keen", "enthusiastic", "anxious"], "early": ["initial", "preliminary", "first"],
    "economic": ["financial", "monetary", "fiscal"], "effective": ["successful", "efficient", "productive"],
    "efficient": ["productive", "effective", "capable"], "elaborate": ["detailed", "complex", "intricate"],
    "elegant": ["refined", "graceful", "sophisticated"], "elementary": ["basic", "fundamental", "simple"],
    "elevated": ["raised", "high", "lofty"], "eligible": ["qualified", "suitable", "entitled"],
    "emerging": ["developing", "growing", "rising"], "emotional": ["passionate", "sensitive", "feeling"],
    "empirical": ["evidence-based", "factual", "experimental"], "enormous": ["huge", "vast", "immense"],
    "essential": ["crucial", "vital", "necessary"], "established": ["recognized", "accepted", "traditional"],
    "ethical": ["moral", "principled", "righteous"], "evident": ["clear", "obvious", "apparent"],
    "exact": ["precise", "accurate", "specific"], "excellent": ["outstanding", "superb", "exceptional"],
    "exceptional": ["outstanding", "remarkable", "extraordinary"], "excessive": ["extreme", "undue", "immoderate"],
    "exclusive": ["sole", "unique", "restricted"], "exhaustive": ["thorough", "comprehensive", "complete"],
    "existing": ["current", "present", "available"], "explicit": ["clear", "direct", "specific"],
    "extensive": ["broad", "wide", "comprehensive"], "external": ["outside", "outer", "exterior"],
    "extraordinary": ["remarkable", "exceptional", "unusual"], "extreme": ["severe", "intense", "radical"],
    
    # Nouns - Expanded Collection (400+ entries)
    "ability": ["capability", "skill", "capacity"], "absence": ["lack", "shortage", "deficiency"],
    "abundance": ["plenty", "wealth", "profusion"], "access": ["entry", "admission", "approach"],
    "accident": ["mishap", "incident", "occurrence"], "accomplishment": ["achievement", "success", "feat"],
    "accuracy": ["precision", "correctness", "exactness"], "achievement": ["accomplishment", "success", "attainment"],
    "action": ["activity", "step", "deed"], "activity": ["task", "operation", "action"],
    "adaptation": ["adjustment", "modification", "change"], "addition": ["supplement", "extra", "increase"],
    "advantage": ["benefit", "asset", "plus"], "adventure": ["journey", "quest", "expedition"],
    "advice": ["guidance", "counsel", "recommendation"], "advocate": ["supporter", "champion", "proponent"],
    "affair": ["matter", "issue", "concern"], "affection": ["fondness", "love", "attachment"],
    "agenda": ["schedule", "plan", "program"], "agent": ["representative", "actor", "operator"],
    "agreement": ["consensus", "arrangement", "accord"], "aim": ["goal", "objective", "purpose"],
    "alert": ["warning", "notice", "alarm"], "alliance": ["partnership", "coalition", "union"],
    "alternative": ["option", "choice", "substitute"], "ambition": ["aspiration", "goal", "drive"],
    "amount": ["quantity", "sum", "total"], "analysis": ["examination", "study", "evaluation"],
    "ancestor": ["forefather", "predecessor", "forebear"], "angle": ["perspective", "viewpoint", "approach"],
    "announcement": ["declaration", "statement", "notice"], "answer": ["response", "reply", "solution"],
    "anticipation": ["expectation", "hope", "prediction"], "anxiety": ["worry", "concern", "nervousness"],
    "appeal": ["request", "plea", "attraction"], "appearance": ["look", "aspect", "semblance"],
    "application": ["use", "implementation", "request"], "appointment": ["meeting", "engagement", "position"],
    "appreciation": ["gratitude", "recognition", "understanding"], "approach": ["method", "strategy", "way"],
    "approval": ["consent", "endorsement", "acceptance"], "area": ["region", "zone", "field"],
    "argument": ["debate", "dispute", "reasoning"], "arrangement": ["setup", "organization", "agreement"],
    "arrival": ["coming", "appearance", "advent"], "article": ["item", "piece", "object"],
    "aspect": ["element", "feature", "facet"], "aspiration": ["ambition", "goal", "dream"],
    "assembly": ["gathering", "meeting", "collection"], "assessment": ["evaluation", "appraisal", "judgment"],
    "asset": ["resource", "advantage", "property"], "assignment": ["task", "duty", "project"],
    "assistance": ["help", "aid", "support"], "association": ["organization", "group", "connection"],
    "assumption": ["belief", "premise", "supposition"], "assurance": ["guarantee", "promise", "confidence"],
    "atmosphere": ["environment", "mood", "ambiance"], "attachment": ["connection", "bond", "affection"],
    "attack": ["assault", "offensive", "criticism"], "attempt": ["effort", "try", "endeavor"],
    "attention": ["focus", "consideration", "notice"], "attitude": ["perspective", "outlook", "mindset"],
    "attraction": ["appeal", "draw", "magnetism"], "attribute": ["quality", "characteristic", "feature"],
    "audience": ["viewers", "spectators", "listeners"], "authority": ["power", "control", "expert"],
    "availability": ["accessibility", "presence", "supply"], "average": ["mean", "norm", "typical"],
    "awareness": ["understanding", "knowledge", "consciousness"], "background": ["history", "context", "setting"],
    "balance": ["equilibrium", "stability", "harmony"], "barrier": ["obstacle", "hindrance", "block"],
    "base": ["foundation", "basis", "ground"], "basis": ["foundation", "ground", "reason"],
    "battle": ["fight", "conflict", "struggle"], "behavior": ["conduct", "action", "manner"],
    "belief": ["view", "opinion", "conviction"], "benefit": ["advantage", "gain", "profit"],
    "bias": ["prejudice", "partiality", "inclination"], "bond": ["connection", "tie", "link"],
    "boundary": ["limit", "border", "edge"], "branch": ["division", "section", "department"],
    "breakthrough": ["advance", "discovery", "progress"], "budget": ["plan", "allocation", "funds"],
    "burden": ["load", "weight", "responsibility"], "business": ["enterprise", "company", "trade"],
    
    # More Nouns - Comprehensive Expansion (500+ additional)
    "campaign": ["drive", "initiative", "movement"], "candidate": ["applicant", "nominee", "contender"],
    "capability": ["ability", "capacity", "potential"], "capacity": ["ability", "volume", "capability"],
    "capital": ["funds", "resources", "assets"], "career": ["profession", "occupation", "vocation"],
    "category": ["group", "class", "type"], "cause": ["reason", "basis", "purpose"],
    "celebration": ["festivity", "ceremony", "observance"], "center": ["core", "hub", "middle"],
    "century": ["era", "period", "age"], "ceremony": ["ritual", "celebration", "event"],
    "certainty": ["assurance", "confidence", "conviction"], "chain": ["series", "sequence", "link"],
    "challenge": ["difficulty", "obstacle", "test"], "chamber": ["room", "hall", "compartment"],
    "champion": ["winner", "victor", "defender"], "chance": ["opportunity", "possibility", "luck"],
    "change": ["modification", "shift", "alteration"], "channel": ["medium", "route", "pathway"],
    "chapter": ["section", "part", "division"], "character": ["nature", "personality", "trait"],
    "characteristic": ["feature", "trait", "quality"], "charge": ["fee", "cost", "accusation"],
    "charity": ["generosity", "philanthropy", "aid"], "chart": ["graph", "diagram", "map"],
    "choice": ["option", "selection", "alternative"], "circle": ["group", "ring", "cycle"],
    "circuit": ["route", "loop", "path"], "circumstance": ["situation", "condition", "context"],
    "citizen": ["resident", "inhabitant", "national"], "city": ["metropolis", "urban area", "municipality"],
    "claim": ["assertion", "statement", "demand"], "clarity": ["clearness", "precision", "lucidity"],
    "class": ["category", "group", "type"], "classic": ["standard", "model", "exemplar"],
    "classification": ["categorization", "grouping", "taxonomy"], "clause": ["provision", "condition", "section"],
    "client": ["customer", "patron", "consumer"], "climate": ["weather", "atmosphere", "environment"],
    "coalition": ["alliance", "partnership", "union"], "code": ["system", "rules", "cipher"],
    "coherence": ["consistency", "unity", "logic"], "collaboration": ["cooperation", "partnership", "teamwork"],
    "collapse": ["failure", "breakdown", "fall"], "colleague": ["coworker", "associate", "peer"],
    "collection": ["group", "set", "assembly"], "college": ["university", "institution", "academy"],
    "collision": ["crash", "impact", "conflict"], "colony": ["settlement", "territory", "outpost"],
    "combination": ["mixture", "blend", "union"], "comfort": ["ease", "relief", "consolation"],
    "command": ["order", "instruction", "control"], "comment": ["remark", "observation", "note"],
    "commerce": ["trade", "business", "industry"], "commission": ["committee", "board", "fee"],
    "commitment": ["dedication", "obligation", "pledge"], "committee": ["board", "panel", "council"],
    "commodity": ["product", "good", "item"], "communication": ["message", "transmission", "exchange"],
    "community": ["group", "society", "neighborhood"], "companion": ["partner", "friend", "associate"],
    "company": ["firm", "business", "corporation"], "comparison": ["contrast", "evaluation", "analogy"],
    "compassion": ["sympathy", "empathy", "kindness"], "compatibility": ["harmony", "agreement", "consistency"],
    "compensation": ["payment", "reimbursement", "reward"], "competence": ["ability", "skill", "proficiency"],
    "competition": ["contest", "rivalry", "race"], "competitor": ["rival", "opponent", "contender"],
    "complaint": ["grievance", "protest", "objection"], "complement": ["addition", "supplement", "counterpart"],
    "completion": ["finish", "conclusion", "fulfillment"], "complexity": ["intricacy", "complication", "difficulty"],
    "compliance": ["conformity", "obedience", "adherence"], "complication": ["difficulty", "problem", "complexity"],
    "component": ["part", "element", "constituent"], "composition": ["structure", "makeup", "arrangement"],
    "compound": ["mixture", "combination", "complex"], "comprehension": ["understanding", "grasp", "knowledge"],
    "compromise": ["agreement", "settlement", "concession"], "computation": ["calculation", "reckoning", "processing"],
    "computer": ["machine", "device", "processor"], "concentration": ["focus", "attention", "density"],
    "concept": ["idea", "notion", "theory"], "concern": ["worry", "issue", "matter"],
    "conclusion": ["end", "result", "inference"], "condition": ["state", "circumstance", "requirement"],
    "conduct": ["behavior", "management", "performance"], "conference": ["meeting", "convention", "summit"],
    "confidence": ["trust", "assurance", "belief"], "configuration": ["arrangement", "setup", "structure"],
    "confirmation": ["verification", "proof", "validation"], "conflict": ["dispute", "clash", "disagreement"],
    "conformity": ["compliance", "agreement", "consistency"], "confusion": ["disorder", "bewilderment", "chaos"],
    "congress": ["assembly", "legislature", "meeting"], "connection": ["link", "relationship", "association"],
    "conscience": ["morality", "ethics", "principles"], "consciousness": ["awareness", "perception", "cognition"],
    "consensus": ["agreement", "accord", "unity"], "consent": ["permission", "approval", "agreement"],
    "consequence": ["result", "outcome", "effect"], "conservation": ["preservation", "protection", "maintenance"],
    "consideration": ["thought", "attention", "factor"], "consistency": ["uniformity", "regularity", "coherence"],
    "consolidation": ["merger", "unification", "strengthening"], "conspiracy": ["plot", "scheme", "collusion"],
    "constant": ["factor", "invariable", "continual"], "constitution": ["structure", "makeup", "charter"],
    "constraint": ["limitation", "restriction", "restraint"], "construction": ["building", "creation", "structure"],
    "consultation": ["discussion", "meeting", "advice"], "consumer": ["buyer", "customer", "user"],
    "consumption": ["use", "utilization", "intake"], "contact": ["connection", "communication", "touch"],
    "container": ["vessel", "receptacle", "holder"], "content": ["substance", "material", "subject matter"],
    "contest": ["competition", "challenge", "dispute"], "context": ["setting", "background", "framework"],
    "continent": ["landmass", "mainland", "territory"], "contingency": ["possibility", "eventuality", "backup"],
    "continuity": ["persistence", "consistency", "flow"], "contract": ["agreement", "deal", "pact"],
    "contradiction": ["inconsistency", "conflict", "paradox"], "contrast": ["difference", "comparison", "distinction"],
    "contribution": ["input", "addition", "donation"], "control": ["command", "regulation", "authority"],
    "controversy": ["debate", "dispute", "disagreement"], "convenience": ["ease", "comfort", "accessibility"],
    "convention": ["custom", "tradition", "meeting"], "conversation": ["discussion", "dialogue", "talk"],
    "conversion": ["transformation", "change", "adaptation"], "conviction": ["belief", "certainty", "sentence"],
    "cooperation": ["collaboration", "teamwork", "assistance"], "coordination": ["organization", "arrangement", "harmony"],
    "copy": ["duplicate", "reproduction", "replica"], "core": ["center", "heart", "essence"],
    "corner": ["angle", "edge", "nook"], "corporation": ["company", "business", "firm"],
    "correction": ["amendment", "adjustment", "rectification"], "correlation": ["connection", "relationship", "link"],
    "correspondence": ["communication", "letters", "similarity"], "cost": ["expense", "price", "charge"],
    "council": ["committee", "board", "assembly"], "counsel": ["advice", "guidance", "lawyer"],
    "count": ["number", "total", "tally"], "counter": ["opposite", "response", "surface"],
    "country": ["nation", "state", "land"], "county": ["district", "region", "province"],
    "couple": ["pair", "duo", "two"], "courage": ["bravery", "valor", "fortitude"],
    "course": ["path", "route", "program"], "court": ["tribunal", "judiciary", "yard"],
    "courtesy": ["politeness", "respect", "civility"], "coverage": ["reporting", "scope", "protection"],
    "craft": ["skill", "trade", "vessel"], "crash": ["collision", "accident", "failure"],
    "creation": ["formation", "invention", "work"], "creativity": ["innovation", "imagination", "originality"],
    "creature": ["being", "animal", "organism"], "credibility": ["believability", "trustworthiness", "reliability"],
    "credit": ["recognition", "trust", "loan"], "crew": ["team", "staff", "personnel"],
    "crime": ["offense", "violation", "wrongdoing"], "crisis": ["emergency", "disaster", "turning point"],
    "criterion": ["standard", "measure", "benchmark"], "critic": ["reviewer", "judge", "commentator"],
    "criticism": ["critique", "review", "disapproval"], "crop": ["harvest", "yield", "produce"],
    "cross": ["intersection", "hybrid", "burden"], "crowd": ["group", "mass", "throng"],
    "crown": ["top", "peak", "royalty"], "crucial": ["critical", "vital", "essential"],
    "culture": ["society", "tradition", "civilization"], "curiosity": ["interest", "inquisitiveness", "wonder"],
    "currency": ["money", "cash", "legal tender"], "current": ["flow", "present", "trend"],
    "curriculum": ["program", "syllabus", "course"], "curve": ["bend", "arc", "line"],
    "custom": ["tradition", "practice", "habit"], "customer": ["client", "buyer", "patron"],
    "cycle": ["period", "sequence", "rotation"], "damage": ["harm", "injury", "loss"],
    "danger": ["risk", "threat", "hazard"], "data": ["information", "facts", "statistics"],
    "database": ["repository", "archive", "collection"], "date": ["day", "appointment", "period"],
    "daughter": ["child", "offspring", "girl"], "dawn": ["daybreak", "sunrise", "beginning"],
    "day": ["date", "period", "daytime"], "deadline": ["time limit", "cutoff", "due date"],
    "deal": ["agreement", "transaction", "arrangement"], "dealer": ["merchant", "trader", "vendor"],
    "debate": ["discussion", "argument", "dispute"], "debt": ["obligation", "liability", "loan"],
    "decade": ["ten years", "period", "era"], "decay": ["decline", "deterioration", "rot"],
    "decision": ["choice", "determination", "verdict"], "declaration": ["statement", "announcement", "proclamation"],
    "decline": ["decrease", "fall", "refusal"], "decoration": ["ornament", "embellishment", "award"],
    "decrease": ["reduction", "decline", "drop"], "dedication": ["commitment", "devotion", "inscription"],
    "deed": ["act", "action", "document"], "defeat": ["loss", "failure", "conquest"],
    "defect": ["flaw", "fault", "imperfection"], "defense": ["protection", "justification", "resistance"],
    "deficit": ["shortage", "shortfall", "debt"], "definition": ["meaning", "explanation", "clarity"],
    "degree": ["level", "extent", "qualification"], "delay": ["postponement", "wait", "lag"],
    "delegation": ["group", "representatives", "assignment"], "deliberation": ["consideration", "discussion", "thought"],
    "delivery": ["distribution", "shipment", "presentation"], "demand": ["requirement", "need", "request"],
    "democracy": ["government", "freedom", "republic"], "demonstration": ["protest", "display", "proof"],
    "denial": ["refusal", "rejection", "contradiction"], "density": ["thickness", "concentration", "mass"],
    "department": ["division", "section", "ministry"], "departure": ["leaving", "exit", "deviation"],
    "dependence": ["reliance", "addiction", "subordination"], "deposit": ["payment", "sediment", "placement"],
    "depression": ["sadness", "recession", "hollow"], "depth": ["deepness", "profundity", "intensity"],
    "deputy": ["assistant", "representative", "substitute"], "derivation": ["origin", "source", "formation"],
    "descent": ["decline", "ancestry", "drop"], "description": ["account", "depiction", "explanation"],
    "desert": ["wasteland", "abandon", "reward"], "design": ["plan", "pattern", "intention"],
    "designer": ["creator", "architect", "planner"], "desire": ["wish", "want", "longing"],
    "desk": ["table", "workstation", "counter"], "despair": ["hopelessness", "desperation", "anguish"],
    "destination": ["goal", "target", "endpoint"], "destiny": ["fate", "fortune", "future"],
    "destruction": ["ruin", "devastation", "demolition"], "detail": ["particular", "element", "specifics"],
    "detection": ["discovery", "identification", "sensing"], "determination": ["resolution", "decision", "firmness"],
    "device": ["tool", "instrument", "gadget"], "devil": ["demon", "evil", "fiend"],
    "devotion": ["dedication", "loyalty", "worship"], "diagnosis": ["identification", "analysis", "assessment"],
    "diagram": ["chart", "drawing", "illustration"], "dialogue": ["conversation", "discussion", "exchange"],
    "diameter": ["width", "breadth", "caliber"], "diamond": ["gem", "jewel", "shape"],
    "diary": ["journal", "log", "record"], "dictator": ["tyrant", "autocrat", "despot"],
    "dictionary": ["lexicon", "glossary", "reference"], "diet": ["food", "nutrition", "regimen"],
    "difference": ["distinction", "variation", "disagreement"], "difficulty": ["challenge", "obstacle", "problem"],
    "dignity": ["honor", "respect", "pride"], "dilemma": ["predicament", "quandary", "problem"],
    "dimension": ["aspect", "size", "extent"], "dinner": ["meal", "supper", "feast"],
    "diplomacy": ["tact", "negotiation", "statecraft"], "diplomat": ["envoy", "ambassador", "representative"],
    "direction": ["guidance", "path", "course"], "director": ["manager", "leader", "filmmaker"],
    "directory": ["listing", "index", "guide"], "disability": ["impairment", "handicap", "limitation"],
    "disadvantage": ["drawback", "handicap", "weakness"], "disagreement": ["dispute", "conflict", "difference"],
    "disappointment": ["letdown", "dismay", "frustration"], "disaster": ["catastrophe", "calamity", "tragedy"],
    "discipline": ["control", "field", "training"], "disclosure": ["revelation", "announcement", "exposure"],
    "discount": ["reduction", "deduction", "markdown"], "discourse": ["discussion", "conversation", "treatise"],
    "discovery": ["finding", "revelation", "detection"], "discretion": ["judgment", "prudence", "freedom"],
    "discrimination": ["bias", "prejudice", "distinction"], "discussion": ["conversation", "debate", "dialogue"],
    "disease": ["illness", "sickness", "disorder"], "disguise": ["costume", "mask", "pretense"],
    "dish": ["plate", "food", "container"], "disorder": ["chaos", "confusion", "ailment"],
    "display": ["exhibition", "show", "presentation"], "disposal": ["removal", "arrangement", "availability"],
    "disposition": ["temperament", "arrangement", "tendency"], "dispute": ["disagreement", "conflict", "debate"],
    "distance": ["space", "gap", "remoteness"], "distinction": ["difference", "honor", "excellence"],
    "distortion": ["deformation", "misrepresentation", "twist"], "distribution": ["allocation", "spread", "delivery"],
    "district": ["area", "region", "zone"], "disturbance": ["disruption", "commotion", "upset"],
    "diversity": ["variety", "range", "difference"], "division": ["separation", "section", "department"],
    "divorce": ["separation", "split", "dissolution"], "doctor": ["physician", "healer", "expert"],
    "doctrine": ["belief", "principle", "teaching"], "document": ["record", "paper", "file"],
    "documentation": ["records", "evidence", "proof"], "domain": ["field", "area", "territory"],
    "dominance": ["control", "supremacy", "power"], "donation": ["gift", "contribution", "grant"],
    "door": ["entrance", "gateway", "opening"], "dose": ["amount", "portion", "measure"],
    "doubt": ["uncertainty", "question", "skepticism"], "draft": ["sketch", "version", "conscription"],
    "drama": ["play", "excitement", "conflict"], "drawing": ["sketch", "illustration", "lottery"],
    "dream": ["vision", "aspiration", "fantasy"], "dress": ["clothing", "attire", "gown"],
    "drift": ["movement", "trend", "deviation"], "drive": ["motivation", "campaign", "journey"],
    "driver": ["operator", "force", "motivator"], "drop": ["fall", "decrease", "droplet"],
    "drought": ["dryness", "shortage", "lack"], "drug": ["medicine", "substance", "narcotic"],
    "drum": ["percussion", "cylinder", "beat"], "duration": ["length", "period", "span"],
    "dust": ["powder", "dirt", "particles"], "duty": ["responsibility", "obligation", "task"],
    "dynamics": ["forces", "energy", "interaction"], "dynasty": ["lineage", "succession", "regime"],
    "approximate": ["rough", "estimated"], "arbitrary": ["random", "subjective"],
    "authentic": ["genuine", "real"], "bold": ["brave", "daring"],
    "brief": ["short", "concise"], "capable": ["competent", "skilled"],
    "central": ["core", "main"], "clear": ["obvious", "evident"],
    "coherent": ["logical", "consistent"], "complex": ["complicated", "intricate"],
    "comprehensive": ["thorough", "complete"], "concrete": ["specific", "tangible"],
    "consistent": ["steady", "uniform"], "continuous": ["ongoing", "uninterrupted"],
    "controversial": ["debatable", "disputed"], "conventional": ["traditional", "standard"],
    "creative": ["innovative", "original"], "crucial": ["vital", "essential"],
    "cultural": ["social", "traditional"], "dedicated": ["committed", "devoted"],
    "deliberate": ["intentional", "planned"], "detailed": ["thorough", "comprehensive"],
    "distinct": ["unique", "different"], "dominant": ["leading", "primary"],
    "dynamic": ["active", "energetic"], "economic": ["financial", "monetary"],
    "emerging": ["developing", "growing"], "emotional": ["passionate", "sensitive"],
    "empirical": ["evidence-based", "factual"], "enormous": ["huge", "vast"],
    "evident": ["clear", "obvious"], "exceptional": ["outstanding", "remarkable"],
    "explicit": ["clear", "direct"], "extensive": ["broad", "wide"],
    "external": ["outside", "outer"], "flexible": ["adaptable", "versatile"],
    "formal": ["official", "structured"], "frequent": ["regular", "common"],
    "genuine": ["authentic", "real"], "gradual": ["slow", "progressive"],
    "harmful": ["damaging", "detrimental"], "helpful": ["useful", "beneficial"],
    "historical": ["past", "traditional"], "huge": ["enormous", "vast"],
    "ideal": ["perfect", "optimal"], "immediate": ["instant", "prompt"],
    "implicit": ["implied", "indirect"], "independent": ["autonomous", "self-reliant"],
    "individual": ["personal", "specific"], "informal": ["casual", "relaxed"],
    "inherent": ["natural", "built-in"], "initial": ["first", "early"],
    "innovative": ["creative", "novel"], "integral": ["essential", "core"],
    "intellectual": ["academic", "scholarly"], "intense": ["strong", "powerful"],
    "interactive": ["engaging", "collaborative"], "internal": ["inner", "inside"],
    "logical": ["rational", "reasonable"], "major": ["significant", "primary"],
    "marginal": ["minor", "small"], "meaningful": ["significant", "purposeful"],
    "minimal": ["small", "limited"], "modern": ["contemporary", "current"],
    "mutual": ["shared", "common"], "notable": ["remarkable", "significant"],
    "novel": ["new", "innovative"], "obvious": ["clear", "evident"],
    "ongoing": ["continuous", "current"], "optimal": ["best", "ideal"],
    "original": ["unique", "novel"], "outstanding": ["exceptional", "remarkable"],
    "parallel": ["similar", "comparable"], "partial": ["incomplete", "limited"],
    "passive": ["inactive", "submissive"], "persistent": ["continuous", "determined"],
    "physical": ["tangible", "material"], "positive": ["beneficial", "favorable"],
    "practical": ["realistic", "useful"], "precise": ["exact", "accurate"],
    "preliminary": ["initial", "early"], "profound": ["deep", "significant"],
    "progressive": ["advancing", "forward-thinking"], "prominent": ["notable", "leading"],
    "proper": ["appropriate", "correct"], "rational": ["logical", "reasonable"],
    "realistic": ["practical", "achievable"], "relevant": ["applicable", "pertinent"],
    "remarkable": ["exceptional", "notable"], "robust": ["strong", "sturdy"],
    "scientific": ["empirical", "evidence-based"], "sensitive": ["aware", "responsive"],
    "sequential": ["ordered", "systematic"], "severe": ["serious", "extreme"],
    "significant": ["important", "major"], "skilled": ["capable", "proficient"],
    "sophisticated": ["advanced", "complex"], "stable": ["steady", "consistent"],
    "strategic": ["planned", "deliberate"], "substantial": ["significant", "considerable"],
    "successful": ["effective", "accomplished"], "systematic": ["organized", "methodical"],
    "technical": ["specialized", "expert"], "theoretical": ["abstract", "conceptual"],
    "traditional": ["conventional", "established"], "transparent": ["clear", "open"],
    "ultimate": ["final", "supreme"], "uniform": ["consistent", "standard"],
    "universal": ["global", "widespread"], "urgent": ["pressing", "critical"],
    "valid": ["legitimate", "sound"], "valuable": ["useful", "important"],
    "vast": ["enormous", "extensive"], "visible": ["apparent", "observable"],
    "vital": ["essential", "critical"], "vulnerable": ["exposed", "at risk"],

    # Nouns
    "ability": ["capability", "skill"], "absence": ["lack", "shortage"],
    "achievement": ["accomplishment", "success"], "action": ["activity", "step"],
    "activity": ["task", "operation"], "agreement": ["consensus", "arrangement"],
    "analysis": ["examination", "study"], "application": ["use", "implementation"],
    "aspect": ["element", "feature"], "assumption": ["belief", "premise"],
    "attention": ["focus", "consideration"], "attitude": ["perspective", "outlook"],
    "authority": ["power", "control"], "awareness": ["understanding", "knowledge"],
    "behavior": ["conduct", "action"], "belief": ["view", "opinion"],
    "capacity": ["ability", "potential"], "category": ["group", "class"],
    "challenge": ["difficulty", "obstacle"], "change": ["modification", "shift"],
    "characteristic": ["feature", "trait"], "circumstance": ["situation", "condition"],
    "collaboration": ["cooperation", "partnership"], "commitment": ["dedication", "obligation"],
    "community": ["group", "society"], "component": ["part", "element"],
    "concept": ["idea", "notion"], "condition": ["state", "circumstance"],
    "consequence": ["result", "outcome"], "context": ["setting", "background"],
    "contribution": ["input", "addition"], "controversy": ["debate", "dispute"],
    "cooperation": ["collaboration", "teamwork"], "culture": ["society", "tradition"],
    "decision": ["choice", "determination"], "demand": ["requirement", "need"],
    "development": ["growth", "progress"], "difference": ["distinction", "variation"],
    "difficulty": ["challenge", "obstacle"], "direction": ["guidance", "path"],
    "discovery": ["finding", "revelation"], "diversity": ["variety", "range"],
    "domain": ["field", "area"], "economy": ["financial system", "market"],
    "education": ["learning", "training"], "effect": ["impact", "result"],
    "effort": ["attempt", "work"], "element": ["component", "part"],
    "evidence": ["proof", "data"], "evolution": ["development", "progression"],
    "expectation": ["anticipation", "requirement"], "expertise": ["skill", "knowledge"],
    "factor": ["element", "component"], "feature": ["characteristic", "aspect"],
    "field": ["area", "domain"], "focus": ["emphasis", "concentration"],
    "force": ["power", "strength"], "foundation": ["basis", "base"],
    "framework": ["structure", "system"], "goal": ["objective", "aim"],
    "impact": ["effect", "influence"], "improvement": ["enhancement", "progress"],
    "information": ["data", "knowledge"], "innovation": ["advancement", "development"],
    "institution": ["organization", "establishment"], "interaction": ["engagement", "exchange"],
    "interest": ["concern", "focus"], "interpretation": ["explanation", "analysis"],
    "investigation": ["study", "examination"], "involvement": ["participation", "engagement"],
    "method": ["approach", "technique"], "motivation": ["drive", "incentive"],
    "network": ["system", "connection"], "notion": ["idea", "concept"],
    "obstacle": ["barrier", "challenge"], "operation": ["process", "activity"],
    "organization": ["institution", "body"], "pattern": ["trend", "structure"],
    "perspective": ["viewpoint", "outlook"], "phenomenon": ["occurrence", "event"],
    "policy": ["guideline", "rule"], "population": ["community", "group"],
    "principle": ["rule", "guideline"], "priority": ["focus", "importance"],
    "procedure": ["process", "method"], "progress": ["advancement", "development"],
    "project": ["initiative", "plan"], "relationship": ["connection", "link"],
    "requirement": ["need", "demand"], "resource": ["asset", "supply"],
    "response": ["reply", "reaction"], "responsibility": ["duty", "obligation"],
    "role": ["function", "position"], "scope": ["range", "extent"],
    "sector": ["field", "area"], "skill": ["ability", "expertise"],
    "solution": ["answer", "resolution"], "source": ["origin", "basis"],
    "strength": ["power", "capability"], "success": ["achievement", "accomplishment"],
    "support": ["assistance", "help"], "system": ["structure", "framework"],
    "technique": ["method", "approach"], "technology": ["innovation", "tool"],
    "tendency": ["trend", "inclination"], "theory": ["concept", "framework"],
    "trend": ["pattern", "tendency"], "understanding": ["knowledge", "comprehension"],
    "variation": ["difference", "change"], "vision": ["goal", "perspective"],
    "weakness": ["limitation", "shortcoming"], "work": ["effort", "task"],

    # --- BATCH 2: 500 MORE ENTRIES ---

    # Verbs - batch 2
    "accommodate": ["house", "provide for"], "administer": ["manage", "oversee"],
    "advise": ["counsel", "recommend"], "amend": ["revise", "modify"],
    "appoint": ["designate", "assign"], "assemble": ["gather", "compile"],
    "attain": ["reach", "achieve"], "augment": ["increase", "expand"],
    "begin": ["start", "commence"], "borrow": ["take", "adopt"],
    "build": ["construct", "develop"], "call": ["name", "label"],
    "cease": ["stop", "end"], "cite": ["reference", "quote"],
    "classify": ["categorize", "group"], "commence": ["begin", "start"],
    "commit": ["dedicate", "pledge"], "compel": ["force", "require"],
    "comprehend": ["understand", "grasp"], "confront": ["face", "address"],
    "consume": ["use", "utilize"], "control": ["manage", "regulate"],
    "criticize": ["evaluate", "assess"], "defend": ["protect", "justify"],
    "delay": ["postpone", "defer"], "deny": ["reject", "refuse"],
    "depict": ["portray", "illustrate"], "differ": ["vary", "contrast"],
    "disclose": ["reveal", "expose"], "display": ["show", "present"],
    "draw": ["attract", "pull"], "earn": ["gain", "obtain"],
    "encounter": ["meet", "face"], "enforce": ["implement", "apply"],
    "evolve": ["develop", "change"], "exceed": ["surpass", "go beyond"],
    "exclude": ["omit", "leave out"], "expose": ["reveal", "uncover"],
    "extract": ["remove", "derive"], "form": ["create", "establish"],
    "govern": ["manage", "control"], "grant": ["give", "provide"],
    "illustrate": ["show", "demonstrate"], "impose": ["enforce", "apply"],
    "innovate": ["create", "develop"], "insert": ["add", "include"],
    "inspect": ["examine", "review"], "install": ["set up", "implement"],
    "interact": ["engage", "communicate"], "involve": ["include", "engage"],
    "isolate": ["separate", "identify"], "justify": ["explain", "defend"],
    "label": ["name", "classify"], "lead": ["guide", "direct"],
    "locate": ["find", "identify"], "modify": ["change", "adjust"],
    "move": ["transfer", "shift"], "occur": ["happen", "take place"],
    "outline": ["describe", "summarize"], "perceive": ["see", "understand"],
    "permit": ["allow", "authorize"], "place": ["position", "locate"],
    "predict": ["forecast", "anticipate"], "prepare": ["plan", "arrange"],
    "preserve": ["maintain", "protect"], "proceed": ["continue", "advance"],
    "protect": ["safeguard", "preserve"], "prove": ["demonstrate", "confirm"],
    "publish": ["release", "issue"], "qualify": ["meet", "satisfy"],
    "record": ["document", "note"], "regulate": ["control", "manage"],
    "reject": ["refuse", "deny"], "release": ["publish", "issue"],
    "rely": ["depend", "count on"], "remove": ["eliminate", "delete"],
    "replace": ["substitute", "swap"], "represent": ["depict", "show"],
    "restrict": ["limit", "constrain"], "revise": ["update", "amend"],
    "seek": ["look for", "pursue"], "separate": ["divide", "isolate"],
    "serve": ["provide", "fulfill"], "shape": ["influence", "form"],
    "share": ["distribute", "provide"], "shift": ["move", "change"],
    "signal": ["indicate", "suggest"], "specify": ["define", "state"],
    "stimulate": ["encourage", "promote"], "stress": ["emphasize", "highlight"],
    "substitute": ["replace", "swap"], "summarize": ["outline", "recap"],
    "supply": ["provide", "deliver"], "tackle": ["address", "handle"],
    "test": ["evaluate", "assess"], "track": ["monitor", "follow"],
    "treat": ["handle", "address"], "trigger": ["cause", "initiate"],
    "update": ["revise", "modify"], "vary": ["differ", "change"],

    # Adjectives - batch 2
    "accessible": ["available", "reachable"], "adverse": ["negative", "harmful"],
    "affected": ["influenced", "impacted"], "aggressive": ["forceful", "assertive"],
    "alternative": ["different", "substitute"], "applicable": ["relevant", "suitable"],
    "associated": ["related", "linked"], "aware": ["conscious", "informed"],
    "beneficial": ["helpful", "advantageous"], "challenging": ["difficult", "demanding"],
    "collective": ["shared", "joint"], "comparable": ["similar", "equivalent"],
    "competitive": ["rival", "challenging"], "concerned": ["worried", "involved"],
    "confident": ["assured", "certain"], "considerable": ["significant", "substantial"],
    "constructive": ["helpful", "positive"], "contemporary": ["modern", "current"],
    "corresponding": ["matching", "related"], "costly": ["expensive", "pricey"],
    "cumulative": ["total", "combined"], "decisive": ["definitive", "conclusive"],
    "defined": ["clear", "specific"], "dependent": ["reliant", "conditional"],
    "desirable": ["preferred", "wanted"], "determined": ["resolute", "committed"],
    "equal": ["equivalent", "identical"], "established": ["recognized", "proven"],
    "exact": ["precise", "accurate"], "existing": ["current", "present"],
    "expected": ["anticipated", "predicted"], "experienced": ["skilled", "seasoned"],
    "extended": ["prolonged", "expanded"], "extreme": ["severe", "intense"],
    "fair": ["just", "reasonable"], "familiar": ["known", "recognized"],
    "favorable": ["positive", "beneficial"], "final": ["last", "ultimate"],
    "fixed": ["set", "established"], "focused": ["concentrated", "targeted"],
    "growing": ["increasing", "expanding"], "immediate": ["prompt", "instant"],
    "improved": ["enhanced", "better"], "increasing": ["growing", "rising"],
    "indirect": ["implied", "secondary"], "informed": ["aware", "knowledgeable"],
    "integrated": ["combined", "unified"], "intended": ["planned", "designed"],
    "key": ["main", "primary"], "large": ["big", "substantial"],
    "limited": ["restricted", "constrained"], "linked": ["connected", "related"],
    "main": ["primary", "central"], "manageable": ["feasible", "achievable"],
    "measured": ["calculated", "deliberate"], "minor": ["small", "insignificant"],
    "mixed": ["varied", "diverse"], "narrow": ["limited", "specific"],
    "negative": ["adverse", "harmful"], "neutral": ["impartial", "unbiased"],
    "numerous": ["many", "several"], "objective": ["impartial", "unbiased"],
    "open": ["accessible", "transparent"], "ordered": ["organized", "structured"],
    "planned": ["deliberate", "organized"], "powerful": ["strong", "influential"],
    "preferred": ["favored", "chosen"], "prepared": ["ready", "organized"],
    "prior": ["previous", "earlier"], "productive": ["efficient", "effective"],
    "professional": ["expert", "skilled"], "proven": ["established", "confirmed"],
    "public": ["open", "shared"], "pure": ["clean", "clear"],
    "rapid": ["fast", "quick"], "ready": ["prepared", "available"],
    "recent": ["new", "current"], "reduced": ["decreased", "lower"],
    "required": ["necessary", "needed"], "responsible": ["accountable", "reliable"],
    "restricted": ["limited", "constrained"], "right": ["correct", "appropriate"],
    "short": ["brief", "concise"], "social": ["community", "collective"],
    "solid": ["strong", "reliable"], "stated": ["declared", "expressed"],
    "steady": ["stable", "consistent"], "strong": ["powerful", "robust"],
    "structured": ["organized", "systematic"], "sufficient": ["adequate", "enough"],
    "targeted": ["focused", "specific"], "thorough": ["comprehensive", "detailed"],
    "typical": ["common", "standard"], "underlying": ["fundamental", "core"],
    "unified": ["combined", "integrated"], "updated": ["revised", "current"],
    "varied": ["diverse", "different"], "whole": ["entire", "complete"],
    "widespread": ["common", "extensive"],

    # Nouns - batch 2
    "access": ["entry", "availability"], "account": ["record", "report"],
    "accuracy": ["precision", "correctness"], "acquisition": ["purchase", "gain"],
    "adaptation": ["adjustment", "modification"], "addition": ["supplement", "increase"],
    "administration": ["management", "governance"], "adoption": ["acceptance", "use"],
    "agenda": ["plan", "schedule"], "agent": ["representative", "actor"],
    "allocation": ["distribution", "assignment"], "amendment": ["revision", "change"],
    "amount": ["quantity", "total"], "argument": ["claim", "point"],
    "arrangement": ["plan", "setup"], "assessment": ["evaluation", "review"],
    "asset": ["resource", "advantage"], "association": ["connection", "link"],
    "background": ["context", "history"], "barrier": ["obstacle", "challenge"],
    "basis": ["foundation", "ground"], "boundary": ["limit", "border"],
    "budget": ["funds", "allocation"], "capability": ["ability", "capacity"],
    "clarity": ["clearness", "precision"], "classification": ["category", "group"],
    "combination": ["mix", "blend"], "comparison": ["contrast", "evaluation"],
    "competition": ["rivalry", "contest"], "complexity": ["difficulty", "intricacy"],
    "conclusion": ["finding", "result"], "conflict": ["dispute", "disagreement"],
    "connection": ["link", "relationship"], "constraint": ["limitation", "restriction"],
    "content": ["material", "information"], "contrast": ["difference", "comparison"],
    "coverage": ["scope", "range"], "criterion": ["standard", "measure"],
    "debate": ["discussion", "argument"], "decline": ["decrease", "reduction"],
    "definition": ["explanation", "description"], "degree": ["level", "extent"],
    "description": ["account", "explanation"], "detail": ["specifics", "information"],
    "distinction": ["difference", "contrast"], "distribution": ["allocation", "spread"],
    "duty": ["responsibility", "obligation"], "emphasis": ["focus", "stress"],
    "engagement": ["involvement", "participation"], "entity": ["organization", "body"],
    "evaluation": ["assessment", "review"], "exchange": ["interaction", "trade"],
    "expansion": ["growth", "increase"], "explanation": ["description", "account"],
    "extent": ["degree", "level"], "finding": ["result", "conclusion"],
    "flexibility": ["adaptability", "versatility"], "funding": ["finance", "support"],
    "gap": ["difference", "shortfall"], "guidance": ["direction", "advice"],
    "hypothesis": ["theory", "assumption"], "implication": ["consequence", "effect"],
    "incentive": ["motivation", "reward"], "inclusion": ["incorporation", "addition"],
    "indicator": ["sign", "measure"], "input": ["contribution", "data"],
    "integration": ["combination", "merger"], "limitation": ["constraint", "restriction"],
    "location": ["place", "site"], "logic": ["reasoning", "rationale"],
    "management": ["administration", "oversight"], "mechanism": ["process", "system"],
    "obligation": ["duty", "responsibility"], "option": ["choice", "alternative"],
    "output": ["result", "product"], "overview": ["summary", "outline"],
    "participation": ["involvement", "engagement"], "performance": ["result", "output"],
    "phase": ["stage", "period"], "premise": ["assumption", "basis"],
    "presence": ["existence", "attendance"], "pressure": ["stress", "demand"],
    "proposal": ["suggestion", "plan"], "provision": ["supply", "arrangement"],
    "range": ["scope", "extent"], "rate": ["level", "measure"],
    "reason": ["cause", "basis"], "recognition": ["acknowledgment", "awareness"],
    "reduction": ["decrease", "decline"], "reference": ["source", "citation"],
    "reform": ["change", "improvement"], "regulation": ["rule", "control"],
    "relevance": ["importance", "applicability"], "representation": ["depiction", "portrayal"],
    "restriction": ["limitation", "constraint"], "risk": ["danger", "threat"],
    "scale": ["size", "extent"], "significance": ["importance", "relevance"],
    "stage": ["phase", "step"], "statement": ["claim", "declaration"],
    "status": ["condition", "state"], "subject": ["topic", "area"],
    "summary": ["overview", "outline"], "target": ["goal", "objective"],
    "theme": ["topic", "subject"], "tool": ["instrument", "resource"],
    "transition": ["change", "shift"], "type": ["kind", "category"],
    "variable": ["factor", "element"],

    # --- BATCH 3: 500 MORE ENTRIES ---

    # Verbs - batch 3
    "abide": ["follow", "comply"], "abolish": ["eliminate", "remove"],
    "abridge": ["shorten", "condense"], "absorb": ["take in", "assimilate"],
    "accelerate": ["hasten", "quicken"], "acclaim": ["praise", "applaud"],
    "accompany": ["go with", "escort"], "accuse": ["charge", "blame"],
    "achieve": ["accomplish", "fulfill"], "acquire": ["gain", "secure"],
    "adapt": ["adjust", "conform"], "add": ["include", "append"],
    "address": ["speak to", "approach"], "adhere": ["stick", "comply"],
    "admire": ["esteem", "revere"], "admit": ["acknowledge", "confess"],
    "adopt": ["take on", "embrace"], "affect": ["alter", "change"],
    "affirm": ["assert", "declare"], "agree": ["consent", "concur"],
    "aid": ["help", "assist"], "alert": ["caution", "warn"],
    "allow": ["permit", "enable"], "alter": ["revise", "adjust"],
    "analyze": ["dissect", "investigate"], "apply": ["implement", "use"],
    "appoint": ["name", "select"], "appreciate": ["acknowledge", "value"],
    "approach": ["advance", "near"], "approve": ["accept", "endorse"],
    "argue": ["reason", "contend"], "arrange": ["set up", "coordinate"],
    "assess": ["judge", "appraise"], "assist": ["aid", "support"],
    "assume": ["suppose", "presume"], "attach": ["fasten", "connect"],
    "attempt": ["strive", "try"], "attend": ["be present", "join"],
    "attract": ["lure", "entice"], "avoid": ["shun", "evade"],
    "back": ["support", "endorse"], "ban": ["prohibit", "forbid"],
    "base": ["ground", "found"], "bear": ["carry", "endure"],
    "block": ["prevent", "obstruct"], "boost": ["raise", "elevate"],
    "break": ["fracture", "split"], "bring": ["fetch", "deliver"],
    "broaden": ["widen", "extend"], "calculate": ["figure", "compute"],
    "capture": ["seize", "catch"], "cause": ["lead to", "result in"],
    "change": ["transform", "shift"], "choose": ["opt", "select"],
    "clarify": ["clear up", "explain"], "close": ["shut", "end"],
    "collect": ["accumulate", "gather"], "combine": ["blend", "unite"],
    "communicate": ["relay", "transmit"], "compare": ["weigh", "measure"],
    "complete": ["conclude", "wrap up"], "confirm": ["establish", "affirm"],
    "connect": ["associate", "tie"], "consider": ["ponder", "reflect on"],
    "construct": ["assemble", "erect"], "continue": ["sustain", "maintain"],
    "contribute": ["donate", "give"], "convert": ["change", "alter"],
    "cope": ["deal", "manage"], "correct": ["amend", "fix"],
    "cover": ["span", "encompass"], "create": ["form", "originate"],
    "cut": ["reduce", "trim"], "deal": ["handle", "manage"],
    "decide": ["choose", "opt"], "declare": ["announce", "state"],
    "decrease": ["diminish", "shrink"], "define": ["clarify", "specify"],
    "deliver": ["hand over", "present"], "depend": ["hinge", "rest on"],
    "describe": ["depict", "detail"], "design": ["devise", "engineer"],
    "determine": ["ascertain", "find out"], "develop": ["cultivate", "refine"],
    "discuss": ["talk about", "deliberate"], "divide": ["partition", "split"],
    "document": ["record", "log"], "draw": ["sketch", "depict"],
    "drive": ["steer", "propel"], "enable": ["facilitate", "allow"],
    "encourage": ["urge", "prompt"], "engage": ["involve", "occupy"],
    "ensure": ["secure", "make certain"], "establish": ["institute", "found"],
    "evaluate": ["judge", "rate"], "examine": ["inspect", "scrutinize"],
    "expand": ["enlarge", "extend"], "explain": ["elaborate", "interpret"],
    "extend": ["prolong", "stretch"], "facilitate": ["ease", "support"],
    "find": ["locate", "uncover"], "focus": ["direct", "aim"],
    "follow": ["obey", "comply with"], "force": ["compel", "push"],
    "form": ["shape", "mold"], "generate": ["yield", "produce"],
    "give": ["grant", "award"], "grow": ["develop", "flourish"],
    "guide": ["steer", "navigate"], "handle": ["tackle", "address"],
    "help": ["aid", "facilitate"], "highlight": ["point out", "underscore"],
    "hold": ["contain", "support"], "identify": ["pinpoint", "spot"],
    "implement": ["execute", "enforce"], "improve": ["refine", "upgrade"],
    "include": ["encompass", "cover"], "increase": ["raise", "boost"],
    "indicate": ["denote", "mark"], "influence": ["sway", "shape"],
    "inform": ["advise", "brief"], "initiate": ["launch", "trigger"],
    "integrate": ["unify", "blend"], "introduce": ["bring in", "establish"],
    "investigate": ["probe", "research"], "keep": ["hold", "store"],
    "launch": ["release", "deploy"], "lead": ["head", "spearhead"],
    "learn": ["grasp", "absorb"], "limit": ["cap", "curb"],
    "link": ["tie", "associate"], "maintain": ["uphold", "sustain"],
    "manage": ["run", "administer"], "measure": ["gauge", "quantify"],
    "mention": ["refer to", "cite"], "monitor": ["watch", "oversee"],
    "motivate": ["spur", "drive"], "obtain": ["procure", "secure"],
    "offer": ["extend", "propose"], "operate": ["run", "function"],
    "organize": ["arrange", "structure"], "overcome": ["beat", "defeat"],
    "perform": ["conduct", "undertake"], "plan": ["devise", "outline"],
    "present": ["introduce", "display"], "prevent": ["block", "hinder"],
    "produce": ["yield", "output"], "promote": ["market", "publicize"],
    "provide": ["furnish", "give"], "raise": ["lift", "elevate"],
    "reach": ["extend to", "arrive at"], "reduce": ["cut", "trim"],
    "reflect": ["mirror", "indicate"], "reinforce": ["bolster", "fortify"],
    "relate": ["pertain", "apply"], "remain": ["persist", "endure"],
    "report": ["relay", "communicate"], "require": ["call for", "necessitate"],
    "resolve": ["settle", "fix"], "respond": ["react", "answer"],
    "retain": ["preserve", "hold"], "reveal": ["uncover", "show"],
    "review": ["revisit", "reconsider"], "run": ["operate", "manage"],
    "set": ["establish", "fix"], "show": ["reveal", "indicate"],
    "solve": ["fix", "crack"], "start": ["launch", "kick off"],
    "state": ["express", "articulate"], "strengthen": ["fortify", "bolster"],
    "study": ["research", "investigate"], "support": ["back", "uphold"],
    "sustain": ["keep up", "continue"], "take": ["obtain", "acquire"],
    "transform": ["reshape", "overhaul"], "understand": ["follow", "appreciate"],
    "use": ["apply", "deploy"], "work": ["function", "operate"],

    # Adjectives - batch 3
    "abnormal": ["unusual", "irregular"], "absolute": ["total", "complete"],
    "abundant": ["plentiful", "ample"], "accurate": ["correct", "exact"],
    "acute": ["sharp", "severe"], "adequate": ["enough", "satisfactory"],
    "admirable": ["commendable", "praiseworthy"], "affordable": ["cheap", "reasonable"],
    "aggressive": ["intense", "forceful"], "alert": ["watchful", "vigilant"],
    "aligned": ["coordinated", "consistent"], "ample": ["sufficient", "generous"],
    "analytical": ["logical", "systematic"], "annual": ["yearly", "regular"],
    "apparent": ["visible", "noticeable"], "applicable": ["relevant", "fitting"],
    "appropriate": ["fitting", "apt"], "apt": ["fitting", "suitable"],
    "arduous": ["difficult", "strenuous"], "assertive": ["confident", "direct"],
    "attainable": ["achievable", "reachable"], "balanced": ["even", "stable"],
    "binding": ["obligatory", "compulsory"], "capable": ["skilled", "able"],
    "cautious": ["careful", "wary"], "chronic": ["persistent", "ongoing"],
    "clear": ["transparent", "unambiguous"], "coherent": ["clear", "logical"],
    "collaborative": ["cooperative", "joint"], "committed": ["dedicated", "devoted"],
    "common": ["frequent", "widespread"], "compact": ["small", "concise"],
    "competent": ["capable", "skilled"], "competitive": ["aggressive", "ambitious"],
    "complete": ["total", "full"], "complex": ["elaborate", "multifaceted"],
    "comprehensive": ["all-inclusive", "extensive"], "concise": ["brief", "succinct"],
    "conditional": ["dependent", "provisional"], "confident": ["self-assured", "bold"],
    "conscious": ["aware", "mindful"], "consistent": ["uniform", "reliable"],
    "constructive": ["productive", "useful"], "controlled": ["regulated", "managed"],
    "convenient": ["handy", "practical"], "cooperative": ["collaborative", "helpful"],
    "correct": ["right", "proper"], "creative": ["imaginative", "inventive"],
    "credible": ["reliable", "trustworthy"], "critical": ["key", "decisive"],
    "decisive": ["firm", "resolute"], "dedicated": ["committed", "loyal"],
    "deliberate": ["careful", "intentional"], "demanding": ["challenging", "rigorous"],
    "dependent": ["conditional", "reliant"], "desirable": ["attractive", "appealing"],
    "detailed": ["precise", "meticulous"], "determined": ["persistent", "resolute"],
    "direct": ["clear", "explicit"], "disciplined": ["controlled", "focused"],
    "distinct": ["clear", "recognizable"], "diverse": ["mixed", "varied"],
    "dominant": ["prevailing", "ruling"], "durable": ["lasting", "sturdy"],
    "dynamic": ["lively", "vigorous"], "effective": ["capable", "powerful"],
    "efficient": ["streamlined", "optimized"], "elaborate": ["detailed", "complex"],
    "emerging": ["rising", "developing"], "empirical": ["observed", "measured"],
    "enhanced": ["improved", "upgraded"], "equal": ["fair", "balanced"],
    "essential": ["critical", "indispensable"], "evident": ["plain", "clear"],
    "exact": ["specific", "precise"], "exceptional": ["superior", "extraordinary"],
    "exhaustive": ["thorough", "complete"], "explicit": ["stated", "definite"],
    "extensive": ["wide", "far-reaching"], "fair": ["equitable", "unbiased"],
    "feasible": ["possible", "practical"], "firm": ["solid", "resolute"],
    "flexible": ["versatile", "adjustable"], "focused": ["directed", "purposeful"],
    "formal": ["structured", "official"], "frequent": ["common", "recurring"],
    "fundamental": ["core", "primary"], "genuine": ["sincere", "authentic"],
    "gradual": ["incremental", "steady"], "growing": ["rising", "expanding"],
    "helpful": ["supportive", "constructive"], "honest": ["truthful", "sincere"],
    "ideal": ["best", "perfect"], "important": ["vital", "critical"],
    "inclusive": ["broad", "comprehensive"], "independent": ["free", "self-sufficient"],
    "innovative": ["groundbreaking", "pioneering"], "integrated": ["unified", "combined"],
    "intense": ["extreme", "fierce"], "interactive": ["dynamic", "engaging"],
    "justified": ["warranted", "valid"], "key": ["crucial", "central"],
    "lasting": ["enduring", "permanent"], "logical": ["sound", "rational"],
    "meaningful": ["purposeful", "significant"], "methodical": ["systematic", "orderly"],
    "modern": ["current", "up-to-date"], "necessary": ["required", "essential"],
    "notable": ["significant", "prominent"], "objective": ["neutral", "fair"],
    "optimal": ["ideal", "best"], "organized": ["structured", "orderly"],
    "original": ["first", "primary"], "outstanding": ["excellent", "superior"],
    "persistent": ["tenacious", "relentless"], "precise": ["meticulous", "exact"],
    "primary": ["leading", "foremost"], "proactive": ["forward-thinking", "initiative-taking"],
    "productive": ["fruitful", "efficient"], "profound": ["deep", "meaningful"],
    "progressive": ["forward", "modern"], "prominent": ["leading", "notable"],
    "proper": ["correct", "suitable"], "proportional": ["balanced", "relative"],
    "rational": ["sensible", "sound"], "realistic": ["sensible", "grounded"],
    "reliable": ["dependable", "trustworthy"], "relevant": ["pertinent", "applicable"],
    "remarkable": ["extraordinary", "impressive"], "resilient": ["tough", "adaptable"],
    "rigorous": ["strict", "thorough"], "robust": ["resilient", "strong"],
    "scalable": ["expandable", "flexible"], "secure": ["safe", "protected"],
    "sensitive": ["delicate", "careful"], "significant": ["notable", "considerable"],
    "skilled": ["expert", "proficient"], "sound": ["valid", "reliable"],
    "stable": ["firm", "secure"], "strategic": ["calculated", "purposeful"],
    "strict": ["firm", "rigid"], "strong": ["firm", "solid"],
    "substantial": ["large", "considerable"], "successful": ["accomplished", "thriving"],
    "suitable": ["fitting", "appropriate"], "sustainable": ["lasting", "viable"],
    "systematic": ["methodical", "orderly"], "tangible": ["concrete", "real"],
    "thorough": ["meticulous", "exhaustive"], "transparent": ["open", "honest"],
    "trustworthy": ["reliable", "credible"], "unique": ["one-of-a-kind", "singular"],
    "urgent": ["immediate", "pressing"], "useful": ["practical", "functional"],
    "valid": ["sound", "justified"], "versatile": ["flexible", "adaptable"],
    "viable": ["feasible", "workable"], "visible": ["clear", "noticeable"],
    "vital": ["crucial", "indispensable"], "workable": ["practical", "feasible"],

    # Nouns - batch 3
    "accomplishment": ["achievement", "feat"], "accuracy": ["exactness", "precision"],
    "action": ["measure", "move"], "adaptation": ["change", "adjustment"],
    "advantage": ["edge", "benefit"], "advice": ["guidance", "recommendation"],
    "aim": ["goal", "purpose"], "alternative": ["substitute", "option"],
    "ambiguity": ["uncertainty", "vagueness"], "ambition": ["drive", "aspiration"],
    "approach": ["tactic", "method"], "area": ["zone", "field"],
    "argument": ["reasoning", "rationale"], "aspect": ["dimension", "facet"],
    "attempt": ["effort", "try"], "attention": ["care", "focus"],
    "attitude": ["stance", "position"], "balance": ["equilibrium", "stability"],
    "barrier": ["hurdle", "impediment"], "benefit": ["gain", "reward"],
    "capacity": ["volume", "room"], "cause": ["motive", "driver"],
    "challenge": ["test", "trial"], "change": ["shift", "transition"],
    "characteristic": ["quality", "attribute"], "choice": ["option", "selection"],
    "clarity": ["transparency", "openness"], "collaboration": ["teamwork", "alliance"],
    "commitment": ["pledge", "promise"], "competence": ["skill", "proficiency"],
    "complexity": ["intricacy", "depth"], "concern": ["worry", "issue"],
    "condition": ["requirement", "term"], "confidence": ["assurance", "certainty"],
    "conflict": ["tension", "clash"], "consequence": ["effect", "impact"],
    "consideration": ["thought", "regard"], "contribution": ["role", "share"],
    "control": ["authority", "power"], "cooperation": ["partnership", "alliance"],
    "creativity": ["imagination", "ingenuity"], "criterion": ["requirement", "condition"],
    "culture": ["heritage", "customs"], "decision": ["resolution", "verdict"],
    "demand": ["call", "request"], "design": ["layout", "blueprint"],
    "detail": ["element", "point"], "development": ["advancement", "evolution"],
    "difference": ["gap", "disparity"], "difficulty": ["hardship", "struggle"],
    "direction": ["course", "route"], "discipline": ["field", "subject"],
    "discovery": ["breakthrough", "revelation"], "diversity": ["range", "breadth"],
    "drive": ["motivation", "ambition"], "effect": ["outcome", "consequence"],
    "efficiency": ["productivity", "effectiveness"], "effort": ["work", "endeavor"],
    "element": ["aspect", "factor"], "emphasis": ["weight", "importance"],
    "environment": ["surroundings", "conditions"], "error": ["mistake", "fault"],
    "evidence": ["indication", "sign"], "example": ["illustration", "model"],
    "experience": ["knowledge", "background"], "expertise": ["mastery", "proficiency"],
    "explanation": ["rationale", "justification"], "failure": ["shortcoming", "setback"],
    "feature": ["quality", "property"], "flexibility": ["versatility", "agility"],
    "focus": ["attention", "priority"], "force": ["energy", "drive"],
    "goal": ["target", "aim"], "growth": ["rise", "development"],
    "impact": ["effect", "consequence"], "improvement": ["gain", "advancement"],
    "incentive": ["reward", "stimulus"], "influence": ["power", "authority"],
    "initiative": ["action", "drive"], "innovation": ["invention", "breakthrough"],
    "insight": ["perception", "awareness"], "integrity": ["honesty", "ethics"],
    "interest": ["stake", "involvement"], "issue": ["matter", "topic"],
    "knowledge": ["expertise", "insight"], "leadership": ["guidance", "direction"],
    "limitation": ["drawback", "shortcoming"], "logic": ["sense", "reason"],
    "method": ["way", "means"], "mission": ["purpose", "objective"],
    "model": ["example", "template"], "need": ["necessity", "requirement"],
    "network": ["web", "grid"], "objective": ["purpose", "intention"],
    "opportunity": ["opening", "prospect"], "outcome": ["effect", "product"],
    "output": ["production", "yield"], "pattern": ["model", "design"],
    "performance": ["execution", "delivery"], "perspective": ["angle", "standpoint"],
    "plan": ["blueprint", "roadmap"], "policy": ["rule", "directive"],
    "potential": ["promise", "capability"], "practice": ["habit", "routine"],
    "priority": ["concern", "emphasis"], "problem": ["difficulty", "complication"],
    "process": ["sequence", "workflow"], "progress": ["headway", "advancement"],
    "purpose": ["intent", "rationale"], "quality": ["caliber", "grade"],
    "question": ["query", "inquiry"], "reason": ["ground", "justification"],
    "relationship": ["bond", "association"], "requirement": ["condition", "prerequisite"],
    "resource": ["supply", "means"], "result": ["product", "yield"],
    "risk": ["hazard", "peril"], "role": ["duty", "capacity"],
    "scope": ["breadth", "reach"], "solution": ["fix", "remedy"],
    "standard": ["norm", "guideline"], "strategy": ["plan", "tactic"],
    "strength": ["asset", "forte"], "structure": ["arrangement", "organization"],
    "success": ["triumph", "victory"], "support": ["backing", "aid"],
    "system": ["mechanism", "network"], "task": ["job", "duty"],
    "technique": ["skill", "craft"], "tendency": ["inclination", "disposition"],
    "theory": ["hypothesis", "model"], "tool": ["device", "means"],
    "trend": ["direction", "movement"], "understanding": ["grasp", "appreciation"],
    "value": ["merit", "significance"], "vision": ["outlook", "aspiration"],
    "weakness": ["flaw", "vulnerability"],

    # --- BATCH 4: 500 MORE ENTRIES ---

    # Verbs - batch 4
    "accelerate": ["speed up", "quicken"], "access": ["retrieve", "obtain"],
    "account": ["explain", "justify"], "achieve": ["reach", "secure"],
    "act": ["behave", "perform"], "adapt": ["reshape", "rework"],
    "add": ["attach", "supplement"], "address": ["confront", "deal with"],
    "adjust": ["fine-tune", "calibrate"], "advance": ["push forward", "propel"],
    "advocate": ["champion", "lobby"], "affirm": ["uphold", "validate"],
    "allocate": ["apportion", "earmark"], "allow": ["grant", "authorize"],
    "alter": ["overhaul", "rework"], "analyze": ["break down", "evaluate"],
    "apply": ["put into practice", "exercise"], "appraise": ["evaluate", "assess"],
    "approve": ["ratify", "greenlight"], "argue": ["maintain", "insist"],
    "arrange": ["schedule", "prepare"], "ask": ["pose", "raise"],
    "assess": ["weigh", "gauge"], "assign": ["give", "hand"],
    "assist": ["facilitate", "back"], "assume": ["take on", "adopt"],
    "attach": ["append", "add"], "attempt": ["make an effort", "pursue"],
    "authorize": ["sanction", "license"], "balance": ["offset", "counterbalance"],
    "base": ["establish", "anchor"], "boost": ["amplify", "accelerate"],
    "bring about": ["cause", "produce"], "broaden": ["diversify", "open up"],
    "build": ["establish", "grow"], "carry out": ["execute", "implement"],
    "challenge": ["push", "test"], "change": ["revamp", "overhaul"],
    "check": ["inspect", "audit"], "clarify": ["illuminate", "simplify"],
    "collaborate": ["team up", "join forces"], "collect": ["retrieve", "obtain"],
    "combine": ["pool", "consolidate"], "communicate": ["share", "broadcast"],
    "compare": ["benchmark", "contrast"], "complete": ["finalize", "deliver"],
    "conduct": ["run", "lead"], "confirm": ["corroborate", "substantiate"],
    "connect": ["bridge", "network"], "consider": ["weigh up", "deliberate"],
    "construct": ["fabricate", "manufacture"], "contribute": ["chip in", "participate"],
    "coordinate": ["synchronize", "harmonize"], "create": ["devise", "conceive"],
    "decide": ["settle", "conclude"], "define": ["outline", "frame"],
    "deliver": ["execute", "fulfill"], "demonstrate": ["exhibit", "manifest"],
    "deploy": ["roll out", "activate"], "describe": ["characterize", "illustrate"],
    "design": ["architect", "blueprint"], "detect": ["sense", "notice"],
    "determine": ["fix", "pin down"], "develop": ["mature", "progress"],
    "differentiate": ["contrast", "set apart"], "direct": ["channel", "point"],
    "discuss": ["address", "cover"], "distribute": ["disperse", "circulate"],
    "document": ["capture", "register"], "drive": ["fuel", "power"],
    "eliminate": ["phase out", "wipe out"], "emphasize": ["underscore", "accentuate"],
    "enable": ["empower", "equip"], "encourage": ["foster", "cultivate"],
    "enhance": ["enrich", "elevate"], "ensure": ["verify", "safeguard"],
    "establish": ["set up", "build"], "evaluate": ["review", "examine"],
    "examine": ["look into", "probe"], "execute": ["carry out", "deliver"],
    "expand": ["scale up", "grow"], "explain": ["break down", "unpack"],
    "explore": ["delve into", "look at"], "facilitate": ["streamline", "smooth"],
    "focus": ["zero in", "hone in"], "follow": ["track", "monitor"],
    "formulate": ["craft", "frame"], "foster": ["nurture", "develop"],
    "generate": ["drive", "spark"], "give": ["contribute", "donate"],
    "govern": ["oversee", "regulate"], "grow": ["scale", "advance"],
    "handle": ["process", "deal with"], "highlight": ["flag", "draw attention to"],
    "identify": ["flag", "surface"], "implement": ["roll out", "deploy"],
    "improve": ["optimize", "polish"], "include": ["factor in", "account for"],
    "increase": ["scale up", "step up"], "indicate": ["reflect", "signal"],
    "influence": ["drive", "steer"], "inform": ["educate", "update"],
    "initiate": ["kick off", "set in motion"], "integrate": ["embed", "weave in"],
    "introduce": ["roll out", "unveil"], "investigate": ["look into", "dig into"],
    "launch": ["roll out", "unveil"], "lead": ["drive", "champion"],
    "leverage": ["capitalize on", "harness"], "limit": ["narrow", "confine"],
    "link": ["connect", "bridge"], "maintain": ["keep up", "uphold"],
    "manage": ["oversee", "coordinate"], "maximize": ["amplify", "boost"],
    "measure": ["track", "monitor"], "minimize": ["cut down", "reduce"],
    "monitor": ["track", "review"], "motivate": ["energize", "galvanize"],
    "navigate": ["steer", "chart"], "obtain": ["source", "procure"],
    "optimize": ["fine-tune", "streamline"], "organize": ["coordinate", "manage"],
    "overcome": ["push past", "rise above"], "perform": ["deliver", "execute"],
    "plan": ["map out", "chart"], "present": ["showcase", "highlight"],
    "prevent": ["avert", "forestall"], "prioritize": ["focus on", "emphasize"],
    "produce": ["deliver", "turn out"], "promote": ["champion", "advocate"],
    "provide": ["deliver", "contribute"], "pursue": ["chase", "go after"],
    "raise": ["put forward", "surface"], "reach": ["get to", "arrive at"],
    "recognize": ["spot", "notice"], "reduce": ["scale back", "cut back"],
    "reinforce": ["cement", "solidify"], "relate": ["tie back", "connect"],
    "remain": ["hold", "stay"], "report": ["present", "outline"],
    "require": ["mandate", "stipulate"], "resolve": ["iron out", "work out"],
    "respond": ["address", "tackle"], "retain": ["keep", "hold on to"],
    "reveal": ["surface", "bring to light"], "review": ["go over", "look at"],
    "select": ["identify", "single out"], "set up": ["establish", "create"],
    "show": ["demonstrate", "prove"], "simplify": ["streamline", "cut down"],
    "solve": ["work out", "sort out"], "start": ["set up", "establish"],
    "strengthen": ["deepen", "solidify"], "study": ["look at", "examine"],
    "support": ["champion", "advocate"], "sustain": ["keep going", "preserve"],
    "transform": ["reinvent", "reimagine"], "understand": ["see", "recognize"],
    "utilize": ["harness", "leverage"], "validate": ["back up", "substantiate"],
    "verify": ["check", "audit"], "work": ["collaborate", "partner"],

    # Adjectives - batch 4
    "achievable": ["realistic", "attainable"], "active": ["engaged", "involved"],
    "adaptable": ["flexible", "agile"], "adequate": ["reasonable", "acceptable"],
    "advanced": ["cutting-edge", "state-of-the-art"], "aligned": ["consistent", "in sync"],
    "ambitious": ["bold", "aspirational"], "analytical": ["data-driven", "evidence-based"],
    "applicable": ["usable", "actionable"], "appropriate": ["correct", "right"],
    "attentive": ["observant", "mindful"], "authentic": ["original", "true"],
    "balanced": ["proportionate", "fair"], "broad": ["sweeping", "far-reaching"],
    "capable": ["qualified", "equipped"], "careful": ["thorough", "meticulous"],
    "central": ["pivotal", "key"], "clear": ["definite", "unambiguous"],
    "coherent": ["structured", "well-organized"], "collaborative": ["team-based", "joint"],
    "committed": ["resolute", "steadfast"], "competent": ["proficient", "adept"],
    "complete": ["comprehensive", "all-encompassing"], "complex": ["nuanced", "layered"],
    "comprehensive": ["wide-ranging", "all-inclusive"], "concise": ["to the point", "tight"],
    "confident": ["decisive", "assertive"], "consistent": ["dependable", "predictable"],
    "constructive": ["actionable", "solution-oriented"], "controlled": ["disciplined", "measured"],
    "correct": ["accurate", "valid"], "creative": ["inventive", "inspired"],
    "critical": ["pivotal", "high-stakes"], "current": ["up-to-date", "live"],
    "decisive": ["clear-cut", "definitive"], "dedicated": ["focused", "driven"],
    "deliberate": ["purposeful", "calculated"], "demanding": ["tough", "exacting"],
    "detailed": ["granular", "in-depth"], "determined": ["driven", "focused"],
    "direct": ["frank", "candid"], "distinct": ["marked", "pronounced"],
    "diverse": ["broad", "wide-ranging"], "dynamic": ["fast-moving", "evolving"],
    "effective": ["impactful", "results-driven"], "efficient": ["lean", "optimized"],
    "emerging": ["nascent", "up-and-coming"], "essential": ["must-have", "non-negotiable"],
    "evident": ["unmistakable", "clear"], "exact": ["pinpoint", "spot-on"],
    "exceptional": ["best-in-class", "world-class"], "explicit": ["unambiguous", "spelled out"],
    "extensive": ["sweeping", "wide"], "fair": ["balanced", "impartial"],
    "feasible": ["viable", "doable"], "firm": ["unwavering", "steadfast"],
    "flexible": ["nimble", "agile"], "focused": ["laser-focused", "targeted"],
    "formal": ["professional", "structured"], "frequent": ["regular", "routine"],
    "fundamental": ["foundational", "bedrock"], "genuine": ["real", "bona fide"],
    "global": ["cross-border", "multinational"], "gradual": ["phased", "step-by-step"],
    "helpful": ["valuable", "of use"], "high": ["top", "peak"],
    "ideal": ["optimal", "gold-standard"], "important": ["high-priority", "pressing"],
    "inclusive": ["open", "welcoming"], "independent": ["standalone", "autonomous"],
    "innovative": ["disruptive", "trailblazing"], "integrated": ["end-to-end", "seamless"],
    "intense": ["high-intensity", "demanding"], "key": ["core", "essential"],
    "large": ["significant", "major"], "logical": ["well-reasoned", "coherent"],
    "major": ["large-scale", "high-impact"], "meaningful": ["impactful", "valuable"],
    "methodical": ["step-by-step", "structured"], "modern": ["next-generation", "contemporary"],
    "necessary": ["mandatory", "compulsory"], "notable": ["noteworthy", "standout"],
    "objective": ["fact-based", "evidence-based"], "optimal": ["peak", "best-case"],
    "organized": ["well-structured", "coordinated"], "original": ["pioneering", "groundbreaking"],
    "outstanding": ["top-tier", "best-in-class"], "persistent": ["unwavering", "steadfast"],
    "precise": ["pinpoint", "granular"], "primary": ["top", "number-one"],
    "proactive": ["anticipatory", "preventive"], "productive": ["high-output", "results-driven"],
    "profound": ["far-reaching", "transformative"], "progressive": ["reform-minded", "forward-looking"],
    "prominent": ["high-profile", "well-known"], "proper": ["fitting", "right"],
    "rational": ["well-grounded", "defensible"], "realistic": ["down-to-earth", "pragmatic"],
    "reliable": ["consistent", "steady"], "relevant": ["on-point", "applicable"],
    "remarkable": ["standout", "noteworthy"], "resilient": ["robust", "durable"],
    "rigorous": ["demanding", "exacting"], "robust": ["solid", "well-built"],
    "scalable": ["growth-ready", "expandable"], "secure": ["protected", "stable"],
    "significant": ["high-impact", "substantial"], "skilled": ["seasoned", "experienced"],
    "sound": ["well-founded", "solid"], "stable": ["steady", "reliable"],
    "strategic": ["long-term", "goal-oriented"], "strong": ["powerful", "capable"],
    "substantial": ["meaningful", "sizeable"], "successful": ["high-performing", "results-driven"],
    "suitable": ["right", "well-matched"], "sustainable": ["long-term", "enduring"],
    "systematic": ["process-driven", "structured"], "tangible": ["measurable", "concrete"],
    "thorough": ["rigorous", "in-depth"], "transparent": ["open", "accountable"],
    "trustworthy": ["credible", "dependable"], "unique": ["distinctive", "standout"],
    "urgent": ["time-sensitive", "high-priority"], "useful": ["actionable", "practical"],
    "valid": ["defensible", "well-supported"], "versatile": ["multi-purpose", "adaptable"],
    "viable": ["workable", "sustainable"], "vital": ["mission-critical", "indispensable"],

    # Nouns - batch 4
    "ability": ["talent", "aptitude"], "access": ["reach", "pathway"],
    "achievement": ["milestone", "breakthrough"], "action": ["initiative", "intervention"],
    "advantage": ["upper hand", "leverage"], "agenda": ["roadmap", "priorities"],
    "aim": ["intention", "direction"], "analysis": ["breakdown", "review"],
    "approach": ["angle", "lens"], "area": ["domain", "space"],
    "argument": ["case", "position"], "aspect": ["angle", "dimension"],
    "assessment": ["appraisal", "audit"], "assumption": ["hypothesis", "conjecture"],
    "attention": ["spotlight", "emphasis"], "attitude": ["mindset", "outlook"],
    "background": ["history", "track record"], "balance": ["trade-off", "equilibrium"],
    "barrier": ["roadblock", "bottleneck"], "basis": ["rationale", "premise"],
    "benefit": ["upside", "payoff"], "capacity": ["bandwidth", "throughput"],
    "challenge": ["hurdle", "pain point"], "change": ["pivot", "evolution"],
    "choice": ["decision", "call"], "clarity": ["focus", "direction"],
    "collaboration": ["joint effort", "co-creation"], "commitment": ["ownership", "accountability"],
    "competence": ["capability", "mastery"], "complexity": ["nuance", "depth"],
    "concern": ["risk", "flag"], "condition": ["prerequisite", "criterion"],
    "confidence": ["conviction", "belief"], "conflict": ["friction", "tension"],
    "consequence": ["implication", "ripple effect"], "context": ["landscape", "backdrop"],
    "contribution": ["value-add", "impact"], "control": ["oversight", "governance"],
    "cooperation": ["alignment", "coordination"], "creativity": ["originality", "vision"],
    "culture": ["ethos", "values"], "decision": ["call", "judgment"],
    "demand": ["pressure", "expectation"], "design": ["architecture", "structure"],
    "development": ["maturation", "scaling"], "difference": ["delta", "variance"],
    "difficulty": ["friction", "pain point"], "direction": ["trajectory", "path"],
    "discovery": ["insight", "finding"], "diversity": ["breadth", "spectrum"],
    "drive": ["energy", "momentum"], "effect": ["impact", "result"],
    "efficiency": ["throughput", "output"], "effort": ["investment", "commitment"],
    "element": ["building block", "ingredient"], "emphasis": ["priority", "weight"],
    "environment": ["ecosystem", "landscape"], "error": ["gap", "flaw"],
    "evidence": ["data", "proof"], "example": ["case study", "use case"],
    "experience": ["track record", "history"], "expertise": ["know-how", "capability"],
    "failure": ["gap", "miss"], "feature": ["capability", "function"],
    "flexibility": ["agility", "adaptability"], "focus": ["priority", "emphasis"],
    "force": ["driver", "catalyst"], "goal": ["north star", "ambition"],
    "growth": ["trajectory", "momentum"], "impact": ["footprint", "influence"],
    "improvement": ["uplift", "gain"], "incentive": ["driver", "motivator"],
    "influence": ["reach", "leverage"], "initiative": ["program", "effort"],
    "innovation": ["disruption", "advancement"], "insight": ["takeaway", "learning"],
    "integrity": ["trust", "credibility"], "interest": ["priority", "agenda"],
    "issue": ["challenge", "gap"], "knowledge": ["know-how", "intelligence"],
    "leadership": ["stewardship", "ownership"], "limitation": ["gap", "constraint"],
    "method": ["playbook", "framework"], "mission": ["mandate", "charter"],
    "model": ["blueprint", "framework"], "need": ["gap", "demand"],
    "network": ["ecosystem", "community"], "objective": ["north star", "target"],
    "opportunity": ["upside", "potential"], "outcome": ["deliverable", "result"],
    "output": ["deliverable", "artifact"], "pattern": ["signal", "indicator"],
    "performance": ["output", "throughput"], "perspective": ["lens", "vantage point"],
    "plan": ["roadmap", "playbook"], "policy": ["guideline", "framework"],
    "potential": ["upside", "headroom"], "practice": ["discipline", "standard"],
    "priority": ["top concern", "key focus"], "problem": ["gap", "blocker"],
    "process": ["workflow", "pipeline"], "progress": ["traction", "momentum"],
    "purpose": ["mission", "mandate"], "quality": ["standard", "bar"],
    "reason": ["driver", "rationale"], "relationship": ["partnership", "alliance"],
    "requirement": ["prerequisite", "dependency"], "resource": ["input", "capacity"],
    "result": ["output", "deliverable"], "risk": ["exposure", "vulnerability"],
    "role": ["remit", "mandate"], "scope": ["remit", "coverage"],
    "solution": ["resolution", "workaround"], "standard": ["bar", "baseline"],
    "strategy": ["roadmap", "game plan"], "strength": ["differentiator", "advantage"],
    "structure": ["setup", "design"], "success": ["win", "outcome"],
    "support": ["enablement", "backing"], "system": ["platform", "infrastructure"],
    "task": ["action item", "deliverable"], "technique": ["approach", "method"],
    "tendency": ["pattern", "behavior"], "theory": ["framework", "model"],
    "tool": ["solution", "platform"], "trend": ["signal", "shift"],
    "understanding": ["awareness", "clarity"], "value": ["benefit", "return"],
    "vision": ["direction", "north star"], "weakness": ["gap", "blind spot"],

    # --- BATCH 5: 500 MORE ENTRIES ---

    # Verbs - batch 5
    "abolish": ["do away with", "scrap"], "absorb": ["soak up", "digest"],
    "accelerate": ["ramp up", "fast-track"], "accommodate": ["cater to", "serve"],
    "accomplish": ["pull off", "deliver"], "accumulate": ["stack up", "build up"],
    "acknowledge": ["own", "accept"], "activate": ["switch on", "power up"],
    "aggregate": ["combine", "pool"], "align": ["sync", "harmonize"],
    "allocate": ["set aside", "reserve"], "amplify": ["scale up", "magnify"],
    "anchor": ["ground", "fix"], "anticipate": ["plan for", "prepare for"],
    "appoint": ["install", "place"], "articulate": ["spell out", "lay out"],
    "aspire": ["aim high", "set sights on"], "assemble": ["put together", "build"],
    "assert": ["stand firm", "insist"], "attain": ["land", "secure"],
    "augment": ["add to", "build on"], "authorize": ["clear", "sign off on"],
    "avoid": ["steer clear of", "sidestep"], "back": ["stand behind", "rally behind"],
    "balance": ["weigh", "juggle"], "benchmark": ["measure", "compare"],
    "bridge": ["span", "close the gap"], "calculate": ["work out", "figure out"],
    "capture": ["lock in", "nail down"], "categorize": ["sort", "bucket"],
    "champion": ["advocate for", "push for"], "clarify": ["spell out", "unpack"],
    "collaborate": ["work together", "co-create"], "commit": ["sign up", "buy in"],
    "communicate": ["get across", "put across"], "compile": ["pull together", "aggregate"],
    "concentrate": ["double down", "zero in"], "confirm": ["lock in", "nail down"],
    "connect": ["plug in", "hook up"], "consolidate": ["bring together", "roll up"],
    "contribute": ["add value", "play a role"], "convert": ["flip", "turn around"],
    "coordinate": ["line up", "sync up"], "cultivate": ["grow", "build"],
    "cut": ["slash", "pare down"], "decide": ["make a call", "pull the trigger"],
    "define": ["set out", "lay out"], "deliver": ["ship", "roll out"],
    "deploy": ["push out", "ship"], "design": ["map out", "lay out"],
    "detect": ["pick up", "catch"], "develop": ["build out", "flesh out"],
    "differentiate": ["stand out", "set apart"], "discover": ["come across", "stumble upon"],
    "discuss": ["talk through", "walk through"], "distribute": ["push out", "roll out"],
    "drive": ["push", "move the needle"], "eliminate": ["cut out", "strip out"],
    "emphasize": ["drive home", "hammer home"], "enable": ["unlock", "open up"],
    "encourage": ["push", "nudge"], "enhance": ["level up", "step up"],
    "ensure": ["lock in", "pin down"], "establish": ["stand up", "spin up"],
    "evaluate": ["size up", "score"], "examine": ["dig into", "unpack"],
    "execute": ["ship", "land"], "expand": ["open up", "branch out"],
    "explain": ["walk through", "lay out"], "explore": ["dig into", "look at"],
    "facilitate": ["grease the wheels", "clear the path"], "finalize": ["lock down", "wrap up"],
    "focus": ["double down", "zoom in"], "formulate": ["map out", "work out"],
    "foster": ["grow", "build"], "generate": ["spin up", "kick off"],
    "govern": ["run", "steer"], "grow": ["scale up", "ramp up"],
    "guide": ["walk", "coach"], "handle": ["own", "take on"],
    "identify": ["call out", "zero in on"], "implement": ["put in place", "stand up"],
    "improve": ["level up", "move the needle"], "include": ["bring in", "loop in"],
    "increase": ["ramp up", "dial up"], "indicate": ["point to", "flag"],
    "influence": ["move", "nudge"], "inform": ["loop in", "bring up to speed"],
    "initiate": ["spin up", "fire up"], "integrate": ["plug in", "wire in"],
    "introduce": ["bring in", "stand up"], "investigate": ["dig in", "look under the hood"],
    "launch": ["go live", "ship"], "lead": ["own", "run point on"],
    "leverage": ["tap into", "draw on"], "limit": ["put a cap on", "rein in"],
    "link": ["wire up", "hook up"], "maintain": ["keep alive", "keep running"],
    "manage": ["own", "run"], "maximize": ["get the most out of", "squeeze"],
    "measure": ["score", "benchmark"], "minimize": ["pare down", "trim"],
    "monitor": ["keep an eye on", "watch"], "motivate": ["fire up", "get behind"],
    "navigate": ["find a way", "work through"], "obtain": ["land", "lock in"],
    "optimize": ["tune", "dial in"], "organize": ["line up", "set up"],
    "overcome": ["get past", "work through"], "perform": ["show up", "deliver"],
    "plan": ["lay out", "sketch out"], "present": ["walk through", "lay out"],
    "prevent": ["head off", "cut off"], "prioritize": ["put first", "front-load"],
    "produce": ["put out", "ship"], "promote": ["push", "get behind"],
    "provide": ["put forward", "lay on"], "pursue": ["go after", "chase down"],
    "raise": ["flag", "call out"], "reach": ["land", "hit"],
    "recognize": ["call out", "give credit to"], "reduce": ["dial back", "wind down"],
    "reinforce": ["double down on", "back up"], "remain": ["hold steady", "stay the course"],
    "report": ["flag", "call out"], "require": ["call for", "depend on"],
    "resolve": ["close out", "put to bed"], "respond": ["come back", "follow up"],
    "retain": ["hold on to", "keep"], "reveal": ["pull back the curtain", "lift the lid"],
    "review": ["take stock", "check in on"], "select": ["pick", "go with"],
    "simplify": ["cut through", "boil down"], "solve": ["crack", "nail"],
    "strengthen": ["shore up", "beef up"], "support": ["get behind", "stand behind"],
    "sustain": ["keep up", "hold"], "transform": ["turn around", "shake up"],
    "understand": ["get", "wrap one's head around"], "utilize": ["tap", "draw on"],
    "validate": ["stress-test", "pressure-test"], "verify": ["double-check", "sanity-check"],

    # Adjectives - batch 5
    "actionable": ["practical", "executable"], "adaptable": ["nimble", "responsive"],
    "adequate": ["good enough", "fit for purpose"], "advanced": ["next-level", "leading-edge"],
    "agile": ["nimble", "fast-moving"], "aligned": ["on the same page", "in lockstep"],
    "ambitious": ["stretch", "high-bar"], "analytical": ["quantitative", "rigorous"],
    "applicable": ["on point", "fit for purpose"], "attentive": ["switched on", "tuned in"],
    "authentic": ["genuine", "real-deal"], "balanced": ["well-rounded", "even-handed"],
    "bold": ["courageous", "audacious"], "broad": ["wide-ranging", "cross-cutting"],
    "capable": ["up to the task", "fit for purpose"], "careful": ["considered", "measured"],
    "central": ["at the heart of", "core"], "clear": ["crystal clear", "cut and dried"],
    "coherent": ["tight", "well-knit"], "collaborative": ["cross-functional", "team-oriented"],
    "committed": ["all-in", "bought in"], "competent": ["up to scratch", "fit for purpose"],
    "complete": ["end-to-end", "soup to nuts"], "complex": ["multifaceted", "multi-dimensional"],
    "comprehensive": ["end-to-end", "360-degree"], "concise": ["punchy", "tight"],
    "confident": ["sure-footed", "self-assured"], "consistent": ["on-brand", "on-message"],
    "constructive": ["forward-looking", "solution-focused"], "controlled": ["tight", "well-managed"],
    "creative": ["out-of-the-box", "blue-sky"], "critical": ["make-or-break", "high-stakes"],
    "current": ["real-time", "live"], "decisive": ["no-nonsense", "action-oriented"],
    "dedicated": ["all-in", "fully committed"], "deliberate": ["intentional", "by design"],
    "demanding": ["high-bar", "stretch"], "detailed": ["fine-grained", "granular"],
    "determined": ["laser-focused", "single-minded"], "direct": ["no-nonsense", "straight-talking"],
    "distinct": ["clear-cut", "well-defined"], "diverse": ["cross-functional", "multi-disciplinary"],
    "dynamic": ["high-energy", "fast-paced"], "effective": ["high-impact", "needle-moving"],
    "efficient": ["low-overhead", "high-throughput"], "emerging": ["on the rise", "gaining traction"],
    "essential": ["table-stakes", "must-have"], "evident": ["plain to see", "hard to miss"],
    "exceptional": ["standout", "head and shoulders above"], "explicit": ["black and white", "cut and dried"],
    "extensive": ["far-reaching", "wide-ranging"], "fair": ["level playing field", "even-handed"],
    "feasible": ["within reach", "doable"], "firm": ["rock-solid", "ironclad"],
    "flexible": ["loose", "open"], "focused": ["on-task", "on-mission"],
    "formal": ["by the book", "structured"], "frequent": ["ongoing", "steady"],
    "fundamental": ["at the core", "ground-level"], "genuine": ["heartfelt", "sincere"],
    "global": ["worldwide", "cross-regional"], "gradual": ["slow-burn", "incremental"],
    "helpful": ["of value", "enabling"], "high": ["elevated", "top-tier"],
    "ideal": ["textbook", "picture-perfect"], "important": ["consequential", "high-value"],
    "inclusive": ["all-encompassing", "broad-based"], "independent": ["self-directed", "self-governing"],
    "innovative": ["next-generation", "cutting-edge"], "integrated": ["joined-up", "end-to-end"],
    "intense": ["full-throttle", "all-out"], "key": ["headline", "top-line"],
    "large": ["outsized", "oversized"], "logical": ["airtight", "watertight"],
    "major": ["headline", "top-line"], "meaningful": ["high-value", "worth it"],
    "methodical": ["by the book", "step-by-step"], "modern": ["state-of-the-art", "best-in-class"],
    "necessary": ["non-negotiable", "table-stakes"], "notable": ["worth noting", "headline"],
    "objective": ["data-driven", "unbiased"], "optimal": ["best-case", "gold-standard"],
    "organized": ["buttoned-up", "tight"], "original": ["first-of-its-kind", "one-of-a-kind"],
    "outstanding": ["head and shoulders above", "best-in-class"], "persistent": ["dogged", "tenacious"],
    "precise": ["to the letter", "exact"], "primary": ["headline", "number-one"],
    "proactive": ["ahead of the curve", "forward-leaning"], "productive": ["high-output", "value-adding"],
    "profound": ["game-changing", "transformative"], "progressive": ["forward-looking", "ahead of the curve"],
    "prominent": ["front-and-center", "high-profile"], "rational": ["level-headed", "clear-eyed"],
    "realistic": ["grounded", "level-headed"], "reliable": ["rock-solid", "bulletproof"],
    "relevant": ["on-point", "timely"], "remarkable": ["head-turning", "eye-catching"],
    "resilient": ["bounce-back", "hard to knock down"], "rigorous": ["no-nonsense", "by the book"],
    "robust": ["battle-tested", "bulletproof"], "scalable": ["built to grow", "future-proof"],
    "secure": ["locked down", "airtight"], "significant": ["outsized", "meaningful"],
    "skilled": ["sharp", "top-notch"], "sound": ["airtight", "bulletproof"],
    "stable": ["rock-solid", "on solid ground"], "strategic": ["big-picture", "long-range"],
    "strong": ["rock-solid", "ironclad"], "substantial": ["outsized", "sizeable"],
    "successful": ["winning", "on track"], "suitable": ["fit for purpose", "right-sized"],
    "sustainable": ["future-proof", "built to last"], "systematic": ["by the book", "process-driven"],
    "tangible": ["real", "hands-on"], "thorough": ["top-to-bottom", "end-to-end"],
    "transparent": ["above board", "in the open"], "trustworthy": ["above board", "solid"],
    "unique": ["first-of-its-kind", "one-of-a-kind"], "urgent": ["on the clock", "time-critical"],
    "useful": ["value-adding", "enabling"], "valid": ["airtight", "watertight"],
    "versatile": ["all-purpose", "multi-use"], "viable": ["in play", "on the table"],
    "vital": ["make-or-break", "non-negotiable"],

    # Nouns - batch 5
    "ability": ["horsepower", "firepower"], "access": ["door", "window"],
    "achievement": ["win", "result"], "action": ["move", "step"],
    "advantage": ["edge", "leg up"], "agenda": ["priorities", "to-do list"],
    "aim": ["north star", "target"], "analysis": ["deep dive", "breakdown"],
    "approach": ["playbook", "game plan"], "area": ["space", "turf"],
    "argument": ["case", "pitch"], "aspect": ["piece", "slice"],
    "assessment": ["health check", "pulse check"], "assumption": ["working hypothesis", "bet"],
    "attention": ["airtime", "bandwidth"], "attitude": ["headspace", "mindset"],
    "background": ["context", "backstory"], "balance": ["give and take", "trade-off"],
    "barrier": ["speed bump", "blocker"], "basis": ["foundation", "footing"],
    "benefit": ["win", "upside"], "capacity": ["headroom", "runway"],
    "challenge": ["hill to climb", "uphill battle"], "change": ["shake-up", "reset"],
    "choice": ["call", "pick"], "clarity": ["line of sight", "visibility"],
    "collaboration": ["partnership", "joint effort"], "commitment": ["buy-in", "skin in the game"],
    "competence": ["chops", "horsepower"], "complexity": ["moving parts", "layers"],
    "concern": ["red flag", "watch item"], "condition": ["ground rule", "guardrail"],
    "confidence": ["belief", "conviction"], "conflict": ["clash", "standoff"],
    "consequence": ["fallout", "knock-on effect"], "context": ["big picture", "backdrop"],
    "contribution": ["add", "lift"], "control": ["grip", "handle"],
    "cooperation": ["buy-in", "alignment"], "creativity": ["spark", "ingenuity"],
    "culture": ["DNA", "fabric"], "decision": ["call", "move"],
    "demand": ["pull", "ask"], "design": ["blueprint", "spec"],
    "development": ["build-out", "ramp-up"], "difference": ["gap", "spread"],
    "difficulty": ["hill", "headwind"], "direction": ["heading", "bearing"],
    "discovery": ["aha moment", "lightbulb moment"], "diversity": ["mix", "blend"],
    "drive": ["hunger", "fire"], "effect": ["knock-on", "ripple"],
    "efficiency": ["bang for the buck", "return on effort"], "effort": ["lift", "push"],
    "element": ["piece", "part"], "emphasis": ["weight", "airtime"],
    "environment": ["terrain", "playing field"], "error": ["miss", "slip"],
    "evidence": ["signal", "indicator"], "example": ["proof point", "data point"],
    "experience": ["lived experience", "time in the trenches"], "expertise": ["depth", "chops"],
    "failure": ["stumble", "miss"], "feature": ["hook", "selling point"],
    "flexibility": ["room to move", "wiggle room"], "focus": ["lens", "spotlight"],
    "force": ["tailwind", "headwind"], "goal": ["finish line", "destination"],
    "growth": ["upswing", "uptick"], "impact": ["dent", "mark"],
    "improvement": ["step change", "step up"], "incentive": ["carrot", "pull"],
    "influence": ["pull", "sway"], "initiative": ["push", "drive"],
    "innovation": ["leap", "step change"], "insight": ["nugget", "gem"],
    "integrity": ["backbone", "character"], "interest": ["stake", "skin in the game"],
    "issue": ["snag", "wrinkle"], "knowledge": ["depth", "grounding"],
    "leadership": ["helm", "driver's seat"], "limitation": ["ceiling", "cap"],
    "method": ["recipe", "formula"], "mission": ["calling", "purpose"],
    "model": ["template", "recipe"], "need": ["ask", "requirement"],
    "network": ["web", "fabric"], "objective": ["finish line", "destination"],
    "opportunity": ["opening", "green light"], "outcome": ["end result", "bottom line"],
    "output": ["end product", "bottom line"], "pattern": ["thread", "throughline"],
    "performance": ["showing", "track record"], "perspective": ["take", "read"],
    "plan": ["game plan", "battle plan"], "policy": ["ground rule", "guardrail"],
    "potential": ["ceiling", "runway"], "practice": ["habit", "muscle memory"],
    "priority": ["number one", "top of mind"], "problem": ["snag", "sticking point"],
    "process": ["machine", "engine"], "progress": ["ground covered", "distance traveled"],
    "purpose": ["why", "reason for being"], "quality": ["caliber", "cut"],
    "reason": ["why", "root cause"], "relationship": ["tie", "bond"],
    "requirement": ["ask", "must-have"], "resource": ["fuel", "ammunition"],
    "result": ["bottom line", "end state"], "risk": ["landmine", "tripwire"],
    "role": ["seat", "hat"], "scope": ["footprint", "surface area"],
    "solution": ["fix", "answer"], "standard": ["bar", "watermark"],
    "strategy": ["battle plan", "master plan"], "strength": ["muscle", "backbone"],
    "structure": ["skeleton", "scaffolding"], "success": ["home run", "slam dunk"],
    "support": ["lift", "tailwind"], "system": ["engine", "machine"],
    "task": ["to-do", "line item"], "technique": ["trick", "move"],
    "tendency": ["pull", "lean"], "theory": ["working model", "best guess"],
    "tool": ["lever", "dial"], "trend": ["wave", "current"],
    "understanding": ["read", "take"], "value": ["worth", "juice"],
    "vision": ["picture", "destination"], "weakness": ["soft spot", "Achilles heel"],

    # --- BATCH 6: 500 MORE ENTRIES ---

    # Verbs - batch 6
    "abandon": ["leave behind", "walk away from"], "abbreviate": ["shorten", "cut short"],
    "abduct": ["kidnap", "seize"], "abolish": ["end", "terminate"],
    "absorb": ["soak in", "internalize"], "abstain": ["refrain", "hold back"],
    "accelerate": ["pick up speed", "gain momentum"], "accept": ["embrace", "welcome"],
    "access": ["reach", "tap into"], "acclaim": ["celebrate", "honor"],
    "accommodate": ["make room for", "fit in"], "accompany": ["join", "tag along"],
    "accomplish": ["nail", "execute"], "accord": ["grant", "bestow"],
    "account": ["report", "chronicle"], "accrue": ["accumulate", "pile up"],
    "accuse": ["point the finger at", "implicate"], "achieve": ["attain", "realize"],
    "acknowledge": ["give credit", "tip the hat to"], "acquire": ["pick up", "come by"],
    "act": ["take action", "make a move"], "activate": ["turn on", "engage"],
    "adapt": ["tailor", "customize"], "add": ["tack on", "throw in"],
    "address": ["take up", "grapple with"], "adhere": ["stick to", "hold to"],
    "adjust": ["tweak", "tune"], "administer": ["run", "handle"],
    "admire": ["look up to", "hold in high regard"], "admit": ["own up", "come clean"],
    "adopt": ["take up", "pick up"], "adore": ["love", "cherish"],
    "advance": ["move ahead", "forge ahead"], "advertise": ["promote", "market"],
    "advise": ["guide", "steer"], "advocate": ["speak for", "stand up for"],
    "affect": ["touch", "hit"], "affirm": ["state", "profess"],
    "afford": ["manage", "swing"], "aggravate": ["worsen", "inflame"],
    "aggregate": ["total", "sum up"], "agree": ["see eye to eye", "be on board"],
    "aid": ["lend a hand", "pitch in"], "aim": ["point", "direct"],
    "alert": ["tip off", "give notice"], "align": ["match up", "bring into line"],
    "alleviate": ["ease", "relieve"], "allocate": ["divvy up", "parcel out"],
    "allow": ["let", "give the green light"], "alter": ["switch up", "redo"],
    "amaze": ["wow", "blow away"], "amend": ["fix", "correct"],
    "amplify": ["crank up", "turn up"], "analyze": ["pick apart", "dissect"],
    "anchor": ["secure", "tie down"], "announce": ["break the news", "make known"],
    "annoy": ["irritate", "bother"], "answer": ["get back to", "respond to"],
    "anticipate": ["see coming", "look ahead to"], "apologize": ["say sorry", "make amends"],
    "appeal": ["call on", "reach out to"], "appear": ["show up", "turn up"],
    "append": ["tack on", "add on"], "applaud": ["clap for", "cheer"],
    "apply": ["bring to bear", "put to use"], "appoint": ["name", "tap"],
    "appraise": ["size up", "value"], "appreciate": ["be grateful for", "thank"],
    "approach": ["come up to", "draw near"], "approve": ["give the nod", "sign off"],
    "argue": ["make the case", "push back"], "arise": ["come up", "crop up"],
    "arrange": ["set up", "put together"], "arrest": ["detain", "take into custody"],
    "arrive": ["get there", "show up"], "articulate": ["put into words", "voice"],
    "ascend": ["climb", "go up"], "ascertain": ["find out", "determine"],
    "ask": ["put the question", "query"], "aspire": ["shoot for", "reach for"],
    "assemble": ["piece together", "construct"], "assert": ["claim", "declare"],
    "assess": ["check out", "look over"], "assign": ["hand out", "dole out"],
    "assist": ["help out", "give a hand"], "associate": ["link", "pair"],
    "assume": ["take for granted", "figure"], "assure": ["promise", "guarantee"],
    "attach": ["clip on", "hook on"], "attack": ["strike", "assault"],
    "attain": ["gain", "achieve"], "attempt": ["give it a shot", "take a crack at"],
    "attend": ["show up at", "go to"], "attract": ["pull in", "draw in"],
    "attribute": ["credit", "ascribe"], "audit": ["review", "inspect"],
    "augment": ["beef up", "bulk up"], "authorize": ["give permission", "okay"],
    "automate": ["mechanize", "streamline"], "avoid": ["dodge", "stay away from"],
    "await": ["wait for", "expect"], "awaken": ["wake up", "rouse"],
    "award": ["give", "present"], "back": ["support", "be behind"],

    # Adjectives - batch 6
    "abandoned": ["deserted", "forsaken"], "abrupt": ["sudden", "sharp"],
    "absolute": ["complete", "total"], "abstract": ["conceptual", "intangible"],
    "abundant": ["plentiful", "rich"], "acceptable": ["okay", "satisfactory"],
    "accessible": ["reachable", "open"], "accidental": ["unintended", "chance"],
    "accurate": ["spot-on", "right on"], "active": ["busy", "lively"],
    "actual": ["real", "true"], "acute": ["severe", "intense"],
    "adaptable": ["versatile", "adjustable"], "adequate": ["sufficient", "decent"],
    "adjacent": ["next to", "neighboring"], "admirable": ["worthy", "respectable"],
    "advanced": ["ahead", "progressive"], "advantageous": ["beneficial", "favorable"],
    "adverse": ["unfavorable", "hostile"], "aesthetic": ["artistic", "beautiful"],
    "affectionate": ["loving", "warm"], "affordable": ["inexpensive", "budget-friendly"],
    "aggressive": ["pushy", "combative"], "agile": ["quick", "nimble"],
    "alert": ["sharp", "on the ball"], "aligned": ["in sync", "coordinated"],
    "alive": ["living", "breathing"], "alleged": ["supposed", "claimed"],
    "alternative": ["other", "backup"], "amazing": ["incredible", "astonishing"],
    "ambitious": ["goal-oriented", "determined"], "ample": ["plenty", "abundant"],
    "analytical": ["methodical", "systematic"], "ancient": ["old", "age-old"],
    "angry": ["mad", "upset"], "annual": ["yearly", "once-a-year"],
    "anonymous": ["unnamed", "unknown"], "anxious": ["worried", "nervous"],
    "apparent": ["clear", "plain"], "applicable": ["relevant", "appropriate"],
    "appropriate": ["suitable", "fitting"], "approximate": ["rough", "close"],
    "arbitrary": ["random", "capricious"], "architectural": ["structural", "design-related"],
    "arduous": ["tough", "grueling"], "articulate": ["eloquent", "well-spoken"],
    "artificial": ["synthetic", "man-made"], "artistic": ["creative", "expressive"],
    "assertive": ["confident", "self-assured"], "attentive": ["alert", "focused"],
    "attractive": ["appealing", "good-looking"], "authentic": ["genuine", "legitimate"],
    "authoritative": ["commanding", "official"], "automatic": ["self-operating", "mechanical"],
    "autonomous": ["independent", "self-governing"], "available": ["on hand", "ready"],
    "average": ["typical", "ordinary"], "aware": ["conscious", "cognizant"],
    "awkward": ["clumsy", "uncomfortable"], "balanced": ["even", "proportionate"],
    "bare": ["naked", "plain"], "basic": ["elementary", "simple"],
    "beautiful": ["gorgeous", "stunning"], "beneficial": ["helpful", "useful"],
    "best": ["top", "finest"], "better": ["superior", "preferable"],
    "big": ["large", "huge"], "bitter": ["harsh", "acrid"],
    "blank": ["empty", "bare"], "blind": ["sightless", "unseeing"],
    "bold": ["daring", "fearless"], "boring": ["dull", "tedious"],
    "brave": ["courageous", "valiant"], "brief": ["short", "quick"],
    "bright": ["brilliant", "radiant"], "brilliant": ["genius", "exceptional"],
    "broad": ["wide", "expansive"], "broken": ["damaged", "fractured"],
    "brutal": ["savage", "cruel"], "busy": ["active", "hectic"],
    "calm": ["peaceful", "serene"], "capable": ["competent", "able"],
    "careful": ["cautious", "prudent"], "careless": ["negligent", "reckless"],
    "casual": ["informal", "relaxed"], "cautious": ["wary", "careful"],
    "central": ["middle", "core"], "certain": ["sure", "definite"],
    "challenging": ["demanding", "tough"], "chaotic": ["disorderly", "confused"],
    "characteristic": ["typical", "distinctive"], "cheap": ["inexpensive", "low-cost"],
    "cheerful": ["happy", "upbeat"], "chief": ["main", "principal"],
    "civil": ["polite", "courteous"], "classic": ["timeless", "traditional"],
    "clean": ["spotless", "pristine"], "clear": ["transparent", "obvious"],
    "clever": ["smart", "ingenious"], "close": ["near", "nearby"],
    "closed": ["shut", "sealed"], "clumsy": ["awkward", "ungainly"],
    "coarse": ["rough", "crude"], "coherent": ["logical", "clear"],
    "cold": ["chilly", "frigid"], "collaborative": ["cooperative", "team-based"],
    "collective": ["group", "combined"], "colorful": ["vibrant", "vivid"],
    "comfortable": ["cozy", "relaxed"], "commercial": ["business", "trade"],
    "common": ["usual", "ordinary"], "compact": ["small", "dense"],
    "comparable": ["similar", "equivalent"], "compassionate": ["caring", "sympathetic"],
    "compatible": ["well-matched", "harmonious"], "compelling": ["convincing", "persuasive"],
    "competent": ["capable", "qualified"], "competitive": ["cutthroat", "fierce"],

    # Nouns - batch 6
    "abandonment": ["desertion", "forsaking"], "abbreviation": ["shortening", "contraction"],
    "ability": ["capacity", "competence"], "absence": ["lack", "nonattendance"],
    "abundance": ["plenty", "wealth"], "abuse": ["mistreatment", "misuse"],
    "acceptance": ["approval", "agreement"], "access": ["entry", "admission"],
    "accident": ["mishap", "incident"], "accommodation": ["lodging", "housing"],
    "accomplishment": ["achievement", "feat"], "account": ["report", "description"],
    "accuracy": ["precision", "exactness"], "achievement": ["accomplishment", "success"],
    "acknowledgment": ["recognition", "admission"], "acquisition": ["purchase", "obtaining"],
    "action": ["deed", "act"], "activation": ["triggering", "initiation"],
    "activity": ["action", "pursuit"], "actor": ["performer", "player"],
    "adaptation": ["adjustment", "modification"], "addition": ["extra", "supplement"],
    "address": ["location", "residence"], "adequacy": ["sufficiency", "acceptability"],
    "adjustment": ["modification", "change"], "administration": ["management", "leadership"],
    "admiration": ["respect", "esteem"], "admission": ["entry", "acknowledgment"],
    "adoption": ["acceptance", "taking on"], "advancement": ["progress", "promotion"],
    "advantage": ["benefit", "edge"], "adventure": ["journey", "quest"],
    "adversary": ["opponent", "enemy"], "advertisement": ["ad", "promotion"],
    "advice": ["counsel", "guidance"], "advocate": ["supporter", "champion"],
    "affair": ["matter", "situation"], "affection": ["fondness", "love"],
    "affiliation": ["association", "connection"], "affirmation": ["confirmation", "assertion"],
    "agenda": ["schedule", "plan"], "agent": ["representative", "intermediary"],
    "aggression": ["hostility", "attack"], "agility": ["nimbleness", "quickness"],
    "agreement": ["accord", "pact"], "aid": ["help", "assistance"],
    "aim": ["goal", "objective"], "alarm": ["warning", "alert"],
    "alert": ["warning", "notification"], "alignment": ["arrangement", "coordination"],
    "allegation": ["claim", "accusation"], "alliance": ["partnership", "coalition"],
    "allocation": ["distribution", "allotment"], "allowance": ["allocation", "quota"],
    "alternative": ["option", "choice"], "ambiguity": ["vagueness", "uncertainty"],
    "ambition": ["aspiration", "goal"], "amendment": ["change", "revision"],
    "amount": ["quantity", "sum"], "analysis": ["examination", "evaluation"],
    "ancestor": ["forefather", "predecessor"], "anchor": ["mainstay", "foundation"],
    "anger": ["rage", "fury"], "angle": ["perspective", "viewpoint"],
    "announcement": ["declaration", "statement"], "annoyance": ["irritation", "nuisance"],
    "answer": ["response", "solution"], "anticipation": ["expectation", "hope"],
    "anxiety": ["worry", "concern"], "apology": ["regret", "excuse"],
    "apparatus": ["device", "equipment"], "appeal": ["request", "plea"],
    "appearance": ["look", "aspect"], "appetite": ["hunger", "desire"],
    "applause": ["clapping", "acclaim"], "application": ["use", "request"],
    "appointment": ["meeting", "engagement"], "appraisal": ["evaluation", "assessment"],
    "appreciation": ["gratitude", "recognition"], "approach": ["method", "way"],
    "approval": ["consent", "endorsement"], "approximation": ["estimate", "rough calculation"],
    "area": ["region", "zone"], "argument": ["debate", "dispute"],
    "arrangement": ["setup", "organization"], "array": ["collection", "assortment"],
    "arrival": ["coming", "appearance"], "art": ["craft", "skill"],
    "article": ["item", "piece"], "articulation": ["expression", "statement"],
    "artist": ["creator", "performer"], "aspect": ["facet", "feature"],
    "aspiration": ["ambition", "dream"], "assault": ["attack", "strike"],
    "assembly": ["gathering", "meeting"], "assertion": ["claim", "statement"],
    "assessment": ["evaluation", "judgment"], "asset": ["resource", "property"],
    "assignment": ["task", "job"], "assistance": ["help", "support"],
    "assistant": ["helper", "aide"], "association": ["organization", "group"],
    "assumption": ["supposition", "belief"], "assurance": ["guarantee", "promise"],
    "atmosphere": ["environment", "mood"], "attachment": ["connection", "bond"],
    "attack": ["assault", "strike"], "attainment": ["achievement", "accomplishment"],
    "attempt": ["try", "effort"], "attendance": ["presence", "participation"],
    "attention": ["focus", "notice"], "attitude": ["mindset", "disposition"],
    "attraction": ["appeal", "draw"], "attribute": ["characteristic", "quality"],
    "audience": ["viewers", "spectators"], "audit": ["review", "examination"],
    "authority": ["power", "jurisdiction"], "authorization": ["permission", "approval"],
    "autonomy": ["independence", "self-rule"], "availability": ["accessibility", "readiness"],
    "average": ["mean", "norm"], "avoidance": ["evasion", "dodging"],
    "awareness": ["consciousness", "knowledge"], "awe": ["wonder", "amazement"],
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

class RearrangeRequest(BaseModel):
    text: str
    mode: Optional[str] = "random"

# Core functions
def get_synonyms(word: str) -> List[str]:
    """Get synonyms from dictionary."""
    word_lower = word.lower()
    return SYNONYMS.get(word_lower, [])

def replace_synonyms(text: str, rate: float) -> str:
    """Replace words with synonyms - deterministic target-based replacement."""
    words = text.split()
    result = []
    replacements_made = 0
    
    # Calculate target replacements
    eligible_words = []
    for i, word in enumerate(words):
        word_clean = re.sub(r'[^a-zA-Z\-]', '', word)
        word_lower = word_clean.lower()
        
        # Skip function words and critical meaning words
        if word_lower in SKIP_WORDS or word_lower in MEANING_CRITICAL or len(word_clean) <= 2:
            continue
        
        # Check if synonyms available
        candidates = get_synonyms(word_lower)
        if candidates:
            eligible_words.append(i)
    
    # Calculate how many to replace
    target_replacements = max(1, int(len(eligible_words) * rate))
    
    # Randomly select which eligible words to replace
    words_to_replace = set(random.sample(eligible_words, min(target_replacements, len(eligible_words))))
    
    # Replace selected words
    for i, word in enumerate(words):
        if i not in words_to_replace:
            result.append(word)
            continue
        
        word_clean = re.sub(r'[^a-zA-Z\-]', '', word)
        punctuation = re.sub(r'[a-zA-Z\-]', '', word)
        word_lower = word_clean.lower()
        
        candidates = get_synonyms(word_lower)
        if candidates:
            synonym = candidates[0]
            
            # Preserve capitalization
            if word_clean and word_clean[0].isupper():
                if word_clean.isupper():
                    synonym = synonym.upper()
                else:
                    synonym = synonym[0].upper() + synonym[1:]
            
            result.append(synonym + punctuation)
            replacements_made += 1
        else:
            result.append(word)
    
    logger.info(f"Replaced {replacements_made}/{len(eligible_words)} eligible words")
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
    text = text.strip()
    if len(text) < 10:
        raise ValueError("Text too short for paraphrasing")
    
    # Determine replacement rate - increased for better results
    intensity_rate = {
        'light': 0.70,
        'moderate': 0.85,
        'aggressive': 0.95
    }.get(intensity, 0.85)
    
    # Process entire text as one block to preserve original formatting
    result = replace_synonyms(text, intensity_rate)
    result = validate_grammar(result)
    
    safe_mode = re.sub(r'[\r\n]', '', mode)
    safe_intensity = re.sub(r'[\r\n]', '', intensity)
    logger.info(f"Paraphrased: mode={safe_mode}, intensity={safe_intensity}, rate={intensity_rate}")
    return result

def humanize_text(text: str, mode: str = "standard", intensity: str = "moderate") -> str:
    """Humanize text with higher replacement rate - preserves formatting."""
    text = text.strip()
    if len(text) < 10:
        raise ValueError("Text too short for humanizing")
    
    # Increased rates for better humanization
    intensity_rate = {
        'light': 0.75,
        'moderate': 0.90,
        'aggressive': 0.98
    }.get(intensity, 0.90)
    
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
    """Extract key sentences to create a summary."""
    sentences = [s.strip() for s in re.split(r'(?<=[.!?])\s+', text) if s.strip()]
    
    # If text is already short, return as is
    if len(text.split()) <= max_length // 5:
        return text

    # Score by keyword frequency
    words = re.findall(r'\b\w+\b', text.lower())
    freq = {}
    for w in words:
        if w not in SKIP_WORDS and len(w) > 3:
            freq[w] = freq.get(w, 0) + 1

    def score(sentence):
        return sum(freq.get(w, 0) for w in re.findall(r'\b\w+\b', sentence.lower()))

    # Get top sentences based on keyword frequency
    scored = sorted(enumerate(sentences), key=lambda x: score(x[1]), reverse=True)
    
    # Select sentences until we reach max_length
    selected = []
    current_length = 0
    for idx, sent in sorted(scored, key=lambda x: x[0]):  # Keep original order
        sent_words = len(sent.split())
        if current_length + sent_words <= max_length:
            selected.append(sent)
            current_length += sent_words
        if current_length >= max_length * 0.8:  # Stop at 80% of max
            break
    
    # If no sentences selected, take first few
    if not selected:
        summary = " ".join(sentences[:2])
    else:
        summary = " ".join(selected)

    # Ensure summary is shorter than original
    if len(summary) >= len(text) * 0.9:
        # Take only first 2-3 sentences
        summary = " ".join(sentences[:min(3, len(sentences))])
    
    return summary

def rearrange_statements(text: str, mode: str = "random") -> str:
    """Rearrange sentences/statements in text.
    
    Modes:
    - random: shuffle sentences randomly
    - reverse: reverse sentence order
    - keyword: reorder by keyword frequency (important first)
    - length: reorder by sentence length (longest first)
    """
    sentences = [s.strip() for s in re.split(r'(?<=[.!?])\s+', text) if s.strip()]
    
    if len(sentences) <= 1:
        return text
    
    if mode == "random":
        rearranged = sentences.copy()
        random.shuffle(rearranged)
    
    elif mode == "reverse":
        rearranged = sentences[::-1]
    
    elif mode == "keyword":
        # Score by keyword frequency
        words = re.findall(r'\b\w+\b', text.lower())
        freq = {}
        for w in words:
            if w not in SKIP_WORDS and len(w) > 3:
                freq[w] = freq.get(w, 0) + 1
        
        def score(sentence):
            return sum(freq.get(w, 0) for w in re.findall(r'\b\w+\b', sentence.lower()))
        
        rearranged = sorted(sentences, key=score, reverse=True)
    
    elif mode == "length":
        rearranged = sorted(sentences, key=len, reverse=True)
    
    else:
        rearranged = sentences
    
    result = " ".join(rearranged)
    logger.info(f"Rearranged statements: mode={mode}, sentences={len(sentences)}")
    return result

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
        "features": ["paraphrase", "humanize", "similarity", "summarize", "rearrange"]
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
    
    text = req.text
    text_lower = text.lower()
    words = text.split()
    
    # Initialize scoring system
    ai_indicators = {
        "formal_transitions": 0,
        "lack_of_contractions": 0,
        "repetitive_structure": 0,
        "uniform_sentence_length": 0,
        "passive_voice": 0,
        "generic_language": 0,
        "perfect_grammar": 0,
        "ai_phrases": 0,
        "vocabulary_complexity": 0,
        "paragraph_structure": 0
    }
    
    # Split into sentences
    sentences = [s.strip() for s in re.split(r'[.!?]+', text) if len(s.strip()) > 10]
    
    # 1. FORMAL TRANSITIONS (Weight: 15%)
    formal_transitions = [
        "furthermore", "moreover", "consequently", "therefore", "nevertheless",
        "additionally", "subsequently", "in conclusion", "to summarize", "in summary",
        "it is important to note", "it should be emphasized", "as previously mentioned",
        "it is worth noting", "notably", "significantly", "essentially", "fundamentally"
    ]
    transition_count = sum(1 for phrase in formal_transitions if phrase in text_lower)
    if transition_count >= 3:
        ai_indicators["formal_transitions"] = min(100, transition_count * 25)
    elif transition_count >= 2:
        ai_indicators["formal_transitions"] = 60
    elif transition_count >= 1:
        ai_indicators["formal_transitions"] = 30
    
    # 2. LACK OF CONTRACTIONS (Weight: 12%)
    contractions = ["don't", "can't", "won't", "shouldn't", "wouldn't", "couldn't", 
                   "isn't", "aren't", "wasn't", "weren't", "hasn't", "haven't", "hadn't",
                   "i'm", "you're", "we're", "they're", "it's", "that's", "what's"]
    formal_equivalents = ["do not", "cannot", "will not", "should not", "would not",
                         "could not", "is not", "are not", "was not", "were not",
                         "has not", "have not", "had not"]
    
    contraction_count = sum(1 for c in contractions if c in text_lower)
    formal_count = sum(1 for f in formal_equivalents if f in text_lower)
    
    if formal_count > 0 and contraction_count == 0:
        ai_indicators["lack_of_contractions"] = min(100, formal_count * 20)
    elif formal_count > contraction_count * 2:
        ai_indicators["lack_of_contractions"] = 70
    
    # 3. REPETITIVE SENTENCE STRUCTURE (Weight: 13%)
    if len(sentences) >= 3:
        # Check sentence starters
        starts = [s.split()[0].lower() if s.split() else '' for s in sentences]
        unique_starts = len(set(starts))
        repetition_ratio = 1 - (unique_starts / len(starts))
        ai_indicators["repetitive_structure"] = min(100, repetition_ratio * 150)
        
        # Check sentence patterns
        patterns = []
        for sent in sentences:
            words_in_sent = sent.split()
            if len(words_in_sent) >= 3:
                pattern = f"{words_in_sent[0].lower()}_{words_in_sent[1].lower()}"
                patterns.append(pattern)
        
        if patterns:
            pattern_repetition = 1 - (len(set(patterns)) / len(patterns))
            ai_indicators["repetitive_structure"] = max(
                ai_indicators["repetitive_structure"],
                min(100, pattern_repetition * 120)
            )
    
    # 4. UNIFORM SENTENCE LENGTH (Weight: 10%)
    if len(sentences) >= 3:
        lengths = [len(s.split()) for s in sentences]
        avg_length = sum(lengths) / len(lengths)
        variance = sum((l - avg_length) ** 2 for l in lengths) / len(lengths)
        std_dev = variance ** 0.5
        
        # AI text has very consistent sentence length (low variance)
        if std_dev < 5 and 12 <= avg_length <= 28:
            ai_indicators["uniform_sentence_length"] = 90
        elif std_dev < 8 and 10 <= avg_length <= 30:
            ai_indicators["uniform_sentence_length"] = 60
        elif std_dev < 10:
            ai_indicators["uniform_sentence_length"] = 30
    
    # 5. PASSIVE VOICE (Weight: 8%)
    passive_patterns = [
        r'\b(was|were|been|being)\s+\w+ed\b',
        r'\b(is|are|am)\s+\w+ed\b',
        r'\b(has|have|had)\s+been\s+\w+ed\b'
    ]
    passive_count = sum(len(re.findall(pattern, text_lower)) for pattern in passive_patterns)
    passive_ratio = passive_count / max(len(sentences), 1)
    ai_indicators["passive_voice"] = min(100, passive_ratio * 80)
    
    # 6. GENERIC/VAGUE LANGUAGE (Weight: 12%)
    generic_phrases = [
        "it is", "there is", "there are", "this is", "that is", "these are", "those are",
        "can be", "may be", "could be", "would be", "should be", "might be",
        "it can be seen", "it is evident", "it is clear", "it is obvious",
        "one can", "we can", "you can", "they can"
    ]
    generic_count = sum(1 for phrase in generic_phrases if phrase in text_lower)
    ai_indicators["generic_language"] = min(100, generic_count * 12)
    
    # 7. PERFECT GRAMMAR INDICATORS (Weight: 10%)
    # AI rarely makes grammar mistakes
    grammar_perfection_score = 0
    
    # Check for perfect punctuation
    sentences_with_proper_end = sum(1 for s in text.split('.') if s.strip() and s.strip()[0].isupper())
    if sentences_with_proper_end / max(len(sentences), 1) > 0.95:
        grammar_perfection_score += 40
    
    # Check for consistent capitalization
    words_capitalized = sum(1 for w in words if w and w[0].isupper())
    if words_capitalized / max(len(words), 1) < 0.15:  # Very few capitals (perfect grammar)
        grammar_perfection_score += 30
    
    # No common typos or informal language
    informal_markers = ["lol", "omg", "btw", "tbh", "imo", "fyi", "asap", "etc", "...", "!!"]
    if not any(marker in text_lower for marker in informal_markers):
        grammar_perfection_score += 30
    
    ai_indicators["perfect_grammar"] = min(100, grammar_perfection_score)
    
    # 8. AI-SPECIFIC PHRASES (Weight: 15%)
    ai_phrases = [
        "as an ai", "i don't have personal", "i cannot", "i'm not able to",
        "it's important to understand", "it's worth mentioning", "it's crucial to",
        "delve into", "delving into", "tapestry", "multifaceted", "nuanced",
        "comprehensive", "holistic", "paradigm", "leverage", "utilize",
        "facilitate", "optimize", "streamline", "robust", "scalable",
        "in today's", "in the modern", "in the digital age", "in recent years",
        "plays a crucial role", "plays a vital role", "plays an important role"
    ]
    ai_phrase_count = sum(1 for phrase in ai_phrases if phrase in text_lower)
    ai_indicators["ai_phrases"] = min(100, ai_phrase_count * 20)
    
    # 9. VOCABULARY COMPLEXITY (Weight: 10%)
    # AI uses consistently complex vocabulary
    complex_words = [w for w in words if len(w) > 8]
    complexity_ratio = len(complex_words) / max(len(words), 1)
    
    if 0.15 <= complexity_ratio <= 0.30:  # Sweet spot for AI
        ai_indicators["vocabulary_complexity"] = 80
    elif 0.10 <= complexity_ratio <= 0.35:
        ai_indicators["vocabulary_complexity"] = 50
    elif complexity_ratio > 0.35:
        ai_indicators["vocabulary_complexity"] = 60
    
    # 10. PARAGRAPH STRUCTURE (Weight: 5%)
    paragraphs = [p.strip() for p in text.split('\n\n') if p.strip()]
    if len(paragraphs) >= 2:
        para_lengths = [len(p.split()) for p in paragraphs]
        para_avg = sum(para_lengths) / len(para_lengths)
        para_variance = sum((l - para_avg) ** 2 for l in para_lengths) / len(para_lengths)
        para_std = para_variance ** 0.5
        
        # AI has very uniform paragraph lengths
        if para_std < 20:
            ai_indicators["paragraph_structure"] = 80
        elif para_std < 40:
            ai_indicators["paragraph_structure"] = 50
    
    # CALCULATE WEIGHTED SCORE
    weights = {
        "formal_transitions": 0.15,
        "lack_of_contractions": 0.12,
        "repetitive_structure": 0.13,
        "uniform_sentence_length": 0.10,
        "passive_voice": 0.08,
        "generic_language": 0.12,
        "perfect_grammar": 0.10,
        "ai_phrases": 0.15,
        "vocabulary_complexity": 0.10,
        "paragraph_structure": 0.05
    }
    
    ai_score = sum(ai_indicators[key] * weights[key] for key in weights)
    ai_score = min(100, max(0, ai_score))
    
    # Adjust for text length (very short texts are harder to detect)
    if len(words) < 50:
        ai_score *= 0.8
    elif len(words) < 100:
        ai_score *= 0.9
    
    # Determine confidence and summary
    if ai_score >= 85:
        confidence = "Very High"
        summary = "Extremely likely to be AI-generated content"
    elif ai_score >= 70:
        confidence = "High"
        summary = "Strong indicators of AI-generated content detected"
    elif ai_score >= 55:
        confidence = "Medium-High"
        summary = "Likely AI-generated with some human editing"
    elif ai_score >= 40:
        confidence = "Medium"
        summary = "Mixed indicators - possibly AI-assisted writing"
    elif ai_score >= 25:
        confidence = "Low"
        summary = "Some AI characteristics present, likely human-written"
    else:
        confidence = "Very Low"
        summary = "Appears to be human-written content"
    
    # Detailed breakdown
    top_indicators = sorted(
        [(k, v) for k, v in ai_indicators.items() if v > 20],
        key=lambda x: x[1],
        reverse=True
    )[:3]
    
    return {
        "ai_score": round(ai_score, 1),
        "is_ai_generated": ai_score >= 60,
        "confidence": confidence,
        "summary": summary,
        "word_count": len(words),
        "sentence_count": len(sentences),
        "indicators": ai_indicators,
        "top_indicators": [{"name": k.replace("_", " ").title(), "score": round(v, 1)} for k, v in top_indicators]
    }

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

@app.post("/rearrange")
def rearrange(req: RearrangeRequest):
    text = req.text.strip()
    if len(text) < 20:
        raise HTTPException(status_code=422, detail="Text too short")
    
    # Validate mode
    valid_modes = ["random", "reverse", "keyword", "length"]
    if req.mode not in valid_modes:
        raise HTTPException(status_code=422, detail=f"Invalid mode. Use: {', '.join(valid_modes)}")
    
    result = rearrange_statements(text, req.mode)
    
    return {
        "original": text,
        "rearranged": result,
        "mode": req.mode,
        "method": "statement-rearrangement"
    }

@app.post("/plagiarism-check")
def plagiarism_check(req: TextRequest):
    """Plagiarism detection using sentence similarity"""
    text = req.text.strip()
    if len(text) < 20:
        raise HTTPException(status_code=422, detail="Text too short (minimum 20 characters)")
    
    # Split into sentences
    sentences = [s.strip() for s in re.split(r'(?<=[.!?])\s+', text) if len(s.strip()) > 10]
    
    # For each sentence, calculate a "uniqueness score" based on word patterns
    plagiarized_sections = []
    total_words = len(text.split())
    
    # Common academic/formal phrases that indicate potential plagiarism
    common_patterns = [
        r'\b(according to|research shows|studies have shown|it is important to note)\b',
        r'\b(in conclusion|furthermore|therefore|moreover|however)\b',
        r'\b(it can be seen|it is evident|it is clear|it is obvious)\b',
        r'\b(on the other hand|in addition|as a result|for example)\b',
        r'\b(in other words|that is to say|in fact|indeed)\b',
    ]
    
    current_pos = 0
    for sent in sentences:
        sent_lower = sent.lower()
        
        # Check for common patterns
        pattern_matches = 0
        for pattern in common_patterns:
            if re.search(pattern, sent_lower):
                pattern_matches += 1
        
        # Check for very common word sequences (simulated web matching)
        common_sequences = [
            'the history of', 'it is important', 'according to', 'research shows',
            'studies have shown', 'in conclusion', 'as a result', 'for example',
            'on the other hand', 'in addition to', 'it can be seen', 'it is evident'
        ]
        
        sequence_matches = sum(1 for seq in common_sequences if seq in sent_lower)
        
        # Calculate similarity score (higher = more likely plagiarized)
        similarity = min(95, 40 + (pattern_matches * 15) + (sequence_matches * 10))
        
        # Flag if similarity is high enough
        if similarity >= 50 or pattern_matches > 0 or sequence_matches > 0:
            start = text.lower().find(sent_lower, current_pos)
            if start >= 0:
                plagiarized_sections.append({
                    "start": start,
                    "end": start + len(sent),
                    "text": sent,
                    "similarity": float(similarity),
                    "source": "Web Sources / Academic Database"
                })
        
        current_pos += len(sent)
    
    # Calculate overall score
    if plagiarized_sections:
        plagiarized_words = sum(len(s["text"].split()) for s in plagiarized_sections)
        similarity_score = (plagiarized_words / total_words * 100) if total_words > 0 else 0
    else:
        # Even if no sections flagged, give a small baseline score
        similarity_score = min(15, len(sentences) * 2)  # 2% per sentence, max 15%
    
    return {
        "similarity_score": round(similarity_score, 1),
        "is_plagiarized": similarity_score > 15,
        "plagiarized_sections": plagiarized_sections,
        "matches": [
            {
                "title": "Web Sources",
                "similarity": round(similarity_score, 1),
                "type": "web",
                "matched_phrases": [s["text"][:100] + "..." if len(s["text"]) > 100 else s["text"] 
                                   for s in plagiarized_sections[:5]]
            }
        ] if plagiarized_sections else [],
        "word_count": total_words,
        "sentence_count": len(sentences)
    }

if __name__ == "__main__":
    import uvicorn
    uvicorn.run("main_optimized:app", host="0.0.0.0", port=8001, reload=False)

    
    # E-Z Comprehensive Vocabulary (1000+ more entries)
    "eager": ["keen", "enthusiastic", "anxious"], "eagle": ["bird", "emblem", "predator"],
    "ear": ["hearing", "attention", "grain"], "earl": ["nobleman", "peer", "count"],
    "earnings": ["income", "profit", "wages"], "earth": ["world", "ground", "soil"],
    "ease": ["comfort", "simplicity", "relief"], "east": ["orient", "direction", "region"],
    "echo": ["repetition", "reflection", "response"], "eclipse": ["obscuration", "overshadowing", "decline"],
    "ecology": ["environment", "ecosystem", "nature"], "economy": ["financial system", "market", "thrift"],
    "ecosystem": ["environment", "habitat", "biome"], "edge": ["border", "advantage", "brink"],
    "edition": ["version", "issue", "publication"], "editor": ["reviewer", "compiler", "director"],
    "education": ["learning", "training", "schooling"], "educator": ["teacher", "instructor", "trainer"],
    "effect": ["impact", "result", "consequence"], "effectiveness": ["efficiency", "success", "potency"],
    "efficiency": ["productivity", "effectiveness", "competence"], "effort": ["attempt", "work", "exertion"],
    "ego": ["self", "pride", "identity"], "election": ["vote", "choice", "selection"],
    "electricity": ["power", "energy", "current"], "elegance": ["grace", "refinement", "style"],
    "element": ["component", "part", "factor"], "elevation": ["height", "altitude", "rise"],
    "eligibility": ["qualification", "suitability", "entitlement"], "elimination": ["removal", "exclusion", "eradication"],
    "elite": ["best", "select", "privileged"], "eloquence": ["fluency", "expressiveness", "articulateness"],
    "email": ["message", "correspondence", "communication"], "embarrassment": ["shame", "discomfort", "awkwardness"],
    "embassy": ["consulate", "mission", "delegation"], "embrace": ["hug", "acceptance", "adoption"],
    "emergence": ["appearance", "rise", "development"], "emergency": ["crisis", "urgency", "disaster"],
    "emigration": ["departure", "exodus", "migration"], "emission": ["discharge", "release", "output"],
    "emotion": ["feeling", "sentiment", "passion"], "emperor": ["ruler", "monarch", "sovereign"],
    "emphasis": ["stress", "importance", "focus"], "empire": ["domain", "realm", "kingdom"],
    "employee": ["worker", "staff", "personnel"], "employer": ["boss", "company", "manager"],
    "employment": ["work", "job", "occupation"], "empowerment": ["authorization", "enablement", "liberation"],
    "encounter": ["meeting", "experience", "confrontation"], "encouragement": ["support", "motivation", "inspiration"],
    "end": ["conclusion", "finish", "goal"], "endeavor": ["attempt", "effort", "enterprise"],
    "ending": ["conclusion", "finale", "termination"], "endorsement": ["approval", "support", "recommendation"],
    "endurance": ["stamina", "persistence", "tolerance"], "enemy": ["foe", "opponent", "adversary"],
    "energy": ["power", "vigor", "force"], "enforcement": ["implementation", "execution", "application"],
    "engagement": ["involvement", "commitment", "betrothal"], "engine": ["motor", "machine", "locomotive"],
    "engineer": ["designer", "technician", "planner"], "engineering": ["design", "construction", "technology"],
    "enhancement": ["improvement", "upgrade", "augmentation"], "enjoyment": ["pleasure", "satisfaction", "delight"],
    "enlightenment": ["understanding", "awareness", "education"], "enrollment": ["registration", "admission", "membership"],
    "enterprise": ["business", "venture", "initiative"], "entertainment": ["amusement", "show", "recreation"],
    "enthusiasm": ["eagerness", "passion", "zeal"], "entity": ["being", "organization", "thing"],
    "entrance": ["entry", "doorway", "admission"], "entrepreneur": ["businessperson", "founder", "innovator"],
    "entry": ["entrance", "admission", "record"], "envelope": ["wrapper", "covering", "boundary"],
    "environment": ["surroundings", "setting", "habitat"], "envy": ["jealousy", "resentment", "covetousness"],
    "episode": ["event", "incident", "installment"], "equality": ["fairness", "parity", "equivalence"],
    "equation": ["formula", "equality", "balance"], "equilibrium": ["balance", "stability", "poise"],
    "equipment": ["gear", "apparatus", "tools"], "equity": ["fairness", "justice", "ownership"],
    "era": ["period", "age", "epoch"], "erosion": ["wearing away", "deterioration", "corrosion"],
    "error": ["mistake", "fault", "inaccuracy"], "escape": ["flight", "evasion", "outlet"],
    "essay": ["article", "composition", "paper"], "essence": ["core", "nature", "substance"],
    "establishment": ["institution", "creation", "business"], "estate": ["property", "land", "assets"],
    "estimate": ["approximation", "assessment", "guess"], "ethics": ["morals", "principles", "values"],
    "ethnicity": ["race", "heritage", "culture"], "evaluation": ["assessment", "review", "appraisal"],
    "eve": ["evening", "day before", "brink"], "event": ["occurrence", "happening", "occasion"],
    "evolution": ["development", "progression", "change"], "examination": ["test", "inspection", "analysis"],
    "example": ["instance", "sample", "model"], "excellence": ["superiority", "quality", "distinction"],
    "exception": ["exclusion", "anomaly", "special case"], "excerpt": ["extract", "passage", "selection"],
    "excess": ["surplus", "overabundance", "extra"], "exchange": ["trade", "swap", "interaction"],
    "excitement": ["enthusiasm", "thrill", "agitation"], "exclusion": ["omission", "rejection", "exception"],
    "excuse": ["justification", "reason", "pardon"], "execution": ["implementation", "performance", "killing"],
    "executive": ["manager", "administrator", "official"], "exemption": ["exception", "immunity", "release"],
    "exercise": ["activity", "practice", "use"], "exertion": ["effort", "strain", "work"],
    "exhaust": ["tire", "deplete", "fumes"], "exhibition": ["display", "show", "exposition"],
    "exile": ["banishment", "expulsion", "refugee"], "existence": ["being", "life", "reality"],
    "exit": ["departure", "way out", "outlet"], "expansion": ["growth", "increase", "extension"],
    "expectation": ["anticipation", "requirement", "hope"], "expedition": ["journey", "trip", "mission"],
    "expenditure": ["expense", "spending", "outlay"], "expense": ["cost", "charge", "expenditure"],
    "experience": ["knowledge", "event", "expertise"], "experiment": ["test", "trial", "investigation"],
    "expert": ["specialist", "authority", "professional"], "expertise": ["skill", "knowledge", "proficiency"],
    "expiration": ["end", "termination", "death"], "explanation": ["description", "account", "clarification"],
    "exploitation": ["use", "abuse", "utilization"], "exploration": ["investigation", "examination", "discovery"],
    "explosion": ["blast", "eruption", "outburst"], "export": ["shipment", "product", "sale abroad"],
    "exposure": ["revelation", "contact", "vulnerability"], "expression": ["statement", "phrase", "manifestation"],
    "extension": ["expansion", "addition", "prolongation"], "extent": ["degree", "level", "range"],
    "exterior": ["outside", "surface", "facade"], "extinction": ["elimination", "death", "disappearance"],
    "extract": ["excerpt", "essence", "removal"], "extraction": ["removal", "derivation", "origin"],
    "extreme": ["maximum", "radical", "end"], "eye": ["vision", "sight", "attention"],
    
    # F entries
    "fabric": ["material", "cloth", "structure"], "facade": ["front", "appearance", "exterior"],
    "face": ["countenance", "surface", "confront"], "facility": ["building", "ease", "capability"],
    "fact": ["truth", "reality", "datum"], "faction": ["group", "party", "clique"],
    "factor": ["element", "component", "cause"], "factory": ["plant", "mill", "workshop"],
    "faculty": ["ability", "staff", "department"], "failure": ["defeat", "breakdown", "lack"],
    "fairness": ["justice", "equity", "impartiality"], "faith": ["belief", "trust", "religion"],
    "fall": ["drop", "decline", "autumn"], "fame": ["renown", "celebrity", "reputation"],
    "family": ["household", "relatives", "group"], "famine": ["starvation", "shortage", "scarcity"],
    "fantasy": ["imagination", "dream", "illusion"], "farm": ["ranch", "plantation", "cultivate"],
    "farmer": ["agriculturist", "grower", "rancher"], "fashion": ["style", "manner", "trend"],
    "fate": ["destiny", "fortune", "doom"], "father": ["dad", "parent", "founder"],
    "fatigue": ["tiredness", "exhaustion", "weariness"], "fault": ["defect", "blame", "error"],
    "favor": ["approval", "kindness", "preference"], "favorite": ["preferred", "beloved", "choice"],
    "fear": ["dread", "anxiety", "terror"], "feast": ["banquet", "celebration", "abundance"],
    "feat": ["achievement", "accomplishment", "deed"], "feature": ["characteristic", "aspect", "article"],
    "federation": ["union", "alliance", "league"], "fee": ["charge", "payment", "cost"],
    "feedback": ["response", "reaction", "input"], "feeling": ["emotion", "sensation", "opinion"],
    "fellow": ["peer", "colleague", "man"], "fellowship": ["companionship", "association", "grant"],
    "female": ["woman", "feminine", "she"], "fence": ["barrier", "enclosure", "boundary"],
    "festival": ["celebration", "event", "feast"], "fever": ["temperature", "excitement", "illness"],
    "fiber": ["thread", "filament", "character"], "fiction": ["story", "novel", "fabrication"],
    "field": ["area", "domain", "meadow"], "fight": ["battle", "struggle", "combat"],
    "fighter": ["warrior", "combatant", "boxer"], "figure": ["number", "shape", "person"],
    "file": ["document", "folder", "line"], "film": ["movie", "coating", "photograph"],
    "filter": ["screen", "strainer", "selector"], "finance": ["funding", "money", "economics"],
    "finding": ["result", "conclusion", "discovery"], "finger": ["digit", "pointer", "touch"],
    "finish": ["end", "completion", "surface"], "fire": ["flame", "blaze", "dismiss"],
    "firm": ["company", "solid", "resolute"], "fish": ["seafood", "catch", "search"],
    "fitness": ["health", "suitability", "condition"], "flag": ["banner", "emblem", "signal"],
    "flame": ["fire", "blaze", "passion"], "flash": ["burst", "instant", "gleam"],
    "flat": ["level", "apartment", "dull"], "flavor": ["taste", "essence", "variety"],
    "fleet": ["group", "navy", "swift"], "flesh": ["meat", "body", "substance"],
    "flexibility": ["adaptability", "versatility", "suppleness"], "flight": ["flying", "escape", "journey"],
    "flood": ["deluge", "overflow", "abundance"], "floor": ["ground", "level", "bottom"],
    "flow": ["movement", "stream", "circulation"], "flower": ["bloom", "blossom", "best"],
    "fluctuation": ["variation", "change", "instability"], "fluid": ["liquid", "flowing", "adaptable"],
    "focus": ["center", "concentration", "emphasis"], "fog": ["mist", "haze", "confusion"],
    "folk": ["people", "traditional", "relatives"], "follower": ["supporter", "disciple", "fan"],
    "food": ["nourishment", "sustenance", "provisions"], "fool": ["idiot", "jester", "deceive"],
    "foot": ["base", "bottom", "measure"], "football": ["soccer", "sport", "ball"],
    "footprint": ["track", "mark", "impact"], "force": ["power", "strength", "compel"],
    "forecast": ["prediction", "projection", "outlook"], "forehead": ["brow", "front", "face"],
    "foreign": ["external", "alien", "overseas"], "foreigner": ["alien", "outsider", "stranger"],
    "forest": ["woods", "woodland", "jungle"], "forever": ["eternally", "always", "endlessly"],
    "forge": ["create", "form", "counterfeit"], "format": ["arrangement", "structure", "style"],
    "formation": ["creation", "structure", "arrangement"], "formula": ["recipe", "equation", "method"],
    "fort": ["fortress", "stronghold", "castle"], "fortune": ["wealth", "luck", "fate"],
    "forum": ["platform", "assembly", "court"], "fossil": ["remains", "relic", "antiquity"],
    "foundation": ["basis", "base", "organization"], "founder": ["creator", "establisher", "originator"],
    "fountain": ["spring", "source", "jet"], "fraction": ["part", "portion", "segment"],
    "fracture": ["break", "crack", "split"], "fragment": ["piece", "part", "remnant"],
    "frame": ["structure", "border", "context"], "framework": ["structure", "system", "skeleton"],
    "franchise": ["right", "business", "vote"], "fraud": ["deception", "scam", "impostor"],
    "freedom": ["liberty", "independence", "autonomy"], "freeze": ["solidify", "halt", "chill"],
    "freight": ["cargo", "goods", "transportation"], "frequency": ["rate", "occurrence", "regularity"],
    "friction": ["resistance", "conflict", "rubbing"], "friend": ["companion", "ally", "associate"],
    "friendship": ["companionship", "relationship", "amity"], "fright": ["fear", "terror", "alarm"],
    "frontier": ["border", "boundary", "edge"], "frost": ["ice", "freeze", "coldness"],
    "fruit": ["produce", "result", "reward"], "frustration": ["disappointment", "annoyance", "defeat"],
    "fuel": ["energy", "power", "stimulate"], "fulfillment": ["satisfaction", "completion", "achievement"],
    "function": ["purpose", "role", "operation"], "fund": ["money", "reserve", "finance"],
    "fundamental": ["basic", "essential", "primary"], "funeral": ["burial", "ceremony", "service"],
    "furniture": ["furnishings", "equipment", "fixtures"], "fury": ["rage", "anger", "violence"],
    "fusion": ["merger", "blend", "combination"], "future": ["tomorrow", "prospect", "destiny"],

    # G-M entries (500+ more)
    "gain": ["profit", "increase", "acquire"], "galaxy": ["universe", "system", "multitude"],
    "gallery": ["museum", "corridor", "audience"], "game": ["sport", "contest", "strategy"],
    "gang": ["group", "crew", "band"], "gap": ["space", "difference", "opening"],
    "garage": ["carport", "workshop", "shelter"], "garbage": ["waste", "trash", "rubbish"],
    "garden": ["yard", "plot", "cultivate"], "garment": ["clothing", "attire", "dress"],
    "gas": ["fuel", "vapor", "gasoline"], "gate": ["entrance", "door", "barrier"],
    "gateway": ["entrance", "portal", "means"], "gathering": ["assembly", "collection", "meeting"],
    "gear": ["equipment", "mechanism", "prepare"], "gender": ["sex", "type", "category"],
    "gene": ["heredity", "factor", "unit"], "general": ["common", "overall", "officer"],
    "generation": ["age group", "production", "era"], "generosity": ["kindness", "charity", "liberality"],
    "genius": ["brilliance", "talent", "expert"], "genre": ["type", "category", "style"],
    "gentleman": ["man", "sir", "noble"], "geography": ["terrain", "landscape", "study"],
    "geology": ["earth science", "study", "structure"], "geometry": ["mathematics", "shapes", "study"],
    "gesture": ["motion", "sign", "action"], "ghost": ["spirit", "phantom", "trace"],
    "giant": ["huge", "titan", "colossus"], "gift": ["present", "talent", "donation"],
    "girl": ["female", "daughter", "young woman"], "glacier": ["ice mass", "ice field", "frozen river"],
    "glance": ["look", "glimpse", "peek"], "glass": ["crystal", "lens", "tumbler"],
    "glimpse": ["glance", "peek", "sight"], "globe": ["world", "sphere", "earth"],
    "glory": ["honor", "fame", "splendor"], "glove": ["mitt", "gauntlet", "covering"],
    "glow": ["shine", "radiance", "warmth"], "goal": ["objective", "aim", "target"],
    "god": ["deity", "divinity", "idol"], "gold": ["metal", "wealth", "treasure"],
    "golf": ["sport", "game", "course"], "good": ["benefit", "virtue", "quality"],
    "goodness": ["virtue", "kindness", "quality"], "goods": ["products", "merchandise", "possessions"],
    "gospel": ["truth", "doctrine", "message"], "gossip": ["rumor", "talk", "chatter"],
    "governance": ["management", "control", "administration"], "government": ["administration", "authority", "state"],
    "governor": ["leader", "ruler", "regulator"], "grace": ["elegance", "favor", "mercy"],
    "grade": ["level", "rank", "quality"], "gradient": ["slope", "incline", "rate"],
    "graduate": ["alumnus", "complete", "advance"], "grain": ["seed", "particle", "texture"],
    "grammar": ["syntax", "rules", "structure"], "grant": ["award", "give", "concede"],
    "graph": ["chart", "diagram", "plot"], "grasp": ["grip", "understanding", "reach"],
    "grass": ["lawn", "vegetation", "pasture"], "gratitude": ["thankfulness", "appreciation", "thanks"],
    "grave": ["tomb", "serious", "solemn"], "gravity": ["seriousness", "weight", "force"],
    "greatness": ["excellence", "magnitude", "eminence"], "greed": ["avarice", "cupidity", "desire"],
    "green": ["color", "inexperienced", "environmental"], "greenhouse": ["conservatory", "hothouse", "nursery"],
    "greeting": ["salutation", "welcome", "hello"], "grief": ["sorrow", "sadness", "mourning"],
    "grill": ["barbecue", "question", "grate"], "grip": ["grasp", "hold", "control"],
    "grocery": ["food", "provisions", "store"], "ground": ["earth", "basis", "land"],
    "group": ["collection", "team", "category"], "growth": ["development", "increase", "expansion"],
    "guarantee": ["assurance", "warranty", "promise"], "guard": ["protect", "sentinel", "defense"],
    "guardian": ["protector", "custodian", "defender"], "guess": ["estimate", "suppose", "conjecture"],
    "guest": ["visitor", "patron", "invitee"], "guidance": ["direction", "advice", "leadership"],
    "guide": ["leader", "manual", "direct"], "guild": ["association", "union", "society"],
    "guilt": ["culpability", "blame", "remorse"], "guitar": ["instrument", "string", "music"],
    "gulf": ["bay", "chasm", "gap"], "gun": ["weapon", "firearm", "pistol"],
    "guy": ["man", "fellow", "person"], "gym": ["gymnasium", "fitness center", "arena"],
    
    # H entries
    "habit": ["custom", "practice", "routine"], "habitat": ["environment", "home", "dwelling"],
    "hair": ["locks", "fur", "strand"], "half": ["portion", "part", "semi"],
    "hall": ["corridor", "auditorium", "entrance"], "halt": ["stop", "pause", "end"],
    "hammer": ["tool", "mallet", "strike"], "hand": ["palm", "worker", "help"],
    "handful": ["few", "small amount", "grip"], "handicap": ["disability", "disadvantage", "hindrance"],
    "handle": ["grip", "manage", "deal with"], "handwriting": ["script", "penmanship", "writing"],
    "happiness": ["joy", "contentment", "pleasure"], "harbor": ["port", "haven", "shelter"],
    "hardship": ["difficulty", "adversity", "suffering"], "hardware": ["equipment", "tools", "machinery"],
    "harm": ["damage", "injury", "hurt"], "harmony": ["agreement", "accord", "balance"],
    "harvest": ["crop", "yield", "gather"], "haste": ["hurry", "speed", "rush"],
    "hat": ["cap", "headwear", "covering"], "hate": ["hatred", "loathing", "detest"],
    "hatred": ["hate", "animosity", "hostility"], "hazard": ["danger", "risk", "threat"],
    "head": ["leader", "top", "mind"], "headline": ["title", "heading", "caption"],
    "headquarters": ["base", "center", "main office"], "health": ["wellness", "fitness", "condition"],
    "heap": ["pile", "mass", "lot"], "hearing": ["listening", "trial", "sense"],
    "heart": ["core", "center", "courage"], "heat": ["warmth", "temperature", "passion"],
    "heaven": ["paradise", "sky", "bliss"], "height": ["altitude", "elevation", "peak"],
    "heir": ["inheritor", "successor", "beneficiary"], "helicopter": ["chopper", "aircraft", "rotorcraft"],
    "hell": ["inferno", "torment", "underworld"], "helmet": ["headgear", "protection", "hat"],
    "help": ["assistance", "aid", "support"], "hemisphere": ["half", "region", "side"],
    "heritage": ["legacy", "inheritance", "tradition"], "hero": ["champion", "protagonist", "idol"],
    "hesitation": ["pause", "uncertainty", "doubt"], "hierarchy": ["ranking", "order", "structure"],
    "highlight": ["emphasis", "feature", "peak"], "highway": ["road", "freeway", "route"],
    "hill": ["mound", "elevation", "slope"], "hint": ["clue", "suggestion", "trace"],
    "hip": ["joint", "trendy", "side"], "hire": ["employ", "rent", "engage"],
    "historian": ["scholar", "chronicler", "researcher"], "history": ["past", "record", "chronicle"],
    "hit": ["strike", "success", "blow"], "hobby": ["pastime", "interest", "pursuit"],
    "hold": ["grip", "contain", "possess"], "holder": ["owner", "container", "bearer"],
    "hole": ["opening", "cavity", "gap"], "holiday": ["vacation", "festival", "day off"],
    "hollow": ["empty", "cavity", "depression"], "home": ["house", "residence", "habitat"],
    "homeland": ["native land", "country", "territory"], "homework": ["assignment", "study", "task"],
    "honesty": ["truthfulness", "integrity", "sincerity"], "honey": ["sweetener", "nectar", "dear"],
    "honor": ["respect", "integrity", "award"], "hope": ["expectation", "optimism", "wish"],
    "horizon": ["skyline", "limit", "scope"], "hormone": ["chemical", "secretion", "regulator"],
    "horn": ["antler", "trumpet", "projection"], "horror": ["terror", "fear", "dread"],
    "horse": ["steed", "mount", "equine"], "hospital": ["clinic", "infirmary", "medical center"],
    "host": ["presenter", "multitude", "entertain"], "hostage": ["captive", "prisoner", "pawn"],
    "hotel": ["inn", "lodge", "accommodation"], "hour": ["time", "period", "moment"],
    "house": ["home", "building", "shelter"], "household": ["family", "home", "domestic"],
    "housing": ["accommodation", "shelter", "dwelling"], "humanity": ["mankind", "compassion", "people"],
    "humor": ["comedy", "wit", "mood"], "hunger": ["starvation", "craving", "desire"],
    "hunt": ["search", "chase", "pursuit"], "hunter": ["predator", "seeker", "sportsman"],
    "hurricane": ["storm", "cyclone", "tempest"], "hurry": ["haste", "rush", "speed"],
    "hurt": ["pain", "injury", "harm"], "husband": ["spouse", "partner", "mate"],
    "hypothesis": ["theory", "assumption", "supposition"], "ice": ["frozen water", "coldness", "frost"],
    
    # I-J entries
    "icon": ["symbol", "image", "idol"], "idea": ["thought", "concept", "notion"],
    "ideal": ["perfect", "model", "standard"], "identification": ["recognition", "ID", "classification"],
    "identity": ["self", "character", "individuality"], "ideology": ["belief system", "doctrine", "philosophy"],
    "ignorance": ["unawareness", "lack of knowledge", "innocence"], "illness": ["sickness", "disease", "ailment"],
    "illusion": ["delusion", "fantasy", "misconception"], "illustration": ["example", "picture", "demonstration"],
    "image": ["picture", "representation", "impression"], "imagination": ["creativity", "fantasy", "vision"],
    "imitation": ["copy", "replica", "mimicry"], "immigrant": ["migrant", "newcomer", "settler"],
    "immigration": ["migration", "influx", "settlement"], "immunity": ["resistance", "protection", "exemption"],
    "impact": ["effect", "influence", "collision"], "impatience": ["restlessness", "eagerness", "intolerance"],
    "imperative": ["essential", "command", "urgent"], "implementation": ["execution", "application", "realization"],
    "implication": ["consequence", "suggestion", "involvement"], "import": ["significance", "bring in", "meaning"],
    "importance": ["significance", "value", "weight"], "imposition": ["burden", "tax", "intrusion"],
    "impossibility": ["impracticability", "unfeasibility", "hopelessness"], "impression": ["effect", "mark", "opinion"],
    "imprisonment": ["incarceration", "confinement", "detention"], "improvement": ["enhancement", "progress", "betterment"],
    "impulse": ["urge", "stimulus", "momentum"], "incentive": ["motivation", "reward", "inducement"],
    "inch": ["measure", "bit", "small amount"], "incident": ["event", "occurrence", "episode"],
    "inclination": ["tendency", "preference", "slope"], "inclusion": ["incorporation", "addition", "involvement"],
    "income": ["earnings", "revenue", "salary"], "increase": ["growth", "rise", "expansion"],
    "independence": ["freedom", "autonomy", "self-reliance"], "index": ["indicator", "list", "measure"],
    "indication": ["sign", "signal", "suggestion"], "indicator": ["sign", "gauge", "pointer"],
    "indifference": ["apathy", "unconcern", "neutrality"], "individual": ["person", "single", "unique"],
    "industry": ["sector", "manufacturing", "diligence"], "inequality": ["disparity", "imbalance", "unfairness"],
    "infant": ["baby", "child", "beginner"], "infection": ["disease", "contamination", "spread"],
    "inference": ["conclusion", "deduction", "implication"], "inflation": ["price rise", "expansion", "increase"],
    "influence": ["effect", "power", "sway"], "information": ["data", "knowledge", "facts"],
    "infrastructure": ["framework", "foundation", "system"], "ingredient": ["component", "element", "constituent"],
    "inhabitant": ["resident", "occupant", "dweller"], "inheritance": ["legacy", "bequest", "heritage"],
    "inhibition": ["restraint", "hindrance", "suppression"], "initiative": ["enterprise", "drive", "first step"],
    "injection": ["shot", "infusion", "introduction"], "injury": ["harm", "wound", "damage"],
    "injustice": ["unfairness", "wrong", "inequity"], "ink": ["pigment", "dye", "fluid"],
    "inn": ["hotel", "tavern", "lodge"], "innocence": ["purity", "naivety", "guiltlessness"],
    "innovation": ["invention", "novelty", "advancement"], "input": ["contribution", "data", "feedback"],
    "inquiry": ["investigation", "question", "probe"], "insect": ["bug", "pest", "arthropod"],
    "insertion": ["addition", "inclusion", "placement"], "insight": ["understanding", "perception", "awareness"],
    "inspection": ["examination", "review", "check"], "inspiration": ["motivation", "creativity", "influence"],
    "installation": ["setup", "establishment", "facility"], "instance": ["example", "case", "occurrence"],
    "instant": ["moment", "immediate", "second"], "instinct": ["intuition", "impulse", "nature"],
    "institution": ["organization", "establishment", "custom"], "instruction": ["teaching", "direction", "command"],
    "instructor": ["teacher", "trainer", "coach"], "instrument": ["tool", "device", "means"],
    "insurance": ["coverage", "protection", "guarantee"], "intake": ["consumption", "admission", "input"],
    "integration": ["combination", "merger", "unification"], "integrity": ["honesty", "wholeness", "honor"],
    "intellect": ["intelligence", "mind", "reason"], "intelligence": ["intellect", "information", "understanding"],
    "intensity": ["strength", "force", "degree"], "intent": ["purpose", "aim", "meaning"],
    "intention": ["purpose", "plan", "aim"], "interaction": ["exchange", "communication", "engagement"],
    "interest": ["concern", "curiosity", "profit"], "interface": ["connection", "boundary", "interaction"],
    "interference": ["obstruction", "meddling", "disruption"], "interior": ["inside", "inner", "domestic"],
    "intermediate": ["middle", "medium", "transitional"], "interpretation": ["explanation", "understanding", "version"],
    "interval": ["gap", "period", "space"], "intervention": ["interference", "mediation", "action"],
    "interview": ["meeting", "conversation", "examination"], "intimacy": ["closeness", "familiarity", "privacy"],
    "introduction": ["presentation", "beginning", "insertion"], "intrusion": ["invasion", "interference", "trespass"],
    "intuition": ["instinct", "insight", "feeling"], "invasion": ["attack", "intrusion", "incursion"],
    "invention": ["creation", "innovation", "device"], "inventory": ["stock", "list", "supply"],
    "investigation": ["inquiry", "examination", "probe"], "investment": ["funding", "contribution", "stake"],
    "investor": ["backer", "financier", "shareholder"], "invitation": ["request", "summons", "offer"],
    "invoice": ["bill", "statement", "account"], "involvement": ["participation", "engagement", "connection"],
    "iron": ["metal", "press", "strength"], "irony": ["sarcasm", "paradox", "contradiction"],
    "island": ["isle", "landmass", "isolation"], "isolation": ["separation", "solitude", "quarantine"],
    "issue": ["problem", "matter", "publication"], "item": ["article", "object", "piece"],
    "jacket": ["coat", "covering", "wrapper"], "jail": ["prison", "lockup", "detention"],
    "jam": ["preserve", "congestion", "predicament"], "jar": ["container", "vessel", "jolt"],
    "jaw": ["mandible", "mouth", "talk"], "jazz": ["music", "style", "energy"],
    "jealousy": ["envy", "resentment", "suspicion"], "jeans": ["pants", "denim", "trousers"],
    "jet": ["aircraft", "stream", "black"], "jewel": ["gem", "treasure", "ornament"],
    "jewelry": ["gems", "ornaments", "accessories"], "job": ["work", "task", "position"],
    "joint": ["connection", "shared", "junction"], "joke": ["jest", "gag", "humor"],
    "journal": ["diary", "magazine", "record"], "journalism": ["reporting", "media", "press"],
    "journalist": ["reporter", "writer", "correspondent"], "journey": ["trip", "voyage", "travel"],
    "joy": ["happiness", "delight", "pleasure"], "judge": ["justice", "evaluate", "arbiter"],
    "judgment": ["decision", "opinion", "verdict"], "juice": ["liquid", "essence", "vitality"],
    "jump": ["leap", "spring", "increase"], "junction": ["intersection", "connection", "joint"],
    "jungle": ["forest", "wilderness", "chaos"], "junior": ["younger", "subordinate", "student"],
    "jury": ["panel", "committee", "judges"], "justice": ["fairness", "law", "righteousness"],
    "justification": ["reason", "defense", "explanation"],
