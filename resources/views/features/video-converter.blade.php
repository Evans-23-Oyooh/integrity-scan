@extends('layouts.app')
@section('title', 'Video to Audio Converter - IntegrityScan')
@section('content')
<style>
    .tool-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px; }
    .tool-header h1 { margin: 0 0 6px 0; font-size: 20px; font-weight: 700; }
    .tool-header p { margin: 0; opacity: 0.9; font-size: 13px; }
    .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .section-label { font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; }
    .upload-area { border: 2px dashed #10b981; border-radius: 10px; padding: 40px 24px; text-align: center; background: #f0fdf4; cursor: pointer; transition: all 0.2s; }
    .upload-area:hover, .upload-area.drag { background: #dcfce7; border-color: #059669; }
    .format-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; }
    .format-card { border: 2px solid #e5e5e5; border-radius: 10px; padding: 14px 10px; text-align: center; cursor: pointer; transition: all 0.2s; }
    .format-card:hover { border-color: #10b981; background: #f0fdf4; }
    .format-card.selected { border-color: #10b981; background: #f0fdf4; }
    .format-card .fmt { font-size: 18px; font-weight: 800; color: #10b981; }
    .format-card .fmt-desc { font-size: 11px; color: #888; margin-top: 3px; }
    .quality-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; }
    .quality-card { border: 2px solid #e5e5e5; border-radius: 10px; padding: 12px; text-align: center; cursor: pointer; transition: all 0.2s; }
    .quality-card:hover { border-color: #10b981; }
    .quality-card.selected { border-color: #10b981; background: #f0fdf4; }
    .quality-card .qlabel { font-weight: 700; font-size: 13px; color: #1a1a1a; }
    .quality-card .qdesc { font-size: 11px; color: #888; margin-top: 2px; }
    .btn-convert { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 14px 32px; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; width: 100%; transition: all 0.2s; }
    .btn-convert:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.35); }
    .btn-convert:disabled { opacity: 0.6; transform: none; cursor: not-allowed; }
    .info-row { display: flex; align-items: center; gap: 10px; padding: 9px 12px; background: #f9fafb; border-radius: 8px; margin-bottom: 6px; font-size: 12px; color: #555; }
    .info-row i { color: #10b981; width: 16px; }
    .file-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 14px; }
    .meta-box { background: #f0fdf4; border-radius: 8px; padding: 10px 14px; font-size: 12px; }
    .meta-box .meta-label { color: #888; margin-bottom: 2px; }
    .meta-box .meta-val { font-weight: 700; color: #059669; font-size: 14px; }
    .progress-bar { height: 6px; background: #e5e5e5; border-radius: 4px; overflow: hidden; margin-top: 10px; display: none; }
    .progress-fill { height: 100%; background: linear-gradient(90deg, #10b981, #059669); border-radius: 4px; animation: progress 3s ease-in-out forwards; }
    @keyframes progress { from { width: 0%; } to { width: 90%; } }
    @media(max-width:768px) { .format-grid { grid-template-columns: repeat(2,1fr); } .layout-grid { grid-template-columns: 1fr !important; } }
</style>

<div style="max-width: 960px; margin: 0 auto; padding: 20px;">
    <div class="tool-header">
        <h1><i class="fas fa-film" style="margin-right: 10px;"></i>Video to Audio Converter</h1>
        <p>Extract audio from any video file — MP4, AVI, MOV, MKV, WEBM and more · Output: MP3, WAV, AAC, OGG, FLAC, M4A</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 24px;" class="layout-grid">

        {{-- LEFT --}}
        <div>
            <div class="card">
                <div class="section-label">Upload Video</div>
                <div class="upload-area" id="uploadArea" onclick="document.getElementById('videoInput').click()">
                    <i class="fas fa-film" style="font-size: 40px; color: #10b981; margin-bottom: 12px; display: block;"></i>
                    <div style="font-weight: 700; font-size: 15px; color: #1a1a1a;">Click or drag & drop your video</div>
                    <div style="font-size: 12px; color: #888; margin-top: 8px;">MP4, AVI, MOV, MKV, WEBM, FLV, WMV, 3GP — Max 200MB</div>
                </div>
                <input type="file" id="videoInput" accept=".mp4,.avi,.mov,.mkv,.webm,.flv,.wmv,.3gp,.mpeg,.mpg" style="display:none;">

                <div id="fileInfo" style="display:none; margin-top: 14px;">
                    <div style="padding: 12px 16px; background: #f0fdf4; border-radius: 8px; font-size: 13px; color: #059669; font-weight: 600;">
                        <i class="fas fa-check-circle"></i> <span id="fileName"></span>
                    </div>
                    <div class="file-meta">
                        <div class="meta-box"><div class="meta-label">File Size</div><div class="meta-val" id="fileSize">—</div></div>
                        <div class="meta-box"><div class="meta-label">Format</div><div class="meta-val" id="fileExt">—</div></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="section-label">Output Audio Format</div>
                <div class="format-grid">
                    <div class="format-card selected" onclick="selectFormat('mp3', this)">
                        <div class="fmt">MP3</div>
                        <div class="fmt-desc">Universal · Small</div>
                    </div>
                    <div class="format-card" onclick="selectFormat('wav', this)">
                        <div class="fmt">WAV</div>
                        <div class="fmt-desc">Lossless · Large</div>
                    </div>
                    <div class="format-card" onclick="selectFormat('aac', this)">
                        <div class="fmt">AAC</div>
                        <div class="fmt-desc">Apple · Efficient</div>
                    </div>
                    <div class="format-card" onclick="selectFormat('ogg', this)">
                        <div class="fmt">OGG</div>
                        <div class="fmt-desc">Open · Web</div>
                    </div>
                    <div class="format-card" onclick="selectFormat('flac', this)">
                        <div class="fmt">FLAC</div>
                        <div class="fmt-desc">Lossless · HQ</div>
                    </div>
                    <div class="format-card" onclick="selectFormat('m4a', this)">
                        <div class="fmt">M4A</div>
                        <div class="fmt-desc">iTunes · Mobile</div>
                    </div>
                </div>

                <div class="section-label">Audio Quality</div>
                <div class="quality-grid">
                    <div class="quality-card" onclick="selectQuality('low', this)">
                        <div class="qlabel">🔉 Low</div>
                        <div class="qdesc">Smaller file<br>~96 kbps</div>
                    </div>
                    <div class="quality-card selected" onclick="selectQuality('medium', this)">
                        <div class="qlabel">🔊 Medium</div>
                        <div class="qdesc">Balanced<br>~128 kbps</div>
                    </div>
                    <div class="quality-card" onclick="selectQuality('high', this)">
                        <div class="qlabel">🎵 High</div>
                        <div class="qdesc">Best quality<br>~256 kbps</div>
                    </div>
                </div>

                <button type="button" id="convertBtn" class="btn-convert" onclick="submitConversion()">
                    <i class="fas fa-music" style="margin-right: 8px;"></i>Extract Audio
                </button>
                <div class="progress-bar" id="progressBar"><div class="progress-fill"></div></div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div>
            <div class="card">
                <div class="section-label">Conversion Summary</div>
                <div style="padding: 16px; background: #f0fdf4; border-radius: 10px; margin-bottom: 16px;">
                    <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                        <div style="width:44px;height:44px;background:#10b981;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-film" style="color:white;font-size:18px;"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#888;">Input</div>
                            <div style="font-weight:700;font-size:14px;color:#1a1a1a;">Video File</div>
                        </div>
                    </div>
                    <div style="text-align:center; color:#10b981; font-size:20px; margin-bottom:12px;"><i class="fas fa-arrow-down"></i></div>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:44px;height:44px;background:#059669;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-music" style="color:white;font-size:18px;"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#888;">Output</div>
                            <div style="font-weight:700;font-size:14px;color:#1a1a1a;text-transform:uppercase;" id="outputLabel">MP3 Audio</div>
                        </div>
                    </div>
                </div>

                <div style="font-size:13px;color:#555;line-height:1.6;">
                    <strong>Selected:</strong> <span id="summaryFormat" style="color:#10b981;font-weight:700;">MP3</span> ·
                    <span id="summaryQuality" style="color:#555;">Medium quality</span>
                </div>
            </div>

            <div class="card">
                <div class="section-label">Supported Input Formats</div>
                @foreach(['MP4','AVI','MOV','MKV','WEBM','FLV','WMV','3GP','MPEG'] as $fmt)
                    <span style="display:inline-block;background:#d1fae5;color:#059669;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;margin:3px;">{{ $fmt }}</span>
                @endforeach
            </div>

            <div class="card">
                <div class="section-label">How It Works</div>
                <div class="info-row"><i class="fas fa-upload"></i> Upload your video file (up to 200MB)</div>
                <div class="info-row"><i class="fas fa-music"></i> Choose output audio format</div>
                <div class="info-row"><i class="fas fa-sliders-h"></i> Set audio quality preference</div>
                <div class="info-row"><i class="fas fa-cog"></i> FFmpeg extracts audio track server-side</div>
                <div class="info-row"><i class="fas fa-download"></i> Audio file downloads automatically</div>
                <div style="margin-top:12px;padding:12px;background:#fef3c7;border-radius:8px;font-size:12px;color:#92400e;">
                    <i class="fas fa-clock"></i> Large files may take 30–60 seconds to process. Please wait after clicking Extract Audio.
                </div>
                <div style="margin-top:8px;padding:12px;background:#f0fdf4;border-radius:8px;font-size:12px;color:#166534;">
                    <i class="fas fa-shield-alt"></i> Video files are deleted immediately after conversion. Audio is never stored.
                </div>
            </div>
        </div>
    </div>
</div>

<form id="hiddenForm" method="POST" action="{{ route('video.convert') }}" enctype="multipart/form-data" style="display:none;">
    @csrf
    <input type="hidden" name="format" id="hFormat" value="mp3">
    <input type="hidden" name="quality" id="hQuality" value="medium">
    <input type="file" name="video" id="hVideo">
</form>

@section('scripts')
<script>
let selectedFormat  = 'mp3';
let selectedQuality = 'medium';

const formatLabels = { mp3:'MP3 Audio', wav:'WAV Audio', aac:'AAC Audio', ogg:'OGG Audio', flac:'FLAC Audio', m4a:'M4A Audio' };

function selectFormat(fmt, el) {
    document.querySelectorAll('.format-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    selectedFormat = fmt;
    document.getElementById('outputLabel').textContent  = formatLabels[fmt];
    document.getElementById('summaryFormat').textContent = fmt.toUpperCase();
}

function selectQuality(q, el) {
    document.querySelectorAll('.quality-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    selectedQuality = q;
    document.getElementById('summaryQuality').textContent = q.charAt(0).toUpperCase() + q.slice(1) + ' quality';
}

document.getElementById('videoInput').addEventListener('change', function() {
    if (!this.files.length) return;
    const file = this.files[0];
    const sizeMB = (file.size / (1024 * 1024)).toFixed(1);
    const ext    = file.name.split('.').pop().toUpperCase();
    document.getElementById('fileName').textContent = file.name;
    document.getElementById('fileSize').textContent = sizeMB + ' MB';
    document.getElementById('fileExt').textContent  = ext;
    document.getElementById('fileInfo').style.display = 'block';
});

const uploadArea = document.getElementById('uploadArea');
uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.classList.add('drag'); });
uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('drag'));
uploadArea.addEventListener('drop', e => {
    e.preventDefault();
    uploadArea.classList.remove('drag');
    document.getElementById('videoInput').files = e.dataTransfer.files;
    document.getElementById('videoInput').dispatchEvent(new Event('change'));
});

function submitConversion() {
    const videoInput = document.getElementById('videoInput');
    if (!videoInput.files.length) { alert('Please upload a video file first.'); return; }

    const dt = new DataTransfer();
    dt.items.add(videoInput.files[0]);
    document.getElementById('hVideo').files   = dt.files;
    document.getElementById('hFormat').value  = selectedFormat;
    document.getElementById('hQuality').value = selectedQuality;

    const btn = document.getElementById('convertBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:8px;"></i>Extracting Audio...';
    document.getElementById('progressBar').style.display = 'block';

    document.getElementById('hiddenForm').submit();

    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-music" style="margin-right:8px;"></i>Extract Audio';
        document.getElementById('progressBar').style.display = 'none';
    }, 90000);
}
</script>
@endsection
@endsection
