# IntegrityScan - Deployment Checklist

## Pre-Deployment

### 1. Backup Current System
- [ ] Backup current database
- [ ] Backup current .env file
- [ ] Backup current codebase
- [ ] Document current configuration

### 2. System Requirements
- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] MySQL 5.7+ or 8.0+ running
- [ ] Redis installed and running
- [ ] Python 3.8+ with microservices
- [ ] FFmpeg installed (for video converter)
- [ ] mysqldump available in PATH

---

## Installation Steps

### Step 1: Install Dependencies
```bash
composer install --optimize-autoloader
composer dump-autoload
```
- [ ] Composer dependencies installed
- [ ] No errors in installation

### Step 2: Environment Configuration
```bash
# Review and update .env file
notepad .env
```
- [ ] Review all configuration values
- [ ] Update `SENTRY_LARAVEL_DSN`
- [ ] Set `HEALTH_CHECK_ALERT_EMAIL`
- [ ] Set `QUEUE_CONNECTION=redis`
- [ ] Set `CACHE_STORE=redis`
- [ ] Configure `DB_READ_HOST` (if using replica)
- [ ] Set `CDN_URL` (if using CDN)
- [ ] Update API keys if needed

### Step 3: Cleanup Old Files
```bash
cleanup_env_files.bat
```
- [ ] Old .env files backed up
- [ ] Old .env files removed
- [ ] Only single .env file remains

### Step 4: Database Setup
```bash
php artisan migrate
```
- [ ] Queue tables created
- [ ] All migrations successful
- [ ] No database errors

### Step 5: Cache & Configuration
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
```
- [ ] All caches cleared
- [ ] Configuration cached
- [ ] Routes cached

---

## Service Configuration

### Step 6: Start Python Microservices
```bash
start_all_services.bat
```
- [ ] Port 8001: Paraphrase service running
- [ ] Port 8002: Plagiarism service running
- [ ] Port 8003: AI Detection service running
- [ ] Port 8005: Summarizer service running
- [ ] Port 8006: Sentiment service running

### Step 7: Verify Service Health
```bash
php artisan health:check
```
- [ ] All services healthy
- [ ] Response times acceptable
- [ ] No connection errors

### Step 8: Start Queue Workers
```bash
start_queue_workers.bat
```
- [ ] High priority queue worker running
- [ ] Default queue worker running
- [ ] Low priority queue worker running

### Step 9: Test Queue System
```bash
php artisan queue:monitor
```
- [ ] Queue connection successful
- [ ] Workers processing jobs
- [ ] No failed jobs

---

## Scheduled Tasks

### Step 10: Configure Laravel Scheduler

#### Option A: Windows Task Scheduler (GUI)
1. Open Task Scheduler
2. Create Basic Task
3. Name: "IntegrityScan Scheduler"
4. Trigger: Daily, repeat every 1 minute
5. Action: Start a program
   - Program: `C:\xampp\php\php.exe`
   - Arguments: `C:\xampp\htdocs\integrity\artisan schedule:run`
6. Settings: Run whether user is logged on or not

#### Option B: Command Line
```bash
schtasks /create /tn "IntegrityScan Scheduler" /tr "php C:\xampp\htdocs\integrity\artisan schedule:run" /sc minute /ru SYSTEM
```

- [ ] Scheduler task created
- [ ] Task runs every minute
- [ ] Task runs in background

### Step 11: Verify Scheduled Tasks
```bash
# Check if scheduler is working
php artisan schedule:list
```
- [ ] Health checks scheduled (every minute)
- [ ] Database backup scheduled (daily 3:00 AM)
- [ ] Backup cleanup scheduled (weekly)
- [ ] Queue maintenance scheduled (daily)
- [ ] Subscription processing scheduled (daily 2:00 AM)

---

## Monitoring Setup

### Step 12: Configure Sentry (Error Tracking)
1. Create Sentry account at https://sentry.io
2. Create new project for Laravel
3. Copy DSN
4. Update `.env`:
```env
SENTRY_LARAVEL_DSN=https://your-key@sentry.io/project-id
SENTRY_TRACES_SAMPLE_RATE=1.0
SENTRY_ENVIRONMENT=production
```
- [ ] Sentry account created
- [ ] DSN configured in .env
- [ ] Test error sent to Sentry

### Step 13: Configure Health Monitoring
```env
HEALTH_CHECK_ENABLED=true
HEALTH_CHECK_INTERVAL=60
HEALTH_CHECK_ALERT_EMAIL=admin@integrityscan.com
```
- [ ] Health check enabled
- [ ] Alert email configured
- [ ] Test alert received

### Step 14: Configure Performance Monitoring
```env
APM_ENABLED=true
APM_PROVIDER=sentry
SLOW_QUERY_THRESHOLD=1000
```
- [ ] APM enabled
- [ ] Provider configured
- [ ] Middleware registered

---

## Testing

### Step 15: Test Core Features
- [ ] User registration works
- [ ] User login works
- [ ] Plagiarism check works
- [ ] AI detection works
- [ ] Text summarization works
- [ ] Sentiment analysis works
- [ ] Payment processing works

### Step 16: Test New Features
- [ ] Health check API responds: `curl http://localhost:8000/api/health`
- [ ] Detailed health check works: `curl http://localhost:8000/api/health/detailed`
- [ ] Queue jobs process correctly
- [ ] Database backup creates successfully: `php artisan backup:database`
- [ ] Circuit breaker works (stop a service and test)

