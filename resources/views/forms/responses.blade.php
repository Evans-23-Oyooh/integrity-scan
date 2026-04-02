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
    <div class="header-section">
        <h1 class="header-title">{{ $form->title }}</h1>
        @if ($form->description)
            <p class="header-description">{{ $form->description }}</p>
        @endif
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
                                @endphp
                                <div class="field-item">
                                    <div class="field-label">{{ $field['label'] ?? $field['type'] }}</div>
                                    <div class="field-value">{{ $displayValue ?: '(No response)' }}</div>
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
