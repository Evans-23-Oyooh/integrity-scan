@extends('layouts.app')

@section('content')
<div style="padding: 40px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Header -->
        <div style="margin-bottom: 30px;">
            <a href="{{ route('stt.index') }}" style="color: #667eea; text-decoration: none; font-weight: 600; margin-bottom: 15px; display: inline-block;">
                <i class="fas fa-arrow-left"></i> Back to Speech to Text
            </a>
            <h1 style="font-size: 32px; font-weight: 700; color: #333; margin: 0 0 8px 0;">
                <i class="fas fa-microphone"></i> Transcription Results
            </h1>
            <p style="color: #666; margin: 0;">Language: <strong>{{ $language }}</strong> • Provider: <strong>{{ ucfirst($provider) }}</strong></p>
        </div>

        <!-- Metrics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <div style="background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Confidence</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">{{ $confidence }}%</h3>
                <small style="opacity: 0.8;">
                    @if($confidence >= 90)
                        Very High
                    @elseif($confidence >= 75)
                        High
                    @elseif($confidence >= 60)
                        Medium
                    @else
                        Low
                    @endif
                </small>
            </div>

            <div style="background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Duration</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">{{ $duration }}s</h3>
                <small style="opacity: 0.8;">Audio length</small>
            </div>

            <div style="background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Word Count</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">{{ $stats['word_count'] }}</h3>
                <small style="opacity: 0.8;">Total words</small>
            </div>

            <div style="background: linear-gradient(135deg, #fa709a, #fee140); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Reading Time</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">{{ $stats['reading_time_minutes'] }}m</h3>
                <small style="opacity: 0.8;">Average reading</small>
            </div>
        </div>

        <!-- Transcript -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Transcript</h3>
            <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 20px; max-height: 400px; overflow-y: auto;">
                <p style="margin: 0; color: #333; line-height: 1.8; font-size: 15px; white-space: pre-wrap;">{{ $transcript }}</p>
            </div>

            <!-- Statistics -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
                <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">Characters</p>
                    <p style="margin: 0; font-size: 20px; font-weight: 700; color: #333;">{{ $stats['character_count'] }}</p>
                </div>
                <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">Sentences</p>
                    <p style="margin: 0; font-size: 20px; font-weight: 700; color: #333;">{{ $stats['sentence_count'] }}</p>
                </div>
                <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">Avg Word Length</p>
                    <p style="margin: 0; font-size: 20px; font-weight: 700; color: #333;">{{ $stats['average_word_length'] }}</p>
                </div>
                <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">Avg Sentence Length</p>
                    <p style="margin: 0; font-size: 20px; font-weight: 700; color: #333;">{{ $stats['average_sentence_length'] }}</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <button onclick="copyToClipboard('{{ addslashes($transcript) }}')" style="padding: 12px 20px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                <i class="fas fa-copy"></i> Copy
            </button>
            <a href="{{ route('stt.export', $transcription) }}" style="padding: 12px 20px; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-download"></i> Download
            </a>
            <a href="{{ route('stt.edit', $transcription) }}" style="padding: 12px 20px; background: #667eea; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('stt.index') }}" style="padding: 12px 20px; background: #6b7280; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-plus"></i> New
            </a>
        </div>

        <!-- Word-Level Details -->
        @if(!empty($words))
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Word-Level Details</h3>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #f8f9fa, #e5e7eb); border-bottom: 2px solid #e5e5e5;">
                            <th style="padding: 12px; text-align: left; font-weight: 600; color: #333;">Word</th>
                            <th style="padding: 12px; text-align: center; font-weight: 600; color: #333;">Start (s)</th>
                            <th style="padding: 12px; text-align: center; font-weight: 600; color: #333;">End (s)</th>
                            <th style="padding: 12px; text-align: center; font-weight: 600; color: #333;">Confidence</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($words as $word)
                        <tr style="border-bottom: 1px solid #e5e5e5; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                            <td style="padding: 12px; color: #333;">{{ $word['word'] }}</td>
                            <td style="padding: 12px; text-align: center; color: #666; font-size: 13px;">{{ $word['start_time'] ?? '-' }}</td>
                            <td style="padding: 12px; text-align: center; color: #666; font-size: 13px;">{{ $word['end_time'] ?? '-' }}</td>
                            <td style="padding: 12px; text-align: center;">
                                <span style="background: {{ $word['confidence'] >= 0.9 ? '#d1fae5' : ($word['confidence'] >= 0.7 ? '#fef3c7' : '#fee2e2') }}; color: {{ $word['confidence'] >= 0.9 ? '#065f46' : ($word['confidence'] >= 0.7 ? '#92400e' : '#991b1b') }}; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                    {{ round($word['confidence'] * 100, 0) }}%
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Tips -->
        <div style="background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 20px; margin-top: 30px;">
            <h4 style="margin-top: 0; color: #1e40af;">💡 Tips</h4>
            <ul style="margin: 0; padding-left: 20px; color: #1e40af;">
                <li>Review the transcript for accuracy, especially for technical terms</li>
                <li>Use the Edit feature to correct any misrecognized words</li>
                <li>Check confidence scores - lower scores may need manual review</li>
                <li>Export transcripts for use in other applications</li>
                <li>Use word-level timing to sync with video or audio</li>
            </ul>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Transcript copied to clipboard!');
    }).catch(err => {
        console.error('Failed to copy:', err);
    });
}
</script>
@endsection
