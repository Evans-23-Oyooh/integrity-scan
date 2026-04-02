@extends('layouts.app')

@section('content')
<div style="padding: 40px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Header -->
        <div style="margin-bottom: 30px;">
            <a href="{{ route('sentiment.analysis') }}" style="color: #667eea; text-decoration: none; font-weight: 600; margin-bottom: 15px; display: inline-block;">
                <i class="fas fa-arrow-left"></i> Back to Sentiment Analysis
            </a>
            <h1 style="font-size: 32px; font-weight: 700; color: #333; margin: 0 0 8px 0;">
                <i class="fas fa-heart"></i> Sentiment Analysis Results
            </h1>
            <p style="color: #666; margin: 0;">Comprehensive emotional and sentiment analysis</p>
        </div>

        <!-- Main Sentiment Card -->
        <div style="background: linear-gradient(135deg, {{ $sentiment === 'positive' ? '#10b981' : ($sentiment === 'negative' ? '#ef4444' : '#6b7280') }}, {{ $sentiment === 'positive' ? '#059669' : ($sentiment === 'negative' ? '#dc2626' : '#4b5563') }}); border-radius: 12px; padding: 40px; color: white; margin-bottom: 30px; text-align: center;">
            <p style="margin: 0 0 10px 0; opacity: 0.9; font-size: 16px;">Overall Sentiment</p>
            <h2 style="margin: 0 0 15px 0; font-size: 48px; font-weight: 700;">
                {{ $sentiment === 'positive' ? '😊' : ($sentiment === 'negative' ? '😞' : '😐') }}
            </h2>
            <h3 style="margin: 0 0 20px 0; font-size: 32px; font-weight: 700;">{{ ucfirst($sentiment) }}</h3>
            <p style="margin: 0; font-size: 16px; opacity: 0.95;">
                Intensity: <strong>{{ ucfirst(str_replace('_', ' ', $intensity)) }}</strong> | 
                Confidence: <strong>{{ round($confidence * 100, 1) }}%</strong>
            </p>
        </div>

        <!-- Sentiment Breakdown -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <p style="margin: 0 0 10px 0; color: #666; font-size: 13px;">Positive</p>
                <h3 style="margin: 0 0 10px 0; font-size: 28px; font-weight: 700; color: #10b981;">{{ $positive_percent }}%</h3>
                <div style="background: #f0fdf4; border-radius: 6px; height: 6px; overflow: hidden;">
                    <div style="background: #10b981; height: 100%; width: {{ $positive_percent }}%;"></div>
                </div>
            </div>

            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <p style="margin: 0 0 10px 0; color: #666; font-size: 13px;">Negative</p>
                <h3 style="margin: 0 0 10px 0; font-size: 28px; font-weight: 700; color: #ef4444;">{{ $negative_percent }}%</h3>
                <div style="background: #fef2f2; border-radius: 6px; height: 6px; overflow: hidden;">
                    <div style="background: #ef4444; height: 100%; width: {{ $negative_percent }}%;"></div>
                </div>
            </div>

            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <p style="margin: 0 0 10px 0; color: #666; font-size: 13px;">Neutral</p>
                <h3 style="margin: 0 0 10px 0; font-size: 28px; font-weight: 700; color: #6b7280;">{{ $neutral_percent }}%</h3>
                <div style="background: #f3f4f6; border-radius: 6px; height: 6px; overflow: hidden;">
                    <div style="background: #6b7280; height: 100%; width: {{ $neutral_percent }}%;"></div>
                </div>
            </div>

            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <p style="margin: 0 0 10px 0; color: #666; font-size: 13px;">Polarity Score</p>
                <h3 style="margin: 0 0 10px 0; font-size: 28px; font-weight: 700; color: #667eea;">{{ $polarity_score }}</h3>
                <small style="color: #999;">Range: -1 to +1</small>
            </div>
        </div>

        <!-- Emotions -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">
                <i class="fas fa-smile"></i> Detected Emotions
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                @foreach($emotion_scores as $emotion => $score)
                <div style="background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 8px; padding: 15px; color: white;">
                    <p style="margin: 0 0 8px 0; font-size: 13px; opacity: 0.9;">{{ ucfirst($emotion) }}</p>
                    <h4 style="margin: 0; font-size: 24px; font-weight: 700;">{{ $score }}%</h4>
                    <div style="background: rgba(255,255,255,0.2); border-radius: 4px; height: 4px; margin-top: 8px; overflow: hidden;">
                        <div style="background: white; height: 100%; width: {{ $score }}%;"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <p style="margin-top: 15px; color: #666; font-size: 14px;">
                <strong>Dominant Emotion:</strong> {{ ucfirst($dominant_emotion) }}
            </p>
        </div>

        <!-- Sentiment Words -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
            <!-- Positive Words -->
            <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">
                    <i class="fas fa-thumbs-up"></i> Positive Words
                </h3>
                @if(!empty($positive_words))
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @foreach($positive_words as $word => $count)
                    <span style="background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                        {{ $word }} <span style="opacity: 0.7;">({{ $count }})</span>
                    </span>
                    @endforeach
                </div>
                @else
                <p style="color: #999; margin: 0;">No positive words detected</p>
                @endif
            </div>

            <!-- Negative Words -->
            <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">
                    <i class="fas fa-thumbs-down"></i> Negative Words
                </h3>
                @if(!empty($negative_words))
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @foreach($negative_words as $word => $count)
                    <span style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                        {{ $word }} <span style="opacity: 0.7;">({{ $count }})</span>
                    </span>
                    @endforeach
                </div>
                @else
                <p style="color: #999; margin: 0;">No negative words detected</p>
                @endif
            </div>
        </div>

        <!-- Aspect-Based Sentiment -->
        @if(!empty($aspects))
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">
                <i class="fas fa-list"></i> Aspect-Based Sentiment
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                @foreach($aspects as $aspect => $data)
                <div style="border: 2px solid {{ $data['sentiment'] === 'positive' ? '#d1fae5' : ($data['sentiment'] === 'negative' ? '#fee2e2' : '#f3f4f6') }}; border-radius: 8px; padding: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h4 style="margin: 0; color: #333; font-weight: 600;">{{ ucfirst($aspect) }}</h4>
                        <span style="background: {{ $data['sentiment'] === 'positive' ? '#d1fae5' : ($data['sentiment'] === 'negative' ? '#fee2e2' : '#f3f4f6') }}; color: {{ $data['sentiment'] === 'positive' ? '#065f46' : ($data['sentiment'] === 'negative' ? '#991b1b' : '#374151') }}; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                            {{ ucfirst($data['sentiment']) }}
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; color: #666;">
                        <span>Positive: {{ $data['positive_count'] }}</span>
                        <span>Negative: {{ $data['negative_count'] }}</span>
                        <span>Score: {{ $data['score'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Advanced Metrics -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">
                <i class="fas fa-chart-bar"></i> Advanced Metrics
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                    <p style="margin: 0 0 8px 0; color: #666; font-size: 13px;">Subjectivity Score</p>
                    <h4 style="margin: 0 0 8px 0; font-size: 20px; font-weight: 700; color: #333;">{{ $subjectivity_score }}</h4>
                    <small style="color: #999;">0 = Objective, 1 = Subjective</small>
                </div>
                <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                    <p style="margin: 0 0 8px 0; color: #666; font-size: 13px;">Context-Aware Score</p>
                    <h4 style="margin: 0 0 8px 0; font-size: 20px; font-weight: 700; color: #333;">{{ $context_aware_score }}</h4>
                    <small style="color: #999;">Considers negations & intensifiers</small>
                </div>
                <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                    <p style="margin: 0 0 8px 0; color: #666; font-size: 13px;">Confidence Level</p>
                    <h4 style="margin: 0 0 8px 0; font-size: 20px; font-weight: 700; color: #333;">{{ round($confidence * 100, 1) }}%</h4>
                    <small style="color: #999;">Analysis reliability</small>
                </div>
                <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                    <p style="margin: 0 0 8px 0; color: #666; font-size: 13px;">Total Words</p>
                    <h4 style="margin: 0 0 8px 0; font-size: 20px; font-weight: 700; color: #333;">{{ $total_words }}</h4>
                    <small style="color: #999;">Words analyzed</small>
                </div>
            </div>
        </div>

        <!-- Original Text -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Original Text</h3>
            <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; max-height: 300px; overflow-y: auto;">
                <p style="margin: 0; color: #666; line-height: 1.8; font-size: 14px; white-space: pre-wrap;">{{ $text }}</p>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <button onclick="copyToClipboard('{{ addslashes($text) }}')" style="padding: 12px 20px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                <i class="fas fa-copy"></i> Copy Text
            </button>
            <a href="{{ route('sentiment.analysis') }}" style="padding: 12px 20px; background: #667eea; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-plus"></i> New Analysis
            </a>
        </div>

        <!-- Tips -->
        <div style="background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 20px;">
            <h4 style="margin-top: 0; color: #1e40af;">💡 Understanding the Metrics</h4>
            <ul style="margin: 0; padding-left: 20px; color: #1e40af;">
                <li><strong>Polarity Score:</strong> Ranges from -1 (very negative) to +1 (very positive)</li>
                <li><strong>Subjectivity Score:</strong> 0 = objective facts, 1 = personal opinions</li>
                <li><strong>Context-Aware Score:</strong> Considers negations ("not good") and intensifiers ("very good")</li>
                <li><strong>Aspect-Based Sentiment:</strong> Analyzes sentiment toward specific topics (quality, price, service, etc.)</li>
                <li><strong>Confidence:</strong> How reliable the analysis is based on available sentiment signals</li>
            </ul>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Text copied to clipboard!');
    }).catch(err => {
        console.error('Failed to copy:', err);
    });
}
</script>
@endsection
