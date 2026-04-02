@extends('layouts.app')
@section('title', 'Payment History - IntegrityScan')
@section('content')

<style>
    * { font-family: 'Google Sans', 'Roboto', sans-serif; }
    .page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white; padding: 30px 24px; border-radius: 12px;
        margin-bottom: 30px; box-shadow: 0 4px 12px rgba(16,185,129,0.3);
    }
    .page-header h1 { margin: 0 0 8px 0; font-size: 26px; font-weight: 500; }
    .page-header p  { margin: 0; opacity: 0.9; font-size: 14px; }
    .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .badge-success  { background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-pending  { background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-failed   { background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f9fafb; padding: 12px 16px; text-align: left; font-size: 13px; color: #6b7280; font-weight: 600; border-bottom: 1px solid #e5e7eb; }
    td { padding: 14px 16px; font-size: 14px; color: #374151; border-bottom: 1px solid #f3f4f6; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #f9fafb; }
    .btn-print { background: white; color: #059669; border: none; padding: 9px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; }
    .btn-print:hover { background: #f0fdf4; }
    .print-meta { display: none; }

    @media print {
        body * { visibility: hidden; }
        #printable-area, #printable-area * { visibility: visible; }
        #printable-area { position: absolute; top: 0; left: 0; width: 100%; padding: 20px; }
        .no-print { display: none !important; }
        .print-meta { display: block !important; text-align: center; margin-bottom: 24px; border-bottom: 2px solid #10b981; padding-bottom: 16px; }
        .print-meta h2 { margin: 0 0 4px; font-size: 20px; color: #111827; }
        .print-meta p { margin: 0; font-size: 12px; color: #6b7280; }
        .page-header { background: #10b981 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; border-radius: 8px; }
        .badge-success, .badge-pending, .badge-failed { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        th { background: #f9fafb !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .card { box-shadow: none; border: 1px solid #e5e7eb; }
    }
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;" id="printable-area">

    <div class="print-meta">
        <h2>IntegrityScan — Payment History</h2>
        <p>{{ auth()->user()->name }} &bull; {{ auth()->user()->email }} &bull; Printed on {{ now()->format('M d, Y H:i') }}</p>
    </div>

    @if(session('success'))
        <div style="background:#d1fae5;color:#065f46;padding:14px 18px;border-radius:8px;margin-bottom:20px;" class="no-print">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#fee2e2;color:#991b1b;padding:14px 18px;border-radius:8px;margin-bottom:20px;" class="no-print">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="page-header">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div>
                <h1><i class="fas fa-receipt" style="margin-right:10px;"></i>Payment History</h1>
                <p>All your subscription payments and transactions</p>
            </div>
            @if($payments->count() > 0)
            <button onclick="window.print()" class="btn-print no-print">
                <i class="fas fa-print"></i> Print
            </button>
            @endif
        </div>
    </div>

    <div class="card">
        @if($payments->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Billing Period</th>
                    <th>Channel</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                <tr>
                    <td><code style="font-size:12px;color:#6b7280;">{{ $payment->reference }}</code></td>
                    <td><strong>{{ ucfirst($payment->plan) }}</strong></td>
                    <td>{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</td>
                    <td>
                        @if($payment->billing_period === 'yearly')
                            <span style="background:#dbeafe;color:#1e40af;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                <i class="fas fa-calendar-alt"></i> Yearly
                            </span>
                        @else
                            <span style="background:#f3e8ff;color:#6b21a8;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                <i class="fas fa-calendar"></i> Monthly
                            </span>
                        @endif
                    </td>
                    <td>{{ ucfirst($payment->channel ?? 'N/A') }}</td>
                    <td>
                        @if($payment->status === 'success')
                            <span class="badge-success"><i class="fas fa-check"></i> Success</span>
                        @elseif($payment->status === 'pending')
                            <span class="badge-pending"><i class="fas fa-clock"></i> Pending</span>
                        @else
                            <span class="badge-failed"><i class="fas fa-times"></i> Failed</span>
                        @endif
                    </td>
                    <td>{{ $payment->created_at->format('M d, Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 20px;" class="no-print">
            {{ $payments->links() }}
        </div>
        @else
        <div style="text-align:center;padding:60px;color:#9ca3af;">
            <i class="fas fa-receipt" style="font-size:48px;margin-bottom:16px;display:block;"></i>
            <p style="font-size:16px;">No payment history yet.</p>
            <a href="{{ route('upgrade') }}" style="display:inline-block;margin-top:12px;padding:10px 24px;background:#10b981;color:white;border-radius:8px;text-decoration:none;">
                View Plans
            </a>
        </div>
        @endif
    </div>
</div>

@endsection
