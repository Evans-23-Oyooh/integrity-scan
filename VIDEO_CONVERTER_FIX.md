# Video Converter Not Working - Fix Guide

## Problem

The video converter page at `http://127.0.0.1:8000/video-converter` is not working.

## Possible Causes

1. **Not logged in** - You need to be authenticated
2. **Feature not enabled** - The `video_to_audio` feature is not enabled in your plan
3. **FFmpeg not installed** - FFmpeg is required for video conversion
4. **Route/Controller issue** - Missing files or configuration

## Quick Diagnosis

Visit this diagnostic page to check all issues:

```
http://127.0.0.1:8000/video-diagnostic.php
```

This will show you exactly what's wrong and how to fix it.

## Manual Fixes

### Fix 1: Login

1. Go to `http://127.0.0.1:8000/login`
2. Login with your credentials
3. Try accessing the video converter again

### Fix 2: Enable Feature in Your Plan

**Option A: Via Database**

```sql
-- Check your subscription
SELECT * FROM subscriptions WHERE user_id = YOUR_USER_ID;

-- Check your plan features
SELECT * FROM plans WHERE id = YOUR_PLAN_ID;

-- Update plan to enable video_to_audio
UPDATE plans 
SET features = JSON_SET(features, '$.video_to_audio', true)
WHERE id = YOUR_PLAN_ID;
```

**Option B: Via Admin Panel**

1. Login as admin
2. Go to Admin → Settings → Plans
3. Edit your plan
4. Enable "Video to Audio" feature
5. Save changes

**Option C: Upgrade Plan**

1. Go to `http://127.0.0.1:8000/upgrade`
2. Choose a plan that includes video converter
3. Complete payment

### Fix 3: Install FFmpeg

**Windows:**

1. Download FFmpeg from https://ffmpeg.org/download.html
2. Extract to `C:\ffmpeg\`
3. Update `.env` file:
   ```env
   FFMPEG_PATH=C:\ffmpeg\bin\ffmpeg.exe
   FFPROBE_PATH=C:\ffmpeg\bin\ffprobe.exe
   ```
4. Restart Laravel:
   ```bash
   php artisan serve
   ```

**Linux/Mac:**

```bash
# Ubuntu/Debian
sudo apt update
sudo apt install ffmpeg

# Mac
brew install ffmpeg

# Update .env
FFMPEG_PATH=/usr/bin/ffmpeg
FFPROBE_PATH=/usr/bin/ffprobe
```

### Fix 4: Check Routes

```bash
# Check if route exists
php artisan route:list --name=video

# Expected output:
# GET|HEAD  video-converter ......... video.converter
# POST      video-converter ......... video.convert
```

If routes are missing, check `routes/web.php`:

```php
Route::get('/video-converter', [VideoConverterController::class, 'index'])
    ->name('video.converter')
    ->middleware('feature:video_to_audio');

Route::post('/video-converter', [VideoConverterController::class, 'convert'])
    ->name('video.convert')
    ->middleware('feature:video_to_audio');
```

### Fix 5: Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Testing

After applying fixes:

1. Visit diagnostic page: `http://127.0.0.1:8000/video-diagnostic.php`
2. All checks should show ✅
3. Click "Go to Video Converter"
4. Upload a test video file
5. Convert to audio

## Common Errors

### Error: "Feature not available in your plan"

**Solution:** Enable `video_to_audio` feature in your plan (see Fix 2)

### Error: "FFmpeg not found"

**Solution:** Install FFmpeg and update `.env` (see Fix 3)

### Error: "Unauthorized" or "Please login"

**Solution:** Login first (see Fix 1)

### Error: "Route not found"

**Solution:** Check routes and clear cache (see Fix 4 & 5)

### Error: "Conversion failed"

**Possible causes:**
- FFmpeg not installed correctly
- File format not supported
- File too large (max 5GB)
- Insufficient disk space

**Solution:**
1. Check FFmpeg installation
2. Try a smaller file
3. Check supported formats: MP4, AVI, MOV, MKV, WEBM, FLV, WMV, 3GP, MPEG

## Supported Formats

### Input (Video)
- MP4, AVI, MOV, MKV, WEBM, FLV, WMV, 3GP, MPEG, MPG

### Output (Audio)
- MP3, WAV, AAC, OGG, FLAC, M4A

## File Size Limits

- Maximum: 5GB (5,368,709,120 bytes)
- Recommended: Under 500MB for faster processing

## Processing Time

- Small files (< 50MB): 5-15 seconds
- Medium files (50-200MB): 15-45 seconds
- Large files (200MB-1GB): 1-3 minutes
- Very large files (1-5GB): 3-10 minutes

## Troubleshooting Steps

1. **Check diagnostic page**
   ```
   http://127.0.0.1:8000/video-diagnostic.php
   ```

2. **Check Laravel logs**
   ```
   tail -f storage/logs/laravel.log
   ```

3. **Check FFmpeg**
   ```bash
   # Windows
   C:\ffmpeg\bin\ffmpeg.exe -version
   
   # Linux/Mac
   ffmpeg -version
   ```

4. **Test FFmpeg manually**
   ```bash
   ffmpeg -i input.mp4 -vn -q:a 4 output.mp3
   ```

5. **Check permissions**
   ```bash
   # Ensure storage directory is writable
   chmod -R 775 storage/app/conversions
   ```

## Support

If issues persist:

1. Check all items in diagnostic page
2. Review Laravel logs
3. Test FFmpeg manually
4. Check file permissions
5. Verify plan features

## Quick Fix Script

Run this to automatically fix common issues:

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Create storage directories
mkdir -p storage/app/conversions/temp

# Set permissions
chmod -R 775 storage/app/conversions
```

---

**Status:** Ready to fix
**Diagnostic Tool:** http://127.0.0.1:8000/video-diagnostic.php
**Last Updated:** 2024
