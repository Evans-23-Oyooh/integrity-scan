@extends('layouts.app')
@section('title', 'Transcription Detail - IntegrityScan')
@section('content')
<div style="padding: 40px 20px;">
<div style="max-width: 900px; margin: 0 auto;">

    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h1 style="margin: 0 0 6px 0; font-size: 22px; font-weight: 700;"><i class="fas fa-file-alt" style="margin-right: 10px;"></i>Transcription Detail</h1>
            <p style="margin: 0; opacity: 0.9; font-size: 13px;">{{ $transcription->metadata['file_name'] ?? 'Audio Recording' }}</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('stt.edit', $transcription) }}" style="padding: 9px 16px; background: rgba(255,255,255,0.2); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; border: 1px solid rgba(255,255,255,0.3);">
                <i class="fas fa-edit" style="margin-right: 6px;"></i>Edit
            </a>
            <a href="{{ route('stt.export', $transcription) }}" style="padding: 9px 16px; background: rgba(255,255,255,0.2); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; border: 1px solid rgba(255,255,255,0.3);">
                <i class="fas fa-download" style="margin-right: 6px;"></i>Export
            </a>
            <a href="{{ route('stt.history') }}" style="padding: 9px 16px; background: rgba(255,255,255,0.15); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px;">
                <i class="fas fa-arrow-left" style="margin-right: 6px;"></i>Back
            </a>
        </div>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5; border-left:4px solid #10b981; color:#065f46; padding:14px 18px; border-radius:8px; margin-bottom:20px; font-size:13px;">
        <i class="fas fa-check-circle" style="margin-right:8px;"></i>{{ session('success') }}
    </div>
    @endif

    <!-- Stats row -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 16px; margin-bottom: 24px;">
        @php
            $stats = [
                ['icon' => 'fas fa-font',       'label' => 'Words',      'value' => number_format($transcription->word_count)],
                ['icon' => 'fas fa-stopwatch',  'label' => 'Duration',   'value' => $transcription->duration ? gmdate('i:s', (int)$transcription->duration) : 'N/A'],
                ['icon' => 'fas fa-globe',      'label' => 'Language',   'value' => $transcription->language],
                ['icon' => 'fas fa-chart-bar',  'label' => 'Confidence', 'value' => $transcription->confidence ? $transcription->confidence . '%' : 'N/A'],
                ['icon' => 'fas fa-server',     'label' => 'Provider',   'value' => ucfirst($transcription->provider ?? 'unknown')],
            ];
        @endphp
        @foreach($stats as $s)
        <div style="background: white; border-radius: 10px; padding: 16px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
            <i class="{{ $s['icon'] }}" style="font-size: 20px; color: #10b981; margin-bottom: 8px; display: block;"></i>
            <div style="font-size: 16px; font-weight: 700; color: #333; margin-bottom: 4px;">{{ $s['value'] }}</div>
            <div style="font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 0.5px;">{{ $s['label'] }}</div>
        </div>
        @endforeach
    </div>

    <!-- Transcript -->
    <div style="background: white; border-radius: 12px; padding: 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <h3 style="margin: 0; font-size: 16px; color: #333; font-weight: 700;">
                <i class="fas fa-align-left" style="color: #10b981; margin-right: 8px;"></i>Transcript
            </h3>
            <button onclick="copyTranscript()" style="padding: 8px 14px; background: #10b981; color: white; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                <i class="fas fa-copy" style="margin-right: 6px;"></i>Copy
            </button>
        </div>
        <div id="transcript-text" style="background: #f9fafb; border-radius: 8px; padding: 20px; font-size: 14px; line-height: 1.8; color: #333; white-space: pre-wrap; border: 1px solid #e5e5e5; max-height: 500px; overflow-y: auto;">{{ $transcription->transcript }}</div>
    </div>

    <!-- Word timestamps (if available) -->
    @if(!empty($transcription->metadata['words']))
    <div style="background: white; border-radius: 12px; padding: 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <h3 style="margin: 0 0 16px 0; font-size: 16px; color: #333; font-weight: 700;">
            <i class="fas fa-list" style="color: #10b981; margin-right: 8px;"></i>Word Timestamps
        </h3>
        <div style="display: flex; flex-wrap: wrap; gap: 8px; max-height: 300px; overflow-y: auto;">
            @foreach(array_slice($transcription->metadata['words'], 0, 100) as $word)
            <span style="padding: 4px 10px; background: #f0fdf4; border: 1px solid #a7f3d0; border-radius: 20px; font-size: 12px; color: #065f46;">
                {{ $word['word'] }}
                @if(isset($word['start_time']))
                <span style="color: #6ee7b7; font-size: 10px; margin-left: 4px;">{{ $word['start_time'] }}</span>
                @endif
            </span>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Metadata -->
    <div style="background: white; border-radius: 12px; padding: 28px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
        <h3 style="margin: 0 0 16px 0; font-size: 16px; color: #333; font-weight: 700;">
            <i class="fas fa-info-circle" style="color: #10b981; margin-right: 8px;"></i>File Information
        </h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 13px;">
            <div><span style="color: #999;">File name:</span> <span style="color: #333; font-weight: 600;">{{ $transcription->metadata['file_name'] ?? 'N/A' }}</span></div>
            <div><span style="color: #999;">File size:</span> <span style="color: #333; font-weight: 600;">{{ isset($transcription->metadata['file_size']) ? round($transcription->metadata['file_size'] / 1024, 1) . ' KB' : 'N/A' }}</span></div>
            <div><span style="color: #999;">MIME type:</span> <span style="color: #333; font-weight: 600;">{{ $transcription->metadata['mime_type'] ?? 'N/A' }}</span></div>
            <div><span style="color: #999;">Created:</span> <span style="color: #333; font-weight: 600;">{{ $transcription->created_at->format('M j, Y g:i A') }}</span></div>
            @if($transcription->edited_at)
            <div><span style="color: #999;">Last edited:</span> <span style="color: #333; font-weight: 600;">{{ $transcription->edited_at->format('M j, Y g:i A') }}</span></div>
            @endif
        </div>
    </div>

    <!-- Danger zone -->
    <div style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 12px; padding: 20px;">
        <h4 style="margin: 0 0 12px 0; color: #dc2626; font-size: 14px;"><i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>Danger Zone</h4>
        <form method="POST" action="{{ route('stt.destroy', $transcription) }}" onsubmit="return confirm('Permanently delete this transcription? This cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" style="padding: 9px 18px; background: #dc2626; color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                <i class="fas fa-trash" style="margin-right: 6px;"></i>Delete Transcription
            </button>
        </form>
    </div>

</div>
</div>

<script>
function copyTranscript() {
    const text = document.getElementById('transcript-text').innerText;
    navigator.clipboard.writeText(text).then(() => {
        const btn = event.target.closest('button');
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check" style="margin-right:6px;"></i>Copied!';
        btn.style.background = '#059669';
        setTimeout(() => { btn.innerHTML = orig; btn.style.background = '#10b981'; }, 2000);
    });
}
</script>
@endsection
