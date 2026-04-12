@echo off
echo ========================================
echo Sync Python Services to API Repository
echo ========================================
echo.

REM Set variables
set "CURRENT_DIR=%cd%"
set "TEMP_DIR=%TEMP%\integrityscan-api-sync"
set "GITHUB_REPO=https://github.com/Evans-23-Oyooh/integrityscan-ai-api.git"

echo Step 1: Cloning API repository...
if exist "%TEMP_DIR%" rmdir /s /q "%TEMP_DIR%"
git clone %GITHUB_REPO% "%TEMP_DIR%"

if errorlevel 1 (
    echo ERROR: Failed to clone repository
    pause
    exit /b 1
)

echo.
echo Step 2: Copying Python files...
xcopy /E /I /Y "%CURRENT_DIR%\python\*" "%TEMP_DIR%\"

echo.
echo Step 3: Committing changes...
cd /d "%TEMP_DIR%"
git config user.email "evansoyoo97@gmail.com"
git config user.name "Evans-23-Oyooh"
git add -A
git commit -m "Update Python services with latest improvements"

echo.
echo Step 4: Pushing to GitHub...
git push origin main

if errorlevel 1 (
    echo ERROR: Failed to push changes
    cd /d "%CURRENT_DIR%"
    pause
    exit /b 1
)

echo.
echo ========================================
echo SUCCESS! Python services synced to API repo
echo Render will auto-deploy the changes
echo ========================================
echo.

cd /d "%CURRENT_DIR%"
rmdir /s /q "%TEMP_DIR%"

pause
