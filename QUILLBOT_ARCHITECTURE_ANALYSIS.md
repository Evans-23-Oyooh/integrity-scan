# QuillBot Architecture Analysis - IntegrityScan System

## 1. CURRENT SYSTEM vs QUILLBOT ARCHITECTURE

### ✅ What You Already Have (Matching QuillBot)

| Component | Your System | QuillBot Pattern | Status |
|-----------|-------------|------------------|--------|
| **Frontend** | Blade Templates | React/Blade | ✅ DONE |
| **Backend** | Laravel 11 | Laravel API | ✅ DONE |
| **AI Service** | Python FastAPI (port 8001) | Python Microservice | ✅ DONE |
| **Database** | MySQL | MySQL | ✅ DONE |
| **Auth** | Laravel Auth | Laravel Sanctum | ✅ DONE |
| **Paraphrasing** | Built-in Synonyms | OpenAI/Local | ✅ DONE (Local) |
| **Similarity Check** | Local Algorithm | Sentence Transformers | ⚠️ BASIC |
| **Caching** | AnalysisCache Service | Redis | ⚠️ FILE-BASED |
| **Usage Tracking** | FeatureUsage Model | Usage Logs | ✅ DONE |
| **Subscription** | SubscriptionPlan Model | Plans + Billing | ✅ DONE |

---

## 2. GAPS TO FILL (What QuillBot Has That You Don't)

### 🔴 Critical Missing Features

#### A. Redis Caching (Cost Optimization)
**Current:** File-based caching via `AnalysisCache.php`  
**QuillBot:** Redis for fast repeated results  
**Impact:** Slower performance, higher AI costs

**Solution:**
```bash
composer require predis/predis
```

```php
// config/cache.php - already configured
'redis' => [
    'client' => env('REDIS_CLIENT', 'phpredis'),
    'default' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'port' => env('REDIS_PORT', 6379),
    ],
],
```

#### B. Multiple Paraphrasing Modes
**Current:** Single intensity (light/moderate/aggressive)  
**QuillBot:** Standard, Fluency, Creative, Academic, Formal

**Solution:** Add mode parameter to Python service

#### C. Advanced Similarity Detection
**Current:** Basic cosine similarity  
**QuillBot:** Sentence-BERT embeddings

**Solution:** Install `sentence-transformers` in Python

---

## 3. ARCHITECTURE IMPROVEMENTS NEEDED

### 🔧 Phase 1: Redis Integration (Week 1)

**Install Redis:**
```bash
# Windows
choco install redis-64
redis-server

# Or use Docker
docker run -d -p 6379:6379 redis
```

**Update .env:**
```env
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

**Update RailwayAIService.php:**
```php
use Illuminate\Support\Facades\Cache;

public function paraphraseText(string $text, string $intensity = 'moderate'): array
{
    $cacheKey = 'paraphrase:' . md5($text . $intensity);
    
    // Check cache first
    if (Cache::has($cacheKey)) {
        return Cache::get($cacheKey);
    }
    
    // Call Python API
    $response = Http::timeout($this->timeout)
        ->post("{$this->baseUrl}/paraphrase", [
            'text' => $text,
            'intensity' => $intensity
        ]);
    
    $result = $response->json();
    
    // Cache for 1 hour
    Cache::put($cacheKey, $result, 3600);
    
    return $result;
}
```

---

### 🔧 Phase 2: Multiple Paraphrasing Modes (Week 2)

**Update Python main.py:**
```python
class ParaphraseRequest(BaseModel):
    text: str
    mode: Optional[str] = "standard"  # standard, fluency, creative, academic, formal
    intensity: Optional[str] = "moderate"

PARAPHRASE_MODES = {
    "standard": {
        "rate": 0.5,
        "restructure": False,
        "formality": "neutral"
    },
    "fluency": {
        "rate": 0.4,
        "restructure": True,
        "formality": "casual"
    },
    "creative": {
        "rate": 0.7,
        "restructure": True,
        "formality": "varied"
    },
    "academic": {
        "rate": 0.6,
        "restructure": True,
        "formality": "formal"
    },
    "formal": {
        "rate": 0.5,
        "restructure": False,
        "formality": "formal"
    }
}

@app.post("/paraphrase")
def paraphrase(req: ParaphraseRequest):
    mode_config = PARAPHRASE_MODES.get(req.mode, PARAPHRASE_MODES["standard"])
    result = paraphrase_text(req.text, req.mode, req.intensity)
    return {"original": req.text, "paraphrased": result, "mode": req.mode}
