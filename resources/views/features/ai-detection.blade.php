@extends('layouts.app')
@section('title', 'AI Detection - IntegrityScan')
@section('content')

<style>
* { box-sizing: border-box; }

.ai-header {
    background: linear-gradient(135deg,#10b981,#059669);
    color: white;
    padding: 22px 28px;
    border-radius: 12px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 16px rgba(16,185,129,.2);
}
.ai-header h1 { margin:0 0 3px; font-size:20px; font-weight:700; }
.ai-header p  { margin:0; font-size:12px; opacity:.9; }

/* ── Two-panel editor ── */
.editor-wrap {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
}
.panel {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    display: flex;
    flex-direction: column;
    min-height: 500px;
}
.panel-head {
    padding: 12px 18px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fafafa;
    border-radius: 12px 12px 0 0;
    flex-shrink: 0;
}
.panel-head .ptitle { font-size:13px; font-weight:700; color:#111; display:flex; align-items:center; gap:7px; }
.panel-head .pmeta  { font-size:11px; color:#9ca3af; }

/* Input textarea */
.input-area {
    flex: 1;
    width: 100%;
    padding: 16px;
    border: none;
    outline: none;
    font-size: 14px;
    font-family: 'Segoe UI', sans-serif;
    line-height: 1.8;
    resize: none;
    color: #1f2937;
    border-radius: 0 0 12px 12px;
    background: white;
}
.input-area::placeholder { color: #c4c4c4; }

/* Highlight display */
.highlight-area {
    flex: 1;
    padding: 16px;
    font-size: 14px;
    font-family: 'Segoe UI', sans-serif;
    line-height: 1.8;
    overflow-y: auto;
    color: #1f2937;
    border-radius: 0 0 12px 12px;
    white-space: pre-wrap;
    word-wrap: break-word;
    position: relative;
}
.highlight-area.empty { color: #c4c4c4; font-style: italic; }

/* AI highlight */
.hl-yellow {
    background: #fef3c7;
    color: #92400e;
    border-bottom: 2px solid #f59e0b;
    border-radius: 3px;
    padding: 1px 2px;
    cursor: pointer;
    position: relative;
}
.hl-yellow:hover { background: #fde68a; }

/* Tooltip */
.hl-tooltip {
    display: none;
    position: absolute;
    bottom: calc(100% + 8px);
    left: 0;
    background: #1f2937;
    color: white;
    font-size: 11px;
    padding: 6px 10px;
    border-radius: 7px;
    white-space: nowrap;
    z-index: 100;
    pointer-events: none;
    max-width: 280px;
    white-space: normal;
    line-height: 1.4;
    box-shadow: 0 4px 12px rgba(0,0,0,.3);
}
.hl-tooltip::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 12px;
    border: 5px solid transparent;
    border-top-color: #1f2937;
}
.hl-yellow:hover .hl-tooltip { display: block; }

/* ── Controls bar ── */
.controls-bar {
    background: white;
    border-radius: 12px;
    padding: 18px 22px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.word-pill {
    margin-left: auto;
    font-size: 12px;
    font-weight: 600;
    color: #6b7280;
    background: #f3f4f6;
    padding: 6px 14px;
    border-radius: 20px;
}
.word-pill.warn { color: #d97706; background: #fef3c7; }
.word-pill.over { color: #dc2626; background: #fee2e2; }

.btn-check {
    padding: 11px 28px;
    background: linear-gradient(135deg,#10b981,#059669);
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all .2s;
    white-space: nowrap;
}
.btn-check:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,.35); }
.btn-check:disabled { opacity: .45; cursor: not-allowed; transform: none; }

.btn-remove {
    padding: 11px 22px;
    background: linear-gradient(135deg,#8b5cf6,#7c3aed);
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 7px;
    transition: all .2s;
    white-space: nowrap;
}
.btn-remove:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(139,92,246,.35); color: white; }
.btn-remove.disabled { opacity: .45; pointer-events: none; }

/* ── Score bar ── */
.score-bar {
    display: none;
    background: white;
    border-radius: 12px;
    padding: 20px 24px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    margin-bottom: 16px;
}
.score-bar.show { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }

.score-ring-sm {
    width: 80px; height: 80px;
    border-radius: 50%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    flex-shrink: 0;
    font-weight: 800;
    border: 4px solid;
}
.score-ring-sm .snum { font-size: 24px; line-height: 1; }
.score-ring-sm .slbl { font-size: 10px; opacity: .8; }

.score-details { flex: 1; }
.score-details h3 { margin: 0 0 4px; font-size: 16px; font-weight: 700; }
.score-details p  { margin: 0; font-size: 13px; color: #6b7280; }

.prog-wrap { background: #f3f4f6; border-radius: 99px; height: 8px; overflow: hidden; margin-top: 8px; }
.prog-bar  { height: 8px; border-radius: 99px; transition: width .8s ease; }

.stat-chips { display: flex; gap: 10px; flex-wrap: wrap; }
.stat-chip {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 8px 14px;
    text-align: center;
    min-width: 80px;
}
.stat-chip .cv { font-size: 20px; font-weight: 800; color: #111; }
.stat-chip .cl { font-size: 11px; color: #6b7280; margin-top: 1px; }

/* ── Loading overlay ── */
.loading-overlay {
    display: none;
    position: absolute;
    inset: 0;
    background: rgba(255,255,255,.85);
    border-radius: 0 0 12px 12px;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 12px;
    z-index: 10;
}
.loading-overlay.show { display: flex; }
.spinner { width: 36px; height: 36px; border: 3px solid #e5e7eb; border-top-color: #10b981; border-radius: 50%; animation: spin .7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ── Recent table ── */
.card { background: white; border-radius: 12px; padding: 22px; box-shadow: 0 2px 10px rgba(0,0,0,.07); margin-bottom: 16px; }
.rtable { width: 100%; border-collapse: collapse; }
.rtable th { padding: 10px 14px; font-size: 11px; font-weight: 700; color: #6b7280; background: #f9fafb; border-bottom: 2px solid #e5e7eb; text-transform: uppercase; letter-spacing: .4px; text-align: left; }
.rtable td { padding: 11px 14px; font-size: 13px; border-bottom: 1px solid #f3f4f6; }
.rtable tr:last-child td { border-bottom: none; }
.badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.badge-ok  { background: #d1fae5; color: #065f46; }
.badge-bad { background: #fee2e2; color: #991b1b; }

@media (max-width: 768px) {
    .editor-wrap { grid-template-columns: 1fr; }
    .controls-bar { flex-direction: column; align-items: stretch; }
    .word-pill { margin-left: 0; }
}
</style>

<div style="width:100%;">

    <div class="ai-header">
        <div>
            <h1><i class="fas fa-robot" style="margin-right:9px;"></i>AI Content Detection</h1>
            <p>Detect AI-generated text with 12+ linguistic markers</p>
        </div>
        <div style="font-size:12px; opacity:.9; display:flex; align-items:center; gap:6px;">
            <i class="fas fa-circle" style="color:#4ade80; font-size:8px;"></i> Live detection
        </div>
    </div>

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius:10px; margin-bottom:16px;">
        <i class="fas fa-exclamation-circle" style="margin-right:7px;"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Controls --}}
    <div class="controls-bar">
        <button class="btn-check" id="checkBtn" disabled>
            <i class="fas fa-robot" id="checkIcon"></i>
            <span id="checkLabel">Detect AI Content</span>
        </button>
        @auth
        <button class="btn-remove disabled" id="removeBtn">
            <i class="fas fa-user-edit" id="removeIcon"></i>
            <span id="removeLabel">Humanize Text</span>
        </button>
        @else
        <button class="btn-remove disabled" id="removeBtn" style="display:none;">
            <i class="fas fa-user-edit" id="removeIcon"></i>
            <span id="removeLabel">Humanize Text</span>
        </button>
        @endauth
        <span class="word-pill" id="wordPill">0 / 5,000 words</span>
    </div>

    {{-- Score bar (hidden until result) --}}
    <div class="score-bar" id="scoreBar">
        <div class="score-ring-sm" id="scoreRing">
            <span class="snum" id="scoreNum">0%</span>
            <span class="slbl">AI Score</span>
        </div>
        <div class="score-details">
            <h3 id="scoreTitle">—</h3>
            <p id="scoreDesc">—</p>
            <div class="prog-wrap">
                <div class="prog-bar" id="progBar" style="width:0%;"></div>
            </div>
        </div>
        <div class="stat-chips">
            <div class="stat-chip"><div class="cv" id="statWords">—</div><div class="cl">Words</div></div>
            <div class="stat-chip"><div class="cv" id="statSents">—</div><div class="cl">Sentences</div></div>
            <div class="stat-chip"><div class="cv" id="statConfidence">—</div><div class="cl">Confidence</div></div>
        </div>
    </div>

    {{-- Editor panels --}}
    <div class="editor-wrap">
        {{-- Left: input --}}
        <div class="panel">
            <div class="panel-head">
                <span class="ptitle"><i class="fas fa-keyboard" style="color:#6b7280;"></i> Your Text</span>
                <span class="pmeta">Paste or type below</span>
            </div>
            <textarea
                id="textInput"
                class="input-area"
                placeholder="Paste your text here… The AI will analyze linguistic patterns to detect AI-generated content. (Minimum 10 words required)"
            ></textarea>
        </div>

        {{-- Right: AI-free text --}}
        <div class="panel" style="position:relative;">
            <div class="panel-head">
                <span class="ptitle" id="rightPanelTitle"><i class="fas fa-magic" style="color:#10b981;"></i> 
                    @auth
                    AI-Free Text
                    @else
                    Analysis Results
                    @endauth
                </span>
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="pmeta" id="rightPanelMeta" style="display:flex; align-items:center; gap:5px;">
                        <span style="width:10px;height:10px;background:#fef3c7;border:1px solid #fde68a;border-radius:2px;display:inline-block;"></span>
                        <span style="color:#92400e; font-weight:600;">Ready</span>
                    </span>
                    @auth
                    <button id="copyBtn" onclick="copyAiFreeText()" style="display:none;padding:4px 10px;background:#f3f4f6;border:1px solid #e5e7eb;border-radius:6px;font-size:11px;font-weight:600;cursor:pointer;color:#374151;">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                    @endauth
                </div>
            </div>
            <div class="highlight-area empty" id="highlightArea">
                @auth
                AI-free text will appear here after processing…
                @else
                Detection results will appear here. Sign in to humanize text.
                @endauth
            </div>
            <div class="loading-overlay" id="loadingOverlay">
                <div class="spinner"></div>
                <span style="font-size:13px; color:#6b7280; font-weight:600;" id="loadingMsg">Processing with AI…</span>
            </div>
        </div>
    </div>

    {{-- Recent checks --}}
    <div class="card" id="recentDetectionsCard" style="display:none;">
        <h3 style="margin:0 0 16px; font-size:15px; font-weight:700; color:#111; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-history" style="color:#10b981;"></i> Recent Detections
        </h3>
        <div style="overflow-x:auto;">
            <table class="rtable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Text Preview</th>
                        <th style="text-align:center;">AI Score</th>
                        <th style="text-align:center;">Status</th>
                    </tr>
                </thead>
                <tbody id="recentDetectionsBody">
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
const textInput      = document.getElementById('textInput');
const wordPill       = document.getElementById('wordPill');
const checkBtn       = document.getElementById('checkBtn');
const checkIcon      = document.getElementById('checkIcon');
const checkLabel     = document.getElementById('checkLabel');
const removeBtn      = document.getElementById('removeBtn');
const removeIcon     = document.getElementById('removeIcon');
const removeLabel    = document.getElementById('removeLabel');
const highlightArea  = document.getElementById('highlightArea');
const loadingOverlay = document.getElementById('loadingOverlay');
const loadingMsg     = document.getElementById('loadingMsg');
const scoreBar       = document.getElementById('scoreBar');

let aiFreeText = '';
let lastAiScore = 0;

window.addEventListener('load', loadRecentDetections);

async function loadRecentDetections() {
    try {
        const resp = await fetch('{{ route('ai.detection.recent.ajax') }}', {
            headers: { 'Accept': 'application/json' }
        });
        const data = await resp.json();
        if (data.detections && data.detections.length > 0) {
            renderRecentDetections(data.detections);
            document.getElementById('recentDetectionsCard').style.display = 'block';
        }
    } catch (err) {
        console.error('Failed to load recent detections:', err);
    }
}

function renderRecentDetections(detections) {
    const tbody = document.getElementById('recentDetectionsBody');
    tbody.innerHTML = detections.map(detection => {
        const score = parseFloat(detection.ai_probability);
        const color = score > 70 ? '#dc2626' : (score > 40 ? '#f59e0b' : '#10b981');
        const isAI = detection.is_ai_generated;
        const date = new Date(detection.created_at).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        return '<tr><td style="color:#6b7280; white-space:nowrap;">' + date + '</td><td style="color:#374151;">' + escHtml(detection.text.substring(0, 60)) + '</td><td style="text-align:center;"><span style="font-weight:700; font-size:15px; color:' + color + ';">' + score.toFixed(1) + '%</span></td><td style="text-align:center;">' + (isAI ? '<span class="badge badge-bad"><i class="fas fa-robot"></i> AI Generated</span>' : '<span class="badge badge-ok"><i class="fas fa-user"></i> Human Written</span>') + '</td></tr>';
    }).join('');
}

function addDetectionToRecent(detection) {
    const tbody = document.getElementById('recentDetectionsBody');
    const card = document.getElementById('recentDetectionsCard');
    const score = parseFloat(detection.ai_probability);
    const color = score > 70 ? '#dc2626' : (score > 40 ? '#f59e0b' : '#10b981');
    const isAI = detection.is_ai_generated;
    const date = new Date(detection.created_at).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    const row = '<tr><td style="color:#6b7280; white-space:nowrap;">' + date + '</td><td style="color:#374151;">' + escHtml(detection.text.substring(0, 60)) + '</td><td style="text-align:center;"><span style="font-weight:700; font-size:15px; color:' + color + ';">' + score.toFixed(1) + '%</span></td><td style="text-align:center;">' + (isAI ? '<span class="badge badge-bad"><i class="fas fa-robot"></i> AI Generated</span>' : '<span class="badge badge-ok"><i class="fas fa-user"></i> Human Written</span>') + '</td></tr>';
    tbody.insertAdjacentHTML('afterbegin', row);
    card.style.display = 'block';
    while (tbody.children.length > 10) {
        tbody.removeChild(tbody.lastChild);
    }
}

// ── Word count ──────────────────────────────────────────────────────────────
textInput.addEventListener('input', function () {
    const words = this.value.trim() === '' ? [] : this.value.trim().split(/\s+/);
    const count = words.length;

    wordPill.textContent = count.toLocaleString() + ' / 5,000 words';
    wordPill.className   = 'word-pill' + (count > 5000 ? ' over' : count > 4500 ? ' warn' : '');

    const ok = count >= 10 && count <= 5000;
    checkBtn.disabled = !ok;
    removeBtn.classList.toggle('disabled', !ok);
    removeBtn.style.opacity = ok ? '1' : '0.45';
    removeBtn.style.pointerEvents = ok ? 'auto' : 'none';
});

// ── Check button ────────────────────────────────────────────────────────────
checkBtn.addEventListener('click', () => runCheck());

async function runCheck() {
    const text = textInput.value.trim();
    if (!text) return;

    checkBtn.disabled = true;
    checkIcon.className = 'fas fa-spinner fa-spin';
    checkLabel.textContent = 'Analyzing…';
    loadingMsg.textContent = 'Analyzing with AI…';
    loadingOverlay.classList.add('show');
    highlightArea.classList.remove('empty');
    highlightArea.innerHTML = '';
    scoreBar.classList.remove('show');

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('text', text);

    try {
        const resp = await fetch('{{ route('ai.detection.ajax') }}', {
            method: 'POST',
            headers: { 
                'X-Requested-With': 'XMLHttpRequest', 
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ text: text })
        });
        const data = await resp.json();
        if (!resp.ok) throw new Error(data.message || data.error || 'Server error');
        renderCheckResult(text, data);
        addDetectionToRecent({
            ai_probability: data.ai_score,
            is_ai_generated: data.is_ai_generated,
            text: text,
            created_at: new Date().toISOString()
        });
    } catch (err) {
        console.error('AI Detection error:', err);
        highlightArea.classList.add('empty');
        highlightArea.innerHTML = '<span style="color:#dc2626;">Error: ' + escHtml(err.message) + '</span>';
    } finally {
        loadingOverlay.classList.remove('show');
        checkBtn.disabled = false;
        checkIcon.className = 'fas fa-robot';
        checkLabel.textContent = 'Detect AI Content';
    }
}

// ── Remove button ───────────────────────────────────────────────────────────
removeBtn.addEventListener('click', async function () {
    const text = textInput.value.trim();
    if (!text || removeBtn.classList.contains('disabled')) return;

    removeBtn.classList.add('disabled');
    removeBtn.style.opacity = '0.45';
    removeIcon.className = 'fas fa-spinner fa-spin';
    removeLabel.textContent = 'Processing…';
    loadingMsg.textContent = 'Removing AI patterns…';
    loadingOverlay.classList.add('show');
    highlightArea.classList.remove('empty');
    highlightArea.innerHTML = '';

    try {
        const resp = await fetch('{{ route('plagiarism.remove.ajax') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ text, method: 'humanize', intensity: 'aggressive' })
        });
        const data = await resp.json();
        if (!resp.ok) throw new Error(data.error || 'Server error');
        
        // Display the rewritten text from server
        const rewritten = data.rewritten || text;
        displayServerRewrittenText(text, rewritten);
        
    } catch (err) {
        highlightArea.classList.add('empty');
        highlightArea.innerHTML = '<span style="color:#dc2626;">Error: ' + escHtml(err.message) + '</span>';
    } finally {
        loadingOverlay.classList.remove('show');
        removeBtn.classList.remove('disabled');
        removeBtn.style.opacity = '1';
        removeIcon.className = 'fas fa-eraser';
        removeLabel.textContent = 'Remove AI';
    }
});

// ── Render check result ─────────────────────────────────────────────────────
function renderCheckResult(text, data) {
    const score = data.ai_score || 0;
    const isAI = data.is_ai_generated;
    const color = isAI ? '#dc2626' : '#10b981';
    lastAiScore = score;

    scoreBar.classList.add('show');
    document.getElementById('scoreNum').textContent = score.toFixed(1) + '%';
    document.getElementById('scoreRing').style.borderColor = color;
    document.getElementById('scoreRing').style.color = color;
    document.getElementById('scoreTitle').textContent = isAI ? '⚠ AI-Generated Content Detected' : '✓ Human-Written Content';
    document.getElementById('scoreTitle').style.color = color;
    document.getElementById('scoreDesc').textContent = isAI
        ? 'This text shows patterns typical of AI-generated content.'
        : 'This text appears to be written by a human.';
    document.getElementById('progBar').style.width = Math.min(score, 100) + '%';
    document.getElementById('progBar').style.background = color;
    document.getElementById('statWords').textContent = data.word_count || 0;
    document.getElementById('statSents').textContent = data.sentence_count || 0;
    document.getElementById('statConfidence').textContent = data.confidence || '—';

    // Show message in right panel
    if (score >= 30) {
        highlightArea.classList.add('empty');
        highlightArea.innerHTML = 'Click "Humanize Text" button to remove AI patterns and make the text more natural.';
        document.getElementById('copyBtn').style.display = 'none';
    } else {
        highlightArea.classList.add('empty');
        highlightArea.innerHTML = 'No AI patterns detected. Text appears human-written.';
        document.getElementById('copyBtn').style.display = 'none';
    }

    scoreBar.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// ── Generate AI-free text ───────────────────────────────────────────────────
function generateAiFreeText(text) {
    const replacements = [
        { pattern: /Furthermore,/gi, replacement: 'Also,' },
        { pattern: /Moreover,/gi, replacement: 'Plus,' },
        { pattern: /Consequently,/gi, replacement: 'So,' },
        { pattern: /Therefore,/gi, replacement: "That's why" },
        { pattern: /Nevertheless,/gi, replacement: 'But,' },
        { pattern: /Additionally,/gi, replacement: 'And,' },
        { pattern: /Subsequently,/gi, replacement: 'Then,' },
        { pattern: /In conclusion,/gi, replacement: 'To wrap up,' },
        { pattern: /It is important to note that/gi, replacement: 'Note that' },
        { pattern: /As previously mentioned/gi, replacement: 'As I said' },
        { pattern: /It should be emphasized that/gi, replacement: 'Remember that' },
        { pattern: /\bdo not\b/gi, replacement: "don't" },
        { pattern: /\bcannot\b/gi, replacement: "can't" },
        { pattern: /\bwill not\b/gi, replacement: "won't" },
        { pattern: /\bshould not\b/gi, replacement: "shouldn't" },
        { pattern: /\bwould not\b/gi, replacement: "wouldn't" },
        { pattern: /\bcould not\b/gi, replacement: "couldn't" },
        { pattern: /\bis not\b/gi, replacement: "isn't" },
        { pattern: /\bare not\b/gi, replacement: "aren't" },
        { pattern: /\bwas not\b/gi, replacement: "wasn't" },
        { pattern: /\bwere not\b/gi, replacement: "weren't" },
        { pattern: /\bhas not\b/gi, replacement: "hasn't" },
        { pattern: /\bhave not\b/gi, replacement: "haven't" },
        { pattern: /\bhad not\b/gi, replacement: "hadn't" },
    ];

    let result = text;
    const changes = [];
    
    for (const { pattern, replacement } of replacements) {
        const matches = [...text.matchAll(pattern)];
        for (const match of matches) {
            changes.push({
                original: match[0],
                replacement: replacement,
                index: match.index
            });
        }
        result = result.replace(pattern, replacement);
    }
    
    return { text: result, changes };
}

// ── Render AI-free text ─────────────────────────────────────────────────────
function renderAiFreeText(original, aiFree) {
    const { text, changes } = generateAiFreeText(original);
    
    if (changes.length === 0) {
        // No changes made
        highlightArea.innerHTML = escHtml(original);
        highlightArea.classList.remove('empty');
        document.getElementById('copyBtn').style.display = 'none';
        document.getElementById('rightPanelMeta').innerHTML = '<span style="color:#10b981; font-weight:600;"><i class="fas fa-check-circle"></i> No AI patterns detected</span>';
        return;
    }
    
    // Sort changes by index in reverse order to apply from end to start
    changes.sort((a, b) => b.index - a.index);
    
    let html = text;
    
    // Apply highlights to each change
    for (const change of changes.reverse()) {
        const before = html.substring(0, change.index);
        const after = html.substring(change.index + change.replacement.length);
        const highlighted = `<span class="hl-yellow">${escHtml(change.replacement)}<span class="hl-tooltip">Original: ${escHtml(change.original)}</span></span>`;
        html = before + highlighted + after;
    }
    
    highlightArea.innerHTML = html;
    highlightArea.classList.remove('empty');
    document.getElementById('copyBtn').style.display = 'inline-flex';
    document.getElementById('rightPanelMeta').innerHTML = `
        <span style="width:10px;height:10px;background:#fef3c7;border:1px solid #fde68a;border-radius:2px;display:inline-block;"></span>
        <span style="color:#92400e; font-weight:600;">${changes.length} Change${changes.length > 1 ? 's' : ''}</span>
    `;
    
    aiFreeText = text;
}

// ── Copy AI-free text ───────────────────────────────────────────────────────
function copyAiFreeText() {
    if (!aiFreeText) return;
    navigator.clipboard.writeText(aiFreeText).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        btn.style.background = '#d1fae5';
        btn.style.borderColor = '#6ee7b7';
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-copy"></i> Copy';
            btn.style.background = '#f3f4f6';
            btn.style.borderColor = '#e5e7eb';
        }, 2000);
    });
}

// ── Display server-rewritten text ───────────────────────────────────────────
function displayServerRewrittenText(original, rewritten) {
    if (original === rewritten) {
        highlightArea.innerHTML = escHtml(rewritten);
        highlightArea.classList.remove('empty');
        document.getElementById('copyBtn').style.display = 'inline-flex';
        document.getElementById('rightPanelMeta').innerHTML = '<span style="color:#10b981; font-weight:600;"><i class="fas fa-check-circle"></i> Text processed</span>';
        aiFreeText = rewritten;
        return;
    }
    
    const origWords = original.split(/\b/);
    const rewrittenWords = rewritten.split(/\b/);
    
    let html = '';
    let changeCount = 0;
    const maxLen = Math.max(origWords.length, rewrittenWords.length);
    
    for (let i = 0; i < maxLen; i++) {
        const origWord = origWords[i] || '';
        const newWord = rewrittenWords[i] || '';
        
        if (origWord.trim() && newWord.trim() && origWord.toLowerCase() !== newWord.toLowerCase()) {
            html += `<span class="hl-yellow">${escHtml(newWord)}<span class="hl-tooltip">Original: ${escHtml(origWord)}</span></span>`;
            changeCount++;
        } else {
            html += escHtml(newWord);
        }
    }
    
    highlightArea.innerHTML = html;
    highlightArea.classList.remove('empty');
    document.getElementById('copyBtn').style.display = 'inline-flex';
    document.getElementById('rightPanelMeta').innerHTML = `
        <span style="width:10px;height:10px;background:#fef3c7;border:1px solid #fde68a;border-radius:2px;display:inline-block;"></span>
        <span style="color:#92400e; font-weight:600;">${changeCount} Change${changeCount > 1 ? 's' : ''}</span>
    `;
    
    aiFreeText = rewritten;
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>

@endsection
