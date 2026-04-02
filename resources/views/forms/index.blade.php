@extends('layouts.app')
@section('title', 'My Forms - IntegrityScan')
@section('content')

<style>
    .forms-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 30px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }
    .forms-header h1 { margin: 0 0 8px 0; font-size: 20px; font-weight: 700; }
    .forms-header p { margin: 0; opacity: 0.95; font-size: 13px; }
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
    .btn-create {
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
    .btn-create:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3); color: white; }
    .forms-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
    }
    .form-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.2s;
    }
    .form-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
    .form-title {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 8px 0;
    }
    .form-description {
        font-size: 13px;
        color: #6b7280;
        margin: 0 0 15px 0;
        line-height: 1.5;
    }
    .form-meta {
        display: flex;
        gap: 15px;
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f3f4f6;
    }
    .form-meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-active { background: #d1fae5; color: #065f46; }
    .badge-inactive { background: #fee2e2; color: #991b1b; }
    .form-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .btn-action {
        padding: 8px 14px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-view { background: #dbeafe; color: #1e40af; }
    .btn-view:hover { background: #bfdbfe; }
    .btn-edit { background: #fef3c7; color: #92400e; }
    .btn-edit:hover { background: #fde68a; }
    .btn-responses { background: #e0e7ff; color: #3730a3; }
    .btn-responses:hover { background: #c7d2fe; }
    .btn-delete { background: #fee2e2; color: #991b1b; }
    .btn-delete:hover { background: #fecaca; }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .empty-icon { font-size: 64px; color: #d1d5db; margin-bottom: 20px; }
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
    .alert-success { background: #f0fdf4; border-left: 4px solid #10b981; color: #065f46; }
    .form-url {
        background: #f9fafb;
        padding: 10px;
        border-radius: 6px;
        font-size: 12px;
        font-family: monospace;
        color: #6b7280;
        margin-top: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .btn-copy {
        padding: 4px 8px;
        background: #10b981;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 11px;
    }
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <div class="forms-header">
        <h1><i class="fas fa-list" style="margin-right: 12px;"></i>My Forms</h1>
        <p>Manage your custom forms and view responses</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <div class="stats-bar">
        <div class="stat-card">
            <span class="stat-value">{{ $forms->total() }}</span>
            <span class="stat-label">Total Forms</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $forms->where('is_active', true)->count() }}</span>
            <span class="stat-label">Active Forms</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $forms->sum(function($form) { return $form->responses->count(); }) }}</span>
            <span class="stat-label">Total Responses</span>
        </div>
    </div>

    <div class="action-bar">
        <h2 style="margin: 0; font-size: 16px; color: #1a1a1a;">All Forms</h2>
        <a href="{{ route('forms.create') }}" class="btn-create">
            <i class="fas fa-plus"></i> Create New Form
        </a>
    </div>

    @if($forms->count() > 0)
    <div class="forms-grid">
        @foreach($forms as $form)
        <div class="form-card">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                <h3 class="form-title">{{ $form->title }}</h3>
                <span class="badge {{ $form->is_active ? 'badge-active' : 'badge-inactive' }}">
                    {{ $form->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            
            @if($form->description)
            <p class="form-description">{{ Str::limit($form->description, 100) }}</p>
            @endif

            <div class="form-meta">
                <div class="form-meta-item">
                    <i class="fas fa-calendar"></i>
                    {{ $form->created_at->format('M d, Y') }}
                </div>
                <div class="form-meta-item">
                    <i class="fas fa-reply"></i>
                    {{ $form->responses->count() }} responses
                </div>
                <div class="form-meta-item">
                    <i class="fas fa-list"></i>
                    {{ count($form->fields) }} fields
                </div>
            </div>

            <div class="form-url">
                <span>{{ url('/f/' . $form->slug) }}</span>
                <button class="btn-copy" onclick="copyUrl('{{ url('/f/' . $form->slug) }}')">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>

            <div class="form-actions" style="margin-top: 15px;">
                <a href="{{ url('/f/' . $form->slug) }}" target="_blank" class="btn-action btn-view">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('forms.edit', $form->id) }}" class="btn-action btn-edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('forms.responses', $form->id) }}" class="btn-action btn-responses">
                    <i class="fas fa-chart-bar"></i> Responses
                </a>
                <form action="{{ route('forms.toggle', $form->id) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-action" style="background: {{ $form->is_active ? '#fef3c7' : '#d1fae5' }}; color: {{ $form->is_active ? '#92400e' : '#065f46' }};">
                        <i class="fas fa-{{ $form->is_active ? 'pause' : 'play' }}"></i> {{ $form->is_active ? 'Pause' : 'Activate' }}
                    </button>
                </form>
                <form action="{{ route('forms.destroy', $form->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this form and all its responses?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action btn-delete">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div style="margin-top: 30px; text-align: center;">
        {{ $forms->links('pagination::simple-default') }}
    </div>
    @else
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>
        <h3 style="margin: 0 0 10px 0; font-size: 18px; color: #1a1a1a;">No Forms Yet</h3>
        <p style="margin: 0 0 20px 0; font-size: 14px; color: #6b7280;">Create your first form to start collecting responses</p>
        <a href="{{ route('forms.create') }}" class="btn-create">
            <i class="fas fa-plus"></i> Create Your First Form
        </a>
    </div>
    @endif
</div>

<script>
function copyUrl(url) {
    navigator.clipboard.writeText(url).then(function() {
        alert('Form URL copied to clipboard!');
    }).catch(function(error) {
        console.error('Copy failed:', error);
    });
}
</script>

@endsection
