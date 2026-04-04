@extends('layouts.app')
@section('title', 'AI Humanizer - IntegrityScan')
@section('content')

<style>
* { box-sizing: border-box; }

.hm-header {
    background: linear-gradient(135deg,#8b5cf6,#7c3aed);
    color: white;
    padding: 22px 28px;
    border-radius: 12px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 16px rgba(139,92,246,.2);
}
.hm-header h1 { margin:0 0 3px; font-size:20px; font-weight:700; }
.hm-header p  { margin:0; font-size:12px; opacity:.9; }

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
    min-width: 180px;
}
.ctrl-select:focus { outline: none; border-color: #8b5cf6; }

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

.btn-humanize {
    padding: 11px 28px;
    background: linear-gradient(135deg,#8b5cf6,#7c3aed);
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
.btn-humanize:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(139,92,246,.35); }
.btn-humanize:disabled { opacity: .45; cursor: not-allowed; transform: none; }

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
.spinner { width: 36px; height: 36px; border: 3px solid #e5e7eb; border-top-color: #8b5cf6; border-radius: 50%; animation: spin .7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

@media (max-width: 768px) {
    .editor-wrap { grid-template-columns: 1fr; }
    .controls-bar { flex-direction: column; align-items: stretch; }
    .word-pill { margin-left: 0; }
}
</style>

<div style="width:100%;">

    <div class="hm-header">
        <div>
            <h1><i class="fas fa-wand-magic-sparkles" style="margin-right:9px;"></i>AI Humanizer</h1>
            <p>Transform AI-generated text to sound natural and human-like</p>
        </div>
        <div style="font-size:12px; opacity:.9; display:flex; align-items:center; gap:6px;">
            <i class="fas fa-circle" style="color:#a78bfa; font-size:8px;"></i> Live processing
        </div>
    </div>

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius:10px; margin-bottom:16px;">
        <i class="fas fa-exclamation-circle" style="margin-right:7px;"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="controls-bar">
        <div class="ctrl-group">
            <span class="ctrl-label">Intensity</span>
            <select id="intensity" class="ctrl-select">
                <option value="light">Light — Subtle changes</option>
                <option value="moderate" selected>Moderate — Balanced (recommended)</option>
                <option value="aggressive">Aggressive — Maximum humanization</option>
            </select>
        </div>
        <button class="btn-humanize" id="humanizeBtn" disabled>
            <i class="fas fa-wand-magic-sparkles" id="humanizeIcon"></i>
            <span id="humanizeLabel">Humanize Text</span>
        </button>
        <span class="word-pill" id="wordPill">0 / 5,000 words</span>
    </div>

    <div class="editor-wrap">
        <div class="panel">
            <div class="panel-head">
                <span class="ptitle"><i class="fas fa-keyboard" style="color:#6b7280;"></i> Your Text</span>
                <span class="pmeta">Paste or type below</span>
            </div>
            <textarea
                id="textInput"
                class="input-area"
                placeholder="Paste your AI-generated text here… The AI will transform it to sound more natural and human-like."
            ></textarea>
        </div>

        <div class="panel" style="position:relative;">
            <div class="panel-head">
                <span class="ptitle"><i class="fas fa-user-check" style="color:#8b5cf6;"></i> Humanized Text</span>
                <button id="copyBtn" onclick="copyHumanized()" style="display:none;padding:4px 10px;background:#f3f4f6;border:1px solid #e5e7eb;border-radius:6px;font-size:11px;font-weight:600;cursor:pointer;color:#374151;">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
            <div class="highlight-area empty" id="highlightArea">
                Humanized text will appear here after processing…
            </div>
            <div class="loading-overlay" id="loadingOverlay">
                <div class="spinner"></div>
                <span style="font-size:13px; color:#6b7280; font-weight:600;">Humanizing with AI…</span>
            </div>
        </div>
    </div>

</div>

<script>
const textInput      = document.getElementById('textInput');
const wordPill       = document.getElementById('wordPill');
const humanizeBtn    = document.getElementById('humanizeBtn');
const humanizeIcon   = document.getElementById('humanizeIcon');
const humanizeLabel  = document.getElementById('humanizeLabel');
const highlightArea  = document.getElementById('highlightArea');
const loadingOverlay = document.getElementById('loadingOverlay');

let humanizedText = '';

textInput.addEventListener('input', function () {
    const words = this.value.trim() === '' ? [] : this.value.trim().split(/\s+/);
    const count = words.length;

    wordPill.textContent = count.toLocaleString() + ' / 5,000 words';
    wordPill.className   = 'word-pill' + (count > 5000 ? ' over' : count > 4500 ? ' warn' : '');

    const ok = count >= 10 && count <= 5000;
    humanizeBtn.disabled = !ok;
});

humanizeBtn.addEventListener('click', async () => {
    const text = textInput.value.trim();
    if (!text) return;

    humanizeBtn.disabled = true;
    humanizeIcon.className = 'fas fa-spinner fa-spin';
    humanizeLabel.textContent = 'Humanizing…';
    loadingOverlay.classList.add('show');
    highlightArea.classList.remove('empty');
    highlightArea.innerHTML = '';
    document.getElementById('copyBtn').style.display = 'none';

    try {
        const resp = await fetch('{{ route('plagiarism.remove.ajax') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ text, method: 'humanize', intensity: document.getElementById('intensity').value })
        });
        const data = await resp.json();
        if (!resp.ok) throw new Error(data.error || 'Server error');
        
        humanizedText = data.rewritten || text;
        highlightArea.innerHTML = escHtml(humanizedText);
        highlightArea.classList.remove('empty');
        document.getElementById('copyBtn').style.display = 'inline-flex';
    } catch (err) {
        highlightArea.classList.add('empty');
        highlightArea.innerHTML = '<span style="color:#dc2626;">Error: ' + escHtml(err.message) + '</span>';
    } finally {
        loadingOverlay.classList.remove('show');
        humanizeBtn.disabled = false;
        humanizeIcon.className = 'fas fa-wand-magic-sparkles';
        humanizeLabel.textContent = 'Humanize Text';
    }
});

function copyHumanized() {
    if (!humanizedText) return;
    navigator.clipboard.writeText(humanizedText).then(() => {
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

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>

@endsection
