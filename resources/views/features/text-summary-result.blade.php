@extends('layouts.app')

@section('content')
<div style="padding: 40px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Header -->
        <div style="margin-bottom: 30px;">
            <a href="{{ route('text.summary') }}" style="color: #667eea; text-decoration: none; font-weight: 600; margin-bottom: 15px; display: inline-block;">
                <i class="fas fa-arrow-left"></i> Back to Text Summary
            </a>
            <h1 style="font-size: 32px; font-weight: 700; color: #333; margin: 0 0 8px 0;">
                <i class="fas fa-file-alt"></i> Summary Results
            </h1>
            <p style="color: #666; margin: 0;">Method: <strong>{{ ucfirst(str_replace('_', ' ', $method)) }}</strong></p>
        </div>

        <!-- Quality & Metrics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <div style="background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Quality Score</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">{{ $quality_score }}%</h3>
                <small style="opacity: 0.8;">
                    @if($quality_score >= 80)
                        Excellent
                    @elseif($quality_score >= 60)
                        Good
                    @elseif($quality_score >= 40)
                        Fair
                    @else
                        Poor
                    @endif
                </small>
            </div>

            <div style="background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Compression</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">{{ round((1 - $compression_ratio) * 100, 1) }}%</h3>
                <small style="opacity: 0.8;">Text reduced</small>
            </div>

            <div style="background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Sentences</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">{{ $sentences_summary }}</h3>
                <small style="opacity: 0.8;">from {{ $sentences_original }}</small>
            </div>

            <div style="background: linear-gradient(135deg, #fa709a, #fee140); border-radius: 12px; padding: 20px; color: white;">
                <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 13px;">Ratio</p>
                <h3 style="margin: 0; font-size: 28px; font-weight: 700;">{{ $compression_ratio }}</h3>
                <small style="opacity: 0.8;">Summary/Original</small>
            </div>
        </div>

        <!-- Summary Text -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Summary</h3>
            <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 20px; max-height: 400px; overflow-y: auto;">
                <p style="margin: 0; color: #333; line-height: 1.8; font-size: 15px; white-space: pre-wrap;">{{ $summary }}</p>
            </div>

            <!-- Statistics Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">Original Words</p>
                    <p style="margin: 0; font-size: 20px; font-weight: 700; color: #333;">{{ $statistics['original']['words'] ?? 0 }}</p>
                </div>
                <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">Summary Words</p>
                    <p style="margin: 0; font-size: 20px; font-weight: 700; color: #333;">{{ $statistics['summary']['words'] ?? 0 }}</p>
                </div>
                <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">Word Reduction</p>
                    <p style="margin: 0; font-size: 20px; font-weight: 700; color: #333;">{{ $statistics['reduction']['word_reduction'] ?? 0 }}%</p>
                </div>
                <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">Avg Sentence Length</p>
                    <p style="margin: 0; font-size: 20px; font-weight: 700; color: #333;">{{ $statistics['summary']['avg_sentence_length'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Keywords -->
        @if(!empty($keywords))
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Key Terms</h3>
            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                @foreach($keywords as $keyword)
                <div style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 10px 16px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                    {{ $keyword['word'] }}
                    <span style="opacity: 0.8; margin-left: 6px;">({{ $keyword['score'] }}%)</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Original Text -->
        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Original Text</h3>
            <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; max-height: 300px; overflow-y: auto;">
                <p style="margin: 0; color: #666; line-height: 1.8; font-size: 14px; white-space: pre-wrap;">{{ $original_text }}</p>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 30px;">
            <button onclick="copyToClipboard('{{ addslashes($summary) }}')" style="padding: 12px 20px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                <i class="fas fa-copy"></i> Copy Summary
            </button>
            <button onclick="downloadAsFile('{{ addslashes($summary) }}')" style="padding: 12px 20px; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                <i class="fas fa-download"></i> Download
            </button>
            <a href="{{ route('text.summary') }}" style="padding: 12px 20px; background: #667eea; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.2s;">
                <i class="fas fa-plus"></i> New Summary
            </a>
        </div>

        <!-- Detailed Statistics -->
        <div style="background: #f8f9fa; border-radius: 12px; padding: 30px;">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">Detailed Statistics</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <!-- Original Stats -->
                <div style="background: white; border-radius: 8px; padding: 20px;">
                    <h4 style="margin-top: 0; color: #333; margin-bottom: 15px;">Original Text</h4>
                    <div style="display: grid; gap: 10px; font-size: 14px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Characters:</span>
                            <strong style="color: #333;">{{ $statistics['original']['characters'] ?? 0 }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Words:</span>
                            <strong style="color: #333;">{{ $statistics['original']['words'] ?? 0 }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Sentences:</span>
                            <strong style="color: #333;">{{ $statistics['original']['sentences'] ?? 0 }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Avg Word Length:</span>
                            <strong style="color: #333;">{{ $statistics['original']['avg_word_length'] ?? 0 }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Avg Sentence Length:</span>
                            <strong style="color: #333;">{{ $statistics['original']['avg_sentence_length'] ?? 0 }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Summary Stats -->
                <div style="background: white; border-radius: 8px; padding: 20px;">
                    <h4 style="margin-top: 0; color: #333; margin-bottom: 15px;">Summary Text</h4>
                    <div style="display: grid; gap: 10px; font-size: 14px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Characters:</span>
                            <strong style="color: #333;">{{ $statistics['summary']['characters'] ?? 0 }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Words:</span>
                            <strong style="color: #333;">{{ $statistics['summary']['words'] ?? 0 }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Sentences:</span>
                            <strong style="color: #333;">{{ $statistics['summary']['sentences'] ?? 0 }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Avg Word Length:</span>
                            <strong style="color: #333;">{{ $statistics['summary']['avg_word_length'] ?? 0 }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Avg Sentence Length:</span>
                            <strong style="color: #333;">{{ $statistics['summary']['avg_sentence_length'] ?? 0 }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Reduction Stats -->
                <div style="background: white; border-radius: 8px; padding: 20px;">
                    <h4 style="margin-top: 0; color: #333; margin-bottom: 15px;">Reduction</h4>
                    <div style="display: grid; gap: 10px; font-size: 14px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Character Reduction:</span>
                            <strong style="color: #10b981;">{{ $statistics['reduction']['character_reduction'] ?? 0 }}%</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Word Reduction:</span>
                            <strong style="color: #10b981;">{{ $statistics['reduction']['word_reduction'] ?? 0 }}%</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #666;">Sentence Reduction:</span>
                            <strong style="color: #10b981;">{{ $statistics['reduction']['sentence_reduction'] ?? 0 }}%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tips -->
        <div style="background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 20px; margin-top: 30px;">
            <h4 style="margin-top: 0; color: #1e40af;">💡 Tips</h4>
            <ul style="margin: 0; padding-left: 20px; color: #1e40af;">
                <li>Quality Score: Higher is better (80+ is excellent)</li>
                <li>Try different methods: Extractive, Abstractive, or Bullet Points</li>
                <li>Adjust sentence count for different compression levels</li>
                <li>Review keywords to ensure main topics are captured</li>
                <li>Use for quick understanding of long documents</li>
            </ul>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Summary copied to clipboard!');
    }).catch(err => {
        console.error('Failed to copy:', err);
    });
}

function downloadAsFile(text) {
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
    element.setAttribute('download', 'summary.txt');
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}
</script>
@endsection
