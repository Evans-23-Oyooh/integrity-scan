@extends('layouts.admin')
@section('title', 'API Status - Admin Panel')

@section('content')
<div style="padding: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="margin: 0; font-size: 28px; font-weight: 700; color: #111827;">API Status Monitor</h1>
            <p style="margin: 8px 0 0 0; color: #6b7280; font-size: 14px;">Real-time status of all API integrations</p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <label style="display: flex; align-items: center; gap: 8px; color: #6b7280; font-size: 14px; cursor: pointer;">
                <input type="checkbox" id="autoRefresh" checked style="cursor: pointer;">
                Auto-refresh (10s)
            </label>
            <a href="{{ route('admin.api.index') }}" style="background: #f3f4f6; color: #374151; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-cog"></i> Configuration
            </a>
        </div>
    </div>

    <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280; font-size: 13px; text-transform: uppercase;">API Name</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280; font-size: 13px; text-transform: uppercase;">Status</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280; font-size: 13px; text-transform: uppercase;">Configured</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280; font-size: 13px; text-transform: uppercase;">Response Time</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280; font-size: 13px; text-transform: uppercase;">Message</th>
                </tr>
            </thead>
            <tbody id="statusTableBody">
                @foreach($statuses as $api)
                <tr style="border-bottom: 1px solid #f3f4f6; transition: all 0.2s;">
                    <td style="padding: 16px; font-weight: 600; color: #111827;">{{ $api['name'] }}</td>
                    <td style="padding: 16px;">
                        @if($api['status'] === 'active')
                        <span style="background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-circle" style="font-size: 8px;"></i> Active
                        </span>
                        @elseif($api['status'] === 'error')
                        <span style="background: #fecaca; color: #7f1d1d; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-circle" style="font-size: 8px;"></i> Error
                        </span>
                        @else
                        <span style="background: #f3f4f6; color: #6b7280; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-circle" style="font-size: 8px;"></i> Unknown
                        </span>
                        @endif
                    </td>
                    <td style="padding: 16px;">
                        @if($api['configured'])
                        <span style="background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-check"></i> Yes
                        </span>
                        @else
                        <span style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-times"></i> No
                        </span>
                        @endif
                    </td>
                    <td style="padding: 16px; font-family: monospace; font-size: 12px; color: #6b7280;">
                        {{ $api['response_time'] ?? 'N/A' }}
                    </td>
                    <td style="padding: 16px; font-size: 13px; color: #6b7280;">
                        {{ $api['message'] }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 8px; background: #d1fae5; display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div style="font-size: 12px; color: #6b7280; text-transform: uppercase; font-weight: 600;">Active APIs</div>
                    <div id="activeCount" style="font-size: 24px; font-weight: 700; color: #111827;">{{ count(array_filter($statuses, fn($s) => $s['status'] === 'active')) }}</div>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 8px; background: #fecaca; display: flex; align-items: center; justify-content: center; color: #dc2626; font-size: 20px;">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <div style="font-size: 12px; color: #6b7280; text-transform: uppercase; font-weight: 600;">Errors</div>
                    <div id="errorCount" style="font-size: 24px; font-weight: 700; color: #111827;">{{ count(array_filter($statuses, fn($s) => $s['status'] === 'error')) }}</div>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 8px; background: #dbeafe; display: flex; align-items: center; justify-content: center; color: #2563eb; font-size: 20px;">
                    <i class="fas fa-cog"></i>
                </div>
                <div>
                    <div style="font-size: 12px; color: #6b7280; text-transform: uppercase; font-weight: 600;">Configured</div>
                    <div id="configuredCount" style="font-size: 24px; font-weight: 700; color: #111827;">{{ count(array_filter($statuses, fn($s) => $s['configured'])) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let autoRefreshEnabled = true;
let refreshInterval;

document.getElementById('autoRefresh').addEventListener('change', function() {
    autoRefreshEnabled = this.checked;
    if (autoRefreshEnabled) {
        startAutoRefresh();
    } else {
        clearInterval(refreshInterval);
    }
});

function startAutoRefresh() {
    refreshInterval = setInterval(fetchStatus, 10000);
}

function fetchStatus() {
    if (!autoRefreshEnabled) return;
    
    fetch('{{ route("admin.api.status.fetch") }}')
        .then(response => response.json())
        .then(data => {
            updateStatusDisplay(data);
        })
        .catch(error => console.error('Error fetching status:', error));
}

function updateStatusDisplay(data) {
    const tbody = document.getElementById('statusTableBody');
    
    tbody.innerHTML = data.statuses.map(api => {
        let statusBadge = '';
        if (api.status === 'active') {
            statusBadge = '<span style="background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-circle" style="font-size: 8px;"></i> Active</span>';
        } else if (api.status === 'error') {
            statusBadge = '<span style="background: #fecaca; color: #7f1d1d; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-circle" style="font-size: 8px;"></i> Error</span>';
        } else {
            statusBadge = '<span style="background: #f3f4f6; color: #6b7280; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-circle" style="font-size: 8px;"></i> Unknown</span>';
        }
        
        let configBadge = api.configured 
            ? '<span style="background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-check"></i> Yes</span>'
            : '<span style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-times"></i> No</span>';
        
        return `
            <tr style="border-bottom: 1px solid #f3f4f6; transition: all 0.2s;">
                <td style="padding: 16px; font-weight: 600; color: #111827;">${api.name}</td>
                <td style="padding: 16px;">${statusBadge}</td>
                <td style="padding: 16px;">${configBadge}</td>
                <td style="padding: 16px; font-family: monospace; font-size: 12px; color: #6b7280;">${api.response_time || 'N/A'}</td>
                <td style="padding: 16px; font-size: 13px; color: #6b7280;">${api.message}</td>
            </tr>
        `;
    }).join('');
    
    document.getElementById('activeCount').textContent = data.active;
    document.getElementById('errorCount').textContent = data.errors;
    document.getElementById('configuredCount').textContent = data.configured;
}

// Start auto-refresh on page load
startAutoRefresh();
</script>
@endsection
