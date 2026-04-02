@extends('layouts.admin')
@section('title', 'API Logs - Admin Panel')

@section('content')
<div style="padding: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="margin: 0; font-size: 28px; font-weight: 700; color: #111827;">API Logs</h1>
            <p style="margin: 8px 0 0 0; color: #6b7280; font-size: 14px;">Real-time API activity and errors</p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <label style="display: flex; align-items: center; gap: 8px; color: #6b7280; font-size: 14px; cursor: pointer;">
                <input type="checkbox" id="autoRefresh" checked style="cursor: pointer;">
                Auto-refresh (5s)
            </label>
            <button onclick="location.reload()" style="background: #10b981; color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-sync"></i> Refresh
            </button>
        </div>
    </div>

    <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden;">
        <div id="logsContainer" style="max-height: 600px; overflow-y: auto;">
            @if(count($apiLogs) > 0)
                @foreach($apiLogs as $log)
                <div style="padding: 16px; border-bottom: 1px solid #f3f4f6; font-family: 'Monaco', 'Courier New', monospace; font-size: 12px; color: #6b7280; line-height: 1.6;">
                    @if(strpos($log, 'error') !== false || strpos($log, 'Error') !== false)
                    <div style="color: #dc2626; background: #fef2f2; padding: 12px; border-radius: 6px; border-left: 3px solid #dc2626;">
                        <i class="fas fa-exclamation-circle" style="color: #dc2626; margin-right: 8px;"></i>
                        {{ $log }}
                    </div>
                    @elseif(strpos($log, 'warning') !== false || strpos($log, 'Warning') !== false)
                    <div style="color: #f59e0b; background: #fffbeb; padding: 12px; border-radius: 6px; border-left: 3px solid #f59e0b;">
                        <i class="fas fa-exclamation-triangle" style="color: #f59e0b; margin-right: 8px;"></i>
                        {{ $log }}
                    </div>
                    @else
                    <div style="color: #6b7280;">
                        <i class="fas fa-info-circle" style="color: #3b82f6; margin-right: 8px;"></i>
                        {{ $log }}
                    </div>
                    @endif
                </div>
                @endforeach
            @else
            <div style="padding: 60px 30px; text-align: center;">
                <i class="fas fa-inbox" style="font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; color: #6b7280; font-size: 16px;">No API logs found</h3>
                <p style="margin: 0; color: #9ca3af; font-size: 14px;">API activity will appear here</p>
            </div>
            @endif
        </div>
    </div>

    <div style="margin-top: 24px; background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <h3 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 700; color: #111827;">Log Information</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <div>
                <div style="font-size: 12px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 8px;">Total Logs</div>
                <div id="totalLogs" style="font-size: 24px; font-weight: 700; color: #111827;">{{ count($apiLogs) }}</div>
            </div>
            <div>
                <div style="font-size: 12px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 8px;">Errors</div>
                <div id="errorCount" style="font-size: 24px; font-weight: 700; color: #dc2626;">{{ count(array_filter($apiLogs, fn($l) => strpos($l, 'error') !== false || strpos($l, 'Error') !== false)) }}</div>
            </div>
            <div>
                <div style="font-size: 12px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 8px;">Warnings</div>
                <div id="warningCount" style="font-size: 24px; font-weight: 700; color: #f59e0b;">{{ count(array_filter($apiLogs, fn($l) => strpos($l, 'warning') !== false || strpos($l, 'Warning') !== false)) }}</div>
            </div>
            <div>
                <div style="font-size: 12px; color: #6b7280; text-transform: uppercase; font-weight: 600; margin-bottom: 8px;">Last Updated</div>
                <div id="lastUpdated" style="font-size: 16px; font-weight: 700; color: #111827;">{{ now()->format('H:i:s') }}</div>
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
    refreshInterval = setInterval(fetchLogs, 5000);
}

function fetchLogs() {
    if (!autoRefreshEnabled) return;
    
    fetch('{{ route("admin.api.logs.fetch") }}')
        .then(response => response.json())
        .then(data => {
            updateLogsDisplay(data);
        })
        .catch(error => console.error('Error fetching logs:', error));
}

function updateLogsDisplay(data) {
    const container = document.getElementById('logsContainer');
    
    if (data.logs.length === 0) {
        container.innerHTML = `
            <div style="padding: 60px 30px; text-align: center;">
                <i class="fas fa-inbox" style="font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; color: #6b7280; font-size: 16px;">No API logs found</h3>
                <p style="margin: 0; color: #9ca3af; font-size: 14px;">API activity will appear here</p>
            </div>
        `;
    } else {
        container.innerHTML = data.logs.map(log => {
            let logHtml = '<div style="padding: 16px; border-bottom: 1px solid #f3f4f6; font-family: \'Monaco\', \'Courier New\', monospace; font-size: 12px; color: #6b7280; line-height: 1.6;">';
            
            if (log.includes('error') || log.includes('Error')) {
                logHtml += `<div style="color: #dc2626; background: #fef2f2; padding: 12px; border-radius: 6px; border-left: 3px solid #dc2626;">
                    <i class="fas fa-exclamation-circle" style="color: #dc2626; margin-right: 8px;"></i>
                    ${log}
                </div>`;
            } else if (log.includes('warning') || log.includes('Warning')) {
                logHtml += `<div style="color: #f59e0b; background: #fffbeb; padding: 12px; border-radius: 6px; border-left: 3px solid #f59e0b;">
                    <i class="fas fa-exclamation-triangle" style="color: #f59e0b; margin-right: 8px;"></i>
                    ${log}
                </div>`;
            } else {
                logHtml += `<div style="color: #6b7280;">
                    <i class="fas fa-info-circle" style="color: #3b82f6; margin-right: 8px;"></i>
                    ${log}
                </div>`;
            }
            
            logHtml += '</div>';
            return logHtml;
        }).join('');
    }
    
    document.getElementById('totalLogs').textContent = data.total;
    document.getElementById('errorCount').textContent = data.errors;
    document.getElementById('warningCount').textContent = data.warnings;
    document.getElementById('lastUpdated').textContent = data.timestamp;
}

// Start auto-refresh on page load
startAutoRefresh();
</script>
@endsection
