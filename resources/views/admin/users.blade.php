@extends('layouts.admin')

@section('content')
<style>
    .users-wrap { padding: 20px; }

    /* Header */
    .users-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
    .users-header h1 { font-size: 26px; font-weight: 700; color: #333; margin: 0 0 4px 0; }
    .users-header p  { color: #666; margin: 0; font-size: 14px; }

    /* Search bar */
    .search-box { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .search-form { display: grid; grid-template-columns: 1fr 160px auto; gap: 12px; }
    .search-form input,
    .search-form select { padding: 11px 14px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px; width: 100%; }
    .search-form input:focus,
    .search-form select:focus { outline: none; border-color: #10b981; }
    .btn-search { padding: 11px 20px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; white-space: nowrap; }

    /* Table (desktop) */
    .table-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .users-table { width: 100%; border-collapse: collapse; }
    .users-table thead { background: #f8f9fa; }
    .users-table th { padding: 12px 14px; text-align: left; font-weight: 600; color: #666; font-size: 13px; white-space: nowrap; }
    .users-table td { padding: 12px 14px; border-top: 1px solid #f0f0f0; color: #333; font-size: 14px; vertical-align: middle; }
    .users-table tbody tr:hover { background: #fafafa; }

    /* Mobile cards */
    .user-cards { display: none; }
    .user-card { background: white; border-radius: 12px; padding: 18px; margin-bottom: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .user-card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; gap: 10px; }
    .user-card-name { font-weight: 700; font-size: 15px; color: #1a1a1a; }
    .user-card-email { font-size: 13px; color: #666; margin-top: 2px; word-break: break-all; }
    .user-card-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
    .user-card-actions { display: flex; gap: 8px; }

    /* Badges */
    .badge { display: inline-block; padding: 4px 10px; border-radius: 10px; font-size: 12px; font-weight: 600; }
    .badge-free       { background: #e5e5e5; color: #555; }
    .badge-beginner   { background: #e0f2fe; color: #0369a1; }
    .badge-basic      { background: #fef3c7; color: #d97706; }
    .badge-pro        { background: #d1fae5; color: #059669; }
    .badge-enterprise { background: #dbeafe; color: #2563eb; }
    .badge-admin      { background: #fef3c7; color: #d97706; }
    .badge-user       { background: #e5e5e5; color: #555; }
    .badge-blacklist  { background: #fee2e2; color: #dc2626; }

    /* Action buttons */
    .btn-edit   { padding: 7px 14px; background: #3b82f6; color: white; border-radius: 7px; text-decoration: none; font-size: 13px; font-weight: 600; white-space: nowrap; }
    .btn-delete { padding: 7px 14px; background: #ef4444; color: white; border: none; border-radius: 7px; cursor: pointer; font-size: 13px; font-weight: 600; white-space: nowrap; }
    .btn-edit:hover   { background: #2563eb; color: white; }
    .btn-delete:hover { background: #dc2626; }

    /* Pagination */
    .pagination-wrap { margin-top: 20px; }

    /* Responsive */
    @media (max-width: 900px) {
        .search-form { grid-template-columns: 1fr 1fr; }
        .search-form .btn-search { grid-column: 1 / -1; }
    }

    @media (max-width: 640px) {
        .users-wrap { padding: 14px; }
        .users-header h1 { font-size: 20px; }
        .search-form { grid-template-columns: 1fr; }
        .search-form .btn-search { grid-column: 1; }
        /* Hide table, show cards */
        .table-card .table-responsive { display: none; }
        .user-cards { display: block; }
        .table-card { padding: 0; background: transparent; box-shadow: none; }
        .pagination-wrap { padding: 0 2px; }
    }
</style>

<div class="users-wrap">

    <div class="users-header">
        <div>
            <h1><i class="fas fa-users" style="color:#10b981;"></i> User Management</h1>
            <p>{{ $users->total() }} registered user{{ $users->total() !== 1 ? 's' : '' }}</p>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="search-box">
        <form method="GET" action="{{ route('admin.users') }}" class="search-form">
            <input type="text" name="search" placeholder="Search name or email…" value="{{ request('search') }}">
            <select name="plan">
                <option value="">All Plans</option>
                <option value="free"       {{ request('plan') === 'free'       ? 'selected' : '' }}>Free</option>
                <option value="basic"      {{ request('plan') === 'basic'      ? 'selected' : '' }}>Basic</option>
                <option value="pro"        {{ request('plan') === 'pro'        ? 'selected' : '' }}>Pro</option>
                <option value="enterprise" {{ request('plan') === 'enterprise' ? 'selected' : '' }}>Enterprise</option>
            </select>
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Search</button>
        </form>
    </div>

    {{-- Desktop Table --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Plan</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td style="color:#999;">{{ $user->id }}</td>
                        <td>
                            <span style="font-weight:600;">{{ $user->name }}</span>
                            @if($user->is_blacklisted)
                                <span class="badge badge-blacklist" style="margin-left:6px;"><i class="fas fa-ban"></i> Blacklisted</span>
                            @endif
                        </td>
                        <td style="color:#555;">{{ $user->email }}</td>
                        <td>
                            <span class="badge badge-{{ $user->subscription_plan ?? 'free' }}">
                                {{ ucfirst($user->subscription_plan ?? 'free') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $user->role ?? 'user' }}">
                                {{ ucfirst($user->role ?? 'user') }}
                            </span>
                        </td>
                        <td style="color:#888;white-space:nowrap;">{{ $user->created_at->format('M d, Y') }}</td>
                        <td>
                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                @if($user->id !== auth()->id())
                                <button type="button" onclick='showDeleteModal({{ $user->id }}, "{{ addslashes($user->name) }}", "{{ addslashes($user->email) }}")' class="btn-delete">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding:48px;text-align:center;color:#999;">
                            <i class="fas fa-users" style="font-size:40px;display:block;margin-bottom:12px;opacity:0.3;"></i>
                            No users found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="user-cards">
            @forelse($users as $user)
            <div class="user-card">
                <div class="user-card-top">
                    <div>
                        <div class="user-card-name">
                            {{ $user->name }}
                            @if($user->is_blacklisted)
                                <span class="badge badge-blacklist" style="margin-left:6px;font-size:11px;"><i class="fas fa-ban"></i> Blacklisted</span>
                            @endif
                        </div>
                        <div class="user-card-email">{{ $user->email }}</div>
                    </div>
                    <span style="color:#bbb;font-size:12px;white-space:nowrap;">{{ $user->created_at->format('M d, Y') }}</span>
                </div>

                <div class="user-card-meta">
                    <span class="badge badge-{{ $user->subscription_plan ?? 'free' }}">
                        <i class="fas fa-crown" style="font-size:10px;margin-right:3px;"></i>{{ ucfirst($user->subscription_plan ?? 'free') }}
                    </span>
                    <span class="badge badge-{{ $user->role ?? 'user' }}">
                        <i class="fas fa-user" style="font-size:10px;margin-right:3px;"></i>{{ ucfirst($user->role ?? 'user') }}
                    </span>
                    <span style="font-size:12px;color:#999;">#{{ $user->id }}</span>
                </div>

                <div class="user-card-actions">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    @if($user->id !== auth()->id())
                    <button type="button" onclick='showDeleteModal({{ $user->id }}, "{{ addslashes($user->name) }}", "{{ addslashes($user->email) }}")' class="btn-delete">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:48px 20px;color:#999;">
                <i class="fas fa-users" style="font-size:40px;display:block;margin-bottom:12px;opacity:0.3;"></i>
                No users found
            </div>
            @endforelse
        </div>

        <div class="pagination-wrap">
            {{ $users->appends(request()->query())->links() }}
        </div>
    </div>

</div>

<!-- Professional Delete Confirmation Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; animation: fadeIn 0.2s ease;">
    <div id="deleteModalContent" style="background: white; border-radius: 16px; padding: 0; max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideUp 0.3s ease; overflow: hidden;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #ef4444, #dc2626); padding: 24px; text-align: center;">
            <div style="width: 64px; height: 64px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; animation: pulse 2s infinite;">
                <i class="fas fa-user-times" style="font-size: 32px; color: white;"></i>
            </div>
            <h2 style="font-size: 24px; font-weight: 700; color: white; margin: 0;">Delete User Account?</h2>
        </div>
        
        <!-- Body -->
        <div style="padding: 28px;">
            <div id="deleteModalBody" style="color: #333; font-size: 15px; line-height: 1.6; margin-bottom: 24px;">
                <!-- Dynamic content -->
            </div>
            
            <div style="background: #fef2f2; border-left: 4px solid #ef4444; padding: 14px 16px; border-radius: 6px; margin-bottom: 16px;">
                <p style="margin: 0 0 8px 0; color: #991b1b; font-size: 13px; font-weight: 700;">
                    <i class="fas fa-exclamation-triangle" style="margin-right: 6px;"></i> This will permanently delete:
                </p>
                <ul style="margin: 0; padding-left: 24px; color: #991b1b; font-size: 13px; line-height: 1.6;">
                    <li>User account and profile</li>
                    <li>All documents and files</li>
                    <li>All forms and submissions</li>
                    <li>Usage history and analytics</li>
                </ul>
            </div>
            
            <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 12px 14px; border-radius: 6px; margin-bottom: 24px;">
                <p style="margin: 0; color: #92400e; font-size: 13px; font-weight: 600;">
                    <i class="fas fa-shield-alt" style="margin-right: 6px;"></i> This action cannot be undone!
                </p>
            </div>
            
            <!-- Actions -->
            <div style="display: flex; gap: 12px;">
                <button onclick="closeDeleteModal()" style="flex: 1; padding: 14px; background: #f3f4f6; color: #374151; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 15px; transition: all 0.2s;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button id="confirmDeleteBtn" onclick="confirmDelete()" style="flex: 1; padding: 14px; background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 15px; box-shadow: 0 4px 12px rgba(239,68,68,0.3); transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(239,68,68,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(239,68,68,0.3)'">
                    <i class="fas fa-trash-alt"></i> Delete User
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for submission -->
<form id="userDeleteForm" method="POST" action="" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { transform: translateY(30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}
</style>

<script>
let deleteUserId = null;

function showDeleteModal(userId, userName, userEmail) {
    deleteUserId = userId;
    const modal = document.getElementById('deleteModal');
    const body = document.getElementById('deleteModalBody');
    
    body.innerHTML = `
        <div style="background: #f8fafc; padding: 18px; border-radius: 8px; margin-bottom: 16px;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="width: 52px; height: 52px; background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-user" style="font-size: 22px; color: white;"></i>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <div style="font-weight: 700; font-size: 17px; color: #1f2937; margin-bottom: 4px;">${userName}</div>
                    <div style="color: #6b7280; font-size: 14px; word-break: break-all;">${userEmail}</div>
                </div>
            </div>
        </div>
        <p style="margin-bottom: 12px; font-weight: 600; color: #1f2937;">You are about to permanently delete this user account.</p>
        <p style="color: #666; margin-bottom: 0;">All associated data will be removed from the system immediately.</p>
    `;
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    deleteUserId = null;
}

function confirmDelete() {
    if (deleteUserId) {
        const form = document.getElementById('userDeleteForm');
        form.action = '{{ url("admin/users") }}/' + deleteUserId;
        form.submit();
    }
    closeDeleteModal();
}

// Close modal when clicking outside
document.getElementById('deleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('deleteModal')?.style.display === 'flex') {
        closeDeleteModal();
    }
});
</script>
@endsection
