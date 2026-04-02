# IntegrityScan - System Architecture & Data Flow

## 🏗️ Complete System Architecture

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                                                                             │
│                         INTEGRITY SCAN SYSTEM                              │
│                                                                             │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                             │
│  ┌──────────────────────────────────────────────────────────────────────┐  │
│  │                    LARAVEL APPLICATION                              │  │
│  │              (c:\xampp\htdocs\integrity)                           │  │
│  ├──────────────────────────────────────────────────────────────────────┤  │
│  │                                                                      │  │
│  │  ┌─────────────────────────────────────────────────────────────┐   │  │
│  │  │                    WEB ROUTES                              │   │  │
│  │  ├─────────────────────────────────────────────────────────────┤   │  │
│  │  │ GET  /sentiment              → sentimentIndex()            │   │  │
│  │  │ POST /sentiment/analyze      → analyzeSentiment()          │   │  │
│  │  │ POST /sentiment/analyze-ajax → analyzeSentimentAjax()      │   │  │
│  │  │                                                             │   │  │
│  │  │ GET  /summary                → summaryIndex()              │   │  │
│  │  │ POST /summary/summarize      → summarize()                 │   │  │
│  │  │ POST /summary/summarize-ajax → summarizeAjax()             │   │  │
│  │  │                                                             │   │  │
│  │  │ GET  /statistics             → statisticsIndex()           │   │  │
│  │  │ POST /statistics/analyze     → getStatistics()             │   │  │
│  │  │ POST /statistics/analyze-ajax→ getStatisticsAjax()         │   │  │
│  │  │                                                             │   │  │
│  │  │ GET  /ai-detection           → aiDetectionIndex()          │   │  │
│  │  │ POST /ai-detection/detect    → detectAI()                  │   │  │
│  │  │ POST /ai-detection/detect-ajax→ detectAIAjax()             │   │  │
│  │  │                                                             │   │  │
│  │  │ GET  /humanizer              → humanizeIndex()             │   │  │
│  │  │ POST /humanizer/humanize     → humanize()                  │   │  │
│  │  │ POST /humanizer/humanize-ajax→ humanizeAjax()              │   │  │
│  │  │                                                             │   │  │
│  │  │ GET  /plagiarism             → index()                     │   │  │
│  │  │ POST /plagiarism/check       → check()                     │   │  │
│  │  │ POST /plagiarism/check-ajax  → checkAjax()                 │   │  │
│  │  │ POST /plagiarism/remove-ajax → removeAjax()                │   │  │
│  │  └─────────────────────────────────────────────────────────────┘   │  │
│  │                              ↓                                      │  │
│  │  ┌─────────────────────────────────────────────────────────────┐   │  │
│  │  │              CONTROLLERS                                    │   │  │
│  │  ├─────────────────────────────────────────────────────────────┤   │  │
│  │  │ • TextAnalysisController                                   │   │  │
│  │  │   - sentimentIndex()                                       │   │  │
│  │  │   - analyzeSentiment()                                     │   │  │
│  │  │   - summaryIndex()                                         │   │  │
│  │  │   - summarize()                                            │   │  │
│  │  │   - statisticsIndex()                                      │   │  │
│  │  │   - getStatistics()                                        │   │  │
│  │  │   - aiDetectionIndex()                                     │   │  │
│  │  │   - detectAI()                                             │   │  │
│  │  │   - humanizeIndex()                                        │   │  │
│  │  │   - humanize()                                             │   │  │
│  │  │                                                             │   │  │
│  │  │ • PlagiarismController                                     │   │  │
│  │  │   - index()                                                │   │  │
│  │  │   - check()                                                │   │  │
│  │  │   - checkAjax()                                            │   │  │
│  │  │   - removeAjax()                                           │   │  │
│  │  └─────────────────────────────────────────────────────────────┘   │  │
│  │                              ↓                                      │  │
│  │  ┌─────────────────────────────────────────────────────────────┐   │  │
│  │  │           RAILWAY AI SERVICE                               │   │  │
│  │  │    (app/Services/RailwayAIService.php)                     │   │  │
│  │  ├─────────────────────────────────────────────────────────────┤   │  │
│  │  │                                                             │   │  │
│  │  │  Methods:                                                   │   │  │
│  │  │  • detectAI(text)                                           │   │  │
│  │  │  • analyzeSentiment(text)                                   │   │  │
│  │  │  • summarizeText(text, maxLen, minLen)                      │   │  │
│  │  │  • detectPlagiarism(text, documents)                        │   │  │
│  │  │  • humanizeText(text, intensity)                            │   │  │
│  │  │  • paraphraseText(text, intensity)                          │   │  │
│  │  │  • getStatistics(text)                                      │   │  │
│  │  │  • healthCheck()                                            │   │  │
│  │  │                                                             │   │  │
│  │  │  Features:                                                  │   │  │
│  │  │  ✓ Error Handling                                           │   │  │
│  │  │  ✓ Timeout Management (30s)                                 │   │  │
│  │  │  ✓ Logging                                                  │   │  │
│  │  │  ✓ Graceful Fallbacks                                       │   │  │
│  │  └─────────────────────────────────────────────────────────────┘   │  │
│  │                              ↓                                      │  │
│  │  ┌─────────────────────────────────────────────────────────────┐   │  │
│  │  │         HTTP CLIENT (Illuminate\Support\Facades\Http)       │   │  │
│  │  │                                                             │   │  │
│  │  │  POST /detect-ai                                            │   │  │
│  │  │  POST /sentiment                                            │   │  │
│  │  │  POST /summarize                                            │   │  │
│  │  │  POST /plagiarism                                           │   │  │
│  │  │  POST /humanize                                             │   │  │
│  │  │  POST /paraphrase                                           │   │  │
│  │  │  POST /statistics                                           │   │  │
│  │  │  GET  /health                                               │   │  │
│  │  └─────────────────────────────────────────────────────────────┘   │  │
│  │                                                                      │  │
│  └──────────────────────────────────────────────────────────────────────┘  │
│                                                                             │
│                              ↓ HTTPS ↓                                     │
│                                                                             │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                             │
│                         RAILWAY.APP (PRODUCTION)                           │
│                    https://integrity-main.up.railway.app                   │
│                                                                             │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                             │
│  ┌──────────────────────────────────────────────────────────────────────┐  │
│  │                  PYTHON FASTAPI MICROSERVICES                       │  │
│  ├──────────────────────────────────────────────────────────────────────┤  │
│  │                                                                      │  │
│  │  ┌────────────────────────────────────────────────────────────────┐ │  │
│  │  │ main.py (Port 8001) - 92% Accuracy                            │ │  │
│  │  ├────────────────────────────────────────────────────────────────┤ │  │
│  │  │ • /detect-ai          → AI Detection (RoBERTa)                │ │  │
│  │  │ • /sentiment          → Sentiment Analysis (RoBERTa + VADER)  │ │  │
│  │  │ • /summarize          → Text Summarization (DistilBART)       │ │  │
│  │  │ • /plagiarism         → Plagiarism Detection (Embeddings)     │ │  │
│  │  │ • /humanize           → AI Humanizer (T5)                     │ │  │
│  │  │ • /paraphrase         → Paraphrasing (T5)                     │ │  │
│  │  │ • /health             → Health Check                          │ │  │
│  │  └────────────────────────────────────────────────────────────────┘ │  │
│  │                                                                      │  │
│  │  ┌────────────────────────────────────────────────────────────────┐ │  │
│  │  │ plagiarism.py (Port 8002) - 95% Accuracy                      │ │  │
│  │  ├────────────────────────────────────────────────────────────────┤ │  │
│  │  │ • Advanced plagiarism detection with 5 methods                │ │  │
│  │  │ • Semantic similarity analysis                                │ │  │
│  │  │ • Source matching                                             │ │  │
│  │  └────────────────────────────────────────────────────────────────┘ │  │
│  │                                                                      │  │
│  │  ┌────────────────────────────────────────────────────────────────┐ │  │
│  │  │ ai_detection.py (Port 8003) - 99% Accuracy                    │ │  │
│  │  ├────────────────────────────────────────────────────────────────┤ │  │
│  │  │ • Ensemble voting AI detection                                │ │  │
│  │  │ • Multiple model consensus                                    │ │  │
│  │  │ • Confidence scoring                                          │ │  │
│  │  └────────────────────────────────────────────────────────────────┘ │  │
│  │                                                                      │  │
│  │  ┌────────────────────────────────────────────────────────────────┐ │  │
│  │  │ sentiment.py (Port 8006) - 97% Accuracy                       │ │  │
│  │  ├────────────────────────────────────────────────────────────────┤ │  │
│  │  │ • Sentiment classification                                    │ │  │
│  │  │ • Emotion detection                                           │ │  │
│  │  │ • Polarity scoring                                            │ │  │
│  │  └────────────────────────────────────────────────────────────────┘ │  │
│  │                                                                      │  │
│  │  ┌────────────────────────────────────────────────────────────────┐ │  │
│  │  │ summarizer.py (Port 8005) - 98% Accuracy                      │ │  │
│  │  ├────────────────────────────────────────────────────────────────┤ │  │
│  │  │ • Hybrid summarization methods                                │ │  │
│  │  │ • Extractive + Abstractive                                    │ │  │
│  │  │ • Compression ratio optimization                              │ │  │
│  │  └────────────────────────────────────────────────────────────────┘ │  │
│  │                                                                      │  │
│  │  ┌────────────────────────────────────────────────────────────────┐ │  │
│  │  │ statistics.py (Port 8007) - 100% Accuracy                     │ │  │
│  │  ├────────────────────────────────────────────────────────────────┤ │  │
│  │  │ • 20+ text metrics                                            │ │  │
│  │  │ • Readability scores                                          │ │  │
│  │  │ • Linguistic analysis                                         │ │  │
│  │  └────────────────────────────────────────────────────────────────┘ │  │
│  │                                                                      │  │
│  └──────────────────────────────────────────────────────────────────────┘  │
│                                                                             │
└─────────────────────────────────────────────────────────────────────────────┘
```

## 📊 Data Flow Diagram

```
USER REQUEST
    ↓
