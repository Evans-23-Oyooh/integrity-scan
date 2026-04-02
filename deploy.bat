@echo off
REM IntegrityScan Railway Deployment Quick Start (Windows)

setlocal enabledelayedexpansion

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║   IntegrityScan - Railway Deployment Quick Start (Windows) ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

REM Check if running from correct directory
if not exist "python\main.py" (
    echo Error: Run this script from the integrity root directory
    pause
    exit /b 1
)

:menu
echo.
echo What would you like to do?
echo 1) Setup for local testing
echo 2) Deploy to Railway
echo 3) Test local API
echo 4) Update .env for Railway
echo 5) Check service health
echo 6) View deployment guide
echo 0) Exit
echo.
set /p choice="Enter choice [0-6]: "

if "%choice%"=="1" goto setup_local
if "%choice%"=="2" goto deploy_railway
if "%choice%"=="3" goto test_local
if "%choice%"=="4" goto update_env
if "%choice%"=="5" goto check_health
if "%choice%"=="6" goto view_guide
if "%choice%"=="0" goto end
echo Invalid choice
goto menu

:setup_local
echo.
echo Setting up for local testing...
echo.

REM Check Python
python --version >nul 2>&1
if errorlevel 1 (
    echo Error: Python not found. Please install Python 3.11+
    pause
    exit /b 1
)

for /f "tokens=*" %%i in ('python --version') do set PYTHON_VERSION=%%i
echo [OK] Python found: %PYTHON_VERSION%

REM Create virtual environment
if not exist "python\venv" (
    echo Creating virtual environment...
    cd python
    python -m venv venv
    cd ..
    echo [OK] Virtual environment created
)

REM Install dependencies
echo Installing dependencies...
call python\venv\Scripts\activate.bat
pip install -r python\requirements.txt -q
echo [OK] Dependencies installed

echo.
echo Setup complete!
echo To start the service locally, run:
echo   cd python
echo   venv\Scripts\activate.bat
echo   python -m uvicorn main:app --host 0.0.0.0 --port 8001
echo.
pause
goto menu

:deploy_railway
echo.
echo Preparing for Railway deployment...
echo.

REM Check if git is initialized
if not exist ".git" (
    echo Initializing git repository...
    git init
    git add .
    git commit -m "Initial commit with Railway deployment config"
    echo [OK] Git repository initialized
)

REM Check Railway CLI
where railway >nul 2>&1
if errorlevel 1 (
    echo Railway CLI not found. Installing...
    npm install -g @railway/cli
)

echo.
echo [OK] Next steps:
echo 1. Go to https://railway.app
echo 2. Sign up with GitHub
echo 3. Create new project
echo 4. Select 'Deploy from GitHub'
echo 5. Choose your integrity repository
echo 6. Set root directory to: python/
echo 7. Add environment variables:
echo    - PORT=8000
echo    - PYTHONUNBUFFERED=1
echo    - PYTHONDONTWRITEBYTECODE=1
echo 8. Deploy!
echo.
echo After deployment, update .env with your Railway URL
echo.
pause
goto menu

:test_local
echo.
echo Testing local API...
echo.

REM Check if service is running
curl -s http://localhost:8001/health >nul 2>&1
if errorlevel 1 (
    echo Error: Service not running on http://localhost:8001
    echo Start it with: cd python ^&^& python -m uvicorn main:app --host 0.0.0.0 --port 8001
    pause
    goto menu
)

echo [OK] Service is running
echo.
echo Testing endpoints...

REM Health check
echo Testing Health check...
curl -s http://localhost:8001/health | findstr "ok" >nul
if errorlevel 1 (
    echo [FAIL] Health check
) else (
    echo [OK] Health check
)

REM AI Detection
echo Testing AI Detection...
curl -s -X POST http://localhost:8001/detect-ai ^
    -H "Content-Type: application/json" ^
    -d "{\"text\": \"This is a test sentence.\"}" | findstr "ai_score" >nul
if errorlevel 1 (
    echo [FAIL] AI Detection
) else (
    echo [OK] AI Detection
)

REM Sentiment
echo Testing Sentiment Analysis...
curl -s -X POST http://localhost:8001/sentiment ^
    -H "Content-Type: application/json" ^
    -d "{\"text\": \"I love this!\"}" | findstr "sentiment" >nul
if errorlevel 1 (
    echo [FAIL] Sentiment Analysis
) else (
    echo [OK] Sentiment Analysis
)

REM Summarization
echo Testing Summarization...
curl -s -X POST http://localhost:8001/summarize ^
    -H "Content-Type: application/json" ^
    -d "{\"text\": \"This is a long text that needs to be summarized. It contains multiple sentences and ideas that should be condensed into a shorter version.\"}" | findstr "summary" >nul
if errorlevel 1 (
    echo [FAIL] Summarization
) else (
    echo [OK] Summarization
)

echo.
echo All tests completed!
echo.
pause
goto menu

:update_env
echo.
set /p railway_url="Enter your Railway API URL (e.g., https://integrity-main.up.railway.app): "

if "!railway_url!"=="" (
    echo URL cannot be empty
    pause
    goto menu
)

REM Update .env
findstr /M "RAILWAY_API_URL=" .env >nul
if errorlevel 1 (
    echo RAILWAY_API_URL=!railway_url! >> .env
) else (
    for /f "delims=" %%i in ('type .env ^| findstr /V "RAILWAY_API_URL="') do (
        echo %%i
    ) > .env.tmp
    echo RAILWAY_API_URL=!railway_url! >> .env.tmp
    move /y .env.tmp .env >nul
)

echo [OK] .env updated
echo RAILWAY_API_URL=!railway_url!
echo.
pause
goto menu

:check_health
echo.
echo Checking service health...
echo.

REM Check local
echo Testing Local service (http://localhost:8001)...
curl -s http://localhost:8001/health >nul 2>&1
if errorlevel 1 (
    echo [OFFLINE] Local service
) else (
    echo [ONLINE] Local service
)

REM Check Railway
for /f "tokens=2 delims==" %%i in ('findstr "RAILWAY_API_URL=" .env') do (
    set railway_url=%%i
)

if not "!railway_url!"=="" (
    echo Testing Railway service (!railway_url!)...
    curl -s !railway_url!/health >nul 2>&1
    if errorlevel 1 (
        echo [OFFLINE] Railway service
    ) else (
        echo [ONLINE] Railway service
    )
)

echo.
pause
goto menu

:view_guide
type RAILWAY_DEPLOYMENT.md
pause
goto menu

:end
echo Goodbye!
endlocal
