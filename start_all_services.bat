@echo off
REM Start all Python microservices for IntegrityScan
REM Services: Main (8001), Plagiarism (8002), AI Detection (8003), Summarizer (8005), Sentiment (8006)

setlocal enabledelayedexpansion

cd /d "%~dp0python"

echo.
echo ========================================
echo Starting IntegrityScan Python Services
echo ========================================
echo.

REM Check if Python is installed
python --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: Python is not installed or not in PATH
    echo Please install Python 3.8+ and add it to your system PATH
    pause
    exit /b 1
)

REM Install requirements if needed
echo Checking dependencies...
pip install -q -r requirements.txt 2>nul

echo.
echo Starting services...
echo.

REM Start Main Service (8001)
echo [1/5] Starting Main Service on port 8001...
start "IntegrityScan Main (8001)" cmd /k python main.py

REM Wait a moment for the first service to start
timeout /t 2 /nobreak

REM Start Plagiarism Service (8002)
echo [2/5] Starting Plagiarism Detection on port 8002...
start "IntegrityScan Plagiarism (8002)" cmd /k python plagiarism.py

REM Start AI Detection Service (8003)
echo [3/5] Starting AI Detection on port 8003...
start "IntegrityScan AI Detection (8003)" cmd /k python ai_detection.py

REM Start Summarizer Service (8005)
echo [4/5] Starting Text Summarizer on port 8005...
start "IntegrityScan Summarizer (8005)" cmd /k python summarizer.py

REM Start Sentiment Service (8006)
echo [5/5] Starting Sentiment Analysis on port 8006...
start "IntegrityScan Sentiment (8006)" cmd /k python sentiment.py

echo.
echo ========================================
echo All services started!
echo ========================================
echo.
echo Services running on:
echo   - Main Service:        http://localhost:8001
echo   - Plagiarism:          http://localhost:8002
echo   - AI Detection:        http://localhost:8003
echo   - Summarizer:          http://localhost:8005
echo   - Sentiment Analysis:  http://localhost:8006
echo.
echo Test endpoints:
echo   - http://localhost:8001/health
echo   - http://localhost:8002/health
echo   - http://localhost:8003/health
echo   - http://localhost:8005/health
echo   - http://localhost:8006/health
echo.
echo Press Ctrl+C in any window to stop a service
echo.
pause
