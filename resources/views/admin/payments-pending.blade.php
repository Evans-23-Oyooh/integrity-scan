@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-clock"></i> Pending Payments
        </h1>
        <p style="color: #666;">Monitor and manage pending payment transactions</p>
    </div>

    <!-- Pending Payments Table -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;">Pending Transactions ({{ $pendingPayments->total() }})</h2>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <input type="text" id="searchPending" placeholder="Search user, email..." style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px; min-width: 200px;" onkeyup="filterPending()">
                <select id="filterPendingPlan" onchange="filterPending()" style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Plans</option>
                    <option value="basic">Basic</option>
                    <option value="pro">Pro</option>
                    <option value="business">Business</option>
                    <option value="enterprise">Enterprise</option>
                    <option value="premium">Premium</option>
                </select>
                <button onclick="printPending()" style="background: #8b5cf6; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-print"></i> Print
                </button>
                <button onclick="refreshPending()" style="background: #10b981; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-sync"></i> Refresh
                </button>
                <button onclick="exportPending()" style="background: #6366f1; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>
        
        <div style="overflow-x: auto;">
            <table id="pendingTable" style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">ID</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">User</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Plan</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Amount</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Method</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Date</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Reference</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingPayments as $payment)
                    <tr style="border-top: 1px solid #e5e5e5;" data-plan="{{ strtolower($payment->plan) }}" data-user="{{ strtolower($payment->user_name . ' ' . $payment->user_email) }}">
                        <td style="padding: 12px; color: #666; font-size: 14px;">#{{ $payment->id }}</td>
                        <td style="padding: 12px;">
                            <div style="font-weight: 600; color: #333;">{{ $payment->user_name }}</div>
                            <div style="font-size: 12px; color: #666;">{{ $payment->user_email }}</div>
                        </td>
                        <td style="padding: 12px; color: #333; font-weight: 600;">{{ ucfirst($payment->plan) }}</td>
                        <td style="padding: 12px; color: #333; font-weight: 600;">KSh {{ number_format($payment->amount) }}</td>
                        <td style="padding: 12px; color: #666;">{{ ucfirst($payment->payment_method ?? 'N/A') }}</td>
                        <td style="padding: 12px; color: #666; font-size: 14px;">
                            {{ \Carbon\Carbon::parse($payment->created_at)->format('M d, Y H:i') }}
                            <div style="font-size: 11px; color: #999;">{{ \Carbon\Carbon::parse($payment->created_at)->diffForHumans() }}</div>
                        </td>
                        <td style="padding: 12px; color: #666; font-size: 12px;">{{ $payment->reference ?? 'N/A' }}</td>
                        <td style="padding: 12px;">
                            <div style="display: flex; gap: 8px;">
                                <button onclick="verifyPayment({{ $payment->id }})" style="background: #10b981; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px;">
                                    <i class="fas fa-check"></i> Verify
                                </button>
                                <button onclick="cancelPayment({{ $payment->id }})" style="background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px;">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="padding: 40px; text-align: center; color: #999;">
                            <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 16px; display: block; color: #10b981;"></i>
                            No pending payments - All transactions are processed!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $pendingPayments->links() }}
        </div>
    </div>
</div>

<script>
function filterPending() {
    const searchTerm = document.getElementById('searchPending').value.toLowerCase();
    const planFilter = document.getElementById('filterPendingPlan').value;
    const rows = document.querySelectorAll('#pendingTable tbody tr[data-plan]');
    
    rows.forEach(row => {
        const userData = row.getAttribute('data-user');
        const planData = row.getAttribute('data-plan');
        
        const matchesSearch = !searchTerm || userData.includes(searchTerm);
        const matchesPlan = !planFilter || planData === planFilter;
        
        row.style.display = (matchesSearch && matchesPlan) ? '' : 'none';
    });
}

function printPending() {
    const printWindow = window.open('', '', 'height=600,width=800');
    const table = document.getElementById('pendingTable').cloneNode(true);
    
    // Remove action buttons from print
    const actionCells = table.querySelectorAll('td:last-child, th:last-child');
    actionCells.forEach(cell => cell.remove());
    
    printWindow.document.write('<html><head><title>Pending Payments Report</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { color: #333; margin-bottom: 20px; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fa; font-weight: 600; }');
    printWindow.document.write('tr:nth-child(even) { background-color: #f9f9f9; }');
    printWindow.document.write('</style></head><body>');
    printWindow.document.write('<h1>Pending Payments Report - ' + new Date().toLocaleDateString() + '</h1>');
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

function verifyPayment(id) {
    if (confirm('Verify and approve this payment?')) {
        alert('Payment verification feature requires backend implementation.');
    }
}

function cancelPayment(id) {
    if (confirm('Cancel this pending payment?')) {
        alert('Payment cancellation feature requires backend implementation.');
    }
}

function refreshPending() {
    location.reload();
}

function exportPending() {
    alert('Exporting pending payments... This feature requires backend implementation.');
}
</script>
@endsection
