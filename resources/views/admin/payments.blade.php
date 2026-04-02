@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-credit-card"></i> Payments
        </h1>
        <p style="color: #666;">View and manage all payment transactions</p>
    </div>

    <!-- Payment Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 30px;">
        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #10b981;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Total Revenue</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #10b981; margin: 0;">KSh {{ number_format($stats['total_revenue']) }}</h2>
                </div>
                <div style="width: 60px; height: 60px; background: #d1fae5; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-dollar-sign" style="font-size: 24px; color: #10b981;"></i>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #3b82f6;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Successful</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #3b82f6; margin: 0;">{{ $stats['successful'] }}</h2>
                </div>
                <div style="width: 60px; height: 60px; background: #dbeafe; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-check-circle" style="font-size: 24px; color: #3b82f6;"></i>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #f59e0b;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Pending</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #f59e0b; margin: 0;">{{ $stats['pending'] }}</h2>
                </div>
                <div style="width: 60px; height: 60px; background: #fef3c7; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-clock" style="font-size: 24px; color: #f59e0b;"></i>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #ef4444;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Failed</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #ef4444; margin: 0;">{{ $stats['failed'] }}</h2>
                </div>
                <div style="width: 60px; height: 60px; background: #fee2e2; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times-circle" style="font-size: 24px; color: #ef4444;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;">All Transactions</h2>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <input type="text" id="searchPayments" placeholder="Search user, email..." style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px; min-width: 200px;" onkeyup="filterPayments()">
                <select id="filterStatus" onchange="filterPayments()" style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Status</option>
                    <option value="success">Success</option>
                    <option value="pending">Pending</option>
                    <option value="failed">Failed</option>
                </select>
                <select id="filterPlan" onchange="filterPayments()" style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Plans</option>
                    <option value="basic">Basic</option>
                    <option value="pro">Pro</option>
                    <option value="business">Business</option>
                    <option value="enterprise">Enterprise</option>
                    <option value="premium">Premium</option>
                </select>
                <button onclick="printPayments()" style="background: #8b5cf6; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-print"></i> Print
                </button>
                <button onclick="exportPayments()" style="background: #6366f1; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>
        
        <div style="overflow-x: auto;">
            <table id="paymentsTable" style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">ID</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">User</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Plan</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Amount</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Status</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Method</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Date</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Reference</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr style="border-top: 1px solid #e5e5e5;" data-status="{{ $payment->status }}" data-plan="{{ strtolower($payment->plan) }}" data-user="{{ strtolower($payment->user_name . ' ' . $payment->user_email) }}">
                        <td style="padding: 12px; color: #666; font-size: 14px;">#{{ $payment->id }}</td>
                        <td style="padding: 12px;">
                            <div style="font-weight: 600; color: #333;">{{ $payment->user_name }}</div>
                            <div style="font-size: 12px; color: #666;">{{ $payment->user_email }}</div>
                        </td>
                        <td style="padding: 12px; color: #333; font-weight: 600;">{{ ucfirst($payment->plan) }}</td>
                        <td style="padding: 12px; color: #333; font-weight: 600;">KSh {{ number_format($payment->amount) }}</td>
                        <td style="padding: 12px;">
                            <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                                         background: {{ $payment->status === 'success' ? '#d1fae5' : ($payment->status === 'pending' ? '#fef3c7' : '#fee2e2') }};
                                         color: {{ $payment->status === 'success' ? '#059669' : ($payment->status === 'pending' ? '#92400e' : '#991b1b') }};">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td style="padding: 12px; color: #666;">{{ ucfirst($payment->payment_method ?? 'N/A') }}</td>
                        <td style="padding: 12px; color: #666; font-size: 14px;">{{ \Carbon\Carbon::parse($payment->created_at)->format('M d, Y H:i') }}</td>
                        <td style="padding: 12px; color: #666; font-size: 12px;">{{ $payment->reference ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="padding: 40px; text-align: center; color: #999;">
                            <i class="fas fa-credit-card" style="font-size: 48px; margin-bottom: 16px; display: block;"></i>
                            No payment transactions found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $payments->links() }}
        </div>
    </div>
</div>

<script>
function filterPayments() {
    const searchTerm = document.getElementById('searchPayments').value.toLowerCase();
    const statusFilter = document.getElementById('filterStatus').value;
    const planFilter = document.getElementById('filterPlan').value;
    const rows = document.querySelectorAll('#paymentsTable tbody tr[data-status]');
    
    rows.forEach(row => {
        const userData = row.getAttribute('data-user');
        const statusData = row.getAttribute('data-status');
        const planData = row.getAttribute('data-plan');
        
        const matchesSearch = !searchTerm || userData.includes(searchTerm);
        const matchesStatus = !statusFilter || statusData === statusFilter;
        const matchesPlan = !planFilter || planData === planFilter;
        
        row.style.display = (matchesSearch && matchesStatus && matchesPlan) ? '' : 'none';
    });
}

function printPayments() {
    const printWindow = window.open('', '', 'height=600,width=800');
    const table = document.getElementById('paymentsTable').cloneNode(true);
    
    printWindow.document.write('<html><head><title>Payments Report</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { color: #333; margin-bottom: 20px; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fa; font-weight: 600; }');
    printWindow.document.write('tr:nth-child(even) { background-color: #f9f9f9; }');
    printWindow.document.write('</style></head><body>');
    printWindow.document.write('<h1>Payments Report - ' + new Date().toLocaleDateString() + '</h1>');
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

function exportPayments() {
    alert('Exporting payments... This feature requires backend implementation.');
}
</script>
@endsection
