@extends('layouts.admin')
@section('title', 'Send Blog Post')
@section('content')

<style>
    .send-container { max-width: 800px; margin: 0 auto; padding: 20px; }
    .send-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 24px;
        border-radius: 12px 12px 0 0;
    }
    .send-header h1 { margin: 0 0 8px; font-size: 20px; font-weight: 700; }
    .send-body {
        background: white;
        padding: 30px;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
        margin-bottom: 30px;
    }
    .stat-box {
        background: #f9fafb;
        padding: 16px;
        border-radius: 8px;
        border-left: 3px solid #10b981;
    }
    .stat-box .number { font-size: 24px; font-weight: 700; color: #10b981; }
    .stat-box .label { font-size: 12px; color: #6b7280; margin-top: 4px; }
    .filter-section {
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .filter-option {
        padding: 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .filter-option:hover { border-color: #10b981; }
    .filter-option input[type="radio"] { margin-right: 12px; }
    .filter-option.active { border-color: #10b981; background: #f0fdf4; }
    .filter-details {
        margin-top: 12px;
        padding-left: 28px;
        display: none;
    }
    .filter-details.show { display: block; }
    .btn-send {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
    }
    .btn-cancel {
        background: #f3f4f6;
        color: #374151;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
        font-size: 14px;
    }
</style>

<div class="send-container">
    <div class="send-header">
        <h1><i class="fas fa-paper-plane"></i> Send Blog Post</h1>
        <p style="margin: 0; opacity: 0.9; font-size: 13px;">{{ $post->title }}</p>
    </div>

    <div class="send-body">
        <h3 style="margin: 0 0 16px; font-size: 16px;">User Statistics</h3>
        <div class="stats-grid">
            <div class="stat-box">
                <div class="number">{{ number_format($stats['total_users']) }}</div>
                <div class="label">Total Users</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($stats['free_users']) }}</div>
                <div class="label">Free Plan</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($stats['premium_users']) }}</div>
                <div class="label">Premium Users</div>
            </div>
            <div class="stat-box">
                <div class="number">{{ number_format($stats['new_users']) }}</div>
                <div class="label">New (30 days)</div>
            </div>
        </div>

        <form action="{{ route('admin.blog.send.post', $post->id) }}" method="POST">
            @csrf

            <h3 style="margin: 0 0 16px; font-size: 16px;">Select Recipients</h3>

            <div class="filter-section">
                <div class="filter-option" onclick="selectFilter('all')">
                    <label style="cursor: pointer; display: flex; align-items: center;">
                        <input type="radio" name="filter_type" value="all" id="filter_all" required>
                        <div>
                            <strong>All Verified Users</strong>
                            <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                                Send to all {{ number_format($stats['total_users']) }} verified users
                            </div>
                        </div>
                    </label>
                </div>

                <div class="filter-option" onclick="selectFilter('plan')">
                    <label style="cursor: pointer; display: flex; align-items: center;">
                        <input type="radio" name="filter_type" value="plan" id="filter_plan">
                        <div>
                            <strong>By Subscription Plan</strong>
                            <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                                Target users based on their subscription level
                            </div>
                        </div>
                    </label>
                    <div class="filter-details" id="details_plan">
                        <label style="display: block; margin-bottom: 8px;">
                            <input type="checkbox" name="plans[]" value="free"> Free Plan ({{ number_format($stats['free_users']) }} users)
                        </label>
                        <label style="display: block; margin-bottom: 8px;">
                            <input type="checkbox" name="plans[]" value="basic"> Basic Plan
                        </label>
                        <label style="display: block; margin-bottom: 8px;">
                            <input type="checkbox" name="plans[]" value="pro"> Pro Plan
                        </label>
                        <label style="display: block;">
                            <input type="checkbox" name="plans[]" value="premium"> Premium Plan
                        </label>
                    </div>
                </div>

                <div class="filter-option" onclick="selectFilter('registration_date')">
                    <label style="cursor: pointer; display: flex; align-items: center;">
                        <input type="radio" name="filter_type" value="registration_date" id="filter_registration_date">
                        <div>
                            <strong>By Registration Date</strong>
                            <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                                Send to users who registered recently
                            </div>
                        </div>
                    </label>
                    <div class="filter-details" id="details_registration_date">
                        <label style="display: block; margin-bottom: 8px; font-size: 13px;">
                            Registered in the last:
                        </label>
                        <select name="registration_days" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
                            <option value="7">7 days</option>
                            <option value="14">14 days</option>
                            <option value="30" selected>30 days</option>
                            <option value="60">60 days</option>
                            <option value="90">90 days</option>
                        </select>
                    </div>
                </div>


            </div>

            <div style="display: flex; gap: 12px; margin-top: 30px;">
                <button type="submit" class="btn-send" onclick="return confirm('Are you sure you want to send this blog post to the selected users?')">
                    <i class="fas fa-paper-plane"></i> Send Email
                </button>
                <a href="{{ route('admin.blog.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function selectFilter(type) {
    // Remove active class from all
    document.querySelectorAll('.filter-option').forEach(el => el.classList.remove('active'));
    
    // Hide all details
    document.querySelectorAll('.filter-details').forEach(el => el.classList.remove('show'));
    
    // Check the radio button
    document.getElementById('filter_' + type).checked = true;
    
    // Show details for selected filter
    const details = document.getElementById('details_' + type);
    if (details) {
        details.classList.add('show');
    }
    
    // Add active class to selected
    document.getElementById('filter_' + type).closest('.filter-option').classList.add('active');
}

// Initialize first option
selectFilter('all');
</script>

@endsection