### Step 17: Performance Testing
- [ ] Response times < 1 second (with cache)
- [ ] ML accuracy 95%+ (test with known samples)
- [ ] Queue processing < 5 minutes for heavy tasks
- [ ] Memory usage acceptable
- [ ] No memory leaks

---

## Production Optimization

### Step 18: Enable Production Settings
Update `.env`:
```env
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error
```
- [ ] Environment set to production
- [ ] Debug mode disabled
- [ ] Log level set appropriately

### Step 19: Enable Caching
```env
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
```
- [ ] Redis caching enabled
- [ ] Redis queues enabled
- [ ] Redis sessions enabled (optional)

### Step 20: CDN Configuration (Optional)
```env
CDN_ENABLED=true
CDN_URL=https://cdn.yourdomain.com
```
- [ ] CDN provider configured
- [ ] CDN URL set
- [ ] Static assets uploading to CDN
- [ ] Cache headers configured

### Step 21: Database Optimization
- [ ] Database indexes verified
- [ ] Query optimization done
- [ ] Read replica configured (if applicable)
- [ ] Connection pooling enabled

---

## Security Hardening

### Step 22: Security Configuration
- [ ] HTTPS enabled in production
- [ ] SSL certificates installed
- [ ] Force HTTPS in .env: `FORCE_HTTPS=true`
- [ ] Security headers configured
- [ ] CORS configured properly
- [ ] Rate limiting enabled

### Step 23: Credential Management
- [ ] All API keys in .env
- [ ] No credentials in code
- [ ] .env not in version control
- [ ] Strong database passwords
- [ ] Redis password set (if exposed)

### Step 24: File Permissions
```bash
# Set proper permissions
icacls storage /grant Users:(OI)(CI)F /T
icacls bootstrap\cache /grant Users:(OI)(CI)F /T
```
- [ ] Storage directory writable
- [ ] Bootstrap/cache writable
- [ ] Other directories read-only

---

## Backup & Recovery

### Step 25: Backup Strategy
- [ ] Automated backups enabled: `BACKUP_ENABLED=true`
- [ ] Backup schedule configured: `BACKUP_SCHEDULE=daily`
- [ ] Retention period set: `BACKUP_RETENTION_DAYS=30`
- [ ] Backup location verified: `storage/app/backups/`
- [ ] Test backup restoration

### Step 26: Disaster Recovery Plan
- [ ] Database backup procedure documented
- [ ] Code backup procedure documented
- [ ] Recovery time objective (RTO) defined
- [ ] Recovery point objective (RPO) defined
- [ ] Restoration tested successfully

---

## Monitoring & Maintenance

### Step 27: Set Up Monitoring
- [ ] Sentry dashboard accessible
- [ ] Health check alerts working
- [ ] Log rotation configured
- [ ] Disk space monitoring
- [ ] Service uptime monitoring

### Step 28: Documentation
- [ ] System architecture documented
- [ ] API documentation updated
- [ ] Deployment process documented
- [ ] Troubleshooting guide created
- [ ] Team trained on new features

---

## Post-Deployment

### Step 29: Verify Everything Works
- [ ] All services running
- [ ] No errors in logs
- [ ] Health checks passing
- [ ] Queue workers processing
- [ ] Backups running
- [ ] Monitoring active

### Step 30: Monitor for 24 Hours
- [ ] Check logs every 4 hours
- [ ] Monitor error rates
- [ ] Monitor performance metrics
- [ ] Check queue backlog
- [ ] Verify backups created
- [ ] Review Sentry dashboard

---

## Rollback Plan (If Needed)

### Emergency Rollback Steps
1. Stop queue workers
2. Stop Python services
3. Restore database backup
4. Restore previous codebase
5. Restore previous .env
6. Clear all caches
7. Restart services
8. Verify system working

- [ ] Rollback plan tested
- [ ] Rollback can be done in < 15 minutes
- [ ] Team knows rollback procedure

---

## Success Criteria

### System Performance
- [ ] 99.9% uptime
- [ ] < 1 second average response time
- [ ] 95%+ ML accuracy
- [ ] < 5% error rate
- [ ] Queue processing < 5 minutes

### Monitoring
- [ ] Health checks running every minute
- [ ] Alerts received for failures
- [ ] Errors tracked in Sentry
- [ ] Performance metrics collected
- [ ] Backups created daily

### User Experience
- [ ] All features working
- [ ] Fast response times
- [ ] No user-reported errors
- [ ] Payment processing smooth
- [ ] Email notifications working

---

## Support Contacts

- **Technical Lead**: [Name] - [Email]
- **DevOps**: [Name] - [Email]
- **Database Admin**: [Name] - [Email]
- **Support Email**: admin@integrityscan.com

---

## Additional Resources

- Full Documentation: `SYSTEM_IMPROVEMENTS.md`
- Quick Summary: `IMPROVEMENTS_SUMMARY.md`
- Troubleshooting: See `SYSTEM_IMPROVEMENTS.md` section
- API Documentation: `/api/internal/docs`

---

## Sign-Off

- [ ] Technical Lead Approval
- [ ] QA Testing Complete
- [ ] Security Review Complete
- [ ] Documentation Complete
- [ ] Deployment Successful

**Deployed By**: ________________  
**Date**: ________________  
**Time**: ________________  
**Version**: ________________
