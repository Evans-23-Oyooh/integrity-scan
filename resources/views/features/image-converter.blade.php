@extends('layouts.app')
@section('title', 'Image Converter - IntegrityScan')
@section('content')
<style>
    .tool-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px; }
    .tool-header h1 { margin: 0 0 6px 0; font-size: 20px; font-weight: 700; }
    .tool-header p { margin: 0; opacity: 0.9; font-size: 13px; }
    .card { background: white; border-radius: 12px; padding: 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 24px; }
    .form-label { font-weight: 600; font-size: 13px; color: #1a1a1a; margin-bottom: 8px; display: block; }
    .form-control, .form-select { width: 100%; padding: 10px 14px; border: 1px solid #e5e5e5; border-radius: 8px; font-size: 13px; }
    .form-control:focus, .form-select:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.1); }
    .btn-convert { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 12px 32px; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; width: 100%; transition: all 0.2s; }
    .btn-convert:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.35); }
    .btn-convert:disabled { opacity: 0.6; transform: none; cursor: not-allowed; }
    .upload-area { border: 2px dashed #10b981; border-radius: 10px; padding: 36px; text-align: center; background: #f0fdf4; cursor: pointer; transition: all 0.2s; }
    .upload-area:hover { background: #dcfce7; }
    .preview-box { border-radius: 10px; overflow: hidden; background: #f9fafb; border: 1px solid #e5e5e5; text-align: center; padding: 16px; min-height: 200px; display: flex; align-items: center; justify-content: center; }
    .preview-box img { max-width: 100%; max-height: 300px; border-radius: 8px; }
    .option-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .badge-feature { display: inline-block; background: #d1fae5; color: #059669; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; margin: 3px; }
    .section-label { font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
    @media(max-width:768px) { .option-grid { grid-template-columns: 1fr; } }
</style>

<div style="max-width: 960px; margin: 0 auto; padding: 20px;">
    <div class="tool-header">
        <h1><i class="fas fa-image" style="margin-right: 10px;"></i>Image Converter & Editor</h1>
        <p>Convert, resize, compress, watermark and transform images — JPG, PNG, WEBP, GIF supported</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        {{-- Left: Form --}}
        <div>
            <div class="card">
                <div class="section-label">Upload Image</div>
                <div class="upload-area" id="uploadArea" onclick="document.getElementById('imageInput').click()">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 36px; color: #10b981; margin-bottom: 12px; display: block;"></i>
                    <div style="font-weight: 600; font-size: 14px; color: #1a1a1a;">Click or drag & drop</div>
                    <div style="font-size: 12px; color: #666; margin-top: 6px;">JPG, PNG, WEBP, GIF, BMP — Max 10MB</div>
                </div>
                <input type="file" id="imageInput" accept=".jpg,.jpeg,.png,.gif,.webp,.bmp" style="display:none;">
                <div id="fileInfo" style="display:none; margin-top: 12px; padding: 10px 14px; background: #d1fae5; border-radius: 8px; font-size: 13px; color: #059669;">
                    <i class="fas fa-check-circle"></i> <span id="fileName"></span>
                </div>
            </div>

            <div class="card">
                <div class="section-label">Action</div>
                <select id="actionSelect" class="form-select" style="margin-bottom: 20px;">
                    <option value="convert">🔄 Convert Format</option>
                    <option value="resize">📐 Resize Image</option>
                    <option value="compress">🗜️ Compress Image</option>
                    <option value="grayscale">⬛ Grayscale</option>
                    <option value="flip">↕️ Flip Vertical</option>
                    <option value="rotate">🔃 Rotate</option>
                    <option value="watermark">💧 Add Watermark</option>
                </select>

                {{-- Convert options --}}
                <div id="opt-convert" class="action-opts">
                    <label class="form-label">Output Format</label>
                    <select name="format" class="form-select format-select">
                        <option value="jpg">JPG</option>
                        <option value="png">PNG</option>
                        <option value="webp">WEBP</option>
                        <option value="gif">GIF</option>
                    </select>
                </div>

                {{-- Resize options --}}
                <div id="opt-resize" class="action-opts" style="display:none;">
                    <div class="option-grid">
                        <div><label class="form-label">Width (px)</label><input type="number" name="width" class="form-control" placeholder="e.g. 800" min="1" max="5000"></div>
                        <div><label class="form-label">Height (px)</label><input type="number" name="height" class="form-control" placeholder="e.g. 600" min="1" max="5000"></div>
                    </div>
                    <small style="color:#666; font-size:12px; margin-top:8px; display:block;">Leave one blank to maintain aspect ratio</small>
                    <div style="margin-top: 14px;"><label class="form-label">Output Format</label><select name="format" class="form-select format-select"><option value="jpg">JPG</option><option value="png">PNG</option><option value="webp">WEBP</option></select></div>
                </div>

                {{-- Compress options --}}
                <div id="opt-compress" class="action-opts" style="display:none;">
                    <label class="form-label">Quality: <span id="qualityVal">75</span>%</label>
                    <input type="range" name="quality" min="1" max="100" value="75" class="form-control" style="padding: 4px;" oninput="document.getElementById('qualityVal').textContent=this.value">
                    <div style="margin-top: 14px;"><label class="form-label">Output Format</label><select name="format" class="form-select format-select"><option value="jpg">JPG</option><option value="png">PNG</option><option value="webp">WEBP</option></select></div>
                </div>

                {{-- Grayscale --}}
                <div id="opt-grayscale" class="action-opts" style="display:none;">
                    <div style="padding: 14px; background: #f9fafb; border-radius: 8px; font-size: 13px; color: #666;"><i class="fas fa-info-circle"></i> Converts image to black & white grayscale.</div>
                    <div style="margin-top: 14px;"><label class="form-label">Output Format</label><select name="format" class="form-select format-select"><option value="jpg">JPG</option><option value="png">PNG</option></select></div>
                </div>

                {{-- Flip --}}
                <div id="opt-flip" class="action-opts" style="display:none;">
                    <div style="padding: 14px; background: #f9fafb; border-radius: 8px; font-size: 13px; color: #666;"><i class="fas fa-info-circle"></i> Flips the image vertically.</div>
                    <div style="margin-top: 14px;"><label class="form-label">Output Format</label><select name="format" class="form-select format-select"><option value="jpg">JPG</option><option value="png">PNG</option></select></div>
                </div>

                {{-- Rotate --}}
                <div id="opt-rotate" class="action-opts" style="display:none;">
                    <label class="form-label">Rotation Angle</label>
                    <select name="angle" class="form-select">
                        <option value="90">90° Clockwise</option>
                        <option value="180">180°</option>
                        <option value="270">270° Clockwise</option>
                    </select>
                    <div style="margin-top: 14px;"><label class="form-label">Output Format</label><select name="format" class="form-select format-select"><option value="jpg">JPG</option><option value="png">PNG</option></select></div>
                </div>

                {{-- Watermark --}}
                <div id="opt-watermark" class="action-opts" style="display:none;">
                    <label class="form-label">Watermark Text</label>
                    <input type="text" name="watermark" class="form-control" placeholder="e.g. © IntegrityScan 2025" maxlength="100">
                    <div style="margin-top: 14px;"><label class="form-label">Output Format</label><select name="format" class="form-select format-select"><option value="jpg">JPG</option><option value="png">PNG</option></select></div>
                </div>

                <button type="button" id="convertBtn" class="btn-convert" style="margin-top: 20px;" onclick="submitConversion()">
                    <i class="fas fa-magic" style="margin-right: 8px;"></i>Convert / Process
                </button>
            </div>
        </div>

        {{-- Right: Preview + Info --}}
        <div>
            <div class="card">
                <div class="section-label">Preview</div>
                <div class="preview-box" id="previewBox">
                    <div style="color: #999; font-size: 13px;"><i class="fas fa-image" style="font-size: 40px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>Upload an image to preview</div>
                </div>
                <div id="imgMeta" style="display:none; margin-top: 14px; font-size: 12px; color: #666; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;"></div>
            </div>

            <div class="card">
                <div class="section-label">Supported Features</div>
                <span class="badge-feature">JPG → PNG</span>
                <span class="badge-feature">PNG → WEBP</span>
                <span class="badge-feature">Any → JPG</span>
                <span class="badge-feature">Resize</span>
                <span class="badge-feature">Compress</span>
                <span class="badge-feature">Grayscale</span>
                <span class="badge-feature">Flip</span>
                <span class="badge-feature">Rotate</span>
                <span class="badge-feature">Watermark</span>
                <span class="badge-feature">WEBP Support</span>
            </div>
        </div>
    </div>
</div>

<form id="hiddenForm" method="POST" action="{{ route('image.convert') }}" enctype="multipart/form-data" style="display:none;">
    @csrf
    <input type="hidden" name="action" id="hAction">
    <input type="hidden" name="format" id="hFormat">
    <input type="hidden" name="width" id="hWidth">
    <input type="hidden" name="height" id="hHeight">
    <input type="hidden" name="quality" id="hQuality">
    <input type="hidden" name="watermark" id="hWatermark">
    <input type="hidden" name="angle" id="hAngle">
    <input type="file" name="image" id="hImage">
</form>

@section('scripts')
<script>
const actionSelect = document.getElementById('actionSelect');

actionSelect.addEventListener('change', function() {
    document.querySelectorAll('.action-opts').forEach(el => el.style.display = 'none');
    document.getElementById('opt-' + this.value).style.display = 'block';
});

// File input
document.getElementById('imageInput').addEventListener('change', function() {
    if (!this.files.length) return;
    const file = this.files[0];
    document.getElementById('fileName').textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
    document.getElementById('fileInfo').style.display = 'block';

    const reader = new FileReader();
    reader.onload = e => {
        const img = new Image();
        img.onload = () => {
            document.getElementById('previewBox').innerHTML = `<img src="${e.target.result}" alt="preview">`;
            document.getElementById('imgMeta').style.display = 'grid';
            document.getElementById('imgMeta').innerHTML =
                `<div><strong>Width:</strong> ${img.width}px</div>
                 <div><strong>Height:</strong> ${img.height}px</div>
                 <div><strong>Size:</strong> ${(file.size/1024).toFixed(1)} KB</div>
                 <div><strong>Type:</strong> ${file.type}</div>`;
        };
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
});

// Drag & drop
const uploadArea = document.getElementById('uploadArea');
uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.style.background = '#f3e8ff'; });
uploadArea.addEventListener('dragleave', () => uploadArea.style.background = '#faf5ff');
uploadArea.addEventListener('drop', e => {
    e.preventDefault();
    uploadArea.style.background = '#faf5ff';
    document.getElementById('imageInput').files = e.dataTransfer.files;
    document.getElementById('imageInput').dispatchEvent(new Event('change'));
});

function submitConversion() {
    const imgInput = document.getElementById('imageInput');
    if (!imgInput.files.length) { alert('Please upload an image first.'); return; }

    const action  = actionSelect.value;
    const optDiv  = document.getElementById('opt-' + action);

    // Gather values from visible option panel
    const format    = optDiv.querySelector('.format-select')?.value || 'jpg';
    const width     = optDiv.querySelector('[name=width]')?.value || '';
    const height    = optDiv.querySelector('[name=height]')?.value || '';
    const quality   = optDiv.querySelector('[name=quality]')?.value || '85';
    const watermark = optDiv.querySelector('[name=watermark]')?.value || '';
    const angle     = optDiv.querySelector('[name=angle]')?.value || '90';

    // Transfer file to hidden form
    const dt = new DataTransfer();
    dt.items.add(imgInput.files[0]);
    document.getElementById('hImage').files = dt.files;

    document.getElementById('hAction').value    = action;
    document.getElementById('hFormat').value    = format;
    document.getElementById('hWidth').value     = width;
    document.getElementById('hHeight').value    = height;
    document.getElementById('hQuality').value   = quality;
    document.getElementById('hWatermark').value = watermark;
    document.getElementById('hAngle').value     = angle;

    const btn = document.getElementById('convertBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:8px;"></i>Processing...';

    document.getElementById('hiddenForm').submit();

    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-magic" style="margin-right:8px;"></i>Convert / Process';
    }, 4000);
}
</script>
@endsection
@endsection
