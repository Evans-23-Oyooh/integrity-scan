<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $form->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .form-container {
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        }
        .form-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 24px 20px;
            color: white;
            border-radius: 8px 8px 0 0;
        }
        .form-title {
            font-size: 22px;
            font-weight: 500;
            margin: 0;
            letter-spacing: -0.5px;
        }
        .form-description {
            font-size: 12px;
            margin-top: 6px;
            opacity: 0.95;
            font-weight: 400;
        }
        .form-body {
            padding: 24px;
        }
        .form-section {
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e8eaed;
        }
        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #202124;
            margin-bottom: 6px;
            letter-spacing: 0.2px;
        }
        .required::after {
            content: ' *';
            color: #dc2626;
        }
        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 8px 8px;
            border: none;
            border-bottom: 2px solid #dadce0;
            font-size: 13px;
            font-family: inherit;
            transition: border-color 0.2s;
            background: transparent;
        }
        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-bottom-color: #10b981;
            box-shadow: 0 1px 0 0 #10b981;
        }
        .form-textarea {
            resize: vertical;
            min-height: 80px;
        }
        .checkbox-group,
        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .checkbox-item,
        .radio-item {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 6px 0;
        }
        .checkbox-item input,
        .radio-item input {
            width: 16px;
            height: 16px;
            margin-right: 10px;
            cursor: pointer;
            accent-color: #10b981;
        }
        .checkbox-label,
        .radio-label {
            font-size: 13px;
            color: #202124;
            cursor: pointer;
            user-select: none;
        }
        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: #f8f9fa;
            border-radius: 0 0 8px 8px;
        }
        .submit-btn {
            background: #10b981;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            letter-spacing: 0.5px;
        }
        .submit-btn:hover {
            background: #059669;
        }
        .submit-btn:active {
            background: #047857;
        }
        .clear-btn {
            background: transparent;
            color: #10b981;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        .clear-btn:hover {
            background: #f0fdf4;
        }
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 12px;
        }
        .alert-error {
            background: #fce8e6;
            color: #c5221f;
            border-left: 4px solid #dc2626;
        }
        .alert-success {
            background: #f0fdf4;
            color: #15803d;
            border-left: 4px solid #10b981;
        }
        .alert-title {
            font-weight: 500;
            margin-bottom: 4px;
        }
        .alert-list {
            margin: 6px 0 0 0;
            padding-left: 18px;
        }
        .alert-list li {
            margin-bottom: 2px;
        }
        .progress-bar {
            height: 3px;
            background: #e8eaed;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 16px;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981 0%, #059669 100%);
            transition: width 0.3s;
        }
    </style>
