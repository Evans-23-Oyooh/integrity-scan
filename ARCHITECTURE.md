# IntegrityScan - System Architecture

## System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────────────┐
│                          CLIENT LAYER                                    │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐               │
│  │   Web    │  │  Mobile  │  │   API    │  │  Admin   │               │
│  │ Browser  │  │  Browser │  │ Clients  │  │  Panel   │               │
│  └────┬─────┘  └────┬─────┘  └────┬─────┘  └────┬─────┘               │
└───────┼─────────────┼─────────────┼─────────────┼────────────────────────┘
        │             │             │             │
        └─────────────┴─────────────┴─────────────┘
                      │
        ┌─────────────▼─────────────┐
        │      CDN (Optional)       │
        │  Static Assets Delivery   │
        └─────────────┬─────────────┘
                      │
┌─────────────────────▼─────────────────────────────────────────────────┐
│                     APPLICATION LAYER                                  │
│  ┌──────────────────────────────────────────────────────────────┐    │
│  │                    Laravel 11 Application                     │    │
│  │  ┌────────────┐  ┌────────────┐  ┌────────────┐            │    │
│  │  │   Auth &   │  │  Billing   │  │  Feature   │            │    │
│  │  │    2FA     │  │  Service   │  │  Access    │            │    │
│  │  └────────────┘  └────────────┘  └────────────┘            │    │
│  │                                                               │    │
│  │  ┌────────────────────────────────────────────────────┐    │    │
│  │  │           Middleware Stack                          │    │    │
│  │  │  • Authentication                                   │    │    │
│  │  │  • Two Factor                                       │    │    │
│  │  │  • Feature Access Control                           │    │    │
│  │  │  • Rate Limiting                                    │    │    │
│  │  │  • Performance Monitoring ⭐ NEW                    │    │    │
│  │  └────────────────────────────────────────────────────┘    │    │
│  └──────────────────────────────────────────────────────────────┘    │
└───────────────────────────────────────────────────────────────────────┘
                      │
        ┌─────────────┴─────────────┐
        │                           │
        ▼                           ▼
┌───────────────────┐    ┌──────────────────────┐
│  MONITORING ⭐    │    │   QUEUE SYSTEM ⭐    │
│                   │    │                      │
│  ┌─────────────┐ │    │  ┌────────────────┐ │
│  │   Sentry    │ │    │  │  Redis Queue   │ │
│  │   (Errors)  │ │    │  │                │ │
│  └─────────────┘ │    │  │  • High        │ │
│                   │    │  │  • Default     │ │
│  ┌─────────────┐ │    │  │  • Low         │ │
│  │  New Relic  │ │    │  └────────────────┘ │
│  │    (APM)    │ │    │                      │
│  └─────────────┘ │    │  ┌────────────────┐ │
│                   │    │  │ Queue Workers  │ │
│  ┌─────────────┐ │    │  │  • Plagiarism  │ │
│  │   Health    │ │    │  │  • Summary     │ │
│  │  Monitoring │ │    │  │  • Sentiment   │ │
│  └─────────────┘ │    │  │  • Video Conv  │ │
└───────────────────┘    │  └────────────────┘ │
                         └──────────────────────┘
                                  │
        ┌─────────────────────────┴─────────────────────────┐
        │                                                     │
        ▼                                                     ▼
┌──────────────────────┐                        ┌──────────────────────┐
│  API GATEWAY ⭐      │                        │   CACHE LAYER        │
│                      │                        │                      │
│  ┌────────────────┐ │                        │  ┌────────────────┐ │
│  │ Circuit        │ │                        │  │     Redis      │ │
│  │ Breaker        │ │                        │  │                │ │
│  │                │ │                        │  │  • ML Results  │ │
│  │ • Failure      │ │                        │  │  • Sessions    │ │
│  │   Detection    │ │                        │  │  • Cache       │ │
│  │ • Auto Retry   │ │                        │  │  • Health      │ │
│  │ • Fallback     │ │                        │  └────────────────┘ │
│  └────────────────┘ │                        └──────────────────────┘
│                      │
│  ┌────────────────┐ │
│  │ Load Balancer  │ │
│  │ (Round Robin)  │ │
│  └────────────────┘ │
└──────────┬───────────┘
           │
           ▼
