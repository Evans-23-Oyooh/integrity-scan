@extends('layouts.app')
@section('title', 'Add Document - IntegrityScan')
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
    .form-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 30px; }
    .form-group { margin-bottom: 24px; }
    .form-label { display: block; margin-bottom: 10px; font-weight: 600; color: #1a1a1a; font-size: 13px; }
    .form-input { width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; }
    .form-input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .form-textarea { width: 100%; padding: 14px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; min-height: 300px; resize: vertical; font-family: 'Segoe UI', sans-serif; line-height: 1.6; }
    .form-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .file-upload-area {
        border: 2px dashed #e5e5e5;
        border-radius: 8px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: #f9fafb;
    }
    .file-upload-area:hover { border-color: #10b981; background: #f0fdf4; }
    .file-upload-area.dragover { border-color: #10b981; background: #f0fdf4; }
    .file-icon { font-size: 48px; color: #10b981; margin-bottom: 15px; }
    .file-info { margin-top: 15px; padding: 12px; background: #f0fdf4; border-radius: 8px; display: none; }
    .btn-submit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 14px 32px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.2s;
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3); }
    .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
    .alert-success { background: #f0fdf4; border-left: 4px solid #10b981; color: #065f46; }
    .alert-error { background: #fef2f2; border-left: 4px solid #dc2626; color: #991b1b; }
    .info-box {
        background: #f0fdf4;
        border-left: 4px solid #10b981;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .info-box h4 { font-size: 14px; margin: 0 0 10px 0; color: #1a1a1a; }
    .info-box ul { margin: 0; padding-left: 20px; font-size: 13px; color: #666; }
    .info-box li { margin-bottom: 5px; }
    .char-counter { font-size: 12px; color: #6b7280; text-align: right; margin-top: 5px; }
    .tab-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        border-bottom: 2px solid #e5e5e5;
    }
    .tab-btn {
        padding: 12px 24px;
        border: none;
        background: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        color: #6b7280;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        transition: all 0.2s;
    }
    .tab-btn.active { color: #10b981; border-bottom-color: #10b981; }
    .tab-content { display: none; }
    .tab-content.active { display: block; }
</style>

<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <div class="doc-header">
        <h1><i class="fas fa-file-upload" style="margin-right: 12px;"></i>Add Document</h1>
        <p>Upload or paste documents to add them to your database for plagiarism checking</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <ul style="margin: 10px 0 0 20px; padding: 0;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="form-card">
        <div class="info-box">
            <h4><i class="fas fa-info-circle"></i> Document Requirements</h4>
            <ul>
                <li><strong>Supported formats:</strong> TXT, PDF, DOC, DOCX</li>
                <li><strong>Maximum file size:</strong> 10MB</li>
                <li><strong>Minimum content:</strong> 10 characters</li>
                <li><strong>Duplicate detection:</strong> System checks for existing documents</li>
                <li><strong>Fingerprinting:</strong> SHA-256 hash generated for each document</li>
            </ul>
        </div>

        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" id="documentForm">
            @csrf

            <div class="form-group">
                <label class="form-label">Document Title *</label>
                <input type="text" name="title" class="form-input" placeholder="Enter document title..." required value="{{ old('title') }}">
            </div>

            <div class="tab-buttons">
                <button type="button" class="tab-btn active" onclick="switchTab('paste')">
                    <i class="fas fa-keyboard"></i> Paste Text
                </button>
                <button type="button" class="tab-btn" onclick="switchTab('upload')">
                    <i class="fas fa-upload"></i> Upload File
                </button>
            </div>

            <div id="pasteTab" class="tab-content active">
                <div class="form-group">
                    <label class="form-label">Document Content *</label>
                    <textarea name="content" id="contentArea" class="form-textarea" placeholder="Paste or type your document content here...">{{ old('content') }}</textarea>
                    <div class="char-counter" id="charCounter">0 characters</div>
                </div>
            </div>

            <div id="uploadTab" class="tab-content">
                <div class="form-group">
                    <label class="form-label">Upload Document File</label>
                    <div class="file-upload-area" id="fileUploadArea" onclick="document.getElementById('fileInput').click()">
                        <div class="file-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <h3 style="margin: 0 0 10px 0; font-size: 16px; color: #1a1a1a;">Drop file here or click to browse</h3>
                        <p style="margin: 0; font-size: 13px; color: #6b7280;">Supported: TXT, PDF, DOC, DOCX (Max 10MB)</p>
                    </div>
                    <input type="file" name="file" id="fileInput" accept=".txt,.pdf,.doc,.docx" style="display: none;">
                    <div class="file-info" id="fileInfo">
                        <i class="fas fa-file"></i> <span id="fileName"></span> (<span id="fileSize"></span>)
                        <button type="button" onclick="clearFile()" style="float: right; background: none; border: none; color: #dc2626; cursor: pointer;">
                            <i class="fas fa-times"></i> Remove
                        </button>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-save"></i> Add Document
                </button>
            </div>
        </form>
    </div>

    <div class="form-card">
        <h3 style="margin: 0 0 15px 0; font-size: 16px; color: #1a1a1a;">
            <i class="fas fa-lightbulb" style="color: #10b981;"></i> Tips
        </h3>
        <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #666; line-height: 1.8;">
            <li>Use descriptive titles to easily identify documents later</li>
            <li>Ensure content is clean and properly formatted</li>
            <li>PDF text extraction works best with text-based PDFs (not scanned images)</li>
            <li>System automatically detects and prevents duplicate documents</li>
            <li>Added documents can be used as reference for plagiarism checking</li>
        </ul>
    </div>
</div>

<script>
const contentArea = document.getElementById('contentArea');
const charCounter = document.getElementById('charCounter');
const fileInput = document.getElementById('fileInput');
const fileUploadArea = document.getElementById('fileUploadArea');
const fileInfo = document.getElementById('fileInfo');
const submitBtn = document.getElementById('submitBtn');

function switchTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    
    if (tab === 'paste') {
        document.querySelector('.tab-btn:first-child').classList.add('active');
        document.getElementById('pasteTab').classList.add('active');
        contentArea.required = true;
        fileInput.required = false;
        fileInput.value = '';
        fileInfo.style.display = 'none';
    } else {
        document.querySelector('.tab-btn:last-child').classList.add('active');
        document.getElementById('uploadTab').classList.add('active');
        contentArea.required = false;
        contentArea.value = '';
        fileInput.required = false;
    }
}

contentArea.addEventListener('input', function() {
    const length = this.value.length;
    charCounter.textContent = length + ' characters';
    
    if (length < 10 && length > 0) {
        charCounter.style.color = '#dc2626';
    } else if (length >= 10) {
        charCounter.style.color = '#10b981';
    } else {
        charCounter.style.color = '#6b7280';
    }
});

contentArea.dispatchEvent(new Event('input'));

fileInput.addEventListener('change', function() {
    if (this.files.length > 0) {
        const file = this.files[0];
        displayFileInfo(file);
    }
});

fileUploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('dragover');
});

fileUploadArea.addEventListener('dragleave', function() {
    this.classList.remove('dragover');
});

fileUploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        const allowedTypes = ['text/plain', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        const allowedExts  = ['.txt', '.pdf', '.doc', '.docx'];
        const nameOk = allowedExts.some(ext => file.name.toLowerCase().endsWith(ext));
        
        if (allowedTypes.includes(file.type) || nameOk) {
            fileInput.files = files;
            displayFileInfo(file);
        } else {
            alert('Please upload only TXT or PDF files.');
        }
    }
});

function displayFileInfo(file) {
    const fileName = file.name;
    const fileSize = (file.size / 1024).toFixed(2) + ' KB';
    
    document.getElementById('fileName').textContent = fileName;
    document.getElementById('fileSize').textContent = fileSize;
    fileInfo.style.display = 'block';
    
    if (file.size > 10 * 1024 * 1024) {
        alert('File size exceeds 10MB limit.');
        clearFile();
    }
}

function clearFile() {
    fileInput.value = '';
    fileInfo.style.display = 'none';
}

document.getElementById('documentForm').addEventListener('submit', function() {
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding Document...';
});
</script>

@endsection
