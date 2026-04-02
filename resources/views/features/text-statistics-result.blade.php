@extends('layouts.app')
@section('title', 'Statistics Results - IntegrityScan')
@section('content')

<style>
    .result-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
    }
    .result-header h1 { margin: 0 0 10px 0; font-size: 24px; }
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
        margin-bottom: 20px;
    }
    .stat-box {
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        border: 2px solid #e5e5e5;
    }
    .stat-value { font-size: 32px; font-weight: 700; color: #10b981; margin-bottom: 5px; }
    .stat-label { font-size: 13px; color: #666; }
    .readability-box {
        background: #f0fdf4;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #10b981;
        margin-bottom: 15px;
    }
    .readability-score { font-size: 24px; font-weight: 700; color: #10b981; margin-bottom: 5px; }
    .readability-label { font-size: 14px; color: #1a1a1a; font-weight: 600; margin-bottom: 5px; }
    .readability-desc { font-size: 12px; color: #666; }
    .word-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }
    .word-tag {
        background: #f0fdf4;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        color: #065f46;
        border: 1px solid #10b981;
    }
    .word-tag .count {
        background: #10b981;
        color: white;
        padding: 2px 8px;
        border-radius: 10px;
        margin-left: 8px;
        font-size: 11px;
        font-weight: 600;
    }
    .text-box {
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
        max-height: 300px;
        overflow-y: auto;
    }
    .text-box p { margin: 0; white-space: pre-wrap; font-size: 13px; line-height: 1.8; color: #333; }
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
    .info-badge {
        display: inline-block;
        background: #fef3c7;
        color: #92400e;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        margin-left: 10px;
    }
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <div class="result-header">
        <h1>
            <i class="fas fa-chart-line"></i>
            Text Statistics Analysis Complete
        </h1>
        <p style="margin: 0; opacity: 0.95;">Comprehensive analysis of your text</p>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-list-ol" style="color: #10b981;"></i> Basic Statistics
        </h3>
        <div class="stat-grid">
            <div class="stat-box">
                <div class="stat-value">{{ number_format($words) }}</div>
                <div class="stat-label">Words</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ number_format($characters) }}</div>
                <div class="stat-label">Characters</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ number_format($characters_no_spaces) }}</div>
                <div class="stat-label">Characters (no spaces)</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $sentences }}</div>
                <div class="stat-label">Sentences</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $paragraphs }}</div>
                <div class="stat-label">Paragraphs</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $syllables }}</div>
                <div class="stat-label">Syllables</div>
            </div>
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-book-reader" style="color: #10b981;"></i> Readability Scores
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px;">
            <div class="readability-box">
                <div class="readability-label">Flesch Reading Ease</div>
                <div class="readability-score">{{ $flesch_reading_ease }}</div>
                <div class="readability-desc">{{ $readability_level }}</div>
            </div>
            <div class="readability-box">
                <div class="readability-label">Flesch-Kincaid Grade</div>
                <div class="readability-score">{{ $flesch_kincaid_grade }}</div>
                <div class="readability-desc">Grade {{ $flesch_kincaid_grade }} level</div>
            </div>
            <div class="readability-box">
                <div class="readability-label">Gunning Fog Index</div>
                <div class="readability-score">{{ $gunning_fog }}</div>
                <div class="readability-desc">Years of education needed</div>
            </div>
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-chart-bar" style="color: #10b981;"></i> Advanced Analysis
        </h3>
        <div class="stat-grid">
            <div class="stat-box">
                <div class="stat-value">{{ $avg_word_length }}</div>
                <div class="stat-label">Avg Word Length</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $avg_sentence_length }}</div>
                <div class="stat-label">Avg Sentence Length</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $avg_paragraph_length }}</div>
                <div class="stat-label">Avg Paragraph Length</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ number_format($unique_words) }}</div>
                <div class="stat-label">Unique Words</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $lexical_diversity }}</div>
                <div class="stat-label">Lexical Diversity</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $complex_words }}</div>
                <div class="stat-label">Complex Words (3+ syllables)</div>
            </div>
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-clock" style="color: #10b981;"></i> Time Estimates
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div class="stat-box" style="border-color: #10b981;">
                <div class="stat-value">{{ $reading_time }}</div>
                <div class="stat-label">Reading Time (minutes)</div>
                <div style="font-size: 11px; color: #666; margin-top: 5px;">@ 200 words/min</div>
            </div>
            <div class="stat-box" style="border-color: #10b981;">
                <div class="stat-value">{{ $speaking_time }}</div>
                <div class="stat-label">Speaking Time (minutes)</div>
                <div style="font-size: 11px; color: #666; margin-top: 5px;">@ 130 words/min</div>
            </div>
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 20px 0; font-size: 18px;">
            <i class="fas fa-font" style="color: #10b981;"></i> Word Analysis
        </h3>
        <div style="margin-bottom: 20px;">
            <p style="font-size: 13px; color: #666; margin-bottom: 10px;">
                <strong>Longest Word:</strong> <span style="color: #10b981; font-weight: 600;">{{ $longest_word }}</span> 
                <span class="info-badge">{{ strlen($longest_word) }} characters</span>
            </p>
            <p style="font-size: 13px; color: #666; margin: 0;">
                <strong>Shortest Word:</strong> <span style="color: #10b981; font-weight: 600;">{{ $shortest_word }}</span>
                <span class="info-badge">{{ strlen($shortest_word) }} characters</span>
            </p>
        </div>
        
        <h4 style="font-size: 14px; color: #1a1a1a; margin: 20px 0 10px 0;">Most Common Words</h4>
        <div class="word-list">
            @foreach($most_common_words as $word => $count)
                <div class="word-tag">
                    {{ $word }}
                    <span class="count">{{ $count }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="result-card">
        <h3 style="margin: 0 0 15px 0; font-size: 18px;">
            <i class="fas fa-file-alt" style="color: #10b981;"></i> Analyzed Text
        </h3>
        <div class="text-box">
            <p>{{ $text }}</p>
        </div>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ route('text.statistics') }}" class="btn-primary">
            <i class="fas fa-redo"></i> Analyze Another Text
        </a>
        <a href="{{ route('dashboard') }}" class="btn-primary" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
            <i class="fas fa-home"></i> Back to Dashboard
        </a>
    </div>
</div>

@endsection