┌──────────────────────────────────────────────────────────────────────┐
│                    ML SERVICES LAYER                                  │
│                                                                        │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐              │
│  │ Paraphrase   │  │ Plagiarism   │  │ AI Detection │              │
│  │ Service      │  │ Service      │  │ Service      │              │
│  │ Port: 8001   │  │ Port: 8002   │  │ Port: 8003   │              │
│  │ 95%+ Acc     │  │ 95%+ Acc     │  │ 99%+ Acc     │              │
│  └──────────────┘  └──────────────┘  └──────────────┘              │
│                                                                        │
│  ┌──────────────┐  ┌──────────────┐                                 │
│  │ Summarizer   │  │ Sentiment    │                                 │
│  │ Service      │  │ Service      │                                 │
│  │ Port: 8005   │  │ Port: 8006   │                                 │
│  │ 98%+ Acc     │  │ 97%+ Acc     │                                 │
│  └──────────────┘  └──────────────┘                                 │
│                                                                        │
│  ┌────────────────────────────────────────────────────────────┐     │
│  │              Fallback Cloud APIs                            │     │
│  │  • Google Gemini  • Groq  • Cohere                         │     │
│  └────────────────────────────────────────────────────────────┘     │
└──────────────────────────────────────────────────────────────────────┘
                      │
        ┌─────────────┴─────────────┐
        │                           │
        ▼                           ▼
┌──────────────────────┐    ┌──────────────────────┐
│  DATABASE LAYER      │    │  BACKUP SYSTEM ⭐    │
│                      │    │                      │
│  ┌────────────────┐ │    │  ┌────────────────┐ │
│  │  MySQL Master  │ │    │  │  Automated     │ │
│  │  (Write)       │ │    │  │  Backups       │ │
│  │                │ │    │  │                │ │
│  │  • Users       │ │    │  │  • Daily 3AM   │ │
│  │  • Subscript.  │ │    │  │  • Compressed  │ │
│  │  • Payments    │ │    │  │  • 30d Retain  │ │
│  │  • ML Results  │ │    │  │  • Auto Clean  │ │
│  └────────┬───────┘ │    │  └────────────────┘ │
│           │         │    │                      │
│           │ Repl.   │    │  Location:           │
│           ▼         │    │  storage/app/backups │
│  ┌────────────────┐ │    └──────────────────────┘
│  │  MySQL Replica │ │
│  │  (Read) ⭐     │ │
│  │                │ │
│  │  • Analytics   │ │
│  │  • Reports     │ │
│  │  • Dashboards  │ │
│  └────────────────┘ │
└──────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                    SCHEDULED TASKS (Laravel Scheduler)                │
│                                                                        │
│  Every Minute:                                                        │
│  • Health Check (Monitor all services)                               │
│                                                                        │
│  Daily 2:00 AM:                                                       │
│  • Process Expired Subscriptions                                     │
│                                                                        │
│  Daily 3:00 AM:                                                       │
│  • Database Backup                                                    │
│                                                                        │
│  Daily:                                                               │
│  • Queue Maintenance (Prune old jobs)                                │
│                                                                        │
│  Weekly Sunday 4:00 AM:                                               │
│  • Backup Cleanup (Remove old backups)                               │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                         EXTERNAL SERVICES                             │
│                                                                        │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐              │
│  │   Paystack   │  │    Google    │  │   FFmpeg     │              │
│  │   Payment    │  │    OAuth     │  │   Video      │              │
│  └──────────────┘  └──────────────┘  └──────────────┘              │
│                                                                        │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐              │
│  │    Email     │  │     CDN      │  │   Sentry     │              │
│  │   Service    │  │  (Optional)  │  │   Errors     │              │
│  └──────────────┘  └──────────────┘  └──────────────┘              │
└──────────────────────────────────────────────────────────────────────┘
```

## Request Flow Examples

### 1. Plagiarism Check (Async)
```
User Request
    ↓
Laravel Controller
    ↓
Check Feature Access (Middleware)
    ↓
