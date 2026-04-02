# IntegrityScan - Quick Reference Card

## 🚀 Deployment Checklist

### Local Setup
- [ ] Python 3.11+ installed
- [ ] Run `deploy.bat` (Windows) or `deploy.sh` (Linux/Mac)
- [ ] Choose option 1: Setup for local testing
- [ ] Test with option 3: Test local API

### Railway Deployment
- [ ] GitHub repository created and pushed
- [ ] Railway account created (https://railway.app)
- [ ] New project created in Railway
- [ ] Repository connected
- [ ] Root directory set to `python/`
- [ ] Environment variables added
- [ ] Deployment successful
- [ ] Get Railway URL from dashboard

### Laravel Integration
- [ ] Update `.env` with `RAILWAY_API_URL`
- [ ] Add routes to `routes/web.php`
- [ ] Test endpoints with curl or Postman
- [ ] Monitor logs in `storage/logs/laravel.log`

## 📁 Key Files

| File | Purpose |
|------|---------|
| `app/Services/RailwayAIService.php` | Main API client |
| `app/Http/Controllers/TextAnalysisController.php` | Text analysis endpoints |
| `app/Http/Controllers/PlagiarismController.php` | Plagiarism detection |
| `config/services.php` | Service configuration |
| `.env` | Environment variables |
| `python/main.py` | Main FastAPI service |
| `python/Dockerfile` | Docker configuration |
| `railway.json` | Railway configuration |
| `RAILWAY_DEPLOYMENT.md` | Full deployment guide |

## 🔧 Common Commands

### Local Testing
```bash
# Start Python service
cd python
python -m uvicorn main:app --host 0.0.0.0 --port 8001

# Test endpoint
curl -X POST http://localhost:8001/sentiment \
  -H "Content-Type: application/json" \
  -d '{"text": "I love this!"}'

# Check health
curl http://localhost:8001/health
```

### Laravel
```bash
# Start Laravel
php artisan serve

# Check logs
tail -f storage/logs/laravel.log

# Test service
php artisan tinker
>>> $service = new App\Services\RailwayAIService();
>>> $service->healthCheck();
```

### Railway
```bash
# View logs
railway logs

# Check status
railway status

# Deploy
railway deploy
```

## 📊 API Endpoints

### Sentiment Analysis
```
POST /sentiment
{
  "text": "I love this product!"
}

Response:
{
  "sentiment": "positive",
  "confidence": "High",
  "polarity_score": 0.85,
  "positive_percent": 85.0,
  "negative_percent": 5.0,
  "neutral_percent": 10.0,
  "dominant_emotion": "joy"
}
```

### AI Detection
```
POST /detect-ai
{
  "text": "Your text here"
}

Response:
{
  "ai_score": 45.2,
  "is_ai_generated": false,
  "confidence": "High",
  "summary": "This text appears to be human-written"
}
```

### Text Summarization
```
POST /summarize
{
  "text": "Long text...",
  "max_length": 150,
  "min_length": 40
}

Response:
{
  "summary": "Condensed version of text",
  "compression_ratio": 65.5,
  "original_length": 500,
  "summary_length": 172
}
```

### Plagiarism Detection
```
POST /plagiarism
{
  "text": "Your text",
  "documents": ["doc1", "doc2", "doc3"]
}

Response:
{
  "similarity_score": 35.2,
  "matches": [
    {
      "document_index": 0,
      "similarity": 35.2
    }
  ]
}
```

### Humanization
```
POST /humanize
{
  "text": "AI generated text",
  "intensity": "moderate"
}

Response:
{
  "original": "AI generated text",
  "humanized": "More natural version",
  "intensity": "moderate"
}
```

### Paraphrasing
```
POST /paraphrase
{
  "text": "Original text",
  "intensity": "moderate"
}

Response:
{
  "original": "Original text",
  "paraphrased": "Rephrased version"
}
```

### Statistics
```
POST /statistics
{
  "text": "Your text"
}

Response:
{
  "word_count": 150,
  "character_count": 850,
  "sentence_count": 8,
  "paragraph_count": 2,
  "average_word_length": 5.67,
  "readability_score": 8.5
}
```

## 🐛 Troubleshooting

### Service Not Responding
```bash
# Check if service is running
curl http://localhost:8001/health

# Check logs
tail -f storage/logs/laravel.log

# Restart service
# Kill process and restart
```

### 502 Bad Gateway
- Check Railway logs: https://railway.app/dashboard
- Verify PORT environment variable is set
- Check Dockerfile is correct
- Ensure requirements.txt has all dependencies

### Timeout Errors
- Increase timeout in RailwayAIService (currently 30s)
- Check Railway service performance
- Reduce text size for analysis
- Check network connectivity

### 401/403 Errors
- Verify RAILWAY_API_URL in .env
- Check if service is deployed
- Verify network connectivity
- Check firewall settings

## 📈 Performance Tips

1. **Caching**: Cache results for repeated analyses
2. **Rate Limiting**: Implement throttling to prevent abuse
3. **Queue Jobs**: Use Laravel queues for long-running tasks
4. **Monitoring**: Monitor Railway dashboard for performance
5. **Logging**: Enable detailed logging for debugging

## 🔐 Security

- Never commit `.env` with real API keys
- Use environment variables for sensitive data
- Implement authentication on endpoints
- Add rate limiting to prevent abuse
- Use HTTPS in production
- Validate all user inputs

## 📞 Support

- Railway Docs: https://docs.railway.app
- FastAPI Docs: https://fastapi.tiangolo.com
- Laravel Docs: https://laravel.com/docs
- GitHub Issues: Create issue in your repository

## 🎯 Success Criteria

- ✅ Python services deployed to Railway
- ✅ Laravel can call Railway APIs
- ✅ All 6 text analysis features working
- ✅ Error handling in place
- ✅ Logging configured
- ✅ Health checks passing
- ✅ Performance acceptable (<5s per request)
- ✅ Production ready

## 📝 Notes

- Default timeout: 30 seconds
- Max text length: 1024 tokens (varies by model)
- Supported languages: English (primary), others (limited)
- Rate limit: Depends on Railway plan
- Uptime: 99.9% SLA on Railway

---

**Last Updated**: 2024
**Version**: 2.0.0
**Status**: Production Ready ✅
