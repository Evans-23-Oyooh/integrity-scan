@extends('layouts.app')

@section('content')
<style>
    .header-section {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 32px 24px;
        border-radius: 8px;
        margin-bottom: 24px;
    }
    .header-title {
        font-size: 28px;
        font-weight: 500;
        margin: 0 0 8px 0;
    }
    .header-description {
        font-size: 14px;
        opacity: 0.95;
        margin: 0;
    }
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .stat-number {
        font-size: 32px;
        font-weight: 600;
        color: #10b981;
        margin: 0;
    }
    .stat-label {
        font-size: 13px;
        color: #6b7280;
        margin-top: 8px;
    }
    .tabs-container {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px 8px 0 0;
        display: flex;
        gap: 0;
        margin-bottom: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .tab-button {
        flex: 1;
        padding: 16px 24px;
        border: none;
        background: transparent;
        color: #6b7280;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .tab-button:hover {
        background: #f9fafb;
        color: #10b981;
    }
    .tab-button.active {
        color: #10b981;
        border-bottom-color: #10b981;
        background: #f0fdf4;
    }
    .tab-content {
        display: none;
        background: white;
        border: 1px solid #e5e7eb;
        border-top: none;
        border-radius: 0 0 8px 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .tab-content.active {
        display: block;
    }
    .responses-container {
        padding: 0;
    }
    .response-item {
        border-bottom: 1px solid #e5e7eb;
        padding: 24px;
        transition: background-color 0.2s;
    }
    .response-item:hover {
        background-color: #f9fafb;
    }
    .response-item:last-child {
        border-bottom: none;
    }
    .response-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f3f4f6;
    }
    .response-number {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
    }
    .response-time {
        font-size: 13px;
        color: #9ca3af;
    }
    .response-fields {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
    }
    .field-item {
        padding: 12px;
        background: #f9fafb;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
    }
    .field-label {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .field-value {
        font-size: 14px;
        color: #1f2937;
        word-break: break-word;
        line-height: 1.5;
    }
    .analytics-container {
        padding: 24px;
    }
    .analytics-section {
        margin-bottom: 40px;
    }
    .analytics-section:last-child {
        margin-bottom: 0;
    }
    .question-card {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .question-title {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 8px;
    }
    .question-subtitle {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 20px;
    }
    .chart-bar-container {
        margin-bottom: 12px;
    }
    .chart-bar-label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-size: 13px;
    }
    .chart-bar-text {
        color: #1f2937;
        font-weight: 500;
    }
    .chart-bar-count {
        color: #6b7280;
        font-size: 12px;
    }
    .chart-bar-wrapper {
        background: #e5e7eb;
        border-radius: 4px;
        height: 32px;
        overflow: hidden;
        position: relative;
    }
    .chart-bar-fill {
        background: linear-gradient(90deg, #10b981 0%, #059669 100%);
        height: 100%;
        border-radius: 4px;
        transition: width 0.5s ease;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 12px;
        color: white;
        font-size: 12px;
        font-weight: 600;
        min-width: 40px;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
        margin-top: 16px;
    }
    .stat-box {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 16px;
        text-align: center;
    }
    .stat-box-value {
        font-size: 24px;
        font-weight: 600;
        color: #10b981;
        margin-bottom: 4px;
    }
    .stat-box-label {
        font-size: 12px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .text-samples {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 16px;
        margin-top: 16px;
    }
    .text-sample {
        padding: 12px;
        background: #f9fafb;
        border-radius: 4px;
        margin-bottom: 8px;
        font-size: 13px;
        color: #1f2937;
        border-left: 3px solid #10b981;
    }
    .text-sample:last-child {
        margin-bottom: 0;
    }
    .timeline-chart {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 20px;
        margin-top: 16px;
        height: 200px;
        position: relative;
    }
    .timeline-bars {
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        height: 150px;
        gap: 4px;
    }
    .timeline-bar {
        flex: 1;
        background: linear-gradient(180deg, #10b981 0%, #059669 100%);
        border-radius: 4px 4px 0 0;
        min-width: 8px;
        position: relative;
        cursor: pointer;
        transition: opacity 0.2s;
    }
    .timeline-bar:hover {
        opacity: 0.8;
    }
    .timeline-bar-tooltip {
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: #1f2937;
        color: white;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 11px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        margin-bottom: 4px;
    }
    .timeline-bar:hover .timeline-bar-tooltip {
        opacity: 1;
    }
    .timeline-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 12px;
        font-size: 11px;
        color: #6b7280;
    }
    .empty-state {
        text-align: center;
        padding: 60px 24px;
    }
    .empty-icon {
        font-size: 64px;
        color: #d1d5db;
        margin-bottom: 16px;
    }
    .empty-title {
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 8px;
    }
    .empty-description {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 24px;
    }
    .action-buttons {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .btn {
        padding: 10px 20px;
        border-radius: 6px;
        border: none;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-primary {
        background: #10b981;
        color: white;
    }
    .btn-primary:hover {
        background: #059669;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .btn-secondary {
        background: white;
        color: #10b981;
        border: 1px solid #10b981;
    }
    .btn-secondary:hover {
        background: #f0fdf4;
    }
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        padding: 20px;
        border-top: 1px solid #e5e7eb;
    }
    .pagination a,
    .pagination span {
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 13px;
        text-decoration: none;
        color: #10b981;
    }
    .pagination a:hover {
        background: #f0fdf4;
    }
    .pagination .active {
        background: #10b981;
        color: white;
    }
    .pagination .disabled {
        color: #d1d5db;
        cursor: not-allowed;
    }
    @media (max-width: 768px) {
        .tabs-container {
            flex-direction: column;
        }
        .tab-button {
            border-bottom: none;
            border-left: 3px solid transparent;
        }
        .tab-button.active {
            border-left-color: #10b981;
            border-bottom-color: transparent;
        }
        .response-fields {
            grid-template-columns: 1fr;
        }
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div class="header-section" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="header-title">{{ $form->title }}</h1>
            @if ($form->description)
                <p class="header-description">{{ $form->description }}</p>
            @endif
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="{{ url('/f/' . $form->slug) }}" target="_blank" 
               style="background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; border: 1px solid rgba(255,255,255,0.3);"
               onmouseover="this.style.background='rgba(255,255,255,0.3)'"
               onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                <i class="fas fa-eye"></i> View Form
            </a>
            <a href="{{ route('forms.index') }}" 
               style="background: white; color: #059669; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s;"
               onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)'"
               onmouseout="this.style.boxShadow='none'">
                <i class="fas fa-arrow-left"></i> Back to Forms
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-container">
        <div class="stat-card">
            <p class="stat-number">{{ $allResponses->count() }}</p>
            <p class="stat-label">Total Responses</p>
        </div>
        <div class="stat-card">
            <p class="stat-number">{{ count($form->fields) }}</p>
            <p class="stat-label">Questions</p>
        </div>
        <div class="stat-card">
            <p class="stat-number">
                @if ($allResponses->count() > 0)
                    {{ $allResponses->first()->created_at->format('M d') }}
                @else
                    —
                @endif
            </p>
            <p class="stat-label">First Response</p>
        </div>
        <div class="stat-card">
            <p class="stat-number">
                @if ($allResponses->count() > 0)
                    {{ $allResponses->last()->created_at->format('M d') }}
                @else
                    —
                @endif
            </p>
            <p class="stat-label">Last Response</p>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        @if ($allResponses->count() > 0)
            <a href="{{ route('forms.export', $form) }}" class="btn btn-primary" title="Download all responses as Excel file">
                <i class="fas fa-download"></i> Export to Excel
            </a>
            <button onclick="viewAsTable()" class="btn btn-primary" title="View responses in table format">
                <i class="fas fa-table"></i> View as Table
            </button>
        @endif
        <a href="{{ route('forms.edit', $form) }}" class="btn btn-secondary">
            <i class="fas fa-edit"></i> Edit Form
        </a>
        <a href="{{ route('forms.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Forms
        </a>
    </div>

    @if ($allResponses->count() > 0)
        <!-- Tabs -->
        <div class="tabs-container">
            <button class="tab-button active" onclick="switchTab('summary')">
                <i class="fas fa-chart-bar"></i> Summary
            </button>
            <button class="tab-button" onclick="switchTab('questions')">
                <i class="fas fa-list"></i> Question Analysis
            </button>
            <button class="tab-button" onclick="switchTab('analytics')">
                <i class="fas fa-chart-line"></i> Data Analytics
            </button>
            <button class="tab-button" onclick="switchTab('individual')">
                <i class="fas fa-users"></i> Individual Responses
            </button>
        </div>

        <!-- Summary Tab -->
        <div id="summary-tab" class="tab-content active">
            <div class="analytics-container">
                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">Response Timeline</h2>
                    <div class="timeline-chart">
                        <div class="timeline-bars">
                            @php
                                $maxCount = $dailyTimeline->max() ?: 1;
                                $dates = $dailyTimeline->keys()->sort();
                            @endphp
                            @foreach($dates as $date)
                                @php
                                    $count = $dailyTimeline[$date];
                                    $height = ($count / $maxCount) * 100;
                                @endphp
                                <div class="timeline-bar" style="height: {{ $height }}%;">
                                    <div class="timeline-bar-tooltip">{{ $date }}: {{ $count }} response{{ $count != 1 ? 's' : '' }}</div>
                                </div>
                            @endforeach
                        </div>
                        <div class="timeline-labels">
                            <span>{{ $dates->first() }}</span>
                            <span>{{ $dates->last() }}</span>
                        </div>
                    </div>
                </div>

                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">Quick Overview</h2>
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-box-value">{{ $allResponses->count() }}</div>
                            <div class="stat-box-label">Responses</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ count($form->fields) }}</div>
                            <div class="stat-box-label">Questions</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ $dailyTimeline->count() }}</div>
                            <div class="stat-box-label">Active Days</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ round($allResponses->count() / max($dailyTimeline->count(), 1), 1) }}</div>
                            <div class="stat-box-label">Avg/Day</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Analytics Tab -->
        <div id="analytics-tab" class="tab-content">
            <div class="analytics-container">
                <!-- Response Rate Analysis -->
                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">
                        <i class="fas fa-clock"></i> Response Rate Analysis
                    </h2>
                    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                        <div class="stat-box">
                            <div class="stat-box-value">{{ round($allResponses->count() / max($dailyTimeline->count(), 1), 1) }}</div>
                            <div class="stat-box-label">Responses/Day</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ $avgGap ? round($avgGap / 60, 1) . 'h' : 'N/A' }}</div>
                            <div class="stat-box-label">Avg Time Between</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ $overallCompletion }}%</div>
                            <div class="stat-box-label">Completion Rate</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ $dailyTimeline->max() }}</div>
                            <div class="stat-box-label">Peak Day Responses</div>
                        </div>
                    </div>
                </div>

                <!-- Time-based Analysis -->
                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">
                        <i class="fas fa-calendar-alt"></i> Time-based Patterns
                    </h2>
                    
                    <!-- Hourly Distribution -->
                    <div class="question-card">
                        <div class="question-title">Responses by Hour of Day</div>
                        <div class="question-subtitle">When do people respond most?</div>
                        @php
                            $maxHourly = max($hourlyData);
                            $hours = ['12am','1am','2am','3am','4am','5am','6am','7am','8am','9am','10am','11am','12pm','1pm','2pm','3pm','4pm','5pm','6pm','7pm','8pm','9pm','10pm','11pm'];
                        @endphp
                        @foreach($hourlyData as $hour => $count)
                            @if($count > 0)
                            <div class="chart-bar-container">
                                <div class="chart-bar-label">
                                    <span class="chart-bar-text">{{ $hours[$hour] }}</span>
                                    <span class="chart-bar-count">{{ $count }} response{{ $count != 1 ? 's' : '' }}</span>
                                </div>
                                <div class="chart-bar-wrapper">
                                    <div class="chart-bar-fill" style="width: {{ ($count / max($maxHourly, 1)) * 100 }}%; background: linear-gradient(90deg, #6366f1 0%, #4f46e5 100%);">
                                        {{ $count }}
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Day of Week Distribution -->
                    <div class="question-card">
                        <div class="question-title">Responses by Day of Week</div>
                        <div class="question-subtitle">Which days are most active?</div>
                        @php
                            $maxDow = max($dowData);
                            $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                        @endphp
                        @foreach($dowData as $dow => $count)
                            <div class="chart-bar-container">
                                <div class="chart-bar-label">
                                    <span class="chart-bar-text">{{ $days[$dow] }}</span>
                                    <span class="chart-bar-count">{{ $count }} response{{ $count != 1 ? 's' : '' }} ({{ round(($count / max($allResponses->count(), 1)) * 100, 1) }}%)</span>
                                </div>
                                <div class="chart-bar-wrapper">
                                    <div class="chart-bar-fill" style="width: {{ ($count / max($maxDow, 1)) * 100 }}%; background: linear-gradient(90deg, #ec4899 0%, #be185d 100%);">
                                        {{ $count }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Field Completion Analysis -->
                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">
                        <i class="fas fa-tasks"></i> Field Completion Analysis
                    </h2>
                    <div class="question-card">
                        <div class="question-title">Completion Rate by Question</div>
                        <div class="question-subtitle">Which questions are answered most?</div>
                        @foreach($analytics as $fieldId => $data)
                            <div class="chart-bar-container">
                                <div class="chart-bar-label">
                                    <span class="chart-bar-text">{{ Str::limit($data['field']['label'] ?? 'Question', 50) }}</span>
                                    <span class="chart-bar-count">{{ $data['total'] }}/{{ $allResponses->count() }} ({{ $data['completion'] }}%)</span>
                                </div>
                                <div class="chart-bar-wrapper">
                                    <div class="chart-bar-fill" style="width: {{ $data['completion'] }}%; background: {{ $data['completion'] >= 80 ? 'linear-gradient(90deg, #10b981 0%, #059669 100%)' : ($data['completion'] >= 50 ? 'linear-gradient(90deg, #f59e0b 0%, #d97706 100%)' : 'linear-gradient(90deg, #ef4444 0%, #dc2626 100%)') }};">
                                        {{ $data['completion'] }}%
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Text Analysis (for text/textarea fields) -->
                @php
                    $textFields = collect($analytics)->filter(fn($data) => in_array($data['type'], ['text', 'textarea']));
                @endphp
                @if($textFields->count() > 0)
                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">
                        <i class="fas fa-font"></i> Text Response Analysis
                    </h2>
                    @foreach($textFields as $fieldId => $data)
                        <div class="question-card">
                            <div class="question-title">{{ $data['field']['label'] ?? 'Text Field' }}</div>
                            <div class="question-subtitle">{{ $data['total'] }} response{{ $data['total'] != 1 ? 's' : '' }}</div>
                            
                            <div class="stats-grid">
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['avg_words'] }}</div>
                                    <div class="stat-box-label">Avg Words</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['avg_chars'] }}</div>
                                    <div class="stat-box-label">Avg Characters</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['max_words'] }}</div>
                                    <div class="stat-box-label">Max Words</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['min_words'] }}</div>
                                    <div class="stat-box-label">Min Words</div>
                                </div>
                            </div>

                            @if(isset($data['top_words']) && count($data['top_words']) > 0)
                                <div style="margin-top: 20px;">
                                    <div style="font-size: 14px; font-weight: 600; color: #1f2937; margin-bottom: 12px;">Most Common Words</div>
                                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                        @foreach(array_slice($data['top_words'], 0, 10, true) as $word => $count)
                                            <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 6px 12px; border-radius: 16px; font-size: 12px; font-weight: 500;">
                                                {{ $word }} <span style="opacity: 0.8;">({{ $count }})</span>
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @endif

                <!-- Number Analysis (for number fields) -->
                @php
                    $numberFields = collect($analytics)->filter(fn($data) => $data['type'] === 'number');
                @endphp
                @if($numberFields->count() > 0)
                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">
                        <i class="fas fa-calculator"></i> Numerical Analysis
                    </h2>
                    @foreach($numberFields as $fieldId => $data)
                        <div class="question-card">
                            <div class="question-title">{{ $data['field']['label'] ?? 'Number Field' }}</div>
                            <div class="question-subtitle">Statistical analysis of {{ $data['total'] }} response{{ $data['total'] != 1 ? 's' : '' }}</div>
                            
                            <div class="stats-grid">
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['min'] }}</div>
                                    <div class="stat-box-label">Minimum</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['max'] }}</div>
                                    <div class="stat-box-label">Maximum</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['avg'] }}</div>
                                    <div class="stat-box-label">Average</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['median'] ?? 0 }}</div>
                                    <div class="stat-box-label">Median</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['sum'] }}</div>
                                    <div class="stat-box-label">Sum</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['std_dev'] ?? 0 }}</div>
                                    <div class="stat-box-label">Std Deviation</div>
                                </div>
                            </div>

                            @if(isset($data['distribution']))
                                <div style="margin-top: 20px;">
                                    <div style="font-size: 14px; font-weight: 600; color: #1f2937; margin-bottom: 12px;">Distribution</div>
                                    @php $maxDist = max($data['distribution']); @endphp
                                    @foreach($data['distribution'] as $range => $count)
                                        <div class="chart-bar-container">
                                            <div class="chart-bar-label">
                                                <span class="chart-bar-text">{{ $range }}</span>
                                                <span class="chart-bar-count">{{ $count }}</span>
                                            </div>
                                            <div class="chart-bar-wrapper">
                                                <div class="chart-bar-fill" style="width: {{ ($count / max($maxDist, 1)) * 100 }}%; background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%);">
                                                    {{ $count }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @endif

                <!-- Choice Analysis (for radio/checkbox/select) -->
                @php
                    $choiceFields = collect($analytics)->filter(fn($data) => in_array($data['type'], ['radio', 'checkbox', 'select']));
                @endphp
                @if($choiceFields->count() > 0)
                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">
                        <i class="fas fa-poll"></i> Choice Distribution Analysis
                    </h2>
                    @foreach($choiceFields as $fieldId => $data)
                        <div class="question-card">
                            <div class="question-title">{{ $data['field']['label'] ?? 'Choice Field' }}</div>
                            <div class="question-subtitle">{{ $data['total'] }} response{{ $data['total'] != 1 ? 's' : '' }} • Most popular: {{ $data['mode'] ?? 'N/A' }}</div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 16px;">
                                <!-- Bar Chart -->
                                <div>
                                    <div style="font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 12px;">Response Distribution</div>
                                    @php $maxCount = max(array_values($data['counts'])); @endphp
                                    @foreach($data['counts'] as $option => $count)
                                        <div class="chart-bar-container">
                                            <div class="chart-bar-label">
                                                <span class="chart-bar-text">{{ Str::limit($option, 30) }}</span>
                                                <span class="chart-bar-count">{{ $count }} ({{ round(($count / $data['total']) * 100, 1) }}%)</span>
                                            </div>
                                            <div class="chart-bar-wrapper">
                                                <div class="chart-bar-fill" style="width: {{ ($count / max($maxCount, 1)) * 100 }}%;">
                                                    {{ $count }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <!-- Pie Chart Representation -->
                                <div>
                                    <div style="font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 12px;">Percentage Breakdown</div>
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        @php 
                                            $colors = ['#10b981', '#3b82f6', '#f59e0b', '#ec4899', '#6366f1', '#8b5cf6', '#14b8a6', '#f97316'];
                                            $colorIndex = 0;
                                        @endphp
                                        @foreach($data['counts'] as $option => $count)
                                            @php 
                                                $percentage = round(($count / $data['total']) * 100, 1);
                                                $color = $colors[$colorIndex % count($colors)];
                                                $colorIndex++;
                                            @endphp
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <div style="width: 16px; height: 16px; border-radius: 4px; background: {{ $color }}; flex-shrink: 0;"></div>
                                                <div style="flex: 1; font-size: 13px; color: #1f2937;">{{ Str::limit($option, 25) }}</div>
                                                <div style="font-size: 14px; font-weight: 600; color: #1f2937;">{{ $percentage }}%</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            @if(isset($data['diversity']))
                                <div style="margin-top: 16px; padding: 12px; background: #f0fdf4; border-radius: 6px; border-left: 3px solid #10b981;">
                                    <span style="font-size: 13px; color: #065f46;">
                                        <i class="fas fa-info-circle"></i> 
                                        <strong>Diversity Score:</strong> {{ $data['diversity'] }}% 
                                        ({{ count($data['counts']) }} out of {{ count($data['field']['options'] ?? []) }} options selected)
                                    </span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @endif

                <!-- Response Quality Metrics -->
                <div class="analytics-section">
                    <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">
                        <i class="fas fa-star"></i> Response Quality Metrics
                    </h2>
                    <div class="question-card">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                            <div style="text-align: center; padding: 20px;">
                                <div style="font-size: 48px; font-weight: 700; color: {{ $overallCompletion >= 80 ? '#10b981' : ($overallCompletion >= 50 ? '#f59e0b' : '#ef4444') }};">
                                    {{ $overallCompletion }}%
                                </div>
                                <div style="font-size: 13px; color: #6b7280; margin-top: 8px;">Overall Completion</div>
                                <div style="margin-top: 12px; font-size: 12px; color: #9ca3af;">
                                    {{ $overallCompletion >= 80 ? 'Excellent' : ($overallCompletion >= 50 ? 'Good' : 'Needs Improvement') }}
                                </div>
                            </div>
                            
                            <div style="text-align: center; padding: 20px;">
                                <div style="font-size: 48px; font-weight: 700; color: #3b82f6;">
                                    {{ $allResponses->count() }}
                                </div>
                                <div style="font-size: 13px; color: #6b7280; margin-top: 8px;">Total Responses</div>
                                <div style="margin-top: 12px; font-size: 12px; color: #9ca3af;">
                                    Across {{ count($form->fields) }} questions
                                </div>
                            </div>
                            
                            <div style="text-align: center; padding: 20px;">
                                <div style="font-size: 48px; font-weight: 700; color: #ec4899;">
                                    {{ $dailyTimeline->count() }}
                                </div>
                                <div style="font-size: 13px; color: #6b7280; margin-top: 8px;">Active Days</div>
                                <div style="margin-top: 12px; font-size: 12px; color: #9ca3af;">
                                    Since {{ $allResponses->first()->created_at->format('M d, Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Question Analysis Tab -->
        <div id="questions-tab" class="tab-content">
            <div class="analytics-container">
                @foreach($analytics as $fieldId => $data)
                    <div class="question-card">
                        <div class="question-title">{{ $data['field']['label'] ?? 'Question' }}</div>
                        <div class="question-subtitle">{{ $data['total'] }} response{{ $data['total'] != 1 ? 's' : '' }}</div>

                        @if(in_array($data['type'], ['radio', 'select', 'checkbox']))
                            @php
                                $maxCount = max(array_values($data['counts']));
                            @endphp
                            @foreach($data['counts'] as $option => $count)
                                <div class="chart-bar-container">
                                    <div class="chart-bar-label">
                                        <span class="chart-bar-text">{{ $option }}</span>
                                        <span class="chart-bar-count">{{ $count }} ({{ round(($count / $data['total']) * 100, 1) }}%)</span>
                                    </div>
                                    <div class="chart-bar-wrapper">
                                        <div class="chart-bar-fill" style="width: {{ ($count / max($maxCount, 1)) * 100 }}%;">
                                            {{ $count }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        @elseif($data['type'] === 'number')
                            <div class="stats-grid">
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['min'] ?? 0 }}</div>
                                    <div class="stat-box-label">Minimum</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['max'] ?? 0 }}</div>
                                    <div class="stat-box-label">Maximum</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['avg'] ?? 0 }}</div>
                                    <div class="stat-box-label">Average</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-value">{{ $data['sum'] ?? 0 }}</div>
                                    <div class="stat-box-label">Sum</div>
                                </div>
                            </div>

                        @elseif(in_array($data['type'], ['text', 'textarea', 'email', 'tel', 'url', 'date']))
                            @if(!empty($data['samples']))
                                <div class="text-samples">
                                    <div style="font-size: 12px; font-weight: 600; color: #6b7280; margin-bottom: 12px; text-transform: uppercase;">Sample Responses</div>
                                    @foreach($data['samples'] as $sample)
                                        <div class="text-sample">{{ $sample }}</div>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Individual Responses Tab -->
        <div id="individual-tab" class="tab-content">
            <div class="responses-container">
                @foreach ($responses as $index => $response)
                    <div class="response-item">
                        <div class="response-header">
                            <span class="response-number">Response #{{ ($responses->currentPage() - 1) * $responses->perPage() + $loop->iteration }}</span>
                            <span class="response-time">{{ $response->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="response-fields">
                            @foreach ($form->fields as $field)
                                @php
                                    $value = $response->responses[$field['id']] ?? '';
                                    if (is_array($value)) {
                                        $displayValue = implode(', ', $value);
                                    } else {
                                        $displayValue = $value;
                                    }
                                    
                                    // Check if this is a file field
                                    $isFile = ($field['type'] ?? '') === 'file';
                                @endphp
                                <div class="field-item">
                                    <div class="field-label">{{ $field['label'] ?? $field['type'] }}</div>
                                    <div class="field-value">
                                        @if($isFile && $displayValue)
                                            <a href="{{ Storage::url($displayValue) }}" target="_blank" 
                                               style="color: #10b981; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 500;">
                                                <i class="fas fa-file-download"></i> Download File
                                            </a>
                                        @else
                                            {{ $displayValue ?: '(No response)' }}
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if ($responses->hasPages())
                <div class="pagination">
                    @if ($responses->onFirstPage())
                        <span class="disabled"><i class="fas fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $responses->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a>
                    @endif

                    @foreach ($responses->getUrlRange(1, $responses->lastPage()) as $page => $url)
                        @if ($page == $responses->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($responses->hasMorePages())
                        <a href="{{ $responses->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a>
                    @else
                        <span class="disabled"><i class="fas fa-chevron-right"></i></span>
                    @endif
                </div>
            @endif
        </div>
    @else
        <!-- Empty State -->
        <div class="tab-content active">
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h2 class="empty-title">No responses yet</h2>
                <p class="empty-description">Responses will appear here when people submit your form</p>
                <div class="action-buttons" style="justify-content: center;">
                    <a href="{{ route('forms.show', $form->slug) }}" class="btn btn-primary" target="_blank">
                        <i class="fas fa-external-link-alt"></i> View Form
                    </a>
                    <a href="{{ route('forms.edit', $form) }}" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Edit Form
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
function switchTab(tab) {
    // Remove active class from all tabs and contents
    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    
    // Add active class to selected tab
    event.target.closest('.tab-button').classList.add('active');
    
    // Show corresponding content
    if (tab === 'summary') {
        document.getElementById('summary-tab').classList.add('active');
    } else if (tab === 'questions') {
        document.getElementById('questions-tab').classList.add('active');
    } else if (tab === 'analytics') {
        document.getElementById('analytics-tab').classList.add('active');
    } else if (tab === 'individual') {
        document.getElementById('individual-tab').classList.add('active');
    }
}
</script>
@endsection

<!-- Table View Modal -->
@if ($allResponses->count() > 0)
<div id="tableModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow: auto;">
    <div style="background: white; margin: 20px auto; padding: 20px; border-radius: 8px; max-width: 95%; max-height: 90vh; overflow: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; font-size: 20px; font-weight: 600;">Responses Table</h2>
            <button onclick="closeTableModal()" style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead>
                    <tr style="background: #10b981; color: white;">
                        <th style="padding: 12px; text-align: left; border: 1px solid #e5e7eb;">#</th>
                        <th style="padding: 12px; text-align: left; border: 1px solid #e5e7eb;">Submitted At</th>
                        <th style="padding: 12px; text-align: left; border: 1px solid #e5e7eb;">IP Address</th>
                        @foreach($form->fields as $field)
                            <th style="padding: 12px; text-align: left; border: 1px solid #e5e7eb;">{{ $field['label'] ?? ucfirst($field['type']) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($allResponses as $index => $response)
                        <tr style="background: {{ $loop->even ? '#f9fafb' : 'white' }}; border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 12px; border: 1px solid #e5e7eb;">{{ $index + 1 }}</td>
                            <td style="padding: 12px; border: 1px solid #e5e7eb;">{{ $response->created_at->format('Y-m-d H:i:s') }}</td>
                            <td style="padding: 12px; border: 1px solid #e5e7eb;">{{ $response->ip_address ?? 'N/A' }}</td>
                            @foreach($form->fields as $field)
                                @php
                                    $value = $response->responses[$field['id']] ?? '';
                                    $displayValue = is_array($value) ? implode(', ', $value) : (string)$value;
                                @endphp
                                <td style="padding: 12px; border: 1px solid #e5e7eb; word-break: break-word; max-width: 300px;">{{ $displayValue ?: '—' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top: 20px; display: flex; gap: 12px;">
            <button onclick="exportTableToExcel()" class="btn btn-primary">
                <i class="fas fa-download"></i> Download as Excel
            </button>
            <button onclick="closeTableModal()" class="btn btn-secondary">
                Close
            </button>
        </div>
    </div>
</div>
@endif

<script>
function viewAsTable() {
    document.getElementById('tableModal').style.display = 'block';
}

function closeTableModal() {
    document.getElementById('tableModal').style.display = 'none';
}

function exportTableToExcel() {
    const table = document.querySelector('#tableModal table');
    const html = table.outerHTML;
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = '{{ Str::slug($form->title) }}-responses-{{ now()->format("Y-m-d") }}.xls';
    a.click();
    window.URL.revokeObjectURL(url);
}

window.addEventListener('click', function(event) {
    const modal = document.getElementById('tableModal');
    if (modal && event.target === modal) {
        modal.style.display = 'none';
    }
});
</script>