Dispatch Job to Queue ⭐
    ↓
Return Job ID to User
    ↓
[Background Processing]
    ↓
Queue Worker Picks Job ⭐
    ↓
API Gateway ⭐
    ↓
Circuit Breaker Check ⭐
    ↓
Python Plagiarism Service (Port 8002)
    ↓
Cache Result (Redis)
    ↓
Update Database
    ↓
Send Notification to User
```

### 2. Health Check
```
Scheduler (Every Minute)
    ↓
Health Check Command ⭐
    ↓
Health Monitor Service ⭐
    ↓
Check All Python Services
    ↓
Check Database
    ↓
Check Redis
    ↓
Cache Results (5 min)
    ↓
If Unhealthy → Send Email Alert ⭐
```

### 3. Database Backup
```
Scheduler (Daily 3:00 AM)
    ↓
Backup Command ⭐
    ↓
Database Backup Service ⭐
    ↓
mysqldump → SQL File
    ↓
Gzip Compression
    ↓
Save to storage/app/backups/
    ↓
Clean Old Backups (30+ days)
    ↓
Log Success/Failure
```

## Key Improvements (⭐ = New)

1. ⭐ **API Gateway** - Centralized service calls with circuit breaker
2. ⭐ **Queue System** - Async processing with Redis
3. ⭐ **Health Monitoring** - Real-time service health checks
4. ⭐ **Database Replication** - Read/write splitting
5. ⭐ **Automated Backups** - Daily backups with retention
6. ⭐ **Performance Monitoring** - APM integration
7. ⭐ **CDN Support** - Fast static asset delivery
8. ⭐ **Circuit Breaker** - Automatic failover
9. ⭐ **Scheduled Tasks** - Automated maintenance

## Technology Stack

### Backend
- Laravel 11 (PHP 8.2+)
- MySQL 8.0 (with replication support)
- Redis (Cache + Queue)
- Python 3.8+ (ML Services)

### Frontend
- Blade Templates
- JavaScript/jQuery
- Bootstrap/Tailwind CSS

### Infrastructure
- Windows Server / XAMPP
- FFmpeg (Video processing)
- Composer (PHP dependencies)
- pip (Python dependencies)

### Monitoring & Tools
- Sentry (Error tracking)
- New Relic / DataDog (APM)
- Laravel Scheduler (Cron jobs)
- Redis (Cache + Queue)

### External Services
- Paystack (Payments)
- Google OAuth (Authentication)
- Email Service (Notifications)
- CDN (Optional - CloudFlare/CloudFront)

## Performance Metrics

### Response Times
- Cached requests: < 100ms
- ML API calls: 500ms - 1s
- Queue jobs: 1-5 minutes
- Database queries: < 50ms

### Accuracy
- Plagiarism Detection: 95%+
- AI Detection: 99%+
- Text Summarization: 98%+
- Sentiment Analysis: 97%+
- Paraphrasing: 95%+

### Availability
- Target uptime: 99.9%
- Health checks: Every minute
- Auto-recovery: Circuit breaker
- Backup frequency: Daily

## Scalability

### Horizontal Scaling
- Add more queue workers
- Add more Python service instances
- Add more database read replicas
- Use load balancer for services

### Vertical Scaling
- Increase server resources
- Optimize database queries
- Increase Redis memory
- Optimize Python models

### Caching Strategy
- Redis for ML results (1 hour TTL)
- Redis for sessions
- Redis for application cache
- CDN for static assets

## Security Layers

1. **Application Layer**
   - Authentication (Laravel Sanctum)
   - Two-Factor Authentication (TOTP)
   - CSRF Protection
   - Rate Limiting

2. **Database Layer**
   - Encrypted connections
   - Prepared statements
   - Read/write separation
   - Regular backups

3. **API Layer**
   - API key authentication
   - Request validation
   - Rate limiting
   - Circuit breaker

4. **Infrastructure Layer**
   - HTTPS/SSL
   - Firewall rules
   - Secure credentials (.env)
   - Regular updates

---

**Legend:**
- ⭐ = New feature/improvement
- → = Data flow
- ↓ = Sequential step
