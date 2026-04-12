@extends('layouts.app')
@section('title', 'Edit Transcription - IntegrityScan')
@section('content')
<div style="padding: 40px 20px;">
<div style="max-width: 900px; margin: 0 auto;">

    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h1 style="margin: 0 0 6px 0; font-size: 22px; font-weight: 700;"><i class="fas fa-edit" style="margin-right: 10px;"></i>Edit Transcription</h1>
            <p style="margin: 0; opacity: 0.9; font-size: 13px;">{{ $transcription->metadata['file_name'] ?? 'Audio Recording' }}</p>
        </div>
        <a href="{{ route('stt.show', $transcription) }}" style="padding: 9px 16px; background: rgba(255,255,255,0.2); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; border: 1px solid rgba(255,255,255,0.3);">
            <i class="fas fa-arrow-left" style="margin-right: 6px;"></i>Back
        </a>
    </div>

    @if($errors->any())
    <div style="background:#fee2e2; border-left:4px solid #dc2626; color:#991b1b; padding:14px 18px; border-radius:8px; margin-bottom:20px; font-size:13px;">
        <i class="fas fa-exclamation-circle" style="margin-right:8px;"></i>{{ $errors->first() }}
    </div>
    @endif

    <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">

        <!-- Toolbar -->
        <div style="display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap;">
            <button onclick="formatText('upper')" style="padding: 7px 12px; background: #f3f4f6; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 12px; cursor: pointer; font-weight: 600;">AA Upper</button>
            <button onclick="formatText('lower')" style="padding: 7px 12px; background: #f3f4f6; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 12px; cursor: pointer; font-weight: 600;">aa Lower</button>
            <button onclick="formatText('sentence')" style="padding: 7px 12px; background: #f3f4f6; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 12px; cursor: pointer; font-weight: 600;">Aa Sentence</button>
            <button onclick="formatText('trim')" style="padding: 7px 12px; background: #f3f4f6; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 12px; cursor: pointer; font-weight: 600;">Trim Spaces</button>
            <button onclick="copyText()" style="padding: 7px 12px; background: #d1fae5; border: 1px solid #a7f3d0; border-radius: 6px; font-size: 12px; cursor: pointer; font-weight: 600; color: #065f46;">
                <i class="fas fa-copy" style="margin-right: 4px;"></i>Copy
            </button>
            <span id="word-count" style="padding: 7px 12px; background: #f0fdf4; border: 1px solid #a7f3d0; border-radius: 6px; font-size: 12px; color: #065f46; font-weight: 600; margin-left: auto;">
                {{ $transcription->word_count }} words
            </span>
        </div>

        <form method="POST" action="{{ route('stt.update', $transcription) }}">
            @csrf @method('PUT')

            <textarea
                id="transcript-editor"
                name="transcript"
                oninput="updateWordCount(this)"
                style="width: 100%; min-height: 400px; padding: 16px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px; line-height: 1.8; color: #333; resize: vertical; font-family: 'Segoe UI', sans-serif; box-sizing: border-box; outline: none;"
                onfocus="this.style.borderColor='#10b981'"
                onblur="this.style.borderColor='#e5e5e5'"
                required
                minlength="10"
            >{{ old('transcript', $transcription->transcript) }}</textarea>

            <div style="display: flex; gap: 12px; margin-top: 20px; flex-wrap: wrap;">
                <button type="submit" style="padding: 12px 24px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer;">
                    <i class="fas fa-save" style="margin-right: 8px;"></i>Save Changes
                </button>
                <a href="{{ route('stt.show', $transcription) }}" style="padding: 12px 24px; background: #f3f4f6; color: #333; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; border: 1px solid #e5e5e5;">
                    Cancel
                </a>
                <a href="{{ route('stt.export', $transcription) }}" style="padding: 12px 24px; background: #e0e7ff; color: #3730a3; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; margin-left: auto;">
                    <i class="fas fa-download" style="margin-right: 8px;"></i>Export as TXT
                </a>
            </div>
        </form>
    </div>

    <!-- Original info -->
    <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 16px; font-size: 13px; color: #92400e;">
        <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
        Original transcription: <strong>{{ number_format($transcription->word_count) }} words</strong> •
        Language: <strong>{{ $transcription->language }}</strong> •
        Provider: <strong>{{ ucfirst($transcription->provider ?? 'unknown') }}</strong> •
        Created: <strong>{{ $transcription->created_at->format('M j, Y') }}</strong>
    </div>

</div>
</div>

<script>
function updateWordCount(textarea) {
    const words = textarea.value.trim().split(/\s+/).filter(w => w.length > 0);
    document.getElementById('word-count').textContent = words.length + ' words';
}

function formatText(type) {
    const ta = document.getElementById('transcript-editor');
    let text = ta.value;
    switch(type) {
        case 'upper':    ta.value = text.toUpperCase(); break;
        case 'lower':    ta.value = text.toLowerCase(); break;
        case 'sentence': ta.value = text.toLowerCase().replace(/(^\s*\w|[.!?]\s+\w)/g, c => c.toUpperCase()); break;
        case 'trim':     ta.value = text.replace(/\s+/g, ' ').replace(/\n\s+/g, '\n').trim(); break;
    }
    updateWordCount(ta);
}

function copyText() {
    const text = document.getElementById('transcript-editor').value;
    navigator.clipboard.writeText(text).then(() => {
        const btn = event.target.closest('button');
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check" style="margin-right:4px;"></i>Copied!';
        setTimeout(() => { btn.innerHTML = orig; }, 2000);
    });
}
</script>
@endsection
