@echo off
echo Starting IntegrityScan Python AI Service...
echo.

cd /d "c:\xampp\htdocs\integrity\python"

echo Checking Python installation...
python --version

echo.
echo Installing/updating dependencies...
pip install -r requirements.txt --quiet

echo.
echo Starting FastAPI service on http://localhost:8001
echo Press Ctrl+C to stop the service
echo.

python main.py
pause
