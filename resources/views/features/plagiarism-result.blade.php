@extends('layouts.app')
@section('title', 'Plagiarism Results - IntegrityScan')
@section('content')

@php
    $color     = $is_plagiarized ? '#dc2626' : '#10b981';
    $bgGrad    = $is_plagiarized ? 'linear-gradient(135deg,#dc2626,#991b1b)' : 'linear-gradient(135deg,#10b981,#059669)';
    $flagged   = count(array_filter($plagiarized_sections ?? [], fn($s) => !empty($s['text'])));
    $clean_pct = $sentence_count > 0 ? round((($sentence_count - $flagged) / $sentence_count) * 100) : 100;
@endphp

<style>
    /* ── Banner ── */
    .result-banner {
        background: {{ $bgGrad }};
        color: white;
        border-radius: 14px;
        padding: 32px 30px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 30px;
        box-shadow: 0 6px 24px rgba(0,0,0,0.12);
    }
    .score-ring {
        width: 120px; height: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,0.15);
        border: 4px solid rgba(255,255,255,0.4);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .score-ring .num  { font-size: 36px; font-weight: 800; line-height: 1; }
    .score-ring .lbl  { font-size: 11px; opacity: 0.85; margin-top: 2px; }
    .banner-info h2   { margin: 0 0 6px 0; font-size: 22px; font-weight: 700; }
    .banner-info p    { margin: 0; opacity: 0.9; font-size: 13px; line-height: 1.6; }

    /* ── Stat bar ── */
    .stat-bar {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    .stat-box {
        background: white;
        border-radius: 10px;
        padding: 18px 16px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .stat-box .val { font-size: 28px; font-weight: 800; color: #111827; }
    .stat-box .lbl { font-size: 12px; color: #6b7280; margin-top: 3px; font-weight: 500; }

    /* ── Split panels ── */
    .split { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }
    .panel {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .panel-head {
        padding: 14px 18px;
        border-bottom: 2px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
    }
    .panel-head .title { font-weight: 700; font-size: 13px; color: #111827; display: flex; align-items: center; gap: 7px; }
    .panel-head .meta  { font-size: 11px; color: #9ca3af; }
    .panel-body {
        padding: 18px;
        font-size: 13.5px;
        line-height: 1.85;
        overflow-y: auto;
        max-height: 520px;
        white-space: pre-wrap;
        word-wrap: break-word;
        color: #1f2937;
        flex: 1;
    }

    /* ── Highlight styles ── */
    .hl {
        background: #fee2e2;
        color: #991b1b;
        border-bottom: 2px solid #dc2626;
        border-radius: 3px;
        padding: 1px 3px;
        cursor: help;
        position: relative;
    }
    .hl:hover::after {
        content: attr(data-tip);
        position: absolute;
        bottom: calc(100% + 6px);
        left: 0;
        background: #1f2937;
        color: white;
        font-size: 11px;
        padding: 5px 9px;
        border-radius: 6px;
        white-space: nowrap;
        z-index: 99;
        pointer-events: none;
        max-width: 320px;
        white-space: normal;
        line-height: 1.4;
    }

    /* ── Legend ── */
    .legend { display: flex; gap: 16px; align-items: center; font-size: 12px; }
    .legend-dot { width: 12px; height: 12px; border-radius: 3px; flex-shrink: 0; }

    /* ── Progress bar ── */
    .prog-wrap { background: #f3f4f6; border-radius: 99px; height: 8px; overflow: hidden; margin-top: 6px; }
    .prog-bar  { height: 8px; border-radius: 99px; transition: width 0.6s ease; }

    /* ── Sources card ── */
    .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); margin-bottom: 24px; }
    .card-title { font-size: 15px; font-weight: 700; color: #111827; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; }

    .source-item {
        border: 1px solid #fee2e2;
        border-left: 4px solid #dc2626;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
        background: #fff;
    }
    .source-item:last-child { margin-bottom: 0; }
    .source-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .source-name { font-weight: 700; font-size: 14px; color: #111827; display: flex; align-items: center; gap: 7px; }
    .source-pct  { font-size: 20px; font-weight: 800; color: #dc2626; }
    .source-sentences { margin-top: 10px; }
    .source-sentence {
        font-size: 12px;
        color: #7f1d1d;
        background: #fff5f5;
        border-left: 3px solid #fca5a5;
        padding: 6px 10px;
        border-radius: 0 6px 6px 0;
        margin-bottom: 6px;
        line-height: 1.6;
    }

    /* ── Action buttons ── */
    .action-row { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 8px; }
    .btn { padding: 12px 22px; border-radius: 9px; font-weight: 700; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; transition: all 0.2s; border: none; cursor: pointer; }
    .btn-green  { background: linear-gradient(135deg,#10b981,#059669); color: white; }
    .btn-amber  { background: linear-gradient(135deg,#f59e0b,#d97706); color: white; }
    .btn-indigo { background: linear-gradient(135deg,#6366f1,#4f46e5); color: white; }
    .btn:hover  { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,0.15); color: white; }

    @media (max-width: 768px) {
        .split    { grid-template-columns: 1fr; }
        .stat-bar { grid-template-columns: repeat(2,1fr); }
        .result-banner { flex-direction: column; text-align: center; }
    }
</style>

<div style="width:100%;">

    {{-- ── Banner ── --}}
    <div class="result-banner">
        <div class="score-ring">
            <span class="num">{{ number_format($similarity_score, 0) }}%</span>
            <span class="lbl">Plagiarism</span>
        </div>
        <div class="banner-info">
            <h2>
                <i class="fas fa-{{ $is_plagiarized ? 'exclamation-triangle' : 'check-circle' }}" style="margin-right:8px;"></i>
                {{ $is_plagiarized ? 'Plagiarism Detected' : 'Content Appears Original' }}
            </h2>
            <p>
                @if($is_plagiarized)
                    {{ $flagged }} of {{ $sentence_count }} sentences matched internet sources.
                    Threshold set at {{ $threshold }}%.
                @else
                    No significant matches found against internet sources, books or academic papers.
                    Threshold set at {{ $threshold }}%.
                @endif
            </p>
            <div style="margin-top:12px;">
                <div style="display:flex; justify-content:space-between; font-size:12px; opacity:0.9; margin-bottom:4px;">
                    <span>Plagiarised: {{ number_format($similarity_score, 1) }}%</span>
                    <span>Original: {{ number_format(100 - $similarity_score, 1) }}%</span>
                </div>
                <div class="prog-wrap" style="background:rgba(255,255,255,0.25);">
                    <div class="prog-bar" style="width:{{ min($similarity_score,100) }}%; background:rgba(255,255,255,0.8);"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Stats ── --}}
    <div class="stat-bar">
        <div class="stat-box">
            <div class="val">{{ $word_count }}</div>
            <div class="lbl">Words</div>
        </div>
        <div class="stat-box">
            <div class="val">{{ $sentence_count }}</div>
            <div class="lbl">Sentences</div>
        </div>
        <div class="stat-box">
            <div class="val" style="color:{{ $flagged > 0 ? '#dc2626' : '#10b981' }};">{{ $flagged }}</div>
            <div class="lbl">Flagged Sentences</div>
        </div>
        <div class="stat-box">
            <div class="val" style="color:#10b981;">{{ count($matches) }}</div>
            <div class="lbl">Sources Found</div>
        </div>
    </div>

    {{-- ── AI Detection Alert ── --}}
    @if($ai_detection['is_ai_generated'] ?? false)
    <div style="background:linear-gradient(135deg,#f59e0b,#d97706); color:white; border-radius:12px; padding:20px; margin-bottom:24px; display:flex; gap:16px; align-items:flex-start;">
        <i class="fas fa-robot" style="font-size:28px; flex-shrink:0; margin-top:2px;"></i>
        <div style="flex:1;">
            <h3 style="margin:0 0 6px 0; font-size:16px; font-weight:700;">AI-Generated Content Detected</h3>
            <p style="margin:0 0 8px 0; font-size:13px; opacity:0.95; line-height:1.6;">{{ $ai_detection['summary'] ?? 'This text shows strong indicators of AI generation.' }}</p>
            <div style="font-size:12px; opacity:0.9;">
                <strong>AI Score:</strong> {{ round($ai_detection['ai_score'] ?? 0, 1) }}% | 
                <strong>Confidence:</strong> {{ $ai_detection['confidence'] ?? 'Unknown' }}
            </div>
        </div>
    </div>
    @endif

    {{-- ── Split: Original | Highlighted ── --}}
    <div class="split">
        {{-- Left: plain original --}}
        <div class="panel">
            <div class="panel-head">
                <span class="title"><i class="fas fa-file-alt" style="color:#6b7280;"></i> Original Text</span>
                <span class="meta">{{ $word_count }} words</span>
            </div>
            <div class="panel-body">{{ $text }}</div>
        </div>

        {{-- Right: highlighted --}}
        <div class="panel">
            <div class="panel-head">
                <span class="title"><i class="fas fa-highlighter" style="color:#dc2626;"></i> Plagiarism Highlights</span>
                <span class="legend">
                    <span class="legend-dot" style="background:#fee2e2; border:1px solid #fca5a5;"></span>
                    <span style="color:#991b1b; font-weight:600;">Plagiarised</span>
                </span>
            </div>
            <div class="panel-body">
@php
    $sections = collect($plagiarized_sections ?? [])->sortBy('start')->values()->all();
    $out      = '';
    $lastEnd  = 0;

    foreach ($sections as $sec) {
        $s = (int) $sec['start'];
        $e = (int) $sec['end'];
        if ($s < $lastEnd) continue;          // skip overlaps

        // clean text before this section
        $out .= htmlspecialchars(substr($text, $lastEnd, $s - $lastEnd), ENT_QUOTES, 'UTF-8');

        // build tooltip
        $tip = round($sec['similarity'], 0) . '% match';
        if (!empty($sec['source'])) $tip .= ' — ' . $sec['source'];

        // highlighted span
        $out .= '<span class="hl" data-tip="' . htmlspecialchars($tip, ENT_QUOTES, 'UTF-8') . '">'
              . htmlspecialchars(substr($text, $s, $e - $s), ENT_QUOTES, 'UTF-8')
              . '</span>';

        $lastEnd = $e;
    }

    // remaining clean text
    $out .= htmlspecialchars(substr($text, $lastEnd), ENT_QUOTES, 'UTF-8');

    if (empty($sections)) {
        $out = '<span style="color:#6b7280; font-style:italic;">'
             . htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
             . '</span>';
    }

    echo $out;
@endphp
            </div>
        </div>
    </div>

    {{-- ── Sources / Matches ── --}}
    @if(count($matches) > 0)
    <div class="card">
        <h3 class="card-title">
            <i class="fas fa-globe" style="color:#dc2626;"></i>
            Matched Sources ({{ count($matches) }})
        </h3>
        @foreach($matches as $match)
        <div class="source-item">
            <div class="source-head">
                <div class="source-name">
                    <i class="fas fa-{{ ($match['type'] ?? '') === 'local' ? 'file-alt' : 'globe' }}" style="color:#dc2626;"></i>
                    {{ $match['title'] }}
                </div>
                <div class="source-pct">{{ number_format($match['similarity'], 1) }}%</div>
            </div>

            @if(!empty($match['preview']))
            <p style="margin:0 0 8px 0; font-size:12px; color:#6b7280; line-height:1.6;">
                {{ Str::limit($match['preview'], 220) }}
            </p>
            @endif

            @if(!empty($match['matched_phrases']))
            <div class="source-sentences">
                @foreach(array_slice($match['matched_phrases'], 0, 4) as $phrase)
                <div class="source-sentence">{{ $phrase }}</div>
                @endforeach
                @if(count($match['matched_phrases']) > 4)
                <div style="font-size:11px; color:#9ca3af; font-style:italic; margin-top:4px;">
                    +{{ count($match['matched_phrases']) - 4 }} more matched sentences
                </div>
                @endif
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="card" style="text-align:center; padding:48px 24px;">
        <i class="fas fa-check-circle" style="font-size:56px; color:#10b981; margin-bottom:16px; display:block;"></i>
        <h3 style="color:#10b981; margin:0 0 8px 0; font-size:18px;">No Plagiarism Detected</h3>
        <p style="color:#6b7280; margin:0; font-size:14px;">Your content appears to be original. No matches found against internet sources or published works.</p>
    </div>
    @endif

    {{-- ── Actions ── --}}
    <div class="action-row">
        <a href="{{ route('plagiarism.check') }}" class="btn btn-green">
            <i class="fas fa-redo"></i> Check Another
        </a>
        @if($is_plagiarized)
        <a href="{{ route('plagiarism.removal') }}?text={{ urlencode(substr($text, 0, 2000)) }}" class="btn btn-amber">
            <i class="fas fa-eraser"></i> Remove Plagiarism
        </a>
        @endif
        <a href="{{ route('dashboard') }}" class="btn btn-indigo">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>

</div>
@endsection
