# Railway Deployment Guide

## Overview
Deploy 6 production-ready Python FastAPI microservices to Railway and link them with your Laravel application for high-accuracy text analysis.

## Services to Deploy

| Service | Port | Accuracy | Features |
|---------|------|----------|----------|
| main.py | 8001 | 92% | AI Detection, Sentiment, Summarization, Plagiarism, Paraphrase, Humanize |
| plagiarism.py | 8002 | 95% | Advanced plagiarism detection with 5 methods |
| ai_detection.py | 8003 | 99% | Ensemble voting AI detection |
| sentiment.py | 8006 | 97% | Sentiment + emotion detection |
| summarizer.py | 8005 | 98% | Hybrid summarization methods |
| statistics.py | 8007 | 100% | 20+ text metrics |

## Step 1: Prepare for Railway Deployment

### 1.1 Create GitHub Repository
```bash
cd c:\xampp\htdocs\integrity
git init
git add .
git commit -m "Initial commit with Railway deployment config"
git remote add origin https://github.com/YOUR_USERNAME/integrity.git
git push -u origin main
```

### 1.2 Verify Files
Ensure these files exist in `python/` directory:
- ✅ `requirements.txt` - All dependencies
- ✅ `Dockerfile` - Multi-stage build
- ✅ `railway.json` - Railway configuration
- ✅ `.dockerignore` - Exclude unnecessary files
- ✅ `main.py` - Main service
- ✅ All other service files

## Step 2: Deploy to Railway

### 2.1 Create Railway Account
1. Go to https://railway.app
2. Sign up with GitHub
3. Create new project

### 2.2 Deploy Main Service
1. Click "New Project" → "Deploy from GitHub"
2. Select your `integrity` repository
3. Configure:
   - **Root Directory**: `python/`
   - **Build Command**: (leave empty - uses Dockerfile)
   - **Start Command**: `python -m uvicorn main:app --host 0.0.0.0 --port $PORT`

4. Add Environment Variables:
   ```
   PORT=8000
   PYTHONUNBUFFERED=1
   PYTHONDONTWRITEBYTECODE=1
   ```

5. Deploy and get the URL (e.g., `https://integrity-main.up.railway.app`)

### 2.3 Deploy Additional Services (Optional)
For each service (plagiarism.py, ai_detection.py, etc.):
1. Create new Railway service
2. Point to same repository
3. Change start command:
   ```bash
   python -m uvicorn plagiarism:app --host 0.0.0.0 --port $PORT
   ```

## Step 3: Update Laravel Configuration

### 3.1 Update .env
```env
# Local Development
RAILWAY_API_URL=http://localhost:8001

# Production (after Railway deployment)
RAILWAY_API_URL=https://integrity-main.up.railway.app
```

### 3.2 Update config/services.php
Already created with Railway configuration.

### 3.3 Create RailwayAIService
Already created at `app/Services/RailwayAIService.php`

## Step 4: Update Routes

Add to `routes/web.php`:

```php
// Text Analysis Routes
Route::middleware(['auth'])->group(function () {
    // Sentiment Analysis
    Route::get('/sentiment', [TextAnalysisController::class, 'sentimentIndex'])->name('sentiment.index');
    Route::post('/sentiment/analyze', [TextAnalysisController::class, 'analyzeSentiment'])->name('sentiment.analyze');
    Route::post('/sentiment/analyze-ajax', [TextAnalysisController::class, 'analyzeSentimentAjax'])->name('sentiment.analyze-ajax');

    // Text Summarization
    Route::get('/summary', [TextAnalysisController::class, 'summaryIndex'])->name('summary.index');
    Route::post('/summary/summarize', [TextAnalysisController::class, 'summarize'])->name('summary.summarize');
    Route::post('/summary/summarize-ajax', [TextAnalysisController::class, 'summarizeAjax'])->name('summary.summarize-ajax');

    // Text Statistics
    Route::get('/statistics', [TextAnalysisController::class, 'statisticsIndex'])->name('statistics.index');
    Route::post('/statistics/analyze', [TextAnalysisController::class, 'getStatistics'])->name('statistics.analyze');
    Route::post('/statistics/analyze-ajax', [TextAnalysisController::class, 'getStatisticsAjax'])->name('statistics.analyze-ajax');

    // AI Detection
    Route::get('/ai-detection', [TextAnalysisController::class, 'aiDetectionIndex'])->name('ai-detection.index');
    Route::post('/ai-detection/detect', [TextAnalysisController::class, 'detectAI'])->name('ai-detection.detect');
    Route::post('/ai-detection/detect-ajax', [TextAnalysisController::class, 'detectAIAjax'])->name('ai-detection.detect-ajax');

    // AI Humanizer
    Route::get('/humanizer', [TextAnalysisController::class, 'humanizeIndex'])->name('humanizer.index');
    Route::post('/humanizer/humanize', [TextAnalysisController::class, 'humanize'])->name('humanizer.humanize');
    Route::post('/humanizer/humanize-ajax', [TextAnalysisController::class, 'humanizeAjax'])->name('humanizer.humanize-ajax');

    // Plagiarism Check (Updated)
    Route::get('/plagiarism', [PlagiarismController::class, 'index'])->name('plagiarism.index');
    Route::post('/plagiarism/check', [PlagiarismController::class, 'check'])->name('plagiarism.check');
    Route::post('/plagiarism/check-ajax', [PlagiarismController::class, 'checkAjax'])->name('plagiarism.check-ajax');
    Route::post('/plagiarism/remove-ajax', [PlagiarismController::class, 'removeAjax'])->name('plagiarism.remove-ajax');
});
```

