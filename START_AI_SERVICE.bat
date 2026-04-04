@echo off
REM IntegrityScan Python AI Service Starter
REM This script starts the FastAPI service on port 8001

title IntegrityScan AI Service
color 0A

echo.
echo ============================================================
echo IntegrityScan Python AI Service
echo ============================================================
echo.

cd /d "%~dp0"

REM Check if Python is installed
python --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: Python is not installed or not in PATH
    echo Please install Python 3.8+ from https://www.python.org
    pause
    exit /b 1
)

echo Starting service...
echo.

python start_service.py

pause