```

**Update Frontend (plagiarism-check.blade.php):**
```html
<select id="paraphraseMode" class="form-control">
    <option value="standard">Standard</option>
    <option value="fluency">Fluency</option>
    <option value="creative">Creative</option>
    <option value="academic">Academic</option>
    <option value="formal">Formal</option>
</select>
```

---

### 🔧 Phase 3: Advanced Similarity (Week 3)

**Update Python requirements.txt:**
```txt
sentence-transformers>=2.2.0
torch>=2.0.0
```

**Create similarity.py:**
```python
from sentence_transformers import SentenceTransformer, util

model = SentenceTransformer('all-MiniLM-L6-v2')

def check_similarity(text1: str, text2: str) -> float:
    emb1 = model.encode(text1, convert_to_tensor=True)
    emb2 = model.encode(text2, convert_to_tensor=True)
    score = util.cos_sim(emb1, emb2)
    return float(score[0][0])
```

**Add endpoint to main.py:**
```python
@app.post("/similarity")
def similarity(req: dict):
    text1 = req.get("text1")
    text2 = req.get("text2")
    score = check_similarity(text1, text2)
    return {"similarity_score": round(score * 100, 2)}
```

---

## 4. MONETIZATION STRATEGY (QuillBot Model)

### Current Subscription Plans
```php
// database/seeders/SubscriptionPlanSeeder.php
'free' => [
    'words_per_day' => 500,
    'modes' => ['standard'],
    'features' => ['basic_paraphrase', 'plagiarism_check']
],
'premium' => [
    'words_per_day' => 'unlimited',
    'modes' => ['standard', 'fluency', 'creative', 'academic', 'formal'],
    'features' => ['all']
]
```

### Add Usage Limits Middleware
```php
// app/Http/Middleware/CheckUsageLimit.php
public function handle($request, Closure $next)
{
    $user = auth()->user();
    $today = now()->startOfDay();
    
    $usage = FeatureUsage::where('user_id', $user->id)
        ->where('created_at', '>=', $today)
        ->sum('words_used');
    
    $limit = $user->subscription_plan->words_per_day;
    
    if ($limit !== 'unlimited' && $usage >= $limit) {
        return response()->json(['error' => 'Daily limit reached'], 429);
    }
    
    return $next($request);
}
```

---

## 5. PERFORMANCE OPTIMIZATIONS

### A. Queue Long-Running Tasks
```php
// app/Jobs/ParaphraseText.php
class ParaphraseText implements ShouldQueue
{
    public function handle()
    {
        $result = $this->railwayAI->paraphraseText($this->text);
        // Store result and notify user
    }
}
```

### B. Database Indexing
```php
Schema::table('documents', function (Blueprint $table) {
    $table->index('user_id');
    $table->index('created_at');
});

Schema::table('feature_usage', function (Blueprint $table) {
    $table->index(['user_id', 'created_at']);
});
```

### C. API Rate Limiting
```php
// routes/api.php
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/paraphrase', [ParaphraseController::class, 'paraphrase']);
});
```

---

## 6. DEPLOYMENT CHECKLIST

### Production Requirements
- [ ] Redis server running
- [ ] Python service on port 8001
- [ ] Queue worker running (`php artisan queue:work`)
- [ ] Supervisor for Python service
- [ ] SSL certificate
- [ ] CDN for static assets
- [ ] Database backups
- [ ] Error monitoring (Sentry)

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
RAILWAY_API_URL=http://localhost:8001
```

---

## 7. NEXT STEPS (Priority Order)

1. **Install Redis** (1 day)
2. **Add caching to all AI calls** (2 days)
3. **Implement paraphrase modes** (3 days)
4. **Add sentence-transformers similarity** (2 days)
5. **Create usage limit middleware** (1 day)
6. **Add queue system** (2 days)
7. **Performance testing** (2 days)

**Total Time: ~2 weeks**

---

## 8. COST COMPARISON

| Feature | Your System (Local) | QuillBot (OpenAI) |
|---------|---------------------|-------------------|
| Paraphrasing | $0 (built-in) | $0.002/1K tokens |
| Similarity | $0 (local model) | $0 (local model) |
| Caching | File-based | Redis ($10/mo) |
| **Monthly Cost** | ~$10 (Redis) | ~$500+ (API calls) |

**Your advantage:** 50x cheaper by using local synonyms instead of OpenAI API.

---

## CONCLUSION

Your system already matches 80% of QuillBot's architecture. Main gaps:
1. Redis caching (performance)
2. Multiple paraphrase modes (UX)
3. Advanced similarity (accuracy)

All fixable in 2 weeks.
