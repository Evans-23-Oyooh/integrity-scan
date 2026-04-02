@extends('layouts.app')
@section('title', 'Plagiarism Removed - IntegrityScan')
@section('content')

<style>
    .result-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 22px 28px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 16px rgba(16,185,129,0.2); }
    .result-header h1 { margin: 0 0 3px 0; font-size: 20px; font-weight: 700; }
    .result-header p { margin: 0; opacity: 0.9; font-size: 12px; }
    .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .card-title { font-size: 14px; font-weight: 700; color: #111; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; gap: 8px; }

    /* Score pills */
    .score-grid { display: grid; grid-template-columns: 1fr auto 1fr; gap: 12px; align-items: center; margin-bottom: 20px; }
    .score-box { border-radius: 10px; padding: 16px; text-align: center; }
    .score-box.before { background: #fef2f2; border: 2px solid #fca5a5; }
    .score-box.after  { background: #f0fdf4; border: 2px solid #86efac; }
    .score-num { font-size: 36px; font-weight: 800; line-height: 1; }
    .score-num.before { color: #dc2626; }
    .score-num.after  { color: #16a34a; }
    .score-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px; }
    .score-label.before { color: #991b1b; }
    .score-label.after  { color: #15803d; }
    .arrow-box { text-align: center; }
    .improvement-pill { background: linear-gradient(135deg, #10b981, #059669); color: white; border-radius: 20px; padding: 6px 14px; font-size: 13px; font-weight: 700; display: inline-block; }

    /* Diff view */
    .diff-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .diff-panel { border-radius: 10px; overflow: hidden; border: 2px solid #e5e5e5; }
    .diff-panel-header { padding: 10px 16px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: flex; align-items: center; gap: 6px; }
    .diff-panel-header.original { background: #fef2f2; color: #991b1b; border-bottom: 2px solid #fca5a5; }
    .diff-panel-header.rewritten { background: #f0fdf4; color: #15803d; border-bottom: 2px solid #86efac; }
    .diff-body { padding: 16px; font-size: 13px; line-height: 1.8; max-height: 420px; overflow-y: auto; background: white; white-space: pre-wrap; word-break: break-word; }

    /* Highlight tokens */
    .token-removed { background: #fee2e2; color: #991b1b; border-radius: 3px; padding: 1px 2px; text-decoration: line-through; }
    .token-added   { background: #dcfce7; color: #15803d; border-radius: 3px; padding: 1px 2px; font-weight: 600; }

    /* Legend */
    .legend { display: flex; gap: 16px; font-size: 12px; margin-bottom: 12px; }
    .legend-item { display: flex; align-items: center; gap: 6px; }
    .legend-dot { width: 12px; height: 12px; border-radius: 3px; }

    /* Stats */
    .stat-row { display: flex; justify-content: space-between; padding: 9px 0; border-bottom: 1px solid #f5f5f5; font-size: 13px; }
    .stat-row:last-child { border-bottom: none; }
    .stat-label { color: #6b7280; }
    .stat-value { font-weight: 600; color: #1a1a1a; }

    /* Buttons */
    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 13px; text-decoration: none; border: none; cursor: pointer; transition: all 0.2s; }
    .btn-green  { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .btn-amber  { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .btn-indigo { background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; }
    .btn:hover  { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }

    @media(max-width:768px) {
        .diff-grid  { grid-template-columns: 1fr; }
        .score-grid { grid-template-columns: 1fr; }
        .arrow-box  { transform: rotate(90deg); }
    }
</style>

<div style="max-width: 1060px; margin: 0 auto; padding: 20px;">

    {{-- Header --}}
    <div class="result-header">
        <div>
            <h1><i class="fas fa-check-circle" style="margin-right: 10px;"></i>AI Humanization Complete</h1>
            <p>Your content has been transformed. Changed words are highlighted below.</p>
        </div>
        <div style="font-size:12px; opacity:.9; display:flex; align-items:center; gap:6px;">
            <i class="fas fa-circle" style="color:#4ade80; font-size:8px;"></i> Complete
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    {{-- Score comparison --}}
    <div class="card">
        <div class="card-title"><i class="fas fa-chart-bar" style="color:#10b981;"></i> Humanization Score</div>
        <div class="score-grid">
            <div class="score-box before">
                <div class="score-num before">{{ number_format($original_score, 1) }}%</div>
                <div class="score-label before"><i class="fas fa-exclamation-triangle"></i> Before</div>
                <div style="font-size:11px; color:#991b1b; margin-top:4px;">AI Detection Risk</div>
            </div>
            <div class="arrow-box">
                <div class="improvement-pill">
                    <i class="fas fa-arrow-down"></i> {{ number_format($improvement, 1) }}%
                </div>
                <div style="font-size:11px; color:#6b7280; margin-top:6px;">{{ number_format($improvement_percentage, 0) }}% reduction</div>
            </div>
            <div class="score-box after">
                <div class="score-num after">{{ number_format($new_score, 1) }}%</div>
                <div class="score-label after"><i class="fas fa-check-circle"></i> After</div>
                <div style="font-size:11px; color:#15803d; margin-top:4px;">AI Detection Risk</div>
            </div>
        </div>

        <div style="background:#f9fafb; border-radius:8px; padding:16px;">
            <div class="stat-row"><span class="stat-label">Method</span><span class="stat-value">{{ ucfirst($method) }}</span></div>
            <div class="stat-row"><span class="stat-label">Intensity</span><span class="stat-value">{{ ucfirst($intensity) }}</span></div>
            <div class="stat-row"><span class="stat-label">Original words</span><span class="stat-value">{{ number_format($original_words) }}</span></div>
            <div class="stat-row"><span class="stat-label">Rewritten words</span><span class="stat-value">{{ number_format($rewritten_words) }}</span></div>
        </div>
    </div>

    {{-- Diff view --}}
    <div class="card">
        <div class="card-title"><i class="fas fa-exchange-alt" style="color:#10b981;"></i> Side-by-Side Changes</div>

        <div class="legend">
            <div class="legend-item"><div class="legend-dot" style="background:#fee2e2; border:1px solid #fca5a5;"></div><span style="color:#991b1b;">Removed / plagiarised phrase</span></div>
            <div class="legend-item"><div class="legend-dot" style="background:#dcfce7; border:1px solid #86efac;"></div><span style="color:#15803d;">Replaced with new phrase</span></div>
        </div>

        <div class="diff-grid">
            {{-- Original --}}
            <div class="diff-panel">
                <div class="diff-panel-header original">
                    <i class="fas fa-times-circle"></i> Original Text
                </div>
                <div class="diff-body" id="origDiff">@foreach($diff['original'] as $token)<span @if($token['type']==='removed') class="token-removed" @endif>{{ $token['text'] }}</span>@endforeach</div>
            </div>

            {{-- Rewritten --}}
            <div class="diff-panel">
                <div class="diff-panel-header rewritten">
                    <i class="fas fa-check-circle"></i> Rewritten Text
                </div>
                <div class="diff-body" id="rewrittenDiff">@foreach($diff['rewritten'] as $token)<span @if($token['type']==='added') class="token-added" @endif>{{ $token['text'] }}</span>@endforeach</div>
            </div>
        </div>
    </div>

    {{-- Copy rewritten text --}}
    <div class="card">
        <div class="card-title"><i class="fas fa-copy" style="color:#10b981;"></i> Copy Rewritten Text</div>
        <div style="background:#f9fafb; border:1px solid #e5e5e5; border-radius:8px; padding:16px; font-size:13px; line-height:1.8; max-height:260px; overflow-y:auto; white-space:pre-wrap;" id="plainRewritten">{{ $rewritten_text }}</div>
        <div style="margin-top:12px; display:flex; align-items:center; gap:10px;">
            <button onclick="copyText()" class="btn btn-indigo"><i class="fas fa-copy"></i> Copy Text</button>
            <span id="copyMsg" style="display:none; color:#10b981; font-size:13px; font-weight:600;"><i class="fas fa-check"></i> Copied!</span>
        </div>
    </div>

    {{-- Actions --}}
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:4px;">
        <a href="{{ route('plagiarism.removal') }}" class="btn btn-amber"><i class="fas fa-redo"></i> Humanize Another</a>
        <a href="{{ route('ai.detection') }}"       class="btn btn-green"><i class="fas fa-robot"></i> Check AI Detection</a>
        <a href="{{ route('dashboard') }}"           class="btn" style="background:#f3f4f6; color:#374151;"><i class="fas fa-home"></i> Dashboard</a>
    </div>
</div>

@section('scripts')
<script>
function copyText() {
    navigator.clipboard.writeText(document.getElementById('plainRewritten').innerText).then(() => {
        const msg = document.getElementById('copyMsg');
        msg.style.display = 'inline';
        setTimeout(() => msg.style.display = 'none', 2500);
    });
}
</script>
@endsection
@endsection
