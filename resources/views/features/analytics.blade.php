@extends('layouts.app')
@section('title', 'Analytics Dashboard - IntegrityScan')
@section('content')

<style>
    * { font-family: 'Google Sans', 'Roboto', sans-serif; }
    
    .analytics-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    
    .analytics-header h1 { margin: 0 0 8px 0; font-size: 28px; font-weight: 500; }
    .analytics-header p { margin: 0; opacity: 0.95; font-size: 14px; }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    
    .stat-card.purple::before { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-card.green::before { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .stat-card.blue::before { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
    .stat-card.orange::before { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .stat-card.pink::before { background: linear-gradient(135deg, #ec4899 0%, #be185d 100%); }
    .stat-card.indigo::before { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }
    
    .stat-card.purple .stat-icon { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    .stat-card.green .stat-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .stat-card.blue .stat-icon { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .stat-card.orange .stat-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .stat-card.pink .stat-icon { background: rgba(236, 72, 153, 0.1); color: #ec4899; }
    .stat-card.indigo .stat-icon { background: rgba(99, 102, 241, 0.1); color: #6366f1; }
    
    .stat-value {
        font-size: 36px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 4px;
    }
    
    .stat-label {
        font-size: 14px;
        color: #6b7280;
        font-weight: 500;
    }
    
    .stat-change {
        font-size: 12px;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .stat-change.positive { color: #10b981; }
    .stat-change.negative { color: #ef4444; }
    
    .chart-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .chart-title {
        font-size: 18px;
        font-weight: 600;
        color: #1a1a1a;
    }
    
    .chart-filter {
        display: flex;
        gap: 8px;
    }
    
    .filter-btn {
        padding: 6px 12px;
        border: 1px solid #e5e7eb;
        background: white;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .filter-btn:hover { background: #f9fafb; }
    .filter-btn.active { background: #667eea; color: white; border-color: #667eea; }
    
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    .activity-item {
        display: flex;
        gap: 16px;
        padding: 16px;
        background: #f9fafb;
        border-radius: 8px;
        transition: all 0.2s;
    }
    
    .activity-item:hover { background: #f3f4f6; }
    
    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .activity-icon.plagiarism { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .activity-icon.ai { background: rgba(99, 102, 241, 0.1); color: #6366f1; }
    .activity-icon.summary { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .activity-icon.sentiment { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    
    .activity-content {
        flex: 1;
    }
    
    .activity-title {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 4px;
    }
    
    .activity-meta {
        font-size: 13px;
        color: #6b7280;
    }
    
    .progress-bar {
        width: 100%;
        height: 8px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
        margin-top: 12px;
    }
    
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        transition: width 0.3s;
    }
    
    .empty-state {
        text-align: center;
        padding: 40px;
        color: #6b7280;
    }
    
    .empty-icon {
        font-size: 48px;
        color: #d1d5db;
        margin-bottom: 16px;
    }
    
    .grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 30px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 768px) {
        .grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
    <div class="analytics-header">
        <h1><i class="fas fa-chart-line" style="margin-right: 12px;"></i>Analytics Dashboard</h1>
        <p>Track your usage and activity across all IntegrityScan features</p>
    </div>

    <!-- Main Statistics -->
    <div class="stats-grid">
        <div class="stat-card purple">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_documents']) }}</div>
            <div class="stat-label">Total Documents</div>
            <div class="stat-change positive">
                <i class="fas fa-database"></i>
                <span>In database</span>
            </div>
        </div>

        <div class="stat-card green">
            <div class="stat-icon">
                <i class="fas fa-search"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_plagiarism_checks']) }}</div>
            <div class="stat-label">Plagiarism Checks</div>
            <div class="stat-change {{ $stats['checks_this_week'] > 0 ? 'positive' : '' }}">
                <i class="fas fa-calendar-week"></i>
                <span>{{ $stats['checks_this_week'] }} this week</span>
            </div>
        </div>

        <div class="stat-card blue">
            <div class="stat-icon">
                <i class="fas fa-robot"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_ai_detections']) }}</div>
            <div class="stat-label">AI Detections</div>
            <div class="stat-change positive">
                <i class="fas fa-percentage"></i>
                <span>{{ number_format($stats['avg_ai_probability'], 1) }}% avg probability</span>
            </div>
        </div>

        <div class="stat-card orange">
            <div class="stat-icon">
                <i class="fas fa-compress-alt"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_summaries']) }}</div>
            <div class="stat-label">Text Summaries</div>
            <div class="stat-change positive">
                <i class="fas fa-check"></i>
                <span>Generated</span>
            </div>
        </div>

        <div class="stat-card pink">
            <div class="stat-icon">
                <i class="fas fa-smile"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_sentiment_analyses']) }}</div>
            <div class="stat-label">Sentiment Analyses</div>
            <div class="stat-change positive">
                <i class="fas fa-check"></i>
                <span>Completed</span>
            </div>
        </div>

        <div class="stat-card indigo">
            <div class="stat-icon">
                <i class="fas fa-link"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_urls']) }}</div>
            <div class="stat-label">Shortened URLs</div>
            <div class="stat-change positive">
                <i class="fas fa-check"></i>
                <span>Created</span>
            </div>
        </div>
    </div>

    <!-- Plagiarism Score Distribution -->
    @if($stats['total_plagiarism_checks'] > 0)
    <div class="chart-card">
        <div class="chart-header">
            <h3 class="chart-title">Plagiarism Score Distribution</h3>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px;">
            <div style="padding: 20px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; color: white;">
                <div style="font-size: 32px; font-weight: 700; margin-bottom: 8px;">{{ $stats['low_plagiarism_count'] }}</div>
                <div style="font-size: 14px; opacity: 0.95;">Low Similarity (&lt;40%)</div>
                <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">{{ $stats['total_plagiarism_checks'] > 0 ? number_format(($stats['low_plagiarism_count'] / $stats['total_plagiarism_checks']) * 100, 1) : 0 }}% of total</div>
            </div>
            
            <div style="padding: 20px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; color: white;">
                <div style="font-size: 32px; font-weight: 700; margin-bottom: 8px;">{{ $stats['medium_plagiarism_count'] }}</div>
                <div style="font-size: 14px; opacity: 0.95;">Medium Similarity (40-70%)</div>
                <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">{{ $stats['total_plagiarism_checks'] > 0 ? number_format(($stats['medium_plagiarism_count'] / $stats['total_plagiarism_checks']) * 100, 1) : 0 }}% of total</div>
            </div>
            
            <div style="padding: 20px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 12px; color: white;">
                <div style="font-size: 32px; font-weight: 700; margin-bottom: 8px;">{{ $stats['high_plagiarism_count'] }}</div>
                <div style="font-size: 14px; opacity: 0.95;">High Similarity (&gt;70%)</div>
                <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">{{ $stats['total_plagiarism_checks'] > 0 ? number_format(($stats['high_plagiarism_count'] / $stats['total_plagiarism_checks']) * 100, 1) : 0 }}% of total</div>
            </div>
        </div>
        
        <div style="padding: 20px; background: #f9fafb; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 14px; color: #6b7280; margin-bottom: 4px;">Average Similarity Score</div>
                    <div style="font-size: 28px; font-weight: 700; color: {{ $stats['avg_plagiarism_score'] > 70 ? '#ef4444' : ($stats['avg_plagiarism_score'] > 40 ? '#f59e0b' : '#10b981') }};">{{ number_format($stats['avg_plagiarism_score'], 1) }}%</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 14px; color: #6b7280; margin-bottom: 4px;">This Month</div>
                    <div style="font-size: 28px; font-weight: 700; color: #667eea;">{{ $stats['checks_this_month'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid-2">
        <!-- Recent Activity -->
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">Recent Plagiarism Checks</h3>
            </div>
            
            @if($stats['recent_checks']->count() > 0)
            <div class="activity-list">
                @foreach($stats['recent_checks'] as $check)
                <div class="activity-item">
                    <div class="activity-icon plagiarism">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Plagiarism Check</div>
                        <div class="activity-meta">
                            {{ Str::limit($check->text ?? 'Document checked', 60) }} • 
                            {{ $check->created_at->diffForHumans() }}
                        </div>
                        @if(isset($check->similarity_score))
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $check->similarity_score }}%; background: {{ $check->similarity_score > 70 ? 'linear-gradient(90deg, #ef4444 0%, #dc2626 100%)' : ($check->similarity_score > 40 ? 'linear-gradient(90deg, #f59e0b 0%, #d97706 100%)' : 'linear-gradient(90deg, #10b981 0%, #059669 100%)') }};"></div>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-search"></i>
                </div>
                <p>No plagiarism checks yet</p>
            </div>
            @endif
        </div>

        <!-- Recent AI Detections -->
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">Recent AI Detections</h3>
            </div>
            
            @if($stats['recent_detections']->count() > 0)
            <div class="activity-list">
                @foreach($stats['recent_detections'] as $detection)
                <div class="activity-item">
                    <div class="activity-icon ai">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">AI Content Detection</div>
                        <div class="activity-meta">
                            {{ Str::limit($detection->text ?? 'Content analyzed', 60) }} • 
                            {{ $detection->created_at->diffForHumans() }}
                        </div>
                        @if(isset($detection->ai_probability))
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $detection->ai_probability }}%; background: {{ $detection->ai_probability > 70 ? 'linear-gradient(90deg, #6366f1 0%, #4f46e5 100%)' : 'linear-gradient(90deg, #10b981 0%, #059669 100%)' }};"></div>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <p>No AI detections yet</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Usage Overview -->
    <div class="chart-card">
        <div class="chart-header">
            <h3 class="chart-title">Feature Usage Overview</h3>
            <div class="chart-filter">
                <button class="filter-btn active">7 Days</button>
                <button class="filter-btn">30 Days</button>
                <button class="filter-btn">All Time</button>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 14px; color: #6b7280;">Documents</span>
                    <span style="font-size: 14px; font-weight: 600; color: #1a1a1a;">{{ $stats['total_documents'] }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $stats['total_documents'] > 0 ? '100' : '0' }}%; background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);"></div>
                </div>
            </div>
            
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 14px; color: #6b7280;">Plagiarism</span>
                    <span style="font-size: 14px; font-weight: 600; color: #1a1a1a;">{{ $stats['total_plagiarism_checks'] }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $stats['total_plagiarism_checks'] > 0 ? min(($stats['total_plagiarism_checks'] / max($stats['total_documents'], 1)) * 100, 100) : '0' }}%; background: linear-gradient(90deg, #10b981 0%, #059669 100%);"></div>
                </div>
            </div>
            
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 14px; color: #6b7280;">AI Detection</span>
                    <span style="font-size: 14px; font-weight: 600; color: #1a1a1a;">{{ $stats['total_ai_detections'] }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $stats['total_ai_detections'] > 0 ? min(($stats['total_ai_detections'] / max($stats['total_documents'], 1)) * 100, 100) : '0' }}%; background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%);"></div>
                </div>
            </div>
            
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 14px; color: #6b7280;">Summaries</span>
                    <span style="font-size: 14px; font-weight: 600; color: #1a1a1a;">{{ $stats['total_summaries'] }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $stats['total_summaries'] > 0 ? min(($stats['total_summaries'] / max($stats['total_documents'], 1)) * 100, 100) : '0' }}%; background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%);"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="chart-card">
        <div class="chart-header">
            <h3 class="chart-title">Quick Actions</h3>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <a href="{{ route('plagiarism.check') }}" style="padding: 16px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-search" style="font-size: 24px; margin-bottom: 8px;"></i>
                <div style="font-weight: 600;">Check Plagiarism</div>
            </a>
            
            <a href="{{ route('ai.detection') }}" style="padding: 16px; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-robot" style="font-size: 24px; margin-bottom: 8px;"></i>
                <div style="font-weight: 600;">Detect AI Content</div>
            </a>
            
            <a href="{{ route('text.summary') }}" style="padding: 16px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-compress-alt" style="font-size: 24px; margin-bottom: 8px;"></i>
                <div style="font-weight: 600;">Summarize Text</div>
            </a>
            
            <a href="{{ route('documents.create') }}" style="padding: 16px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-plus" style="font-size: 24px; margin-bottom: 8px;"></i>
                <div style="font-weight: 600;">Add Document</div>
            </a>
        </div>
    </div>
</div>

@endsection
