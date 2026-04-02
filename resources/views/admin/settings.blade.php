@extends('layouts.admin')

@php use Illuminate\Support\Facades\Storage; @endphp

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-cog"></i> System Settings
        </h1>
        <p style="color: #666;">Configure system-wide settings and manage application</p>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; border: 2px solid #10b981; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Logo Upload -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <i class="fas fa-image"></i> Site Logo
        </h2>

        <div style="display: flex; align-items: center; gap: 32px; flex-wrap: wrap; margin-bottom: 24px;">
            <div style="text-align: center;">
                <p style="color: #666; font-size: 13px; margin-bottom: 8px;">Current Logo</p>
                @if(!empty($appLogo))
                    <img src="{{ asset('storage/' . $appLogo) }}" alt="Site Logo"
                         style="max-height: 60px; max-width: 200px; object-fit: contain; border: 2px solid #e5e5e5; border-radius: 8px; padding: 8px; background: #f8f9fa;">
                @else
                    <div style="width: 160px; height: 60px; background: linear-gradient(135deg,#10b981,#059669); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 14px;">
                        <i class="fas fa-shield-alt" style="margin-right: 6px;"></i>IntegrityScan
                    </div>
                    <p style="color: #999; font-size: 12px; margin-top: 6px;">Default text logo</p>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Upload New Logo</label>
                <input type="file" name="logo" accept="image/*" id="logoInput"
                       style="width: 100%; padding: 10px; border: 2px dashed #10b981; border-radius: 8px; font-size: 14px; cursor: pointer; background: #f0fdf4;">
                <p style="color: #666; font-size: 12px; margin-top: 4px;">PNG, JPG, SVG or WebP — max 2 MB. Recommended: transparent PNG, ~200×60 px.</p>
            </div>
            <div id="logoPreviewWrap" style="display:none; margin-bottom: 16px;">
                <p style="color: #666; font-size: 13px; margin-bottom: 6px;">Preview:</p>
                <img id="logoPreview" src="" alt="Preview"
                     style="max-height: 60px; max-width: 200px; object-fit: contain; border: 2px solid #e5e5e5; border-radius: 8px; padding: 8px; background: #f8f9fa;">
            </div>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit"
                        style="padding: 12px 28px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;">
                    <i class="fas fa-upload"></i> Upload Logo
                </button>
                @if(!empty($appLogo))
                <button type="button" onclick="showDeleteModal('logo')"
                        style="padding: 12px 28px; background: #ef4444; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;">
                    <i class="fas fa-trash"></i> Remove Logo
                </button>
                @endif
            </div>
        </form>
    </div>

    <!-- General Settings -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <i class="fas fa-globe"></i> General Settings
        </h2>
        
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Site Name</label>
                <input type="text" name="site_name" value="{{ config('app.name', 'IntegrityScan') }}"
                       style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                <p style="color: #666; font-size: 13px; margin-top: 4px;">The name displayed throughout the application</p>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Support Email</label>
                <input type="email" name="support_email" value="support@integrityscan.com"
                       style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                <p style="color: #666; font-size: 13px; margin-top: 4px;">Email address for user support inquiries</p>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Admin Email</label>
                <input type="email" name="admin_email" value="admin@integrityscan.com"
                       style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                <p style="color: #666; font-size: 13px; margin-top: 4px;">Email for system notifications and alerts</p>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Application URL</label>
                <input type="url" name="app_url" value="{{ config('app.url') }}"
                       style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                <p style="color: #666; font-size: 13px; margin-top: 4px;">Base URL for the application</p>
            </div>

            <button type="submit" 
                    style="padding: 14px 32px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 16px;">
                <i class="fas fa-save"></i> Save General Settings
            </button>
        </form>
    </div>

    <!-- Maintenance & Security -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <i class="fas fa-shield-alt"></i> Maintenance & Security
        </h2>
        
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            
            <div style="margin-bottom: 24px; padding: 16px; background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 8px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                    <input type="checkbox" name="maintenance_mode" style="width: 20px; height: 20px;">
                    <div>
                        <span style="font-weight: 600; color: #333; display: block;">Enable Maintenance Mode</span>
                        <span style="color: #666; font-size: 13px;">Only administrators can access the site</span>
                    </div>
                </label>
            </div>

            <div style="margin-bottom: 24px; padding: 16px; background: #dbeafe; border-left: 4px solid #3b82f6; border-radius: 8px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                    <input type="checkbox" name="require_email_verification" style="width: 20px; height: 20px;">
                    <div>
                        <span style="font-weight: 600; color: #333; display: block;">Require Email Verification</span>
                        <span style="color: #666; font-size: 13px;">New users must verify their email before accessing the system</span>
                    </div>
                </label>
            </div>

            <div style="margin-bottom: 24px; padding: 16px; background: #f3e8ff; border-left: 4px solid #a855f7; border-radius: 8px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                    <input type="checkbox" name="enable_two_factor" style="width: 20px; height: 20px;">
                    <div>
                        <span style="font-weight: 600; color: #333; display: block;">Enable Two-Factor Authentication</span>
                        <span style="color: #666; font-size: 13px;">Allow users to enable 2FA for enhanced security</span>
                    </div>
                </label>
            </div>

            <button type="submit" 
                    style="padding: 14px 32px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 16px;">
                <i class="fas fa-save"></i> Save Security Settings
            </button>
        </form>
    </div>

    <!-- Subscription Plans Management -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;">
                <i class="fas fa-rocket"></i> Upgrade Page
            </h2>
            <a href="{{ route('admin.upgrade.settings') }}" 
               style="padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block;">
                <i class="fas fa-edit"></i> Manage Upgrade Page
            </a>
        </div>
        <p style="color: #666; font-size: 14px; margin: 0;">Customize the upgrade/pricing page content, FAQ items, and visibility settings.</p>
    </div>

    <!-- Subscription Plans Management -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;">
                <i class="fas fa-credit-card"></i> Subscription Plans
            </h2>
            <button onclick="document.getElementById('addPlanForm').style.display = document.getElementById('addPlanForm').style.display === 'none' ? 'block' : 'none'" 
                    style="padding: 10px 20px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;">
                <i class="fas fa-plus"></i> Add New Plan
            </button>
        </div>

        <!-- Add Plan Form -->
        <div id="addPlanForm" style="display: none; background: #f8f9fa; padding: 24px; border-radius: 8px; margin-bottom: 24px;">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #333;">Create New Plan</h3>
            <form method="POST" action="{{ route('admin.plans.store') }}">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Plan Name</label>
                        <input type="text" name="name" required
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Slug</label>
                        <input type="text" name="slug" required
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Price (KSh)</label>
                        <input type="number" name="price" step="0.01" required
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Max Documents</label>
                        <input type="number" name="max_documents"
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Description</label>
                    <textarea name="description" rows="3"
                              style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;"></textarea>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" style="padding: 10px 20px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                        <i class="fas fa-save"></i> Create Plan
                    </button>
                    <button type="button" onclick="document.getElementById('addPlanForm').style.display = 'none'" 
                            style="padding: 10px 20px; background: #e5e5e5; color: #666; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                        Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- Edit Plan Form (hidden by default) -->
        <div id="editPlanForm" style="display: none; background: #fffbeb; border: 2px solid #f59e0b; padding: 24px; border-radius: 8px; margin-bottom: 24px;">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #333;"><i class="fas fa-edit"></i> Edit Plan</h3>
            <form method="POST" id="editPlanFormInner" action="">
                @csrf
                @method('PUT')
                <input type="hidden" id="editPlanId" name="_plan_id">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Plan Name</label>
                        <input type="text" id="editPlanName" name="name" required
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Slug</label>
                        <input type="text" id="editPlanSlug" name="slug" required
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Price (KES)</label>
                        <input type="number" id="editPlanPrice" name="price" step="0.01" required
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Max Documents (-1 = unlimited)</label>
                        <input type="number" id="editPlanMaxDocs" name="max_documents"
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Max Forms (-1 = unlimited)</label>
                        <input type="number" id="editPlanMaxForms" name="max_forms"
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; padding-top: 28px;">
                        <input type="checkbox" id="editPlanActive" name="is_active" value="1" style="width: 18px; height: 18px;">
                        <label for="editPlanActive" style="font-weight: 600; color: #333; font-size: 14px; cursor: pointer;">Active</label>
                    </div>
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">Description</label>
                    <textarea id="editPlanDescription" name="description" rows="3"
                              style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 14px;"></textarea>
                </div>

                <!-- Feature Access Configuration -->
                <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 16px;">
                    <h4 style="font-size: 15px; font-weight: 600; margin-bottom: 16px; color: #333;"><i class="fas fa-sliders-h"></i> Feature Access Limits</h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 14px;">
                        @php
                            $features = [
                                'plagiarism_check' => 'Plagiarism Check',
                                'plagiarism_removal' => 'Plagiarism Removal',
                                'ai_detection' => 'AI Detection',
                                'text_summary' => 'Text Summary',
                                'sentiment_analysis' => 'Sentiment Analysis',
                                'text_statistics' => 'Text Statistics',
                                'text_to_speech' => 'Text to Speech',
                                'speech_to_text' => 'Speech to Text',
                                'url_shortener' => 'URL Shortener',
                                'qr_generator' => 'QR Generator',
                                'add_document' => 'Add Document',
                                'create_form' => 'Create Form',
                                'analytics' => 'Analytics',
                                'image_converter' => 'Image Converter',
                                'doc_converter' => 'Document Converter',
                                'video_to_audio' => 'Video to Audio',
                            ];
                        @endphp
                        @foreach($features as $key => $label)
                        <div style="background: white; padding: 12px; border-radius: 6px; border: 1px solid #e5e7eb;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                                <input type="checkbox" id="edit_{{ $key }}_enabled" name="features_access[{{ $key }}][enabled]" value="1" style="width: 16px; height: 16px;">
                                <label for="edit_{{ $key }}_enabled" style="font-weight: 600; color: #333; font-size: 13px; cursor: pointer; flex: 1;">{{ $label }}</label>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <label style="font-size: 12px; color: #666; white-space: nowrap;">Limit:</label>
                                <input type="number" id="edit_{{ $key }}_limit" name="features_access[{{ $key }}][limit]" value="-1" 
                                       style="width: 100%; padding: 6px 8px; border: 1px solid #e5e5e5; border-radius: 4px; font-size: 12px;">
                            </div>
                            <p style="font-size: 11px; color: #999; margin: 4px 0 0; line-height: 1.3;">-1 = unlimited</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" style="padding: 10px 20px; background: #f59e0b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                        <i class="fas fa-save"></i> Update Plan
                    </button>
                    <button type="button" onclick="cancelEdit()" style="padding: 10px 20px; background: #e5e5e5; color: #666; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                        Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- Plans List -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            @forelse($plans as $plan)
            <div style="border: 2px solid #e5e5e5; border-radius: 8px; padding: 20px; position: relative;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                    <div>
                        <h3 style="font-size: 18px; font-weight: 600; color: #333; margin: 0 0 4px 0;">{{ $plan->name }}</h3>
                        <span style="color: #666; font-size: 13px;">{{ $plan->slug }}</span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button onclick='editPlan(@json($plan))' 
                                style="padding: 6px 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button type="button" onclick='showDeleteModal("plan", {{ $plan->id }}, "{{ addslashes($plan->name) }}", {{ $plan->price }})'
                                style="padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <span style="font-size: 28px; font-weight: 700; color: #10b981;">KSh {{ number_format($plan->price, 2) }}</span>
                    <span style="color: #666; font-size: 14px;">/month</span>
                </div>

                @if($plan->description)
                <p style="color: #666; font-size: 13px; margin-bottom: 12px;">{{ $plan->description }}</p>
                @endif

                <div style="display: grid; gap: 8px; font-size: 13px; color: #666; margin-bottom: 16px;">
                    @if($plan->max_documents)
                    <div><i class="fas fa-file" style="color: #10b981; margin-right: 8px;"></i>Max Documents: {{ $plan->max_documents }}</div>
                    @endif
                    @if($plan->max_forms)
                    <div><i class="fas fa-wpforms" style="color: #10b981; margin-right: 8px;"></i>Max Forms: {{ $plan->max_forms }}</div>
                    @endif
                </div>

                <div style="display: flex; align-items: center; gap: 8px; padding-top: 12px; border-top: 1px solid #e5e5e5;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; flex: 1;">
                        <input type="checkbox" {{ $plan->is_active ? 'checked' : '' }} onchange="togglePlan({{ $plan->id }}, this.checked)" style="width: 16px; height: 16px;">
                        <span style="font-size: 13px; color: #666;">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span>
                    </label>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #999;">
                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 16px; display: block;"></i>
                No subscription plans found
            </div>
            @endforelse
        </div>
    </div>

    <!-- Email Configuration -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <i class="fas fa-wallet"></i> Payment Channels
        </h2>
        
        <div style="display: grid; gap: 20px;">
            @forelse($paymentChannels as $channel)
            <div style="border: 2px solid #e5e5e5; border-radius: 8px; padding: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="font-size: 32px; color: #10b981;">
                            <i class="{{ $channel->icon }}"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 600; color: #333; margin: 0 0 4px 0;">{{ $channel->name }}</h3>
                            <p style="color: #666; font-size: 13px; margin: 0;">{{ $channel->description }}</p>
                        </div>
                    </div>
                    <span style="background: {{ $channel->is_enabled ? '#d1fae5' : '#fee2e2' }}; color: {{ $channel->is_enabled ? '#059669' : '#dc2626' }}; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                        {{ $channel->is_enabled ? '✓ Enabled' : '✗ Disabled' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('admin.channels.update', $channel->id) }}" style="margin-top: 16px;">
                    @csrf
                    @method('PUT')
                    
                    <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                            <input type="checkbox" name="is_enabled" value="1" {{ $channel->is_enabled ? 'checked' : '' }} style="width: 20px; height: 20px;">
                            <label style="font-weight: 600; color: #333; margin: 0; cursor: pointer;">Enable {{ $channel->name }}</label>
                        </div>

                        @if($channel->credentials)
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
                            @foreach($channel->credentials as $key => $value)
                            <div>
                                <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #333; font-size: 13px;">
                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                </label>
                                @if(str_contains($key, 'secret') || str_contains($key, 'key') || str_contains($key, 'passkey'))
                                <input type="password" name="credentials[{{ $key }}]" value="{{ $value }}" 
                                       style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 13px;">
                                @elseif(str_contains($key, 'environment') || str_contains($key, 'mode'))
                                <select name="credentials[{{ $key }}]" style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 13px;">
                                    <option value="sandbox" {{ $value === 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                                    <option value="production" {{ $value === 'production' ? 'selected' : '' }}>Production</option>
                                </select>
                                @else
                                <input type="text" name="credentials[{{ $key }}]" value="{{ $value }}" 
                                       style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 13px;">
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <button type="submit" style="padding: 10px 20px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                        <i class="fas fa-save"></i> Save {{ $channel->name }} Settings
                    </button>
                </form>
            </div>
            @empty
            <div style="text-align: center; padding: 40px; color: #999;">
                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 16px; display: block;"></i>
                No payment channels found
            </div>
            @endforelse
        </div>
    </div>

    <!-- Email Configuration -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <i class="fas fa-envelope"></i> Email Configuration
        </h2>
        
        <div style="display: grid; gap: 16px;">
            <div style="display: flex; justify-content: space-between; padding: 16px; background: #f8f9fa; border-radius: 8px;">
                <div>
                    <span style="color: #333; font-weight: 600; display: block; margin-bottom: 4px;">Mail Driver</span>
                    <span style="color: #666; font-size: 13px;">{{ config('mail.default') }}</span>
                </div>
                <span style="background: #e5e5e5; color: #666; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">{{ strtoupper(config('mail.default')) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 16px; background: #f8f9fa; border-radius: 8px;">
                <div>
                    <span style="color: #333; font-weight: 600; display: block; margin-bottom: 4px;">From Address</span>
                    <span style="color: #666; font-size: 13px;">{{ config('mail.from.address') }}</span>
                </div>
                <span style="background: #e5e5e5; color: #666; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">{{ config('mail.from.name') }}</span>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
            <i class="fas fa-info-circle"></i> System Information
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
            <div style="padding: 16px; background: #f8f9fa; border-radius: 8px;">
                <span style="color: #666; font-size: 13px; display: block; margin-bottom: 4px;">PHP Version</span>
                <strong style="color: #333; font-size: 16px;">{{ PHP_VERSION }}</strong>
            </div>
            <div style="padding: 16px; background: #f8f9fa; border-radius: 8px;">
                <span style="color: #666; font-size: 13px; display: block; margin-bottom: 4px;">Laravel Version</span>
                <strong style="color: #333; font-size: 16px;">{{ app()->version() }}</strong>
            </div>
            <div style="padding: 16px; background: #f8f9fa; border-radius: 8px;">
                <span style="color: #666; font-size: 13px; display: block; margin-bottom: 4px;">Environment</span>
                <strong style="color: #333; font-size: 16px;">{{ config('app.env') }}</strong>
            </div>
            <div style="padding: 16px; background: #f8f9fa; border-radius: 8px;">
                <span style="color: #666; font-size: 13px; display: block; margin-bottom: 4px;">Debug Mode</span>
                <strong style="color: {{ config('app.debug') ? '#dc2626' : '#059669' }}; font-size: 16px;">
                    {{ config('app.debug') ? '🔴 Enabled' : '🟢 Disabled' }}
                </strong>
            </div>
            <div style="padding: 16px; background: #f8f9fa; border-radius: 8px;">
                <span style="color: #666; font-size: 13px; display: block; margin-bottom: 4px;">Database</span>
                <strong style="color: #333; font-size: 16px;">{{ config('database.default') }}</strong>
            </div>
            <div style="padding: 16px; background: #f8f9fa; border-radius: 8px;">
                <span style="color: #666; font-size: 13px; display: block; margin-bottom: 4px;">Cache Driver</span>
                <strong style="color: #333; font-size: 16px;">{{ config('cache.default') }}</strong>
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 4px solid #dc2626;">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #dc2626; border-bottom: 2px solid #fecaca; padding-bottom: 12px;">
            <i class="fas fa-exclamation-triangle"></i> Danger Zone
        </h2>
        
        <div style="display: grid; gap: 16px;">
            <div style="padding: 16px; background: #fef2f2; border: 2px solid #fecaca; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="font-size: 16px; font-weight: 600; color: #dc2626; margin: 0 0 4px 0;">Clear Application Cache</h3>
                        <p style="color: #666; font-size: 13px; margin: 0;">Remove all cached data from the system</p>
                    </div>
                    <button type="button" onclick="showDeleteModal('cache')" style="padding: 10px 20px; background: #dc2626; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                        <i class="fas fa-trash"></i> Clear Cache
                    </button>
                </div>
            </div>

            <div style="padding: 16px; background: #fef2f2; border: 2px solid #fecaca; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="font-size: 16px; font-weight: 600; color: #dc2626; margin: 0 0 4px 0;">Reset All Statistics</h3>
                        <p style="color: #666; font-size: 13px; margin: 0;">Reset system statistics and analytics data</p>
                    </div>
                    <button type="button" onclick="showDeleteModal('stats')" style="padding: 10px 20px; background: #dc2626; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Professional Delete Confirmation Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; animation: fadeIn 0.2s ease;">
    <div id="deleteModalContent" style="background: white; border-radius: 16px; padding: 0; max-width: 480px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideUp 0.3s ease; overflow: hidden;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #ef4444, #dc2626); padding: 24px; text-align: center;">
            <div style="width: 64px; height: 64px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; animation: pulse 2s infinite;">
                <i class="fas fa-exclamation-triangle" style="font-size: 32px; color: white;"></i>
            </div>
            <h2 id="deleteModalTitle" style="font-size: 24px; font-weight: 700; color: white; margin: 0;">Confirm Deletion</h2>
        </div>
        
        <!-- Body -->
        <div style="padding: 28px;">
            <div id="deleteModalBody" style="color: #333; font-size: 15px; line-height: 1.6; margin-bottom: 24px;">
                <!-- Dynamic content -->
            </div>
            
            <div style="background: #fef2f2; border-left: 4px solid #ef4444; padding: 14px 16px; border-radius: 6px; margin-bottom: 24px;">
                <p style="margin: 0; color: #991b1b; font-size: 13px; font-weight: 600;">
                    <i class="fas fa-shield-alt" style="margin-right: 6px;"></i> This action cannot be undone!
                </p>
            </div>
            
            <!-- Actions -->
            <div style="display: flex; gap: 12px;">
                <button onclick="closeDeleteModal()" style="flex: 1; padding: 14px; background: #f3f4f6; color: #374151; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 15px; transition: all 0.2s;" onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button id="confirmDeleteBtn" onclick="confirmDelete()" style="flex: 1; padding: 14px; background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 15px; box-shadow: 0 4px 12px rgba(239,68,68,0.3); transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(239,68,68,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(239,68,68,0.3)'">
                    <i class="fas fa-trash-alt"></i> <span id="confirmDeleteText">Delete</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden forms for submissions -->
<form id="logoRemoveForm" method="POST" action="{{ route('admin.settings.update') }}" style="display: none;">
    @csrf
    <input type="hidden" name="remove_logo" value="1">
</form>

<form id="planDeleteForm" method="POST" action="" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<form id="cacheForm" method="POST" action="#" style="display: none;">
    @csrf
</form>

<form id="statsForm" method="POST" action="#" style="display: none;">
    @csrf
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
let deleteModalData = {};

function showDeleteModal(type, id = null, name = null, price = null) {
    deleteModalData = { type, id, name, price };
    const modal = document.getElementById('deleteModal');
    const title = document.getElementById('deleteModalTitle');
    const body = document.getElementById('deleteModalBody');
    const confirmText = document.getElementById('confirmDeleteText');
    
    if (type === 'logo') {
        title.textContent = 'Remove Site Logo?';
        body.innerHTML = `
            <div style="text-align: center; margin-bottom: 20px;">
                <i class="fas fa-image" style="font-size: 48px; color: #ef4444; opacity: 0.3;"></i>
            </div>
            <p style="margin-bottom: 12px;"><strong>You are about to remove the current site logo.</strong></p>
            <p style="color: #666;">The system will revert to the default text logo. You can upload a new logo at any time.</p>
        `;
        confirmText.textContent = 'Remove Logo';
    } else if (type === 'plan') {
        title.textContent = 'Delete Subscription Plan?';
        body.innerHTML = `
            <div style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-crown" style="font-size: 20px; color: white;"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 16px; color: #1f2937;">${name}</div>
                        <div style="color: #10b981; font-weight: 600; font-size: 14px;">KSh ${new Intl.NumberFormat().format(price)}/month</div>
                    </div>
                </div>
            </div>
            <p style="margin-bottom: 12px;"><strong>This will permanently delete the subscription plan.</strong></p>
            <p style="color: #666;">All users currently on this plan will be automatically moved to the Free plan.</p>
        `;
        confirmText.textContent = 'Delete Plan';
    } else if (type === 'cache') {
        title.textContent = 'Clear Application Cache?';
        body.innerHTML = `
            <div style="text-align: center; margin-bottom: 20px;">
                <i class="fas fa-database" style="font-size: 48px; color: #f59e0b; opacity: 0.3;"></i>
            </div>
            <p style="margin-bottom: 16px;"><strong>This will remove all cached data including:</strong></p>
            <ul style="color: #666; margin: 0 0 16px 20px; line-height: 1.8;">
                <li>View cache</li>
                <li>Route cache</li>
                <li>Config cache</li>
                <li>Application cache</li>
            </ul>
            <p style="color: #666;">The system may be slower until cache is rebuilt.</p>
        `;
        confirmText.textContent = 'Clear Cache';
    } else if (type === 'stats') {
        title.textContent = 'Reset All Statistics?';
        body.innerHTML = `
            <div style="text-align: center; margin-bottom: 20px;">
                <i class="fas fa-chart-line" style="font-size: 48px; color: #ef4444; opacity: 0.3;"></i>
            </div>
            <p style="margin-bottom: 16px;"><strong>This will permanently delete:</strong></p>
            <ul style="color: #666; margin: 0 0 16px 20px; line-height: 1.8;">
                <li>All analytics data</li>
                <li>Usage statistics</li>
                <li>Performance metrics</li>
                <li>Historical reports</li>
            </ul>
            <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 12px 14px; border-radius: 6px;">
                <p style="margin: 0; color: #92400e; font-size: 13px; font-weight: 600;">
                    <i class="fas fa-exclamation-triangle" style="margin-right: 6px;"></i> This is a destructive action!
                </p>
            </div>
        `;
        confirmText.textContent = 'Reset Statistics';
    }
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    deleteModalData = {};
}

function confirmDelete() {
    const { type, id } = deleteModalData;
    
    if (type === 'logo') {
        document.getElementById('logoRemoveForm').submit();
    } else if (type === 'plan') {
        const form = document.getElementById('planDeleteForm');
        form.action = '{{ url("admin/plans") }}/' + id;
        form.submit();
    } else if (type === 'cache') {
        document.getElementById('cacheForm').submit();
    } else if (type === 'stats') {
        document.getElementById('statsForm').submit();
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
    if (e.key === 'Escape' && document.getElementById('deleteModal').style.display === 'flex') {
        closeDeleteModal();
    }
});

</script>

<script>
const updatePlanBaseUrl = '{{ url('admin/plans') }}';

// Refresh CSRF token every 5 minutes
setInterval(function() {
    fetch('{{ route("csrf-token") }}')
        .then(response => response.json())
        .then(data => {
            document.querySelectorAll('input[name="_token"]').forEach(el => {
                el.value = data.token;
            });
        })
        .catch(err => console.error('CSRF refresh failed:', err));
}, 5 * 60 * 1000);

document.getElementById('logoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const wrap = document.getElementById('logoPreviewWrap');
    const img  = document.getElementById('logoPreview');
    img.src = URL.createObjectURL(file);
    wrap.style.display = 'block';
});

function editPlan(plan) {
    document.getElementById('editPlanId').value = plan.id;
    document.getElementById('editPlanName').value = plan.name;
    document.getElementById('editPlanSlug').value = plan.slug;
    document.getElementById('editPlanPrice').value = plan.price;
    document.getElementById('editPlanDescription').value = plan.description || '';
    document.getElementById('editPlanMaxDocs').value = plan.max_documents || 0;
    document.getElementById('editPlanMaxForms').value = plan.max_forms || 0;
    document.getElementById('editPlanActive').checked = plan.is_active == 1;
    
    // Populate feature access
    const features = ['plagiarism_check','plagiarism_removal','ai_detection','text_summary','sentiment_analysis','text_statistics','text_to_speech','speech_to_text','url_shortener','qr_generator','add_document','create_form','analytics','image_converter','doc_converter','video_to_audio'];
    features.forEach(key => {
        const access = plan.features_access?.[key] || {enabled: false, limit: 0};
        const enabledEl = document.getElementById('edit_' + key + '_enabled');
        const limitEl = document.getElementById('edit_' + key + '_limit');
        if (enabledEl) enabledEl.checked = access.enabled || false;
        if (limitEl) limitEl.value = access.limit ?? 0;
    });
    
    document.getElementById('editPlanFormInner').action = updatePlanBaseUrl + '/' + plan.id;
    document.getElementById('editPlanForm').style.display = 'block';
    document.getElementById('addPlanForm').style.display = 'none';
    document.getElementById('editPlanForm').scrollIntoView({ behavior: 'smooth' });
}

function cancelEdit() {
    document.getElementById('editPlanForm').style.display = 'none';
}

function togglePlan(id, isActive) {
    fetch(updatePlanBaseUrl + '/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '{{ csrf_token() }}'
        },
        body: JSON.stringify({ _method: 'PUT', is_active: isActive ? 1 : 0 })
    }).then(() => window.location.reload());
}
</script>
@endsection