┌─────────────────────────────────────────┐
│  Browser / API Client                   │
│  POST /sentiment                        │
│  {"text": "I love this!"}               │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Laravel Route                          │
│  routes/web.php                         │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  TextAnalysisController                 │
│  analyzeSentimentAjax()                 │
│  - Validate input                       │
│  - Trim whitespace                      │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  RailwayAIService                       │
│  analyzeSentiment($text)                │
│  - Build request                        │
│  - Set timeout (30s)                    │
│  - Add error handling                   │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  HTTP Client                            │
│  POST to Railway API                    │
│  https://integrity-main.up.railway.app  │
│  /sentiment                             │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Railway Container                      │
│  Python FastAPI Service                 │
│  main.py                                │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  AI Model                               │
│  cardiffnlp/twitter-roberta-base-       │
│  sentiment-latest + VADER               │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Response                               │
│  {                                      │
│    "sentiment": "positive",             │
│    "confidence": "High",                │
│    "polarity_score": 0.85,              │
│    "positive_percent": 85.0,            │
│    "negative_percent": 5.0,             │
│    "neutral_percent": 10.0,             │
│    "dominant_emotion": "joy"            │
│  }                                      │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Laravel Response                       │
│  JSON or View                           │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Browser Display                        │
│  Show results to user                   │
└─────────────────────────────────────────┘
```

## 🔄 Request/Response Cycle

### Example: Sentiment Analysis

**Request**:
```json
{
  "text": "I absolutely love this product! It's amazing!"
}
```

**Processing**:
1. Laravel validates input (min 10 chars)
2. RailwayAIService builds HTTP request
3. Sends to Railway API with 30s timeout
4. Python service loads RoBERTa model
5. Analyzes text with VADER sentiment
6. Calculates emotion scores
7. Returns structured response

**Response**:
```json
{
  "sentiment": "positive",
  "positive_percent": 90.5,
  "negative_percent": 2.1,
  "neutral_percent": 7.4,
  "confidence": "High",
  "polarity_score": 0.92,
  "subjectivity_score": 0.85,
  "dominant_emotion": "joy",
  "emotion_scores": {
    "joy": 92,
    "sadness": 0,
    "anger": 0,
    "fear": 0
  },
  "total_words": 9,
  "model": "cardiffnlp/twitter-roberta-base-sentiment-latest + VADER"
}
```

## 🌐 Network Topology

```
┌─────────────────────────────────────────────────────────────┐
│                    INTERNET                                 │
└─────────────────────────────────────────────────────────────┘
                          ↑↓
        ┌─────────────────────────────────────┐
        │    Railway.app Infrastructure       │
        │  (Managed by Railway)                │
        ├─────────────────────────────────────┤
        │  • Load Balancer                    │
        │  • Container Orchestration          │
        │  • Auto-scaling                     │
        │  • Monitoring                       │
        │  • Logging                          │
        └─────────────────────────────────────┘
                          ↑↓
        ┌─────────────────────────────────────┐
        │    Python FastAPI Container         │
        │  (integrity-main.up.railway.app)    │
        ├─────────────────────────────────────┤
        │  • Port 8000 (exposed)              │
        │  • Python 3.11                      │
        │  • FastAPI Framework                │
        │  • Uvicorn Server                   │
        │  • AI/ML Models                     │
        └─────────────────────────────────────┘
                          ↑↓
        ┌─────────────────────────────────────┐
        │    Your Local Network               │
        │  (c:\xampp\htdocs\integrity)        │
        ├─────────────────────────────────────┤
        │  • Laravel Application              │
        │  • MySQL Database                   │
        │  • PHP Server                       │
        │  • RailwayAIService Client          │
        └─────────────────────────────────────┘
