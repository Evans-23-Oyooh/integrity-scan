@echo off
echo ========================================
echo IntegrityScan - System Setup
echo ========================================
echo.

cd /d "%~dp0"

echo [1/8] Installing Composer dependencies...
call composer install --optimize-autoloader
if errorlevel 1 (
    echo ERROR: Composer install failed
    pause
    exit /b 1
)

echo.
echo [2/8] Generating optimized autoload files...
call composer dump-autoload -o

echo.
echo [3/8] Creating required directories...
if not exist "storage\app\backups" mkdir "storage\app\backups"
if not exist "storage\logs" mkdir "storage\logs"
if not exist "storage\framework\cache" mkdir "storage\framework\cache"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"

echo.
echo [4/8] Setting up database...
php artisan migrate --force
if errorlevel 1 (
    echo WARNING: Database migration failed - check your DB connection
)

echo.
echo [5/8] Clearing and caching configuration...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache

echo.
echo [6/8] Running health check...
php artisan health:check

echo.
echo [7/8] Creating initial database backup...
php artisan backup:database

echo.
echo [8/8] Setup complete!
echo.
echo ========================================
echo Next Steps:
echo ========================================
echo.
echo 1. Start Python services:
echo    start_all_services.bat
echo.
echo 2. Start queue workers:
echo    start_queue_workers.bat
echo.
echo 3. Set up Laravel scheduler in Task Scheduler:
echo    Program: php.exe
echo    Arguments: %cd%\artisan schedule:run
echo    Trigger: Every 1 minute
echo.
echo 4. Configure production settings in .env:
echo    - SENTRY_LARAVEL_DSN
echo    - HEALTH_CHECK_ALERT_EMAIL
echo    - CDN_URL (if using CDN)
echo    - Redis connection
echo.
echo 5. Review SYSTEM_IMPROVEMENTS.md for full documentation
echo.
echo ========================================
pause
