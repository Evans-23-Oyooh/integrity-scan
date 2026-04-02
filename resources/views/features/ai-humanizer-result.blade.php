@extends('layouts.app')

@section('content')
<div style="padding: 40px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Header -->
        <div style="margin-bottom: 30px;">
            <a href="{{ route('humanizer.index') }}" style="color: #667eea; text-decoration: none; font-weight: 600; margin-bottom: 15px; display: inline-block;">
                <i class="fas fa-arrow-left"></i> Back to Humanizer
            </a>
            <h1 style="font-size: 32px; font-weight: 700; color: #333; margin: 0 0 8px 0;">
                <i class="fas fa-wand-magic-sparkles"></i> Humanization Results
            </h1>
            <p style="color: #666; margin: 0;">Intensity: <strong>{{ ucfirst($intensity) }}</strong></p>
        </div>

        <!-- Metrics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <div style="background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">AI Score Reduction</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">
                    {{ $metrics['ai_score_reduction'] }}%
                </h3>
                <small style="opacity: 0.8;">{{ $metrics['original_ai_score'] }}% → {{ $metrics['humanized_ai_score'] }}%</small>
            </div>

            <div style="background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Contractions Added</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">
                    +{{ $metrics['contractions_added'] }}
                </h3>
                <small style="opacity: 0.8;">More conversational tone</small>
            </div>

            <div style="background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Personal Pronouns</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">
                    +{{ $metrics['personal_pronouns_added'] }}
                </h3>
                <small style="opacity: 0.8;">Added personal voice</small>
            </div>

            <div style="background: linear-gradient(135deg, #fa709a, #fee140); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Word Count Change</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">
                    {{ $metrics['word_count_change'] > 0 ? '+' : '' }}{{ $metrics['word_count_change'] }}
                </h3>
                <small style="opacity: 0.8;">{{ $original_word_count }} → {{ $humanized_word_count }} words</small>
            </div>
        </div>

        <!-- Confidence Comparison -->
        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333;">AI Detection Confidence</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <p style="margin: 0 0 10px 0; color: #666; font-weight: 600;">Original Text</p>
                    <div style="background: #fee2e2; border-radius: 8px; padding: 15px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="color: #991b1b; font-weight: 600;">{{ $metrics['original_confidence'] }}</span>
                            <span style="color: #991b1b; font-size: 24px; font-weight: 700;">{{ $metrics['original_ai_score'] }}%</span>
                        </div>
                        <div style="background: white; border-radius: 4px; height: 8px; overflow: hidden;">
                            <div style="background: #dc2626; height: 100%; width: {{ $metrics['original_ai_score'] }}%;"></div>
                        </div>
                    </div>
                </div>
                <div>
                    <p style="margin: 0 0 10px 0; color: #666; font-weight: 600;">Humanized Text</p>
                    <div style="background: #d1fae5; border-radius: 8px; padding: 15px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="color: #065f46; font-weight: 600;">{{ $metrics['humanized_confidence'] }}</span>
                            <span style="color: #065f46; font-size: 24px; font-weight: 700;">{{ $metrics['humanized_ai_score'] }}%</span>
                        </div>
                        <div style="background: white; border-radius: 4px; height: 8px; overflow: hidden;">
                            <div style="background: #10b981; height: 100%; width: {{ $metrics['humanized_ai_score'] }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Text Comparison -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
            <!-- Original -->
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h3 style="margin-top: 0; color: #333;">Original Text</h3>
                <div style="background: #fef2f2; border-radius: 8px; padding: 15px; margin-bottom: 15px; max-height: 400px; overflow-y: auto;">
                    <p style="margin: 0; color: #333; line-height: 1.6; font-size: 14px; white-space: pre-wrap;">{{ $original_text }}</p>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 13px;">
                    <div style="background: #f3f4f6; padding: 10px; border-radius: 6px;">
                        <span style="color: #666;">Words:</span> <strong>{{ $original_word_count }}</strong>
                    </div>
                    <div style="background: #f3f4f6; padding: 10px; border-radius: 6px;">
                        <span style="color: #666;">Characters:</span> <strong>{{ $original_char_count }}</strong>
                    </div>
                </div>
            </div>

            <!-- Humanized -->
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h3 style="margin-top: 0; color: #333;">Humanized Text</h3>
                <div style="background: #f0fdf4; border-radius: 8px; padding: 15px; margin-bottom: 15px; max-height: 400px; overflow-y: auto;">
                    <p style="margin: 0; color: #333; line-height: 1.6; font-size: 14px; white-space: pre-wrap;">{{ $humanized_text }}</p>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 13px;">
                    <div style="background: #f3f4f6; padding: 10px; border-radius: 6px;">
                        <span style="color: #666;">Words:</span> <strong>{{ $humanized_word_count }}</strong>
                    </div>
                    <div style="background: #f3f4f6; padding: 10px; border-radius: 6px;">
                        <span style="color: #666;">Characters:</span> <strong>{{ $humanized_char_count }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <button onclick="copyToClipboard('{{ addslashes($humanized_text) }}')" style="padding: 12px 20px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                <i class="fas fa-copy"></i> Copy Humanized Text
            </button>
            <a href="{{ route('humanizer.index') }}" style="padding: 12px 20px; background: #667eea; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-wand-magic-sparkles"></i> Humanize Another
            </a>
            <button onclick="downloadAsFile('{{ addslashes($humanized_text) }}')" style="padding: 12px 20px; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                <i class="fas fa-download"></i> Download
            </button>
        </div>

        <!-- Tips -->
        <div style="background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 20px;">
            <h4 style="margin-top: 0; color: #1e40af;">💡 Tips for Best Results</h4>
            <ul style="margin: 0; padding-left: 20px; color: #1e40af;">
                <li>Use <strong>Moderate</strong> intensity for most cases - it balances humanization with readability</li>
                <li>Use <strong>Light</strong> intensity if you want minimal changes</li>
                <li>Use <strong>Aggressive</strong> intensity for heavily AI-generated content</li>
                <li>Always review the humanized text for accuracy and context</li>
                <li>Combine with other tools like Plagiarism Check for best results</li>
            </ul>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Humanized text copied to clipboard!');
    }).catch(err => {
        console.error('Failed to copy:', err);
    });
}

function downloadAsFile(text) {
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
    element.setAttribute('download', 'humanized-text.txt');
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}
</script>
@endsection