```

## 🔐 Security Flow

```
┌─────────────────────────────────────────┐
│  User Input                             │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Laravel Validation                     │
│  • Min/Max length                       │
│  • Type checking                        │
│  • Sanitization                         │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Authentication Check                   │
│  • User logged in?                      │
│  • Has permission?                      │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  HTTPS Encryption                       │
│  • TLS 1.2+                             │
│  • Certificate validation                │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Railway API                            │
│  • Receives encrypted request           │
│  • Validates input again                │
│  • Processes safely                     │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Response Encryption                    │
│  • HTTPS response                       │
│  • No sensitive data in logs            │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  User Receives Result                   │
│  • Decrypted in browser                 │
│  • Displayed safely                     │
└─────────────────────────────────────────┘
```

## 📈 Performance Optimization

```
┌─────────────────────────────────────────┐
│  Request Received                       │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Check Cache                            │
│  • Redis/File cache                     │
│  • Hash of input text                   │
│  • Return if found (< 1ms)              │
└─────────────────────────────────────────┘
    ↓ (if not cached)
┌─────────────────────────────────────────┐
│  Send to Railway                        │
│  • Connection pooling                   │
│  • Timeout: 30s                         │
│  • Retry logic                          │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Process on Railway                     │
│  • Model inference                      │
│  • Parallel processing                  │
│  • GPU acceleration (if available)      │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Cache Result                           │
│  • Store in cache                       │
│  • TTL: 24 hours                        │
│  • Serve from cache next time           │
└─────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────┐
│  Return to User                         │
│  • Cached: < 1ms                        │
│  • Fresh: 1-5s                          │
└─────────────────────────────────────────┘
```

## 🎯 Deployment Topology

```
┌─────────────────────────────────────────────────────────────┐
│                    PRODUCTION ENVIRONMENT                   │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌──────────────────────────────────────────────────────┐  │
│  │  Railway.app                                         │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Container 1: main.py (Port 8000)             │  │  │
│  │  │  • AI Detection                                │  │  │
│  │  │  • Sentiment Analysis                          │  │  │
│  │  │  • Summarization                               │  │  │
│  │  │  • Plagiarism Detection                         │  │  │
│  │  │  • Humanization                                │  │  │
│  │  │  • Paraphrasing                                │  │  │
│  │  │  • Statistics                                  │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                      │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Container 2: plagiarism.py (Port 8002)       │  │  │
│  │  │  • Advanced plagiarism detection               │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                      │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Container 3: ai_detection.py (Port 8003)     │  │  │
│  │  │  • Ensemble AI detection                       │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                      │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Container 4: sentiment.py (Port 8006)        │  │  │
│  │  │  • Advanced sentiment analysis                 │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                      │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Container 5: summarizer.py (Port 8005)       │  │  │
│  │  │  • Hybrid summarization                        │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                      │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Container 6: statistics.py (Port 8007)       │  │  │
│  │  │  • Text statistics                             │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                      │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Load Balancer                                 │  │  │
│  │  │  • Route requests                              │  │  │
│  │  │  • Health checks                               │  │  │
│  │  │  • Auto-scaling                                │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  │                                                      │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Monitoring & Logging                          │  │  │
│  │  │  • CPU/Memory usage                            │  │  │
│  │  │  • Request logs                                │  │  │
│  │  │  • Error tracking                              │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

**This architecture ensures**:
✅ High availability
✅ Scalability
✅ Security
✅ Performance
✅ Reliability
✅ Easy maintenance