</head>
<body>
    <div class="min-h-screen py-4 px-4">
        <div class="max-w-2xl mx-auto">
            <!-- Progress Bar -->
            <div class="progress-bar" id="progressBar">
                <div class="progress-fill" style="width: 0%"></div>
            </div>

            <!-- Form Container -->
            <div class="form-container rounded-lg">
                <!-- Owner Preview Badge -->
                @if(isset($isOwner) && $isOwner)
                <div style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 12px 20px; text-align: center; font-size: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="fas fa-eye"></i> PREVIEW MODE - You are viewing your own form
                </div>
                @endif
                
                <!-- Header -->
                <div class="form-header">
                    <h1 class="form-title">{{ $form->title }}</h1>
                    @if ($form->description)
                        <p class="form-description">{{ $form->description }}</p>
                    @endif
                </div>

                <!-- Body -->
                <div class="form-body">
                    <!-- Already Submitted Message -->
                    @if($hasSubmitted)
                        <div style="text-align:center; padding: 32px 16px;">
                            <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                                <i class="fas fa-check-double" style="font-size:32px;color:white;"></i>
                            </div>
                            <h2 style="font-size:20px;font-weight:700;color:#1a1a1a;margin:0 0 8px;">Already Submitted</h2>
                            <p style="font-size:13px;color:#6b7280;margin:0 0 12px;line-height:1.6;">
                                You have already submitted {{ $submissionCount }} response{{ $submissionCount > 1 ? 's' : '' }} to this form.
                            </p>
                            @if($maxSubmissions)
                            <p style="font-size:12px;color:#9ca3af;margin:0 0 28px;">
                                Maximum submissions allowed: {{ $maxSubmissions }}
                            </p>
                            @endif
                            <div style="background:#fef3c7;border-left:4px solid #f59e0b;padding:12px 16px;border-radius:6px;text-align:left;font-size:12px;color:#92400e;">
                                <i class="fas fa-info-circle"></i> <strong>Note:</strong> This form limits the number of submissions per user. If you need to submit again, please contact the form owner.
                            </div>
                        </div>
                    @else
                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="alert alert-error">
                            <div class="alert-title">
                                <i class="fas fa-exclamation-circle"></i> Please fix the following errors:
                            </div>
                            <ul class="alert-list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-error">
                            <div class="alert-title"><i class="fas fa-times-circle"></i> Error</div>
                            <p style="margin: 0;">{{ session('error') }}</p>
                        </div>
                    @endif

                    @if (session('success'))
                        {{-- ── Success screen ── --}}
                        <div style="text-align:center; padding: 32px 16px;">
                            <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#10b981,#059669);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                                <i class="fas fa-check" style="font-size:32px;color:white;"></i>
                            </div>
                            <h2 style="font-size:20px;font-weight:700;color:#1a1a1a;margin:0 0 8px;">Response Submitted!</h2>
                            <p style="font-size:13px;color:#6b7280;margin:0 0 28px;line-height:1.6;">{{ session('success') }}</p>
                            <a href="{{ route('forms.show', $form->slug) }}"
                               style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#10b981,#059669);color:white;padding:11px 28px;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;"
                               onmouseover="this.style.boxShadow='0 4px 14px rgba(16,185,129,.4)'"
                               onmouseout="this.style.boxShadow='none'">
                                <i class="fas fa-plus"></i> Submit Another Response
                            </a>
                        </div>
                    @else
                    {{-- ── Form fields ── --}}
                    <form action="{{ route('forms.submit', $form->slug) }}" method="POST" id="mainForm" enctype="multipart/form-data">
                        @csrf

                        @foreach ($form->fields as $index => $field)
                            <div class="form-section">
                                <!-- Text Input -->
                                @if ($field['type'] === 'text')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Text Field' }}
                                    </label>
                                    <input 
                                        type="text" 
                                        name="field_{{ $field['id'] }}" 
                                        class="form-input"
                                        placeholder="{{ $field['placeholder'] ?? '' }}"
                                        @if ($field['required'] ?? false) required @endif
                                    >

                                <!-- Email Input -->
                                @elseif ($field['type'] === 'email')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Email' }}
                                    </label>
                                    <input 
                                        type="email" 
                                        name="field_{{ $field['id'] }}" 
                                        class="form-input"
                                        placeholder="{{ $field['placeholder'] ?? 'example@email.com' }}"
                                        @if ($field['required'] ?? false) required @endif
                                    >

                                <!-- Phone Input -->
                                @elseif ($field['type'] === 'tel')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Phone Number' }}
                                    </label>
                                    <input 
                                        type="tel" 
                                        name="field_{{ $field['id'] }}" 
                                        class="form-input"
                                        placeholder="{{ $field['placeholder'] ?? '+1 (555) 000-0000' }}"
                                        @if ($field['required'] ?? false) required @endif
                                    >

                                <!-- Number Input -->
                                @elseif ($field['type'] === 'number')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Number' }}
                                    </label>
                                    <input 
                                        type="number" 
                                        name="field_{{ $field['id'] }}" 
                                        class="form-input"
                                        placeholder="{{ $field['placeholder'] ?? '0' }}"
                                        @if ($field['required'] ?? false) required @endif
                                    >

                                <!-- Date Input -->
                                @elseif ($field['type'] === 'date')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Date' }}
                                    </label>
                                    <input 
                                        type="date" 
                                        name="field_{{ $field['id'] }}" 
                                        class="form-input"
                                        @if ($field['required'] ?? false) required @endif
                                    >

                                <!-- Textarea -->
                                @elseif ($field['type'] === 'textarea')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Message' }}
                                    </label>
                                    <textarea 
                                        name="field_{{ $field['id'] }}" 
                                        class="form-textarea"
                                        placeholder="{{ $field['placeholder'] ?? 'Enter your message here...' }}"
                                        @if ($field['required'] ?? false) required @endif
                                    ></textarea>

                                <!-- Select Dropdown -->
                                @elseif ($field['type'] === 'select')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Select an option' }}
                                    </label>
                                    <select 
                                        name="field_{{ $field['id'] }}" 
                                        class="form-select"
                                        @if ($field['required'] ?? false) required @endif
                                    >
                                        <option value="">-- Choose an option --</option>
                                        @foreach ($field['options'] ?? [] as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </select>

                                <!-- Checkboxes -->
                                @elseif ($field['type'] === 'checkbox')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Select options' }}
                                    </label>
                                    <div class="checkbox-group">
                                        @foreach ($field['options'] ?? [] as $option)
                                            <label class="checkbox-item">
                                                <input 
                                                    type="checkbox" 
                                                    name="field_{{ $field['id'] }}[]" 
                                                    value="{{ $option }}"
                                                >
                                                <span class="checkbox-label">{{ $option }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                <!-- Radio Buttons -->
                                @elseif ($field['type'] === 'radio')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Choose one' }}
                                    </label>
                                    <div class="radio-group">
                                        @foreach ($field['options'] ?? [] as $option)
                                            <label class="radio-item">
                                                <input 
                                                    type="radio" 
                                                    name="field_{{ $field['id'] }}" 
                                                    value="{{ $option }}"
                                                    @if ($field['required'] ?? false) required @endif
                                                >
                                                <span class="radio-label">{{ $option }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                <!-- File Upload -->
                                @elseif ($field['type'] === 'file')
                                    <label class="form-label @if ($field['required'] ?? false) required @endif">
                                        {{ $field['label'] ?? 'Upload file' }}
                                    </label>
                                    <input 
                                        type="file" 
                                        name="field_{{ $field['id'] }}" 
                                        class="form-input"
                                        @if ($field['required'] ?? false) required @endif
                                    >
                                @endif
                            </div>
                        @endforeach
                    </form>
                    @endif {{-- end @else success --}}
                    @endif {{-- end @else hasSubmitted --}}
                </div>

                <!-- Footer — hidden after successful submission or already submitted -->
                @if(!session('success') && !$hasSubmitted)
                <div class="form-footer">
                    <button type="reset" form="mainForm" class="clear-btn">
                        <i class="fas fa-redo"></i> Clear
                    </button>
                    <button type="submit" form="mainForm" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit
                    </button>
                </div>
                @endif {{-- end footer hide --}}
            </div>

            <!-- Footer Text -->
            <div class="text-center mt-6 text-gray-500 text-xs">
                <p>Powered by <strong>VLA-Softwares</strong></p>
            </div>
        </div>
    </div>

    <script>
        // Update progress bar as user fills form
        const form = document.getElementById('mainForm');
        const inputs = form.querySelectorAll('input, textarea, select');
        const progressBar = document.querySelector('.progress-fill');

        function updateProgress() {
            let filled = 0;
            inputs.forEach(input => {
                if (input.type === 'checkbox' || input.type === 'radio') {
                    if (input.checked) filled++;
                } else if (input.value.trim() !== '') {
                    filled++;
                }
            });
            const percentage = (filled / inputs.length) * 100;
            progressBar.style.width = percentage + '%';
        }

        inputs.forEach(input => {
            input.addEventListener('change', updateProgress);
            input.addEventListener('input', updateProgress);
        });

        // Initial progress update
        updateProgress();
    </script>
</body>
</html>
