# Free Web Search APIs Setup Guide

## Quick Start - Choose One API

### Option 1: SerpAPI (RECOMMENDED - Easiest)
**Free Tier**: 100 searches/month
**Steps**:
1. Go to https://serpapi.com/
2. Sign up for free account
3. Copy your API key from dashboard
4. Add to `.env`:
```
SERPAPI_API_KEY=your_api_key_here
```

### Option 2: Google Custom Search API
**Free Tier**: 100 queries/day
**Steps**:
1. Go to https://programmablesearchengine.google.com/
2. Create a new search engine
3. Go to Google Cloud Console (https://console.cloud.google.com/)
4. Enable Custom Search API
5. Create API key
6. Add to `.env`:
```
GOOGLE_SEARCH_API_KEY=your_api_key
GOOGLE_SEARCH_CX=your_search_engine_id
```

### Option 3: Bing Search API
**Free Tier**: 3 transactions/second, 1,000/month
**Steps**:
1. Go to https://www.microsoft.com/en-us/bing/apis/bing-web-search-api
2. Create Azure account
3. Create Bing Search resource
4. Get API key
5. Add to `.env`:
```
BING_SEARCH_API_KEY=your_api_key
```

---

## Integration in Code

The system now includes `FreeWebSearchService` that automatically:
- Tries SerpAPI first (if configured)
- Falls back to Google Custom Search
- Falls back to Bing Search
- Returns results from whichever API is available

### Usage Example

```php
use App\Services\FreeWebSearchService;

$webSearch = new FreeWebSearchService();

if ($webSearch->isAvailable()) {
    $results = $webSearch->searchForPlagiarism($text, 5);
    // Returns: ['matches' => [...], 'sources' => [...], 'api_used' => 'SerpAPI']
}
```

---

## How It Works

1. **Extract Key Phrases**: Takes longest sentences from your text
2. **Search Web**: Sends phrases to search API
3. **Calculate Similarity**: Compares search results with original text
4. **Return Matches**: Shows sources with similarity percentage

---

## Cost Comparison

| API | Free Tier | Cost After | Best For |
|-----|-----------|-----------|----------|
| SerpAPI | 100/month | $5/100 | Easiest setup |
| Google Custom Search | 100/day | $5/1000 | High volume |
| Bing Search | 1000/month | $7/1000 | Enterprise |

---

## Testing

After adding API key to `.env`:

1. Clear cache:
```bash
php artisan config:clear
php artisan cache:clear
```

2. Test plagiarism checker at:
```
http://127.0.0.1:8000/plagiarism-check
```

3. Enter text and click "Check Plagiarism"
4. System will now search the web for matches

---

## Troubleshooting

**No results showing?**
- Check API key is correct in `.env`
- Verify API quota hasn't been exceeded
- Check Laravel logs: `storage/logs/laravel.log`

**Getting timeout errors?**
- Reduce number of phrases searched
- Increase timeout in `.env`: `PYTHON_ML_TIMEOUT=60`

**API not working?**
- Try another API (system auto-fallback)
- Check internet connection
- Verify API credentials

---

## Next Steps

1. Choose one API from above
2. Get free API key
3. Add to `.env` file
4. Run: `php artisan config:clear`
5. Test at `/plagiarism-check`

The system will automatically use whichever API you configure!
