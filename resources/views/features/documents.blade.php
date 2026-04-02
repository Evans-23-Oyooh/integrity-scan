@extends('layouts.app')
@section('title', 'Documents - IntegrityScan')
@section('content')

<style>
    .doc-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }
    .doc-header h1 { margin: 0 0 8px 0; font-size: 20px; font-weight: 700; }
    .doc-header p { margin: 0; opacity: 0.95; font-size: 13px; }
    .stats-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        text-align: center;
    }
    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: #10b981;
        display: block;
        margin-bottom: 5px;
    }
    .stat-label {
        font-size: 13px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .action-bar {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    .search-box {
        flex: 1;
        min-width: 250px;
        position: relative;
    }
    .search-input {
        width: 100%;
        padding: 12px 40px 12px 15px;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        font-size: 13px;
    }
    .search-input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .search-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
    }
    .btn-add {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        font-size: 13px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s;
    }
    .btn-add:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3); color: white; }
    .documents-table {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
    }
    .table thead {
        background: #f9fafb;
        border-bottom: 2px solid #e5e5e5;
    }
    .table th {
        padding: 15px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        color: #1a1a1a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table td {
        padding: 15px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 13px;
        color: #374151;
    }
    .table tbody tr:hover { background: #f9fafb; }
    .doc-title {
        font-weight: 600;
        color: #1a1a1a;
        display: block;
        margin-bottom: 5px;
    }
    .doc-preview {
        color: #6b7280;
        font-size: 12px;
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 400px;
    }
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-success { background: #d1fae5; color: #065f46; }
    .btn-action {
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 12px;
        margin-right: 5px;
        transition: all 0.2s;
    }
    .btn-view { background: #dbeafe; color: #1e40af; }
    .btn-view:hover { background: #bfdbfe; }
    .btn-delete { background: #fee2e2; color: #991b1b; }
    .btn-delete:hover { background: #fecaca; }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
    }
    .empty-icon { font-size: 64px; color: #d1d5db; margin-bottom: 20px; }
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 20px;
        background: white;
        border-radius: 0 0 12px 12px;
    }
    .pagination a, .pagination span {
        padding: 8px 12px;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        font-size: 13px;
        text-decoration: none;
        color: #374151;
    }
    .pagination a:hover { background: #f9fafb; border-color: #10b981; }
    .pagination .active { background: #10b981; color: white; border-color: #10b981; }
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
    .alert-success { background: #f0fdf4; border-left: 4px solid #10b981; color: #065f46; }
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <div class="doc-header">
        <h1><i class="fas fa-folder-open" style="margin-right: 12px;"></i>Document Library</h1>
        <p>Manage your uploaded documents for plagiarism checking and analysis</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <div class="stats-bar">
        <div class="stat-card">
            <span class="stat-value">{{ $documents->total() }}</span>
            <span class="stat-label">Total Documents</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ number_format($documents->sum(function($doc) { return str_word_count($doc->content); })) }}</span>
            <span class="stat-label">Total Words</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $documents->where('created_at', '>=', now()->subDays(7))->count() }}</span>
            <span class="stat-label">Added This Week</span>
        </div>
    </div>

    <div class="action-bar">
        <div class="search-box">
            <input type="text" class="search-input" id="searchInput" placeholder="Search documents by title or content...">
            <i class="fas fa-search search-icon"></i>
        </div>
        <a href="{{ route('documents.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Add Document
        </a>
    </div>

    <div class="documents-table">
        @if($documents->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Document</th>
                    <th style="width: 120px;">Words</th>
                    <th style="width: 150px;">Added</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 150px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody id="documentsTable">
                @foreach($documents as $index => $document)
                <tr data-title="{{ strtolower($document->title) }}" data-content="{{ strtolower(substr($document->content, 0, 200)) }}">
                    <td>{{ $documents->firstItem() + $index }}</td>
                    <td>
                        <span class="doc-title">{{ $document->title }}</span>
                        <span class="doc-preview">{{ Str::limit($document->content, 100) }}</span>
                    </td>
                    <td>{{ number_format(str_word_count($document->content)) }}</td>
                    <td>{{ $document->created_at->format('M d, Y') }}<br><small style="color: #9ca3af;">{{ $document->created_at->diffForHumans() }}</small></td>
                    <td><span class="badge badge-success"><i class="fas fa-check"></i> Active</span></td>
                    <td style="text-align: center;">
                        <button class="btn-action btn-view" onclick='viewDocument(@json($document->id))'>
                            <i class="fas fa-eye"></i> View
                        </button>
                        <form action="{{ route('documents.destroy', $document->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this document?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="pagination">
            {{ $documents->links('pagination::simple-default') }}
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <h3 style="margin: 0 0 10px 0; font-size: 18px; color: #1a1a1a;">No Documents Yet</h3>
            <p style="margin: 0 0 20px 0; font-size: 14px;">Start by adding your first document to the library</p>
            <a href="{{ route('documents.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> Add Your First Document
            </a>
        </div>
        @endif
    </div>
</div>

<!-- View Document Modal -->
<div id="viewModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; max-width: 800px; width: 90%; max-height: 80vh; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="padding: 20px; border-bottom: 1px solid #e5e5e5; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 18px;" id="modalTitle">Document Details</h3>
            <button onclick="closeModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #6b7280;">&times;</button>
        </div>
        <div style="padding: 20px; overflow-y: auto; max-height: calc(80vh - 140px);">
            <div style="margin-bottom: 15px;">
                <strong style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Content:</strong>
                <div id="modalContent" style="margin-top: 10px; padding: 15px; background: #f9fafb; border-radius: 8px; line-height: 1.6; font-size: 13px; white-space: pre-wrap;"></div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px;">
                <div>
                    <strong style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Word Count:</strong>
                    <div id="modalWords" style="font-size: 16px; font-weight: 600; color: #1a1a1a; margin-top: 5px;"></div>
                </div>
                <div>
                    <strong style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Character Count:</strong>
                    <div id="modalChars" style="font-size: 16px; font-weight: 600; color: #1a1a1a; margin-top: 5px;"></div>
                </div>
                <div>
                    <strong style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Added:</strong>
                    <div id="modalDate" style="font-size: 16px; font-weight: 600; color: #1a1a1a; margin-top: 5px;"></div>
                </div>
                <div>
                    <strong style="color: #6b7280; font-size: 12px; text-transform: uppercase;">Fingerprint:</strong>
                    <div id="modalFingerprint" style="font-size: 11px; font-family: monospace; color: #6b7280; margin-top: 5px; word-break: break-all;"></div>
                </div>
            </div>
        </div>
        <div style="padding: 15px 20px; border-top: 1px solid #e5e5e5; text-align: right;">
            <button onclick="closeModal()" style="padding: 10px 20px; background: #e5e5e5; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                Close
            </button>
        </div>
    </div>
</div>

<script>
const documents = @json($documents->items());

function viewDocument(id) {
    const doc = documents.find(d => d.id === id);
    if (!doc) {
        console.error('Document not found:', id);
        return;
    }
    
    document.getElementById('modalTitle').textContent = doc.title;
    document.getElementById('modalContent').textContent = doc.content;
    document.getElementById('modalWords').textContent = doc.content.split(/\s+/).filter(w => w.length > 0).length.toLocaleString();
    document.getElementById('modalChars').textContent = doc.content.length.toLocaleString();
    document.getElementById('modalDate').textContent = new Date(doc.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    document.getElementById('modalFingerprint').textContent = doc.fingerprint;
    
    document.getElementById('viewModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('viewModal').style.display = 'none';
}

document.getElementById('viewModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

const searchInput = document.getElementById('searchInput');
const tableRows = document.querySelectorAll('#documentsTable tr');

searchInput.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    
    tableRows.forEach(row => {
        const title = row.getAttribute('data-title');
        const content = row.getAttribute('data-content');
        
        if (title.includes(query) || content.includes(query)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

@endsection
