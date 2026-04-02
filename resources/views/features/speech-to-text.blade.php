@extends('layouts.app')

@section('content')
<div style="padding: 40px 20px;">
    <div style="max-width: 1000px; margin: 0 auto;">

        <!-- Header -->
        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px;">
            <h1 style="margin: 0 0 6px 0; font-size: 20px; font-weight: 700;">
                <i class="fas fa-microphone" style="margin-right: 10px;"></i>Speech to Text
            </h1>
            <p style="margin: 0; opacity: 0.9; font-size: 13px;">Convert audio to text with high accuracy</p>
        </div>

        @if(session('error'))
        <div style="background:#fee2e2; border-left:4px solid #dc2626; color:#991b1b; padding:16px 20px; border-radius:8px; margin-bottom:20px; font-size:13px;">
            <i class="fas fa-exclamation-circle" style="margin-right:8px;"></i> {{ session('error') }}
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.api.index') }}" style="margin-left:12px; color:#dc2626; font-weight:700; text-decoration:underline;">Configure API →</a>
            @endif
        </div>
        @endif

        @if(session('success'))
        <div style="background:#d1fae5; border-left:4px solid #10b981; color:#065f46; padding:16px 20px; border-radius:8px; margin-bottom:20px; font-size:13px;">
            <i class="fas fa-check-circle" style="margin-right:8px;"></i> {{ session('success') }}
        </div>
        @endif

        @php
            $googleKey = env('GOOGLE_CLOUD_SPEECH_KEY');
            $azureKey  = env('AZURE_SPEECH_KEY');
            $apiConfigured = (!empty($googleKey) && $googleKey !== '<access_key>') || (!empty($azureKey) && $azureKey !== '<access_key>');
        @endphp

        @if(!$apiConfigured)
        <div style="background:#fef3c7; border-left:4px solid #f59e0b; color:#92400e; padding:16px 20px; border-radius:8px; margin-bottom:24px; font-size:13px;">
            <i class="fas fa-exclamation-triangle" style="margin-right:8px;"></i>
            <strong>API Not Configured:</strong> Speech-to-text requires Google Cloud Speech or Azure Speech API key.
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.api.index') }}" style="margin-left:8px; color:#92400e; font-weight:700; text-decoration:underline;">Configure Now →</a>
            @else
                Please contact your administrator to configure the API.
            @endif
        </div>
        @endif

        <!-- Info Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: linear-gradient(135deg, #10b981, #059669); border-radius: 12px; padding: 20px; color: white;">
                <i class="fas fa-headphones" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; font-size: 16px;">Multiple Formats</h3>
                <p style="margin: 0; font-size: 13px; opacity: 0.9;">MP3, WAV, OGG, FLAC, AAC, M4A, WebM</p>
            </div>
            <div style="background: linear-gradient(135deg, #059669, #047857); border-radius: 12px; padding: 20px; color: white;">
                <i class="fas fa-globe" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; font-size: 16px;">20+ Languages</h3>
                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Auto-detect or select language</p>
            </div>
            <div style="background: linear-gradient(135deg, #047857, #065f46); border-radius: 12px; padding: 20px; color: white;">
                <i class="fas fa-check-circle" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                <h3 style="margin: 0 0 8px 0; font-size: 16px;">High Accuracy</h3>
                <p style="margin: 0; font-size: 13px; opacity: 0.9;">85-95% accuracy with confidence scores</p>
            </div>
        </div>

        <!-- Main Form -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <form method="POST" action="{{ route('stt.transcribe') }}" enctype="multipart/form-data">
                @csrf

                <!-- Audio Upload -->
                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 15px; font-weight: 600; color: #333;">Upload Audio File</label>
                    <div style="border: 2px dashed #10b981; border-radius: 8px; padding: 40px; text-align: center; cursor: pointer; transition: all 0.2s; background: #f0fdf4;"
                         onclick="document.getElementById('audio-upload').click();"
                         ondrop="handleDrop(event)"
                         ondragover="event.preventDefault(); this.style.borderColor='#059669'; this.style.background='#dcfce7';"
                         ondragleave="this.style.borderColor='#10b981'; this.style.background='#f0fdf4';">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #10b981; margin-bottom: 15px; display: block;"></i>
                        <p style="margin: 0 0 5px 0; color: #333; font-weight: 600; font-size: 16px;">Click to upload or drag and drop</p>
                        <p style="margin: 0; color: #999; font-size: 13px;">MP3, WAV, OGG, FLAC, AAC, M4A, WebM (max 100MB)</p>
                    </div>
                    <input type="file" id="audio-upload" name="audio" accept="audio/*" style="display: none;" onchange="updateFileName(this)" required>
                    <small id="file-info" style="color: #059669; display: block; margin-top: 8px; font-weight: 600;"></small>
                </div>

                <!-- Language Selection -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Language</label>
                        <select name="language" style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px; outline: none;" onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='#e5e5e5'">
                            @foreach($languages as $code => $name)
                                <option value="{{ $code }}" {{ $code === 'en-US' ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label style="display: flex; align-items: center; margin-top: 32px; cursor: pointer;">
                            <input type="checkbox" name="auto_detect" value="1" style="margin-right: 10px; cursor: pointer; accent-color: #10b981;">
                            <span style="color: #333; font-weight: 500;">Auto-detect language</span>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" style="width: 100%; padding: 14px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(16,185,129,0.35)'" onmouseout="this.style.transform='none'; this.style.boxShadow='none'">
                    <i class="fas fa-microphone"></i> Transcribe Audio
                </button>
            </form>
        </div>

        <!-- Recent Transcriptions -->
        @if($recentTranscriptions->count() > 0)
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Recent Transcriptions</h3>
            <div style="display: grid; gap: 15px;">
                @foreach($recentTranscriptions as $transcription)
                <div style="border: 1px solid #e5e5e5; border-radius: 8px; padding: 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;"
                     onmouseover="this.style.background='#f0fdf4'; this.style.borderColor='#10b981';"
                     onmouseout="this.style.background='white'; this.style.borderColor='#e5e5e5';">
                    <div style="flex: 1;">
                        <p style="margin: 0 0 5px 0; color: #333; font-weight: 600;">{{ $transcription->file_name }}</p>
                        <p style="margin: 0; color: #999; font-size: 13px;">
                            {{ $transcription->word_count }} words • {{ $transcription->formatted_duration }} • {{ $transcription->language }}
                        </p>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('stt.show', $transcription) }}" style="padding: 8px 12px; background: #10b981; color: white; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">View</a>
                        <a href="{{ route('stt.export', $transcription) }}" style="padding: 8px 12px; background: #059669; color: white; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">Export</a>
                    </div>
                </div>
                @endforeach
            </div>
            <a href="{{ route('stt.history') }}" style="display: inline-block; margin-top: 15px; color: #10b981; text-decoration: none; font-weight: 600;">View all transcriptions →</a>
        </div>
        @endif

        <!-- Features -->
        <div style="background: #f0fdf4; border-radius: 12px; padding: 30px; margin-top: 30px;">
            <h3 style="margin-top: 0; color: #333;">Features</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #059669;"><i class="fas fa-server" style="margin-right: 6px;"></i>Multiple Providers</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Google Cloud, Azure, or Python ML - automatic fallback</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #059669;"><i class="fas fa-language" style="margin-right: 6px;"></i>Language Detection</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Auto-detect language or manually select from 20+ options</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #059669;"><i class="fas fa-clock" style="margin-right: 6px;"></i>Word-Level Timing</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Get precise timing for each word in the transcript</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #059669;"><i class="fas fa-chart-bar" style="margin-right: 6px;"></i>Confidence Scores</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">See how confident the system is about each word</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #059669;"><i class="fas fa-edit" style="margin-right: 6px;"></i>Edit & Save</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Edit transcriptions and save them for later</p>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #059669;"><i class="fas fa-download" style="margin-right: 6px;"></i>Export Options</h4>
                    <p style="margin: 0; color: #666; font-size: 14px;">Download as TXT or copy to clipboard</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateFileName(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
        document.getElementById('file-info').textContent = `✓ Selected: ${file.name} (${sizeMB} MB)`;
    }
}

function handleDrop(event) {
    event.preventDefault();
    event.stopPropagation();
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('audio-upload').files = files;
        updateFileName(document.getElementById('audio-upload'));
    }
}
</script>
@endsection
