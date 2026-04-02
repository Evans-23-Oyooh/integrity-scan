@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-chart-bar"></i> Feature Usage Report
        </h1>
        <p style="color: #666;">Monitor daily feature consumption and usage patterns against plan limits</p>
    </div>

    <!-- Usage Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 24px;">
        @php
            $totalUsage = $usage->sum('usage_count');
            $uniqueUsers = $usage->pluck('user_id')->unique()->count();
            $uniqueFeatures = $usage->pluck('feature_key')->unique()->count();
            $avgUsagePerRecord = $usage->count() > 0 ? round($totalUsage / $usage->count(), 2) : 0;
        @endphp
        
        <div style="background: linear-gradient(135deg, #10b981, #059669); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(16,185,129,0.2);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Total Usage</p>
                    <h3 style="margin: 0; font-size: 32px; font-weight: 700;">{{ $totalUsage }}</h3>
                </div>
                <i class="fas fa-chart-line" style="font-size: 32px; opacity: 0.3;"></i>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(59,130,246,0.2);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Active Users</p>
                    <h3 style="margin: 0; font-size: 32px; font-weight: 700;">{{ $uniqueUsers }}</h3>
                </div>
                <i class="fas fa-users" style="font-size: 32px; opacity: 0.3;"></i>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(139,92,246,0.2);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Features Used</p>
                    <h3 style="margin: 0; font-size: 32px; font-weight: 700;">{{ $uniqueFeatures }}</h3>
                </div>
                <i class="fas fa-star" style="font-size: 32px; opacity: 0.3;"></i>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(245,158,11,0.2);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Avg Usage</p>
                    <h3 style="margin: 0; font-size: 32px; font-weight: 700;">{{ $avgUsagePerRecord }}</h3>
                </div>
                <i class="fas fa-calculator" style="font-size: 32px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <form method="GET" action="{{ route('admin.feature.usage') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: end;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">User</label>
                <select name="user_id" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Users</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Feature</label>
                <select name="feature_key" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Features</option>
                    <option value="plagiarism_check" {{ request('feature_key') == 'plagiarism_check' ? 'selected' : '' }}>Plagiarism Check</option>
                    <option value="plagiarism_removal" {{ request('feature_key') == 'plagiarism_removal' ? 'selected' : '' }}>Plagiarism Removal</option>
                    <option value="ai_detection" {{ request('feature_key') == 'ai_detection' ? 'selected' : '' }}>AI Detection</option>
                    <option value="text_summary" {{ request('feature_key') == 'text_summary' ? 'selected' : '' }}>Text Summary</option>
                    <option value="sentiment_analysis" {{ request('feature_key') == 'sentiment_analysis' ? 'selected' : '' }}>Sentiment Analysis</option>
                    <option value="text_statistics" {{ request('feature_key') == 'text_statistics' ? 'selected' : '' }}>Text Statistics</option>
                    <option value="text_to_speech" {{ request('feature_key') == 'text_to_speech' ? 'selected' : '' }}>Text to Speech</option>
                    <option value="speech_to_text" {{ request('feature_key') == 'speech_to_text' ? 'selected' : '' }}>Speech to Text</option>
                    <option value="url_shortener" {{ request('feature_key') == 'url_shortener' ? 'selected' : '' }}>URL Shortener</option>
                    <option value="qr_generator" {{ request('feature_key') == 'qr_generator' ? 'selected' : '' }}>QR Generator</option>
                    <option value="add_document" {{ request('feature_key') == 'add_document' ? 'selected' : '' }}>Add Document</option>
                    <option value="create_form" {{ request('feature_key') == 'create_form' ? 'selected' : '' }}>Create Form</option>
                    <option value="analytics" {{ request('feature_key') == 'analytics' ? 'selected' : '' }}>Analytics</option>
                    <option value="image_converter" {{ request('feature_key') == 'image_converter' ? 'selected' : '' }}>Image Converter</option>
                    <option value="doc_converter" {{ request('feature_key') == 'doc_converter' ? 'selected' : '' }}>Document Converter</option>
                    <option value="video_to_audio" {{ request('feature_key') == 'video_to_audio' ? 'selected' : '' }}>Video to Audio</option>
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
            </div>

            <button type="submit" style="padding: 10px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                <i class="fas fa-search"></i> Filter
            </button>
        </form>
    </div>

    <!-- Usage Table -->
    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: linear-gradient(135deg, #f8f9fa, #e5e7eb); border-bottom: 2px solid #e5e5e5;">
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Date</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">User</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Plan</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Feature</th>
                        <th style="padding: 16px; text-align: center; font-weight: 600; color: #333; font-size: 14px;">Usage Count</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 14px;">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usage as $record)
                    <tr style="border-bottom: 1px solid #e5e5e5; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                        <td style="padding: 16px; color: #666; font-size: 13px;">
                            {{ $record->usage_date ? $record->usage_date->format('M d, Y') : 'N/A' }}
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px;">
                            @if($record->user)
                                <strong>{{ $record->user->name }}</strong><br>
                                <span style="color: #999; font-size: 12px;">{{ $record->user->email }}</span>
                            @else
                                <span style="color: #999;">User Deleted</span>
                            @endif
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px;">
                            @if($record->user)
                                <span style="background: {{ $record->user->subscription_plan === 'free' ? '#fee2e2' : '#d1fae5' }}; color: {{ $record->user->subscription_plan === 'free' ? '#991b1b' : '#065f46' }}; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                    {{ ucfirst($record->user->subscription_plan ?? 'N/A') }}
                                </span>
                            @else
                                <span style="color: #999;">N/A</span>
                            @endif
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px;">
                            <span style="background: #e0e7ff; color: #3730a3; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                {{ ucfirst(str_replace('_', ' ', $record->feature_key)) }}
                            </span>
                        </td>
                        <td style="padding: 16px; color: #333; font-size: 13px; text-align: center;">
                            <strong style="font-size: 16px; color: #10b981;">{{ $record->usage_count }}</strong>
                        </td>
                        <td style="padding: 16px; color: #666; font-size: 13px;">
                            @if($record->metadata)
                                @php
                                    $meta = $record->metadata;
                                    $details = [];
                                    foreach($meta as $key => $value) {
                                        $details[] = ucfirst(str_replace('_', ' ', $key)) . ': ' . (is_array($value) ? json_encode($value) : $value);
                                    }
                                @endphp
                                <span style="color: #666; font-size: 12px;">{{ implode(', ', array_slice($details, 0, 2)) }}</span>
                            @else
                                <span style="color: #999; font-size: 12px;">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding: 60px 40px; text-align: center;">
                            <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 16px; display: block; color: #d1d5db;"></i>
                            <p style="color: #999; font-size: 15px; margin: 0;">No usage records found</p>
                            <p style="color: #bbb; font-size: 13px; margin: 8px 0 0 0;">Usage data will appear here as users interact with features</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 24px;">
        {{ $usage->links() }}
    </div>

    <!-- Feature Breakdown -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-top: 24px;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <i class="fas fa-list"></i> Feature Breakdown
        </h2>
        
        @php
            $featureStats = $usage->groupBy('feature_key')->map(function($records) {
                return [
                    'count' => $records->sum('usage_count'),
                    'users' => $records->pluck('user_id')->unique()->count(),
                    'records' => $records->count()
                ];
            })->sortByDesc('count');
        @endphp

        @if($featureStats->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">
            @foreach($featureStats as $feature => $stats)
            <div style="border: 2px solid #e5e5e5; border-radius: 8px; padding: 16px; transition: all 0.2s;" onmouseover="this.style.borderColor='#10b981'; this.style.boxShadow='0 4px 12px rgba(16,185,129,0.1)'" onmouseout="this.style.borderColor='#e5e5e5'; this.style.boxShadow='none'">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                    <h3 style="margin: 0; font-size: 15px; font-weight: 600; color: #333;">
                        {{ ucfirst(str_replace('_', ' ', $feature)) }}
                    </h3>
                    <span style="background: #e0e7ff; color: #3730a3; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                        {{ $stats['count'] }} uses
                    </span>
                </div>
                <div style="display: grid; gap: 8px; font-size: 13px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #666;"><i class="fas fa-users" style="margin-right: 6px; color: #10b981;"></i>Active Users:</span>
                        <strong style="color: #333;">{{ $stats['users'] }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #666;"><i class="fas fa-chart-line" style="margin-right: 6px; color: #10b981;"></i>Records:</span>
                        <strong style="color: #333;">{{ $stats['records'] }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #666;"><i class="fas fa-calculator" style="margin-right: 6px; color: #10b981;"></i>Avg/User:</span>
                        <strong style="color: #333;">{{ round($stats['count'] / max($stats['users'], 1), 2) }}</strong>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align: center; padding: 40px; color: #999;">
            <i class="fas fa-chart-bar" style="font-size: 48px; margin-bottom: 16px; display: block; opacity: 0.3;"></i>
            <p style="margin: 0;">No feature usage data available yet</p>
        </div>
        @endif
    </div>
</div>
@endsection
