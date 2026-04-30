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
    .btn-settings { background: #e0e7ff; color: #3730a3; }
    .btn-settings:hover { background: #c7d2fe; }
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        align-items: center;
        justify-content: center;
    }
    .modal.show { display: flex; }
    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 30px;
        max-width: 500px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f3f4f6;
    }
    .modal-header h3 { margin: 0; font-size: 18px; color: #1a1a1a; }
    .modal-close {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #6b7280;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group input[type="email"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 13px;
    }
    .form-group input[type="checkbox"] {
        margin-right: 8px;
    }
    .checkbox-label {
        display: flex;
        align-items: center;
        font-size: 13px;
        color: #374151;
        cursor: pointer;
    }
    .help-text {
        font-size: 12px;
        color: #6b7280;
        margin-top: 5px;
    }
    .btn-save {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        font-size: 13px;
        width: 100%;
    }
    .btn-save:hover { opacity: 0.9; }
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
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="{{ route('forms.templates') }}" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s;"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(139, 92, 246, 0.3)'"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <i class="fas fa-th-large"></i> Use Form Templates
            </a>
            <a href="{{ route('forms.create') }}" class="btn-create">
                <i class="fas fa-plus"></i> Create New Form
            </a>
        </div>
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
                <button onclick="openSettings('{{ $form->id }}', {{ json_encode($form->settings ?? []) }})" class="btn-action btn-settings">
                    <i class="fas fa-cog"></i> Settings
                </button>
                <button onclick="openCollaborators('{{ $form->id }}', '{{ $form->title }}')" class="btn-action" style="background: #dbeafe; color: #1e40af;">
                    <i class="fas fa-users"></i> Collaborators
                </button>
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

{{-- Settings Modal --}}
<div id="settingsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-cog"></i> Form Settings</h3>
            <button class="modal-close" onclick="closeSettings()">&times;</button>
        </div>
        <form id="settingsForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="send_email_to_respondent" id="send_email_to_respondent">
                    Send confirmation email to respondent
                </label>
                <div class="help-text">Respondents will receive a copy of their submission via email</div>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="send_email_to_owner" id="send_email_to_owner">
                    Notify me when someone submits
                </label>
                <div class="help-text">You'll receive an email notification for each new response</div>
            </div>

            <div class="form-group">
                <label for="max_submissions">Maximum submissions per user</label>
                <input type="number" name="max_submissions" id="max_submissions" min="1" max="100" placeholder="Unlimited">
                <div class="help-text">Leave empty for unlimited submissions. Set a number to limit resubmissions.</div>
            </div>

            <div class="form-group">
                <label for="submission_message">Custom thank you message</label>
                <input type="text" name="submission_message" id="submission_message" placeholder="Thank you for your submission!">
                <div class="help-text">Message shown to users after successful submission</div>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="require_email" id="require_email">
                    Require respondent email address
                </label>
                <div class="help-text">Force users to provide their email before submitting</div>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="collect_ip" id="collect_ip">
                    Collect IP addresses
                </label>
                <div class="help-text">Store respondent IP addresses for security and analytics</div>
            </div>

            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Save Settings
            </button>
        </form>
    </div>
</div>

{{-- Collaborators Modal --}}
<div id="collaboratorsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-users"></i> Manage Collaborators</h3>
            <button class="modal-close" onclick="closeCollaborators()">&times;</button>
        </div>
        
        <div style="margin-bottom: 20px;">
            <p style="font-size: 13px; color: #6b7280; margin: 0 0 16px;">Add collaborators to help manage this form. Editors can edit the form and view responses, while viewers can only view responses.</p>
            
            <form id="addCollaboratorForm" onsubmit="addCollaborator(event)">
                <div class="form-group">
                    <label for="collaborator_email">Email Address</label>
                    <input type="email" name="collaborator_email" id="collaborator_email" placeholder="colleague@example.com" required>
                </div>
                
                <div class="form-group">
                    <label for="collaborator_role">Role</label>
                    <select name="collaborator_role" id="collaborator_role" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px;">
                        <option value="editor">Editor - Can edit form and view responses</option>
                        <option value="viewer">Viewer - Can only view responses</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-save">
                    <i class="fas fa-user-plus"></i> Add Collaborator
                </button>
            </form>
        </div>
        
        <div style="border-top: 2px solid #f3f4f6; padding-top: 20px;">
            <h4 style="font-size: 14px; font-weight: 600; color: #374151; margin: 0 0 12px;">Current Collaborators</h4>
            <div id="collaboratorsList" style="max-height: 300px; overflow-y: auto;">
                <div style="text-align: center; padding: 20px; color: #9ca3af; font-size: 13px;">
                    <i class="fas fa-spinner fa-spin"></i> Loading...
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentFormId = null;
let currentFormIdForCollaborators = null;

function openSettings(formId, settings) {
    currentFormId = formId;
    const modal = document.getElementById('settingsModal');
    const form = document.getElementById('settingsForm');
    
    // Set form action
    form.action = `/forms/${formId}/settings`;
    
    // Populate form with current settings
    document.getElementById('send_email_to_respondent').checked = settings.send_email_to_respondent || false;
    document.getElementById('send_email_to_owner').checked = settings.send_email_to_owner || false;
    document.getElementById('max_submissions').value = settings.max_submissions || '';
    document.getElementById('submission_message').value = settings.submission_message || '';
    document.getElementById('require_email').checked = settings.require_email || false;
    document.getElementById('collect_ip').checked = settings.collect_ip || false;
    
    modal.classList.add('show');
}

function closeSettings() {
    document.getElementById('settingsModal').classList.remove('show');
}

function openCollaborators(formId, formTitle) {
    currentFormIdForCollaborators = formId;
    const modal = document.getElementById('collaboratorsModal');
    modal.classList.add('show');
    loadCollaborators(formId);
}

function closeCollaborators() {
    document.getElementById('collaboratorsModal').classList.remove('show');
}

async function loadCollaborators(formId) {
    const list = document.getElementById('collaboratorsList');
    
    try {
        const response = await fetch(`/forms/${formId}/collaborators`);
        const data = await response.json();
        
        if (data.collaborators.length === 0) {
            list.innerHTML = '<div style="text-align: center; padding: 20px; color: #9ca3af; font-size: 13px;"><i class="fas fa-users-slash"></i> No collaborators yet</div>';
            return;
        }
        
        list.innerHTML = data.collaborators.map(collab => `
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f9fafb; border-radius: 6px; margin-bottom: 8px;">
                <div>
                    <div style="font-size: 13px; font-weight: 600; color: #374151;">${collab.user.name}</div>
                    <div style="font-size: 12px; color: #6b7280;">${collab.user.email}</div>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 11px; padding: 4px 8px; background: ${collab.role === 'editor' ? '#dbeafe' : '#fef3c7'}; color: ${collab.role === 'editor' ? '#1e40af' : '#92400e'}; border-radius: 4px; font-weight: 600; text-transform: uppercase;">${collab.role}</span>
                    <button onclick="removeCollaborator(${formId}, ${collab.id})" style="background: #fee2e2; color: #991b1b; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: 600;">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
    } catch (error) {
        list.innerHTML = '<div style="text-align: center; padding: 20px; color: #dc2626; font-size: 13px;"><i class="fas fa-exclamation-circle"></i> Failed to load collaborators</div>';
    }
}

async function addCollaborator(event) {
    event.preventDefault();
    
    const email = document.getElementById('collaborator_email').value;
    const role = document.getElementById('collaborator_role').value;
    const formId = currentFormIdForCollaborators;
    
    try {
        const response = await fetch(`/forms/${formId}/collaborators`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email, role })
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            alert(data.message || 'Failed to add collaborator');
            return;
        }
        
        document.getElementById('addCollaboratorForm').reset();
        loadCollaborators(formId);
        alert('Collaborator added successfully!');
    } catch (error) {
        alert('Failed to add collaborator. Please try again.');
    }
}

async function removeCollaborator(formId, collaboratorId) {
    if (!confirm('Remove this collaborator?')) return;
    
    try {
        const response = await fetch(`/forms/${formId}/collaborators/${collaboratorId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) {
            alert('Failed to remove collaborator');
            return;
        }
        
        loadCollaborators(formId);
        alert('Collaborator removed successfully!');
    } catch (error) {
        alert('Failed to remove collaborator. Please try again.');
    }
}

// Close modal when clicking outside
document.getElementById('settingsModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeSettings();
    }
});

document.getElementById('collaboratorsModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCollaborators();
    }
});

function copyUrl(url) {
    navigator.clipboard.writeText(url).then(function() {
        alert('Form URL copied to clipboard!');
    }).catch(function(error) {
        console.error('Copy failed:', error);
    });
}
</script>

@endsection
