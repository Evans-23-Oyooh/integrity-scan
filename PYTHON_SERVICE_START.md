# Starting the Python AI Service

The plagiarism check rewrite feature requires the Python AI service to be running. Follow these steps:

## Quick Start

1. **Double-click** `start_python_service.bat` in the project root directory
   - This will automatically install dependencies and start the service
   - The service will run on `http://localhost:8001`

2. **Wait for the service to start** (first run may take 2-3 minutes as it downloads ML models)
   - You'll see: `Uvicorn running on http://0.0.0.0:8001`

3. **Test the service** by visiting:
   - http://localhost:8001/health
   - You should see a JSON response with status "ok"

4. **Now use the plagiarism checker**:
   - Go to http://127.0.0.1:8000/plagiarism-check
   - Paste text and click "Check for Plagiarism"
   - Click "Rewrite Text" or "Humanize Text" to rewrite plagiarized content

## Manual Start (if batch file doesn't work)

Open Command Prompt and run:

```bash
cd c:\xampp\htdocs\integrity\python
pip install -r requirements.txt
python main.py
```

## Troubleshooting

### Service won't start
- Make sure Python 3.8+ is installed: `python --version`
- Check if port 8001 is available: `netstat -ano | findstr :8001`
- If port is in use, kill the process or change the port in `main.py`

### Dependencies installation fails
- Update pip: `python -m pip install --upgrade pip`
- Try installing one by one: `pip install fastapi uvicorn torch transformers`

### Models downloading slowly
- First run downloads ~2GB of ML models
- This is normal and only happens once
- Keep the service running in the background

### Service is running but rewrite still fails
- Check if service is responding: http://localhost:8001/health
- Check Laravel logs: `storage/logs/laravel.log`
- Restart both the Python service and Laravel

## Features Available

Once the service is running, these features work:

✅ Plagiarism Detection
✅ Plagiarism Rewriting (Paraphrase)
✅ AI Humanization
✅ Text Summarization
✅ Sentiment Analysis
✅ AI Detection
✅ Text Statistics

## Keep Service Running

To keep the service running in the background:

1. Start the batch file
2. Minimize the window (don't close it)
3. The service will continue running

Or use a process manager like PM2:
```bash
npm install -g pm2
pm2 start "python main.py" --name "integrity-ai"
pm2 save
pm2 startup
```
