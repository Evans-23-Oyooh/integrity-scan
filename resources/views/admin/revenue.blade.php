@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-chart-line"></i> Revenue Analytics
        </h1>
        <p style="color: #666;">Track and analyze revenue performance</p>
    </div>

    <!-- Revenue Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 30px;">
        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #10b981;">
            <div>
                <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Today</p>
                <h2 style="font-size: 32px; font-weight: 700; color: #10b981; margin: 0;">KSh {{ number_format($stats['today']) }}</h2>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #3b82f6;">
            <div>
                <p style="color: #666; font-size: 14px; margin-bottom: 8px;">This Month</p>
                <h2 style="font-size: 32px; font-weight: 700; color: #3b82f6; margin: 0;">KSh {{ number_format($stats['this_month']) }}</h2>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #8b5cf6;">
            <div>
                <p style="color: #666; font-size: 14px; margin-bottom: 8px;">This Year</p>
                <h2 style="font-size: 32px; font-weight: 700; color: #8b5cf6; margin: 0;">KSh {{ number_format($stats['this_year']) }}</h2>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #f59e0b;">
            <div>
                <p style="color: #666; font-size: 14px; margin-bottom: 8px;">All Time</p>
                <h2 style="font-size: 32px; font-weight: 700; color: #f59e0b; margin: 0;">KSh {{ number_format($stats['all_time']) }}</h2>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 30px;">
        <!-- Monthly Revenue Chart -->
        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 20px; color: #333;">Monthly Revenue ({{ now()->year }})</h2>
            <div style="height: 300px; display: flex; align-items: flex-end; gap: 12px; padding: 20px 0;">
                @php
                    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    $maxRevenue = $monthlyRevenue->max('total') ?: 1;
                @endphp
                @foreach($months as $index => $month)
                    @php
                        $monthData = $monthlyRevenue->firstWhere('month', $index + 1);
                        $revenue = $monthData ? $monthData->total : 0;
                        $height = $maxRevenue > 0 ? ($revenue / $maxRevenue) * 100 : 0;
                    @endphp
                    <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                        <div style="width: 100%; background: #10b981; border-radius: 4px 4px 0 0; height: {{ $height }}%; min-height: 2px; position: relative;" title="KSh {{ number_format($revenue) }}"></div>
                        <div style="font-size: 11px; color: #666; margin-top: 8px;">{{ $month }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Revenue by Plan -->
        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 20px; color: #333;">Revenue by Plan</h2>
            <div style="display: flex; flex-direction: column; gap: 16px;">
                @forelse($revenueByPlan as $plan)
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-weight: 600; color: #333;">{{ ucfirst($plan->plan) }}</span>
                        <span style="font-weight: 600; color: #10b981;">KSh {{ number_format($plan->total) }}</span>
                    </div>
                    <div style="background: #e5e5e5; height: 8px; border-radius: 4px; overflow: hidden;">
                        @php
                            $percentage = $stats['all_time'] > 0 ? ($plan->total / $stats['all_time']) * 100 : 0;
                        @endphp
                        <div style="background: #10b981; height: 100%; width: {{ $percentage }}%;"></div>
                    </div>
                    <div style="font-size: 12px; color: #666; margin-top: 4px;">{{ $plan->count }} transactions</div>
                </div>
                @empty
                <div style="text-align: center; color: #999; padding: 40px 0;">
                    <i class="fas fa-chart-pie" style="font-size: 48px; margin-bottom: 16px; display: block;"></i>
                    No revenue data available
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Export Options -->
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 20px; color: #333;">Export & Print Reports</h2>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <button onclick="printRevenue()" style="background: #8b5cf6; color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
                <i class="fas fa-print"></i> Print Report
            </button>
            <button onclick="exportReport('monthly')" style="background: #10b981; color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
                <i class="fas fa-file-excel"></i> Monthly Report
            </button>
            <button onclick="exportReport('yearly')" style="background: #3b82f6; color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
                <i class="fas fa-file-pdf"></i> Yearly Report
            </button>
            <button onclick="exportReport('plan')" style="background: #f59e0b; color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
                <i class="fas fa-file-csv"></i> Plan Analysis
            </button>
        </div>
    </div>
</div>

<script>
function printRevenue() {
    const printWindow = window.open('', '', 'height=800,width=1000');
    
    printWindow.document.write('<html><head><title>Revenue Analytics Report</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { color: #333; margin-bottom: 10px; }');
    printWindow.document.write('.stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin: 30px 0; }');
    printWindow.document.write('.stat-box { border: 1px solid #ddd; padding: 15px; border-radius: 8px; }');
    printWindow.document.write('.stat-label { color: #666; font-size: 14px; margin-bottom: 5px; }');
    printWindow.document.write('.stat-value { color: #10b981; font-size: 24px; font-weight: bold; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fa; font-weight: 600; }');
    printWindow.document.write('</style></head><body>');
    printWindow.document.write('<h1>Revenue Analytics Report</h1>');
    printWindow.document.write('<p>Generated on: ' + new Date().toLocaleString() + '</p>');
    
    printWindow.document.write('<div class="stats">');
    printWindow.document.write('<div class="stat-box"><div class="stat-label">Today</div><div class="stat-value">KSh {{ number_format($stats["today"]) }}</div></div>');
    printWindow.document.write('<div class="stat-box"><div class="stat-label">This Month</div><div class="stat-value">KSh {{ number_format($stats["this_month"]) }}</div></div>');
    printWindow.document.write('<div class="stat-box"><div class="stat-label">This Year</div><div class="stat-value">KSh {{ number_format($stats["this_year"]) }}</div></div>');
    printWindow.document.write('<div class="stat-box"><div class="stat-label">All Time</div><div class="stat-value">KSh {{ number_format($stats["all_time"]) }}</div></div>');
    printWindow.document.write('</div>');
    
    printWindow.document.write('<h2>Revenue by Plan</h2>');
    printWindow.document.write('<table>');
    printWindow.document.write('<tr><th>Plan</th><th>Total Revenue</th><th>Transactions</th></tr>');
    @foreach($revenueByPlan as $plan)
    printWindow.document.write('<tr><td>{{ ucfirst($plan->plan) }}</td><td>KSh {{ number_format($plan->total) }}</td><td>{{ $plan->count }}</td></tr>');
    @endforeach
    printWindow.document.write('</table>');
    
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

function exportReport(type) {
    alert('Exporting ' + type + ' report... This feature requires backend implementation.');
}
</script>
@endsection
