@extends('layouts.app')
@section('title', 'Transcription History - IntegrityScan')
@section('content')
<div style="padding: 40px 20px;">
<div style="max-width: 1000px; margin: 0 auto;">

    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 28px 24px; border-radius: 12px; margin-bottom: 28px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="margin: 0 0 6px 0; font-size: 22px; font-weight: 700;"><i class="fas fa-history" style="margin-right: 10px;"></i>Transcription History</h1>
            <p style="margin: 0; opacity: 0.9; font-size: 13px;">All your speech-to-text transcriptions</p>
        </div>
        <a href="{{ route('stt.index') }}" style="padding: 10px 18px; background: rgba(255,255,255,0.2); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; border: 1px solid rgba(255,255,255,0.3);">
            <i class="fas fa-plus" style="margin-right: 6px;"></i>New Transcription
        </a>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5; border-left:4px solid #10b981; color:#065f46; padding:14px 18px; border-radius:8px; margin-bottom:20px; font-size:13px;">
        <i class="fas fa-check-circle" style="margin-right:8px;"></i>{{ session('success') }}
    </div>
    @endif

    @if($transcriptions->count() > 0)
    <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center;">
            <span style="font-weight: 600; color: #333; font-size: 14px;">{{ $transcriptions->total() }} transcription{{ $transcriptions->total() !== 1 ? 's' : '' }}</span>
        </div>

        @foreach($transcriptions as $t)
        <div style="padding: 18px 24px; border-bottom: 1px solid #f5f5f5; display: flex; justify-content: space-between; align-items: flex-start; gap: 16px;" onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background='white'">
            <div style="flex: 1; min-width: 0;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px; flex-wrap: wrap;">
                    <span style="font-weight: 600; color: #333; font-size: 14px;">{{ $t->metadata['file_name'] ?? 'Recording' }}</span>
                    <span style="padding: 2px 8px; background: #d1fae5; color: #065f46; border-radius: 20px; font-size: 11px; font-weight: 600;">{{ $t->language }}</span>
                    @if($t->provider)
                    <span style="padding: 2px 8px; background: #e0e7ff; color: #3730a3; border-radius: 20px; font-size: 11px; font-weight: 600;">{{ ucfirst($t->provider) }}</span>
                    @endif
                </div>
                <p style="margin: 0 0 8px 0; color: #666; font-size: 13px; line-height: 1.5; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 600px;">
                    {{ Str::limit($t->transcript, 120) }}
                </p>
                <div style="display: flex; gap: 16px; font-size: 12px; color: #999; flex-wrap: wrap;">
                    <span><i class="fas fa-clock" style="margin-right: 4px;"></i>{{ $t->created_at->diffForHumans() }}</span>
                    <span><i class="fas fa-font" style="margin-right: 4px;"></i>{{ number_format($t->word_count) }} words</span>
                    @if($t->duration)
                    <span><i class="fas fa-stopwatch" style="margin-right: 4px;"></i>{{ gmdate('i:s', (int)$t->duration) }}</span>
                    @endif
                    @if($t->confidence)
                    <span><i class="fas fa-chart-bar" style="margin-right: 4px;"></i>{{ $t->confidence }}% confidence</span>
                    @endif
                </div>
            </div>
            <div style="display: flex; gap: 8px; flex-shrink: 0; flex-wrap: wrap;">
                <a href="{{ route('stt.show', $t) }}" style="padding: 7px 12px; background: #10b981; color: white; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; white-space: nowrap;">
                    <i class="fas fa-eye" style="margin-right: 4px;"></i>View
                </a>
                <a href="{{ route('stt.export', $t) }}" style="padding: 7px 12px; background: #059669; color: white; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; white-space: nowrap;">
                    <i class="fas fa-download" style="margin-right: 4px;"></i>Export
                </a>
                <form method="POST" action="{{ route('stt.destroy', $t) }}" style="display: inline;" onsubmit="return confirm('Delete this transcription?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="padding: 7px 12px; background: #fee2e2; color: #dc2626; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap;">
                        <i class="fas fa-trash" style="margin-right: 4px;"></i>Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach

        @if($transcriptions->hasPages())
        <div style="padding: 20px 24px;">
            {{ $transcriptions->links() }}
        </div>
        @endif
    </div>

    @else
    <div style="background: white; border-radius: 12px; padding: 60px 30px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <i class="fas fa-microphone-slash" style="font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block;"></i>
        <h3 style="margin: 0 0 8px 0; color: #333; font-size: 18px;">No transcriptions yet</h3>
        <p style="margin: 0 0 24px 0; color: #999; font-size: 14px;">Upload an audio file to get started</p>
        <a href="{{ route('stt.index') }}" style="padding: 12px 24px; background: linear-gradient(135deg, #10b981, #059669); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px;">
            <i class="fas fa-plus" style="margin-right: 8px;"></i>New Transcription
        </a>
    </div>
    @endif

</div>
</div>
@endsection
