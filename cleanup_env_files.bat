@echo off
echo ========================================
echo Environment Files Cleanup
echo ========================================
echo.

cd /d "%~dp0"

echo This script will:
echo 1. Backup old .env files to storage/backups/
echo 2. Keep only the consolidated .env file
echo.
echo Press Ctrl+C to cancel, or
pause

echo.
echo Creating backup directory...
if not exist "storage\backups" mkdir "storage\backups"

set TIMESTAMP=%date:~-4%%date:~-7,2%%date:~-10,2%_%time:~0,2%%time:~3,2%%time:~6,2%
set TIMESTAMP=%TIMESTAMP: =0%

echo.
echo Backing up old .env files...

if exist ".env.example" (
    copy ".env.example" "storage\backups\.env.example.%TIMESTAMP%.bak"
    echo ✓ Backed up .env.example
)

if exist ".env.backup" (
    copy ".env.backup" "storage\backups\.env.backup.%TIMESTAMP%.bak"
    echo ✓ Backed up .env.backup
)

echo.
echo Removing old .env files...

if exist ".env.example" (
    del ".env.example"
    echo ✓ Removed .env.example
)

if exist ".env.backup" (
    del ".env.backup"
    echo ✓ Removed .env.backup
)

echo.
echo ========================================
echo Cleanup Complete!
echo ========================================
echo.
echo Current environment file: .env
echo Backups saved to: storage\backups\
echo.
echo IMPORTANT: Review your .env file and update:
echo - SENTRY_LARAVEL_DSN
echo - HEALTH_CHECK_ALERT_EMAIL
echo - CDN_URL (if using CDN)
echo - QUEUE_CONNECTION=redis
echo - CACHE_STORE=redis
echo.
pause
