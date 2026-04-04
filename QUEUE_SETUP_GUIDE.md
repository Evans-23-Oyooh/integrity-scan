QUEUE-BASED VIDEO CONVERTER - SETUP GUIDE
==========================================

PROBLEM SOLVED:
- Long loading times during video conversion
- Server blocking while processing
- User timeout issues
- No progress feedback

SOLUTION:
Queue-based asynchronous processing using Laravel Queue

QUICK SETUP (5 minutes):

1. Run Migration:
   php artisan migrate

2. Start Queue Worker:
   php artisan queue:work --queue=conversions

3. Test:
   - Upload video
   - Should return immediately with job_id
   - Check status with polling

DETAILED SETUP:

Step 1: Database Migration
===========================
Run:
  php artisan migrate

This creates:
- jobs table (queue storage)
- job_batches table
- failed_jobs table

Step 2: Start Queue Worker
===========================
In terminal/command prompt:
  php artisan queue:work --queue=conversions --timeout=7200

Options:
- --queue=conversions : Process only conversion jobs
- --timeout=7200 : 2 hour timeout per job
- --tries=2 : Retry failed jobs 2 times
- --sleep=3 : Sleep 3 seconds between jobs

Step 3: Test Conversion
=======================
1. Go to /video-converter
2. Upload a video
3. Should see: "Conversion started. Check status for progress."
4. Job ID returned immediately
5. Use status endpoint to check progress

MONITORING:

Check Queue Status:
  php artisan queue:failed
  php artisan queue:retry {id}
  php artisan queue:flush

View Logs:
  tail -f storage/logs/laravel.log

PRODUCTION SETUP (Supervisor):

1. Install Supervisor:
   sudo apt-get install supervisor

2. Create config file:
   sudo nano /etc/supervisor/conf.d/laravel-worker.conf

3. Add content:
   [program:laravel-worker]
   process_name=%(program_name)s_%(process_num)02d
   command=php /path/to/artisan queue:work --queue=conversions --timeout=7200
   autostart=true
   autorestart=true
   numprocs=4
   redirect_stderr=true
   stdout_logfile=/var/log/laravel-worker.log
   stopwaitsecs=3600

4. Reload Supervisor:
   sudo supervisorctl reread
   sudo supervisorctl update
   sudo supervisorctl start laravel-worker:*

5. Monitor:
   sudo supervisorctl status

FRONTEND IMPLEMENTATION:

JavaScript for polling:
```javascript
function checkStatus(jobId, format) {
    fetch(`/video-converter/status?job_id=${jobId}&format=${format}`)
        .then(r => r.json())
        .then(data => {
            if (data.status === 'complete') {
                // Show download button
                document.getElementById('download-btn').href = data.download_url;
                document.getElementById('status').textContent = 'Ready to download!';
            } else if (data.status === 'failed') {
                document.getElementById('status').textContent = 'Error: ' + data.error;
            } else {
                document.getElementById('status').textContent = 'Converting...';
                setTimeout(() => checkStatus(jobId, format), 3000);
            }
        });
}

// On form submit
document.getElementById('convertForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(this);
    const response = await fetch('/video-converter', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    });
    
    const data = await response.json();
    if (data.success) {
        document.getElementById('status').textContent = 'Conversion started...';
        checkStatus(data.job_id, data.format);
    } else {
        document.getElementById('status').textContent = 'Error: ' + data.error;
    }
});
```

TROUBLESHOOTING:

Issue: Jobs not processing
Solution:
  - Check queue worker is running: ps aux | grep queue:work
  - Check database jobs table: SELECT * FROM jobs;
  - Check logs: tail -f storage/logs/laravel.log

Issue: "QUEUE_CONNECTION not set"
Solution:
  - Check .env has: QUEUE_CONNECTION=database
  - Run: php artisan config:cache

Issue: FFmpeg not found
Solution:
  - Check FFMPEG_PATH in .env
  - Verify FFmpeg installed: which ffmpeg
  - Update path if needed

Issue: Jobs timeout
Solution:
  - Increase --timeout value
  - Check server resources
  - Monitor conversion time

PERFORMANCE:

Typical times:
- 1 hour video: 5-10 minutes
- 2 hour video: 10-20 minutes
- 4 hour video: 20-40 minutes

(Depends on server specs and quality)

BENEFITS:

✓ Instant response (no loading)
✓ Non-blocking (other users unaffected)
✓ Progress tracking
✓ Automatic retry on failure
✓ Scalable (multiple workers)
✓ Error logging
✓ Persistent storage

FILES MODIFIED:

1. VideoConverterController.php
   - Now dispatches to queue
   - Returns job_id immediately
   - Added status() endpoint
   - Added download() endpoint

2. ConvertVideoJob.php (NEW)
   - Handles actual conversion
   - Runs in background
   - Automatic retry logic
   - Error handling

3. Migration (NEW)
   - Creates queue tables

NEXT STEPS:

1. Run migration: php artisan migrate
2. Start queue worker: php artisan queue:work --queue=conversions
3. Update frontend with polling (see above)
4. Test with video upload
5. Monitor logs and adjust as needed

OPTIONAL ENHANCEMENTS:

1. WebSocket for real-time updates
2. Email notifications
3. Conversion history dashboard
4. Batch conversions
5. Progress percentage
6. Pause/resume functionality
