@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-file-alt"></i> Documents Management
        </h1>
        <p style="color: #666;">View and manage all uploaded documents</p>
    </div>

    <!-- Document Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 30px;">
        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #10b981;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Total Documents</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #10b981; margin: 0;">{{ $documents->total() }}</h2>
                </div>
                <div style="width: 60px; height: 60px; background: #d1fae5; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-file-alt" style="font-size: 24px; color: #10b981;"></i>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #3b82f6;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">This Month</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #3b82f6; margin: 0;">{{ \App\Models\Document::whereMonth('created_at', now()->month)->count() }}</h2>
                </div>
                <div style="width: 60px; height: 60px; background: #dbeafe; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-calendar" style="font-size: 24px; color: #3b82f6;"></i>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #8b5cf6;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;">Today</p>
                    <h2 style="font-size: 32px; font-weight: 700; color: #8b5cf6; margin: 0;">{{ \App\Models\Document::whereDate('created_at', today())->count() }}</h2>
                </div>
                <div style="width: 60px; height: 60px; background: #ede9fe; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-clock" style="font-size: 24px; color: #8b5cf6;"></i>
                </div>
            </div>
        </div>
    </div>

    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;">All Documents</h2>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <input type="text" id="searchDocuments" placeholder="Search title, user..." style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px; min-width: 200px;" onkeyup="filterDocuments()">
                <select id="filterDate" onchange="filterDocuments()" style="padding: 8px 12px; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
                <button onclick="printDocuments()" style="background: #8b5cf6; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-print"></i> Print
                </button>
                <button onclick="exportDocuments()" style="background: #6366f1; color: white; padding: 8px 16px; border-radius: 6px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table id="documentsTable" style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">ID</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Title</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">User</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Email</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Size</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Uploaded</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #666; font-size: 14px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $doc)
                    <tr style="border-top: 1px solid #e5e5e5;" data-title="{{ strtolower($doc->title) }}" data-user="{{ strtolower($doc->user->name ?? '') }}" data-date="{{ $doc->created_at->format('Y-m-d') }}">
                        <td style="padding: 12px; color: #666; font-size: 14px;">#{{ $doc->id }}</td>
                        <td style="padding: 12px; color: #333; font-weight: 500;">{{ $doc->title }}</td>
                        <td style="padding: 12px; color: #333;">{{ $doc->user->name ?? 'N/A' }}</td>
                        <td style="padding: 12px; color: #666; font-size: 14px;">{{ $doc->user->email ?? 'N/A' }}</td>
                        <td style="padding: 12px; color: #666;">{{ number_format(strlen($doc->content) / 1024, 2) }} KB</td>
                        <td style="padding: 12px; color: #666; font-size: 14px;">
                            {{ $doc->created_at->format('M d, Y H:i') }}
                            <div style="font-size: 11px; color: #999;">{{ $doc->created_at->diffForHumans() }}</div>
                        </td>
                        <td style="padding: 12px;">
                            <div style="display: flex; gap: 8px;">
                                <button onclick="viewDocument({{ $doc->id }})" style="background: #3b82f6; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px;">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <form method="POST" action="{{ route('documents.destroy', $doc->id) }}" style="display: inline;" onsubmit="return confirm('Delete this document?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px;">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 40px; text-align: center; color: #999;">
                            <i class="fas fa-file-alt" style="font-size: 48px; margin-bottom: 16px; display: block;"></i>
                            No documents found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $documents->links() }}
        </div>
    </div>
</div>

<script>
function filterDocuments() {
    const searchTerm = document.getElementById('searchDocuments').value.toLowerCase();
    const dateFilter = document.getElementById('filterDate').value;
    const rows = document.querySelectorAll('#documentsTable tbody tr[data-title]');
    
    const today = new Date().toISOString().split('T')[0];
    const weekAgo = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
    const monthStart = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
    
    rows.forEach(row => {
        const titleData = row.getAttribute('data-title');
        const userData = row.getAttribute('data-user');
        const dateData = row.getAttribute('data-date');
        
        const matchesSearch = !searchTerm || titleData.includes(searchTerm) || userData.includes(searchTerm);
        
        let matchesDate = true;
        if (dateFilter === 'today') matchesDate = dateData === today;
        else if (dateFilter === 'week') matchesDate = dateData >= weekAgo;
        else if (dateFilter === 'month') matchesDate = dateData >= monthStart;
        
        row.style.display = (matchesSearch && matchesDate) ? '' : 'none';
    });
}

function printDocuments() {
    const printWindow = window.open('', '', 'height=600,width=800');
    const table = document.getElementById('documentsTable').cloneNode(true);
    
    // Remove action buttons
    const actionCells = table.querySelectorAll('td:last-child, th:last-child');
    actionCells.forEach(cell => cell.remove());
    
    printWindow.document.write('<html><head><title>Documents Report</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { color: #333; margin-bottom: 20px; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fa; font-weight: 600; }');
    printWindow.document.write('tr:nth-child(even) { background-color: #f9f9f9; }');
    printWindow.document.write('</style></head><body>');
    printWindow.document.write('<h1>Documents Report - ' + new Date().toLocaleDateString() + '</h1>');
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

function exportDocuments() {
    alert('Exporting documents... This feature requires backend implementation.');
}

function viewDocument(id) {
    alert('View document #' + id + ' - This feature requires backend implementation.');
}
</script>
@endsection
