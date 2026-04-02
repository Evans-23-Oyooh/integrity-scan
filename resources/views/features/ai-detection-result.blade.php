@extends('layouts.app')
@section('title', 'AI Detection Results - IntegrityScan')
@section('content')

<style>
    .result-header {
        background: linear-gradient(135deg, {{ $is_ai_generated ? '#dc2626, #991b1b' : '#10b981, #059669' }});
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
    }
    .result-header h1 { margin: 0 0 10px 0; font-size: 24px; }
    .score-circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 20px auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .score-value {
        font-size: 48px;
        font-weight: 700;
        color: {{ $is_ai_generated ? '#dc2626' : '#10b981' }};
    }
    .result-card {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-box {
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
    }
    .stat-value { font-size: 32px; font-weight: 700; color: #10b981; margin-bottom: 5px; }
    .stat-label { font-size: 13px; color: #666; }
    .marker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }
    .marker-item {
        background: #f9fafb;
        padding: 15px;
        border-radius: 8px;
        border-left: 4px solid #e5e5e5;
    }
    .marker-item.high { border-left-color: #dc2626; background: #fef2f2; }
    .marker-item.medium { border-left-color: #f59e0b; background: #fffbeb; }
    .marker-item.low { border-left-color: #10b981; background: #f0fdf4; }
    .marker-name { font-size: 12px; color: #666; margin-bottom: 5px; text-transform: uppercase; font-weight: 600; }
    .marker-value { font-size: 24px; font-weight: 700; }
    .marker-value.high { color: #dc2626; }
    .marker-value.medium { color: #f59e0b; }
    .marker-value.low { color: #10b981; }
    .summary-box {
        background: {{ $is_ai_generated ? '#fef2f2' : '#f0fdf4' }};
        border-left: 4px solid {{ $is_ai_generated ? '#dc2626' : '#10b981' }};
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .summary-box p { margin: 0; color: #1a1a1a; line-height: 1.6; font-size: 14px; }
    .btn-primary {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
        margin-right: 10px;
    }
</style>

<div style="max-width: 1000px; margin: 0 auto; padding: 20px;">
    <div class="result-header">
        <h1>
            <i class="fas fa-{{ $is_ai_generated ? 'robot' : 'user' }}"></i>
            {{ $is_ai_generated ? 'AI-Generated Content Detected' : 'Human-Written Content' }}
        </h1>
        <div class="score-circle">
            <div class="score-value">{{ number_format($ai_score, 1) }}%</div>
        </div>
        <p style="margin: 0; opacity: 0.95;">AI Probability Score</p>
        <p style="margin: 5px 0 0 0; opacity: 0.85; font-size: 13px;">Confidence: {{ $confidence }}</p>
    </div>

    <div class="result-card">
        <div class="summary-box">
            <p><strong><i class="fas fa-info-circle"></i> Analysis Summary:</strong> {{ $summary }}</p>
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-chart-bar" style="color: #10b981;"></i> Document Statistics
        </h3>
        <div class="stat-grid">
            <div class="stat-box">
                <div class="stat-value">{{ $word_count }}</div>
                <div class="stat-label">Words</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $char_count }}</div>
                <div class="stat-label">Characters</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $sentence_count }}</div>
                <div class="stat-label">Sentences</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $confidence }}</div>
                <div class="stat-label">Confidence</div>
            </div>
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 15px 0; font-size: 18px;">
            <i class="fas fa-microscope" style="color: #10b981;"></i> AI Detection Markers (12 Indicators)
        </h3>
        <div class="marker-grid">
            @foreach($markers as $name => $value)
                @php
                    $percentage = round($value * 100, 1);
                    $level = $percentage >= 60 ? 'high' : ($percentage >= 30 ? 'medium' : 'low');
                    $displayName = ucwords(str_replace('_', ' ', $name));
                @endphp
                <div class="marker-item {{ $level }}">
                    <div class="marker-name">{{ $displayName }}</div>
                    <div class="marker-value {{ $level }}">{{ $percentage }}%</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 15px 0; font-size: 18px;">
            <i class="fas fa-file-alt" style="color: #10b981;"></i> Analyzed Text
        </h3>
        <div style="background: #f9fafb; padding: 20px; border-radius: 8px; max-height: 300px; overflow-y: auto;">
            <p style="margin: 0; white-space: pre-wrap; font-size: 13px; line-height: 1.6;">{{ $text }}</p>
        </div>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        @if($ai_score >= 3)
        <form action="{{ route('plagiarism.removal') }}" method="GET" style="display: inline-block;">
            <input type="hidden" name="text" value="{{ $text }}">
            <button type="submit" class="btn-primary" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; cursor: pointer;">
                <i class="fas fa-magic"></i> Humanize This Text
            </button>
        </form>
        @endif
        <a href="{{ route('ai.detection') }}" class="btn-primary">
            <i class="fas fa-redo"></i> Check Another Text
        </a>
        <a href="{{ route('dashboard') }}" class="btn-primary" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
            <i class="fas fa-home"></i> Back to Dashboard
        </a>
    </div>
</div>

@endsection
