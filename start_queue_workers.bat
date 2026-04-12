@echo off
echo ========================================
echo IntegrityScan Queue Workers
echo ========================================
echo.

cd /d "%~dp0"

echo Starting Queue Workers...
echo.

REM Start default queue worker
start "Queue Worker - Default" cmd /k "php artisan queue:work --queue=default --tries=3 --timeout=300"

REM Start high priority queue worker
start "Queue Worker - High Priority" cmd /k "php artisan queue:work --queue=high --tries=3 --timeout=180"

REM Start low priority queue worker
start "Queue Worker - Low Priority" cmd /k "php artisan queue:work --queue=low --tries=3 --timeout=600"

echo.
echo ✓ Queue workers started in separate windows
echo.
echo To stop workers, close their command windows
echo.
pause
