@extends('layouts.app')
@section('title', 'API Test - IntegrityScan')
@section('content')

<style>
    .test-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 30px 24px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 4px 12px rgba(16,185,129,0.15); }
    .test-header h1 { margin: 0 0 6px 0; font-size: 22px; font-weight: 700; }
    .test-header p { margin: 0; opacity: .9; font-size: 13px; }
    .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .test-section { margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid #e5e5e5; }
    .test-section:last-child { border-bottom: none; }
    .test-section h3 { font-size: 16px; font-weight: 700; color: #1a1a1a; margin-bottom: 16px; }
    .test-btn { padding: 10px 16px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 13px; transition: all 0.2s; }
    .test-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
    .test-btn:disabled { opacity: 0.5; cursor: not-allowed; }
    .result { background: #f9fafb; border-radius: 8px; padding: 16px; margin-top: 12px; font-family: monospace; font-size: 12px; max-height: 300px; overflow-y: auto; border-left: 4px solid #10b981; line-height: 1.5; }
    .result.error { border-left-color: #dc2626; background: #fef2f2; color: #991b1b; }
    .result.success { border-left-color: #10b981; background: #f0fdf4; color: #065f46; }
    .result.loading { border-left-color: #f59e0b; background: #fffbeb; color: #92400e; }
    textarea { width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; min-height: 100px; font-family: inherit; resize: vertical; }
    textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
    .api-url { background: #f9fafb; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 12px; color: #6b7280; border-left: 4px solid #10b981; }
</style>

<div style="max-width: 1000px; margin: 0 auto; padding: 20px;">
    <div class="test-header">
        <h1>API Test Dashboard</h1>
        <p>Test the Render Python API endpoints (Server-side)</p>
    </div>

    <div class="card">
        <div class="api-url">
            API URL: {{ config('services.railway.base_url') }}
        </div>
        <button class="test-btn" onclick="testHealth()">Check API Health</button>
        <div id="healthResult"></div>
    </div>

    <div class="card">
        <div class="test-section">
            <h3>AI Detection</h3>
            <textarea id="aiText" placeholder="Enter text to check for AI generation..."></textarea>
            <button class="test-btn" onclick="testAIDetection()" style="margin-top: 12px;">Test AI Detection</button>
            <div id="aiResult"></div>
        </div>

        <div class="test-section">
            <h3>Sentiment Analysis</h3>
            <textarea id="sentimentText" placeholder="Enter text for sentiment analysis..."></textarea>
            <button class="test-btn" onclick="testSentiment()" style="margin-top: 12px;">Test Sentiment</button>
            <div id="sentimentResult"></div>
        </div>

        <div class="test-section">
            <h3>Text Summarization</h3>
            <textarea id="summaryText" placeholder="Enter text to summarize (min 50 chars)..."></textarea>
            <button class="test-btn" onclick="testSummarize()" style="margin-top: 12px;">Test Summarization</button>
            <div id="summaryResult"></div>
        </div>

        <div class="test-section">
            <h3>Text Statistics</h3>
            <textarea id="statsText" placeholder="Enter text for statistics..."></textarea>
            <button class="test-btn" onclick="testStatistics()" style="margin-top: 12px;">Test Statistics</button>
            <div id="statsResult"></div>
        </div>

        <div class="test-section">
            <h3>Text Humanization</h3>
            <textarea id="humanizeText" placeholder="Enter AI-generated text to humanize..."></textarea>
            <div style="margin-top: 12px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px;">Intensity:</label>
                <select id="humanizeIntensity" style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px;">
                    <option value="light">Light</option>
                    <option value="moderate" selected>Moderate</option>
                    <option value="aggressive">Aggressive</option>
                </select>
            </div>
            <button class="test-btn" onclick="testHumanize()" style="margin-top: 12px;">Test Humanization</button>
            <div id="humanizeResult"></div>
        </div>

        <div class="test-section">
            <h3>Plagiarism Detection</h3>
            <textarea id="plagiarismText" placeholder="Enter text to check for plagiarism..."></textarea>
            <button class="test-btn" onclick="testPlagiarism()" style="margin-top: 12px;">Test Plagiarism</button>
            <div id="plagiarismResult"></div>
        </div>
    </div>
</div>

<script>
function showResult(elementId, data, isError = false) {
    const el = document.getElementById(elementId);
    el.className = 'result ' + (isError ? 'error' : 'success');
    el.textContent = JSON.stringify(data, null, 2);
}

function showLoading(elementId) {
    const el = document.getElementById(elementId);
    el.className = 'result loading';
    el.textContent = 'Testing...';
}

async function testHealth() {
    showLoading('healthResult');
    try {
        const res = await fetch('{{ route("api.test.health") }}');
        const data = await res.json();
        showResult('healthResult', data, data.status === 'error');
    } catch (err) {
        showResult('healthResult', { error: err.message }, true);
    }
}

async function testAIDetection() {
    const text = document.getElementById('aiText').value.trim();
    if (!text) { alert('Please enter text'); return; }
    
    showLoading('aiResult');
    try {
        const res = await fetch('{{ route("api.test.ai-detection") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ text })
        });
        const data = await res.json();
        showResult('aiResult', data, data.status === 'error');
    } catch (err) {
        showResult('aiResult', { error: err.message }, true);
    }
}

async function testSentiment() {
    const text = document.getElementById('sentimentText').value.trim();
    if (!text) { alert('Please enter text'); return; }
    
    showLoading('sentimentResult');
    try {
        const res = await fetch('{{ route("api.test.sentiment") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ text })
        });
        const data = await res.json();
        showResult('sentimentResult', data, data.status === 'error');
    } catch (err) {
        showResult('sentimentResult', { error: err.message }, true);
    }
}

async function testSummarize() {
    const text = document.getElementById('summaryText').value.trim();
    if (text.length < 50) { alert('Please enter at least 50 characters'); return; }
    
    showLoading('summaryResult');
    try {
        const res = await fetch('{{ route("api.test.summarize") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ text })
        });
        const data = await res.json();
        showResult('summaryResult', data, data.status === 'error');
    } catch (err) {
        showResult('summaryResult', { error: err.message }, true);
    }
}

async function testStatistics() {
    const text = document.getElementById('statsText').value.trim();
    if (!text) { alert('Please enter text'); return; }
    
    showLoading('statsResult');
    try {
        const res = await fetch('{{ route("api.test.statistics") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ text })
        });
        const data = await res.json();
        showResult('statsResult', data, data.status === 'error');
    } catch (err) {
        showResult('statsResult', { error: err.message }, true);
    }
}

async function testHumanize() {
    const text = document.getElementById('humanizeText').value.trim();
    const intensity = document.getElementById('humanizeIntensity').value;
    if (!text) { alert('Please enter text'); return; }
    
    showLoading('humanizeResult');
    try {
        const res = await fetch('{{ route("api.test.humanize") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ text, intensity })
        });
        const data = await res.json();
        showResult('humanizeResult', data, data.status === 'error');
    } catch (err) {
        showResult('humanizeResult', { error: err.message }, true);
    }
}

async function testPlagiarism() {
    const text = document.getElementById('plagiarismText').value.trim();
    if (!text) { alert('Please enter text'); return; }
    
    showLoading('plagiarismResult');
    try {
        const res = await fetch('{{ route("api.test.plagiarism") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ text })
        });
        const data = await res.json();
        showResult('plagiarismResult', data, data.status === 'error');
    } catch (err) {
        showResult('plagiarismResult', { error: err.message }, true);
    }
}

// Auto-test health on page load
window.addEventListener('load', testHealth);
</script>

@endsection
