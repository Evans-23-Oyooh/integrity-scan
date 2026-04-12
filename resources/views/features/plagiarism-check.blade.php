@extends('layouts.app')
@section('title', 'Plagiarism Check - IntegrityScan')
@section('content')

<style>
* { box-sizing: border-box; }

.pg-header {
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
.pg-header h1 { margin:0 0 3px; font-size:20px; font-weight:700; }
.pg-header p  { margin:0; font-size:12px; opacity:.9; }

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

/* Plagiarism highlight */
.hl-red {
    background: #fee2e2;
    color: #991b1b;
    border-bottom: 2px solid #ef4444;
    border-radius: 3px;
    padding: 1px 2px;
    cursor: pointer;
    position: relative;
}
.hl-red:hover { background: #fecaca; }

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
.hl-red:hover .hl-tooltip { display: block; }

/* ── Auth Modal ── */
.auth-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.2s ease;
}
.auth-modal-overlay.show {
    display: flex;
}
.auth-modal {
    background: white;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 440px;
    width: 90%;
    overflow: hidden;
    animation: slideUp 0.3s ease;
}
.auth-modal-header {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 24px 28px;
    text-align: center;
}
.auth-modal-header i {
    font-size: 48px;
    margin-bottom: 12px;
    opacity: 0.95;
}
.auth-modal-header h3 {
    margin: 0 0 8px;
    font-size: 22px;
    font-weight: 700;
}
.auth-modal-header p {
    margin: 0;
    font-size: 14px;
    opacity: 0.9;
    line-height: 1.5;
}
.auth-modal-body {
    padding: 32px 28px;
    text-align: center;
}
.auth-modal-body p {
    color: #6b7280;
    font-size: 15px;
    line-height: 1.6;
    margin: 0 0 28px;
}
.auth-modal-buttons {
    display: flex;
    gap: 12px;
}
.auth-modal-btn {
    flex: 1;
    padding: 14px 24px;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.auth-modal-btn-primary {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}
.auth-modal-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
}
.auth-modal-btn-secondary {
    background: #f3f4f6;
    color: #374151;
}
.auth-modal-btn-secondary:hover {
    background: #e5e7eb;
}
.auth-modal-divider {
    display: flex;
    align-items: center;
    margin: 20px 0;
    color: #9ca3af;
    font-size: 13px;
}
.auth-modal-divider::before,
.auth-modal-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e5e7eb;
}
.auth-modal-divider span {
    padding: 0 12px;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ── Controls bar ── */
    border: 5px solid transparent;
    border-top-color: #1f2937;
}
.hl-red:hover .hl-tooltip { display: block; }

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
.ctrl-group { display: flex; flex-direction: column; gap: 4px; }
.ctrl-label { font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: .4px; }
.ctrl-select {
    padding: 9px 14px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 13px;
    background: white;
    cursor: pointer;
    min-width: 220px;
}
.ctrl-select:focus { outline: none; border-color: #10b981; }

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
    background: linear-gradient(135deg,#f59e0b,#d97706);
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
.btn-remove:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(245,158,11,.35); color: white; }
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

/* Big score ring */
.score-ring-sm {
    width: 110px; height: 110px;
    border-radius: 50%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    flex-shrink: 0;
    font-weight: 800;
    border: 6px solid;
    box-shadow: 0 4px 16px rgba(0,0,0,.1);
    transition: border-color .4s, color .4s;
}
.score-ring-sm .snum { font-size: 30px; line-height: 1; }
.score-ring-sm .slbl { font-size: 11px; opacity: .75; margin-top: 2px; }

.score-details { flex: 1; }
.score-details h3 { margin: 0 0 4px; font-size: 17px; font-weight: 700; }
.score-details p  { margin: 0; font-size: 13px; color: #6b7280; }

.prog-wrap { background: #f3f4f6; border-radius: 99px; height: 12px; overflow: hidden; margin-top: 10px; }
.prog-bar  { height: 12px; border-radius: 99px; transition: width 1s ease; }

/* Score label badge */
.score-label-badge {
    display: inline-block;
    margin-top: 8px;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .3px;
}

.stat-chips { display: flex; gap: 10px; flex-wrap: wrap; }
.stat-chip {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px 16px;
    text-align: center;
    min-width: 85px;
}
.stat-chip .cv { font-size: 22px; font-weight: 800; color: #111; }
.stat-chip .cl { font-size: 11px; color: #6b7280; margin-top: 2px; }

/* ── Sources ── */
.sources-wrap { display: none; }
.sources-wrap.show { display: block; }
.sources-card {
    background: white;
    border-radius: 12px;
    padding: 22px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    margin-bottom: 16px;
}
.sources-title { font-size: 15px; font-weight: 700; color: #111; margin: 0 0 16px; display: flex; align-items: center; gap: 8px; }
.source-item {
    border: 1px solid #fee2e2;
    border-left: 4px solid #ef4444;
    border-radius: 8px;
    padding: 14px 16px;
    margin-bottom: 10px;
    background: #fff;
}
.source-item:last-child { margin-bottom: 0; }
.source-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
.source-name { font-weight: 700; font-size: 13px; color: #111; display: flex; align-items: center; gap: 6px; }
.source-pct  { font-size: 18px; font-weight: 800; color: #dc2626; }
.source-sent { font-size: 12px; color: #7f1d1d; background: #fff5f5; border-left: 3px solid #fca5a5; padding: 5px 10px; border-radius: 0 5px 5px 0; margin-bottom: 5px; line-height: 1.6; }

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

    <div class="pg-header">
        <div>
            <h1><i class="fas fa-search-plus" style="margin-right:9px;"></i>Plagiarism Checker</h1>
            <p>AI-powered · checks internet, Wikipedia, academic papers, books & news</p>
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
        <div class="ctrl-group">
            <span class="ctrl-label">Sensitivity</span>
            <select id="threshold" class="ctrl-select">
                <option value="90">Very Lenient (90%) — Obvious plagiarism only</option>
                <option value="70" selected>Moderate (70%) — Balanced detection</option>
                <option value="50">Strict (50%) — Sensitive detection</option>
                <option value="30">Very Strict (30%) — Maximum sensitivity</option>
            </select>
        </div>
        <div class="ctrl-group">
            <span class="ctrl-label">Rewrite Method</span>
            <select id="rewriteMethod" class="ctrl-select" style="min-width:200px;">
                <option value="paraphrase">Smart Rewrite (Natural & Unique)</option>
                <option value="humanize">Humanize (Remove AI Detection)</option>
            </select>
        </div>
        <button class="btn-check" id="checkBtn" disabled>
            <i class="fas fa-search" id="checkIcon"></i>
            <span id="checkLabel">Check for Plagiarism</span>
        </button>
        <button class="btn-remove disabled" id="removeBtn" style="padding:11px 22px;background:linear-gradient(135deg,#f59e0b,#d97706);color:white;border:none;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:7px;transition:all .2s;white-space:nowrap;">
            <i class="fas fa-eraser" id="removeIcon"></i>
            <span id="removeLabel">Rewrite Text</span>
        </button>
        <span class="word-pill" id="wordPill">0 / 5,000 words</span>
    </div>

    {{-- Score bar (hidden until result) --}}
    <div class="score-bar" id="scoreBar">
        <div class="score-ring-sm" id="scoreRing">
            <span class="snum" id="scoreNum">0%</span>
            <span class="slbl">Plagiarism</span>
        </div>
        <div class="score-details">
            <h3 id="scoreTitle">—</h3>
            <p id="scoreDesc">—</p>
            <span class="score-label-badge" id="scoreBadge"></span>
            <div class="prog-wrap">
                <div class="prog-bar" id="progBar" style="width:0%;"></div>
            </div>
        </div>
        <div class="stat-chips">
            <div class="stat-chip"><div class="cv" id="statWords">—</div><div class="cl">Words</div></div>
            <div class="stat-chip"><div class="cv" id="statSents">—</div><div class="cl">Sentences</div></div>
            <div class="stat-chip"><div class="cv" id="statFlagged" style="color:#dc2626;">—</div><div class="cl">Flagged</div></div>
            <div class="stat-chip"><div class="cv" id="statSources" style="color:#10b981;">—</div><div class="cl">Sources</div></div>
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
                placeholder="Paste your text here… The AI will check each sentence against internet sources, Wikipedia, academic papers, news articles and books."
            ></textarea>
        </div>

        {{-- Right: highlights / rewritten --}}
        <div class="panel" style="position:relative;">
            <div class="panel-head">
                <span class="ptitle" id="rightPanelTitle"><i class="fas fa-highlighter" style="color:#ef4444;"></i> Plagiarism Highlights</span>
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="pmeta" id="rightPanelMeta" style="display:flex; align-items:center; gap:5px;">
                        <span style="width:10px;height:10px;background:#fee2e2;border:1px solid #fca5a5;border-radius:2px;display:inline-block;"></span>
                        <span style="color:#991b1b; font-weight:600;">Plagiarised</span>
                    </span>
                    <button id="copyBtn" onclick="copyRewritten()" style="display:none;padding:4px 10px;background:#f3f4f6;border:1px solid #e5e7eb;border-radius:6px;font-size:11px;font-weight:600;cursor:pointer;color:#374151;">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                    <button id="reCheckBtn" onclick="reCheckRewritten()" style="display:none;padding:4px 10px;background:#d1fae5;border:1px solid #6ee7b7;border-radius:6px;font-size:11px;font-weight:600;cursor:pointer;color:#065f46;">
                        <i class="fas fa-search"></i> Re-check
                    </button>
                </div>
            </div>
            <div class="highlight-area empty" id="highlightArea">
                Results will appear here after you click "Check for Plagiarism"…
            </div>
            <div class="loading-overlay" id="loadingOverlay">
                <div class="spinner"></div>
                <span style="font-size:13px; color:#6b7280; font-weight:600;" id="loadingMsg">Analysing with AI…</span>
            </div>
        </div>
    </div>

    {{-- Sources (hidden until result) --}}
    <div class="sources-wrap" id="sourcesWrap">
        <div class="sources-card">
            <h3 class="sources-title">
                <i class="fas fa-globe" style="color:#dc2626;"></i>
                Matched Sources
            </h3>
            <div id="sourcesList"></div>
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
const sourcesWrap    = document.getElementById('sourcesWrap');

let currentMode      = 'check';   // 'check' | 'removed'
let rewrittenText    = '';
let lastCheckedText  = '';

window.addEventListener('load', () => {});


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

// ── Update button label based on method ────────────────────────────────────
document.getElementById('rewriteMethod').addEventListener('change', function() {
    const method = this.value;
    if (method === 'humanize') {
        removeLabel.textContent = 'Humanize Text';
        removeIcon.className = 'fas fa-user-edit';
    } else {
        removeLabel.textContent = 'Rewrite Text';
        removeIcon.className = 'fas fa-eraser';
    }
});

// ── Check button ────────────────────────────────────────────────────────────
checkBtn.addEventListener('click', () => runCheck());

async function runCheck(textOverride) {
    const text = textOverride || textInput.value.trim();
    if (!text) return;

    lastCheckedText = text;
    currentMode = 'check';

    // Reset right panel to highlight mode
    setRightPanelMode('check');

    checkBtn.disabled = true;
    checkIcon.className = 'fas fa-spinner fa-spin';
    checkLabel.textContent = 'Analysing…';
    loadingMsg.textContent = 'Analysing with AI…';
    loadingOverlay.classList.add('show');
    highlightArea.classList.remove('empty');
    highlightArea.innerHTML = '';
    scoreBar.classList.remove('show');
    sourcesWrap.classList.remove('show');

    try {
        const resp = await fetch('{{ route('plagiarism.check.ajax') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ text, threshold: document.getElementById('threshold').value })
        });
        
        let data;
        try {
            data = await resp.json();
        } catch (jsonErr) {
            const textResponse = await resp.text();
            console.error('Response is not JSON:', textResponse);
            throw new Error('Server returned invalid response. Check console for details.');
        }
        
        if (!resp.ok) {
            console.error('Server error:', data);
            throw new Error(data.error || data.message || 'Server error');
        }
        renderCheckResult(text, data);
    } catch (err) {
        console.error('Plagiarism check error:', err);
        highlightArea.classList.add('empty');
        highlightArea.innerHTML = '<span style="color:#dc2626;">Error: ' + escHtml(err.message) + '</span>';
    } finally {
        loadingOverlay.classList.remove('show');
        checkBtn.disabled = false;
        checkIcon.className = 'fas fa-search';
        checkLabel.textContent = 'Check for Plagiarism';
    }
}

// ── Remove button ───────────────────────────────────────────────────────────
removeBtn.addEventListener('click', async function () {
    const text = textInput.value.trim();
    if (!text || removeBtn.classList.contains('disabled')) return;

    // Check if user is authenticated
    @guest
    // Show beautiful modal for guests
    showAuthModal();
    return;
    @endguest

    currentMode = 'removed';
    const method = document.getElementById('rewriteMethod').value;
    setRightPanelMode('removing');

    removeBtn.classList.add('disabled');
    removeBtn.style.opacity = '0.45';
    removeIcon.className = 'fas fa-spinner fa-spin';
    removeLabel.textContent = method === 'humanize' ? 'Humanizing…' : 'Rewriting…';
    loadingMsg.textContent = method === 'humanize' ? 'Humanizing with AI…' : 'Rewriting with AI…';
    loadingOverlay.classList.add('show');
    highlightArea.classList.remove('empty');
    highlightArea.innerHTML = '';
    scoreBar.classList.remove('show');
    sourcesWrap.classList.remove('show');

    try {
        const method = document.getElementById('rewriteMethod').value;
        const resp = await fetch('{{ route('plagiarism.remove.ajax') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ text, method: method, intensity: 'moderate' })
        });
        const data = await resp.json();
        if (!resp.ok || data.error) throw new Error(data.error_message || data.error || 'Server error');
        rewrittenText = data.rewritten || '';
        if (!rewrittenText) throw new Error('Failed to generate rewritten text');
        renderRewritten(data);
    } catch (err) {
        highlightArea.classList.add('empty');
        highlightArea.innerHTML = '<span style="color:#dc2626;">Error: ' + escHtml(err.message) + '</span>';
        setRightPanelMode('check');
    } finally {
        loadingOverlay.classList.remove('show');
        removeBtn.classList.remove('disabled');
        removeBtn.style.opacity = '1';
        const method = document.getElementById('rewriteMethod').value;
        removeIcon.className = method === 'humanize' ? 'fas fa-user-edit' : 'fas fa-eraser';
        removeLabel.textContent = method === 'humanize' ? 'Humanize Text' : 'Rewrite Text';
    }
});

// ── Render check result ─────────────────────────────────────────────────────
function renderCheckResult(text, data) {
    const score    = data.similarity_score || 0;
    const sections = data.plagiarized_sections || [];
    const matches  = data.matches || [];
    const isPlag   = data.is_plagiarized;
    const color    = isPlag ? '#dc2626' : '#10b981';

    scoreBar.classList.add('show');
    document.getElementById('scoreNum').textContent        = score.toFixed(1) + '%';
    document.getElementById('scoreRing').style.borderColor = color;
    document.getElementById('scoreRing').style.color       = color;
    document.getElementById('scoreTitle').textContent      = isPlag ? '⚠ Plagiarism Detected' : '✓ Content Appears Original';
    document.getElementById('scoreTitle').style.color      = color;
    document.getElementById('scoreDesc').textContent       = isPlag
        ? sections.length + ' sentence(s) matched internet sources.'
        : 'No significant matches found against published sources.';
    
    // Add score label badge
    const scoreBadge = document.getElementById('scoreBadge');
    if (score >= 80) {
        scoreBadge.textContent = 'CRITICAL - High Plagiarism';
        scoreBadge.style.background = '#fee2e2';
        scoreBadge.style.color = '#991b1b';
    } else if (score >= 60) {
        scoreBadge.textContent = 'WARNING - Moderate Plagiarism';
        scoreBadge.style.background = '#fef3c7';
        scoreBadge.style.color = '#92400e';
    } else if (score >= 30) {
        scoreBadge.textContent = 'CAUTION - Some Similarities';
        scoreBadge.style.background = '#fef9c3';
        scoreBadge.style.color = '#854d0e';
    } else if (score >= 10) {
        scoreBadge.textContent = 'MINOR - Low Similarity';
        scoreBadge.style.background = '#dbeafe';
        scoreBadge.style.color = '#1e40af';
    } else {
        scoreBadge.textContent = 'EXCELLENT - Original Content';
        scoreBadge.style.background = '#d1fae5';
        scoreBadge.style.color = '#065f46';
    }
    
    document.getElementById('progBar').style.width         = Math.min(score, 100) + '%';
    document.getElementById('progBar').style.background    = color;
    document.getElementById('statWords').textContent       = data.word_count || 0;
    document.getElementById('statSents').textContent       = data.sentence_count || 0;
    document.getElementById('statFlagged').textContent     = sections.length;
    document.getElementById('statSources').textContent     = matches.length;

    const sorted = [...sections].sort((a, b) => a.start - b.start);
    let html = '', lastEnd = 0;
    for (const sec of sorted) {
        if (sec.start < lastEnd) continue;
        html += escHtml(text.substring(lastEnd, sec.start));
        const tip = Math.round(sec.similarity) + '% match' + (sec.source ? ' — ' + sec.source : '');
        html += `<span class="hl-red">${escHtml(text.substring(sec.start, sec.end))}<span class="hl-tooltip">${escHtml(tip)}</span></span>`;
        lastEnd = sec.end;
    }
    html += escHtml(text.substring(lastEnd));
    highlightArea.innerHTML = html || escHtml(text);

    if (matches.length > 0) {
        sourcesWrap.classList.add('show');
        document.getElementById('sourcesList').innerHTML = matches.map(m => `
            <div class="source-item">
                <div class="source-row">
                    <div class="source-name"><i class="fas fa-${m.type === 'local' ? 'file-alt' : 'globe'}" style="color:#dc2626;"></i>${escHtml(m.title)}</div>
                    <div class="source-pct">${parseFloat(m.similarity).toFixed(1)}%</div>
                </div>
                ${(m.matched_phrases || []).slice(0, 4).map(p => `<div class="source-sent">${escHtml(p)}</div>`).join('')}
                ${(m.matched_phrases || []).length > 4 ? `<div style="font-size:11px;color:#9ca3af;font-style:italic;margin-top:4px;">+${m.matched_phrases.length - 4} more</div>` : ''}
            </div>`).join('');
    } else {
        sourcesWrap.classList.remove('show');
    }

    setRightPanelMode('check');
    scoreBar.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// ── Render rewritten text with highlighting ────────────────────────────────
function renderRewritten(data) {
    setRightPanelMode('rewritten');
    
    const rewritten = data.rewritten || '';
    const original = data.original || '';
    const changes = data.changes || [];
    const replacementRate = data.replacement_rate || 0;
    
    // Create map of position -> change
    const changeMap = {};
    changes.forEach(c => {
        changeMap[c.position] = c;
    });
    
    // Split text into words (flatten paragraphs for position tracking)
    const rewrittenWords = rewritten.replace(/\n/g, ' ').split(' ');
    
    // Build HTML with paragraph preservation
    let html = '<div style="font-size:14px;line-height:2.2;color:#1f2937;white-space:pre-wrap;word-wrap:break-word;">';
    
    // Split rewritten text by paragraphs
    const paragraphs = rewritten.split('\n');
    let wordIndex = 0;
    
    paragraphs.forEach((para, paraIndex) => {
        if (para.trim()) {
            const paraWords = para.split(' ');
            
            paraWords.forEach((word, i) => {
                if (changeMap[wordIndex]) {
                    const change = changeMap[wordIndex];
                    // Show original word with strikethrough and new word in green
                    html += `<span style="display:inline-block;">`;
                    html += `<span style="text-decoration:line-through;color:#dc2626;opacity:0.7;margin-right:4px;">${escHtml(change.original)}</span>`;
                    html += `<span style="background:#d1fae5;color:#065f46;border-radius:3px;padding:2px 5px;font-weight:600;">${escHtml(word)}</span>`;
                    html += `</span>`;
                } else {
                    html += escHtml(word);
                }
                
                // Add space between words (except last word)
                if (i < paraWords.length - 1) {
                    html += ' ';
                }
                
                wordIndex++;
            });
            
            // Add paragraph break (except for last paragraph)
            if (paraIndex < paragraphs.length - 1) {
                html += '\n\n';
            }
        } else if (paraIndex < paragraphs.length - 1) {
            // Empty paragraph - preserve the line break
            html += '\n';
        }
    });
    
    html += '</div>';
    html += `<div style="margin-top:16px;padding:12px;background:#f0fdf4;border-left:4px solid #10b981;border-radius:6px;font-size:13px;color:#065f46;">`;
    html += `<strong><i class="fas fa-check-circle"></i> ${replacementRate}% of words replaced</strong> — Text successfully rewritten`;
    html += `</div>`;
    
    highlightArea.innerHTML = html;
    scoreBar.classList.remove('show');
    sourcesWrap.classList.remove('show');
}

// ── Panel mode switcher ─────────────────────────────────────────────────────
function setRightPanelMode(mode) {
    const title  = document.getElementById('rightPanelTitle');
    const meta   = document.getElementById('rightPanelMeta');
    const copyBtn    = document.getElementById('copyBtn');
    const reCheckBtn = document.getElementById('reCheckBtn');

    if (mode === 'check') {
        title.innerHTML = '<i class="fas fa-highlighter" style="color:#ef4444;"></i> Plagiarism Highlights';
        meta.style.display = 'flex';
        copyBtn.style.display    = 'none';
        reCheckBtn.style.display = 'none';
    } else if (mode === 'rewritten') {
        title.innerHTML = '<i class="fas fa-magic" style="color:#10b981;"></i> Rewritten Text';
        meta.style.display = 'none';
        copyBtn.style.display    = 'inline-flex';
        reCheckBtn.style.display = 'inline-flex';
    } else if (mode === 'removing') {
        title.innerHTML = '<i class="fas fa-spinner fa-spin" style="color:#f59e0b;"></i> Rewriting…';
        meta.style.display = 'none';
        copyBtn.style.display    = 'none';
        reCheckBtn.style.display = 'none';
    }
}

// ── Copy rewritten text ─────────────────────────────────────────────────────
function copyRewritten() {
    if (!rewrittenText) return;
    navigator.clipboard.writeText(rewrittenText).then(() => {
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

// ── Re-check rewritten text ─────────────────────────────────────────────────
function reCheckRewritten() {
    if (!rewrittenText) return;
    textInput.value = rewrittenText;
    // trigger word count update
    textInput.dispatchEvent(new Event('input'));
    runCheck(rewrittenText);
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>

<script>
if (!window.plagiarismCheckRoutes) {
    window.plagiarismCheckRoutes = {
        recentAjax: '{{ route('plagiarism.recent.ajax') }}'
    };
}
</script>

<!-- Auth Required Modal -->
<div class="auth-modal-overlay" id="authModal">
    <div class="auth-modal">
        <div class="auth-modal-header">
            <i class="fas fa-lock"></i>
            <h3>Account Required</h3>
            <p>This premium feature requires a free account</p>
        </div>
        <div class="auth-modal-body">
            <p>Create a free account to unlock AI-powered text rewriting and humanization features. It only takes 30 seconds!</p>
            <div class="auth-modal-buttons">
                <button class="auth-modal-btn auth-modal-btn-secondary" onclick="closeAuthModal()">
                    <i class="fas fa-times"></i>
                    Cancel
                </button>
                <button class="auth-modal-btn auth-modal-btn-primary" onclick="window.location.href='{{ route('register') }}'">
                    <i class="fas fa-user-plus"></i>
                    Sign Up Free
                </button>
            </div>
            <div class="auth-modal-divider">
                <span>Already have an account?</span>
            </div>
            <button class="auth-modal-btn auth-modal-btn-secondary" onclick="window.location.href='{{ route('login') }}'" style="width: 100%;">
                <i class="fas fa-sign-in-alt"></i>
                Login
            </button>
        </div>
    </div>
</div>

<script>
function showAuthModal() {
    document.getElementById('authModal').classList.add('show');
}

function closeAuthModal() {
    document.getElementById('authModal').classList.remove('show');
}

// Close modal when clicking outside
document.getElementById('authModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAuthModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAuthModal();
    }
});
</script>

@endsection