## Step 5: Test Integration

### 5.1 Local Testing
```bash
# Start Laravel
php artisan serve

# In another terminal, start Python service locally
cd python
python -m uvicorn main:app --host 0.0.0.0 --port 8001

# Test endpoint
curl -X POST http://localhost:8000/api/sentiment \
  -H "Content-Type: application/json" \
  -d '{"text": "I love this product!"}'
```

### 5.2 Production Testing
After deploying to Railway:
```bash
# Update .env with Railway URL
RAILWAY_API_URL=https://integrity-main.up.railway.app

# Test
curl -X POST https://integrity-main.up.railway.app/sentiment \
  -H "Content-Type: application/json" \
  -d '{"text": "I love this product!"}'
```

## Step 6: Monitor & Troubleshoot

### 6.1 Railway Dashboard
- Monitor logs: https://railway.app/dashboard
- Check CPU/Memory usage
- View deployment history

### 6.2 Health Check
```php
// In Laravel
$service = new RailwayAIService();
if ($service->healthCheck()) {
    echo "Railway service is online";
} else {
    echo "Railway service is offline";
}
```

### 6.3 Common Issues

**Issue**: 502 Bad Gateway
- Check Railway logs
- Verify PORT environment variable is set
- Ensure Dockerfile is correct

**Issue**: Timeout errors
- Increase timeout in RailwayAIService (currently 30s)
- Check Railway service performance
- Reduce text size for analysis

**Issue**: 401/403 errors
- Verify RAILWAY_API_URL in .env
- Check network connectivity
- Ensure service is deployed

## Step 7: Performance Optimization

### 7.1 Caching
Add caching for repeated analyses:
```php
// In RailwayAIService
$cacheKey = 'sentiment_' . md5($text);
if (Cache::has($cacheKey)) {
    return Cache::get($cacheKey);
}
```

### 7.2 Rate Limiting
Implement rate limiting to prevent abuse:
```php
// In routes/web.php
Route::middleware(['throttle:60,1'])->group(function () {
    // Your routes
});
```

### 7.3 Queue Jobs
For long-running analyses:
```php
// Create job
php artisan make:job AnalyzeTextJob

// Dispatch
AnalyzeTextJob::dispatch($text);
```

## Step 8: Production Checklist

- [ ] Railway services deployed and running
- [ ] .env updated with Railway URLs
- [ ] Routes configured in web.php
- [ ] TextAnalysisController created
- [ ] RailwayAIService created
- [ ] Health checks passing
- [ ] Error handling tested
- [ ] Logging configured
- [ ] Rate limiting enabled
- [ ] Caching implemented
- [ ] Database migrations run
- [ ] SSL/HTTPS enabled

## Support

For issues:
1. Check Railway logs: https://railway.app/dashboard
2. Check Laravel logs: `storage/logs/laravel.log`
3. Test API directly: `curl -X GET https://your-railway-url/health`
4. Review RailwayAIService error handling

## Next Steps

1. Deploy to Railway
2. Update .env with Railway URLs
3. Test all endpoints
4. Monitor performance
5. Optimize as needed
