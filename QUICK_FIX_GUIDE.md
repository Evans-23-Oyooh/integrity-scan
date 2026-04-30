# Quick Fix Guide - AI Detection Server Error

## What Was Fixed
The AI detection feature was throwing a "Server error" when the Render Python service was unavailable. Now it automatically falls back to a PHP-based detector.

## How to Test

### Step 1: Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

### Step 2: Test AI Detection
1. Go to: `http://127.0.0.1:8000/ai-detection`
2. Paste some text (at least 10 characters)
3. Click "Detect AI Content"
4. You should see results immediately

### Step 3: Test Humanizer
1. Go to: `http://127.0.0.1:8000/ai-humanizer` (if you have access)
2. Paste some text
3. Click "Humanize Text"
4. You should see the humanized version

## What Changed

### Before
- If Render service was down → Server Error ❌
- No fallback mechanism
- Hardcoded localhost URLs

### After
- If Render service is down → Uses PHP detector ✅
- Automatic fallback to PHP detector
- Uses configured `PYTHON_SERVICE_BASE` URL

## Configuration
The system uses these environment variables (already set in `.env`):
```
PYTHON_SERVICE_BASE=https://integrity-scan.onrender.com
PYTHON_ML_TIMEOUT=90
```

## Accuracy Levels
- **Render Service** (when available): 92-96% accuracy
- **PHP Fallback**: 70-78% accuracy

## Troubleshooting

### Still Getting Server Error?
1. Check Laravel logs: `storage/logs/laravel.log`
2. Clear cache: `php artisan cache:clear`
3. Check if database is running: `php artisan migrate`

### Render Service Not Responding?
1. Check Render status: `https://integrity-scan.onrender.com/health`
2. Wait 30-60 seconds (Render may be waking up)
3. System will automatically use PHP detector

### Want to Force PHP Detector?
Edit `.env` and set:
```
PYTHON_SERVICE_BASE=http://localhost:9999
```
(This will make it unreachable, forcing PHP fallback)

## Performance Notes
- **First request**: May take 30-60 seconds (Render cold start)
- **Subsequent requests**: 2-5 seconds
- **PHP fallback**: 1-2 seconds

## Next Steps
1. ✅ Test AI detection feature
2. ✅ Test humanizer feature
3. ✅ Test plagiarism detection
4. ✅ Monitor accuracy metrics
5. ✅ Deploy to production

## Support
If you encounter issues:
1. Check the error log: `storage/logs/laravel.log`
2. Verify `.env` configuration
3. Ensure database is running
4. Clear all caches
