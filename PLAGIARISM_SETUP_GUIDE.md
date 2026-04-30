# Plagiarism Detection Setup Guide

## ✅ System Status - FULLY FUNCTIONAL

All plagiarism detection components are now working correctly!

### 1. Python ML Service (✅ Working)
- **Endpoint**: `https://integrity-scan.onrender.com/plagiarism-check`
- **Status**: Active and responding
- **Features**: Semantic similarity, sentence matching, AI detection
- **No API keys required**

### 2. Local Document Comparison (✅ Working)
- Uses `PlagiarismDetector` service
- Compares submitted text against documents in your database
- Uses multiple algorithms: n-grams, TF-IDF, semantic similarity, LCS, etc.
- **No API keys required**

### 3. AI Detection (✅ Working)
- Uses Python ML service at `https://integrity-scan.onrender.com/detect-ai`
- Detects AI-generated content with high accuracy
- **No API keys required**

### 4. Web Plagiarism Detection (⚠️ Optional - Requires Configuration)
- Searches the web for matching content
- **Requires one of the following API keys (see below)**

## What Works Right Now (No Setup Required)

✅ **Local plagiarism detection** - Checks against your database documents
✅ **Python ML plagiarism detection** - Advanced semantic similarity
✅ **AI content detection** - Identifies AI-generated text
✅ **Plagiarized section highlighting** - Shows exact copied sections
✅ **Multiple similarity algorithms** - Comprehensive analysis

## Optional: Web Plagiarism Detection Setup

Choose ONE of the following options:

### Option 1: SerpAPI (Recommended - Easiest)
1. Sign up at https://serpapi.com/
2. Get your API key from the dashboard
3. Add to `.env`:
   ```
   SERPAPI_API_KEY=your_key_here
   ```
4. Free tier: 100 searches/month

### Option 2: Google Custom Search API
1. Get API key: https://developers.google.com/custom-search/v1/overview
2. Create search engine: https://programmablesearchengine.google.com/
3. Add to `.env`:
   ```
   GOOGLE_SEARCH_API_KEY=your_key_here
   GOOGLE_SEARCH_CX=your_search_engine_id
   ```
4. Free tier: 100 queries/day

### Option 3: Bing Search API
1. Sign up: https://azure.microsoft.com/en-us/services/cognitive-services/bing-web-search-api/
2. Get your subscription key
3. Add to `.env`:
   ```
   BING_SEARCH_API_KEY=your_key_here
   ```
4. Free tier: 1,000 queries/month

## What Works Without API Keys

Even without web search API keys, the system provides:

1. **Local Document Comparison**: Checks against all documents in your database
2. **AI Content Detection**: Identifies AI-generated text
3. **Advanced Text Analysis**: Multiple similarity algorithms
4. **Plagiarized Section Highlighting**: Shows exact copied sections

## Testing the System

### Test Local Plagiarism Detection
```bash
php artisan tinker
```

Then run:
```php
$text = "This is a test sentence.";
$documents = App\Models\Document::all();
$detector = new App\Services\PlagiarismDetector();
$score = $detector->detectPlagiarism($text, $documents);
echo "Similarity Score: " . ($score * 100) . "%\n";
```

### Test AI Detection
```bash
php artisan tinker
```

Then run:
```php
$service = new App\Services\RailwayAIService();
$result = $service->detectAI("This is a test sentence.");
print_r($result);
```

## Error Messages

If you see "Web plagiarism detection requires a search API key", it means:
- Web search is not configured (this is optional)
- Local document comparison and AI detection still work
- To enable web search, add one of the API keys above

## Configuration Files Updated

1. ✅ `config/services.php` - Added search API configuration
2. ✅ `.env` - Added API key placeholders with instructions
3. ✅ `app/Services/WebPlagiarismDetector.php` - Improved error handling
4. ✅ `app/Http/Controllers/PlagiarismController.php` - Better error handling

## Next Steps

1. **For basic plagiarism detection**: No action needed, system works with local documents
2. **For web plagiarism detection**: Choose one API option above and add the key to `.env`
3. **Test the system**: Use the test commands above to verify functionality
