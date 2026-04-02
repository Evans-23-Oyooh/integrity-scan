<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class SpeechToTextService
{
    private string $googleApiKey;
    private string $azureKey;
    private string $azureRegion;
    private PythonMLService $ml;

    public function __construct()
    {
        $this->googleApiKey = env('GOOGLE_CLOUD_API_KEY', '');
        $this->azureKey = env('AZURE_SPEECH_KEY', '');
        $this->azureRegion = env('AZURE_SPEECH_REGION', 'eastus');
        $this->ml = new PythonMLService();
    }

    /**
     * Transcribe audio file to text
     */
    public function transcribe(string $filePath, string $language = 'en-US'): array
    {
        if (!file_exists($filePath)) {
            return [
                'success' => false,
                'error' => 'Audio file not found',
                'transcript' => '',
                'confidence' => 0,
                'language' => $language,
            ];
        }

        // Try providers in order of preference
        $result = $this->tryGoogleSpeechToText($filePath, $language);
        
        if (!$result['success'] && $this->azureKey) {
            $result = $this->tryAzureSpeechToText($filePath, $language);
        }

        if (!$result['success'] && $this->ml->isAvailable()) {
            $result = $this->tryPythonSpeechToText($filePath, $language);
        }

        if (!$result['success']) {
            Log::error('All speech-to-text providers failed', [
                'file' => $filePath,
                'language' => $language,
            ]);
            return [
                'success' => false,
                'error' => 'Speech-to-text service unavailable. Please configure API keys.',
                'transcript' => '',
                'confidence' => 0,
                'language' => $language,
            ];
        }

        return $result;
    }

    /**
     * Try Google Cloud Speech-to-Text API
     */
    private function tryGoogleSpeechToText(string $filePath, string $language): array
    {
        if (!$this->googleApiKey) {
            return ['success' => false];
        }

        try {
            $audioContent = base64_encode(file_get_contents($filePath));
            
            $response = Http::timeout(60)
                ->post("https://speech.googleapis.com/v1/speech:recognize?key={$this->googleApiKey}", [
                    'config' => [
                        'encoding' => 'LINEAR16',
                        'languageCode' => $language,
                        'enableAutomaticPunctuation' => true,
                        'model' => 'latest_long',
                        'useEnhanced' => true,
                    ],
                    'audio' => [
                        'content' => $audioContent,
                    ],
                ]);

            if (!$response->successful()) {
                Log::warning('Google Speech-to-Text API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return ['success' => false];
            }

            $data = $response->json();
            
            if (!isset($data['results']) || empty($data['results'])) {
                return [
                    'success' => true,
                    'transcript' => '',
                    'confidence' => 0,
                    'language' => $language,
                    'provider' => 'google',
                    'words' => [],
                ];
            }

            $transcript = '';
            $confidence = 0;
            $wordCount = 0;
            $words = [];

            foreach ($data['results'] as $result) {
                if (isset($result['alternatives'][0])) {
                    $alt = $result['alternatives'][0];
                    $transcript .= ($transcript ? ' ' : '') . $alt['transcript'];
                    
                    if (isset($alt['confidence'])) {
                        $confidence += $alt['confidence'];
                        $wordCount++;
                    }

                    if (isset($alt['words'])) {
                        foreach ($alt['words'] as $word) {
                            $words[] = [
                                'word' => $word['word'],
                                'start_time' => $word['startTime'] ?? null,
                                'end_time' => $word['endTime'] ?? null,
                                'confidence' => $word['confidence'] ?? 0,
                            ];
                        }
                    }
                }
            }

            $avgConfidence = $wordCount > 0 ? $confidence / $wordCount : 0;

            Log::info('Google Speech-to-Text successful', [
                'transcript_length' => strlen($transcript),
                'confidence' => $avgConfidence,
                'word_count' => count($words),
            ]);

            return [
                'success' => true,
                'transcript' => trim($transcript),
                'confidence' => round($avgConfidence * 100, 1),
                'language' => $language,
                'provider' => 'google',
                'words' => $words,
            ];

        } catch (\Exception $e) {
            Log::error('Google Speech-to-Text exception', [
                'error' => $e->getMessage(),
            ]);
            return ['success' => false];
        }
    }

    /**
     * Try Azure Speech-to-Text API
     */
    private function tryAzureSpeechToText(string $filePath, string $language): array
    {
        if (!$this->azureKey) {
            return ['success' => false];
        }

        try {
            $audioContent = file_get_contents($filePath);
            
            $response = Http::withHeaders([
                'Ocp-Apim-Subscription-Key' => $this->azureKey,
                'Content-Type' => 'audio/wav',
            ])
            ->timeout(60)
            ->post("https://{$this->azureRegion}.stt.speech.microsoft.com/speech/recognition/conversation/cognitiveservices/v1?language={$language}", $audioContent);

            if (!$response->successful()) {
                Log::warning('Azure Speech-to-Text API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return ['success' => false];
            }

            $data = $response->json();

            if ($data['RecognitionStatus'] !== 'Success') {
                return [
                    'success' => true,
                    'transcript' => '',
                    'confidence' => 0,
                    'language' => $language,
                    'provider' => 'azure',
                    'words' => [],
                ];
            }

            $transcript = $data['DisplayText'] ?? '';
            $confidence = $data['Confidence'] ?? 0;
            $words = [];

            if (isset($data['NBest'][0]['Words'])) {
                foreach ($data['NBest'][0]['Words'] as $word) {
                    $words[] = [
                        'word' => $word['Word'],
                        'start_time' => $word['Offset'] ?? null,
                        'end_time' => ($word['Offset'] ?? 0) + ($word['Duration'] ?? 0),
                        'confidence' => $word['Confidence'] ?? 0,
                    ];
                }
            }

            Log::info('Azure Speech-to-Text successful', [
                'transcript_length' => strlen($transcript),
                'confidence' => $confidence,
                'word_count' => count($words),
            ]);

            return [
                'success' => true,
                'transcript' => trim($transcript),
                'confidence' => round($confidence * 100, 1),
                'language' => $language,
                'provider' => 'azure',
                'words' => $words,
            ];

        } catch (\Exception $e) {
            Log::error('Azure Speech-to-Text exception', [
                'error' => $e->getMessage(),
            ]);
            return ['success' => false];
        }
    }

    /**
     * Try Python ML-based Speech-to-Text
     */
    private function tryPythonSpeechToText(string $filePath, string $language): array
    {
        try {
            $result = $this->ml->transcribeAudio($filePath, $language);
            
            if ($result && isset($result['transcript'])) {
                return [
                    'success' => true,
                    'transcript' => $result['transcript'],
                    'confidence' => $result['confidence'] ?? 0,
                    'language' => $language,
                    'provider' => 'python',
                    'words' => $result['words'] ?? [],
                ];
            }

            return ['success' => false];

        } catch (\Exception $e) {
            Log::error('Python Speech-to-Text exception', ['error' => $e->getMessage()]);
            return ['success' => false];
        }
    }

    /**
     * Detect language from audio
     */
    public function detectLanguage(string $filePath): array
    {
        try {
            // Try Google first
            if ($this->googleApiKey) {
                $result = $this->detectLanguageGoogle($filePath);
                if ($result['success']) {
                    return $result;
                }
            }

            // Try Azure
            if ($this->azureKey) {
                $result = $this->detectLanguageAzure($filePath);
                if ($result['success']) {
                    return $result;
                }
            }

            // Fallback to English
            return [
                'success' => true,
                'language' => 'en-US',
                'language_name' => 'English (US)',
                'confidence' => 0.5,
            ];

        } catch (\Exception $e) {
            Log::error('Language detection failed', [
                'error' => $e->getMessage(),
            ]);
            return [
                'success' => false,
                'language' => 'en-US',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Detect language using Google API
     */
    private function detectLanguageGoogle(string $filePath): array
    {
        try {
            $audioContent = base64_encode(file_get_contents($filePath));
            
            $response = Http::timeout(30)
                ->post("https://speech.googleapis.com/v1/speech:recognize?key={$this->googleApiKey}", [
                    'config' => [
                        'encoding' => 'LINEAR16',
                        'languageCode' => 'en-US',
                        'enableLanguageIdentification' => true,
                        'alternativeLanguageCodes' => ['es-ES', 'fr-FR', 'de-DE', 'it-IT', 'pt-BR', 'ja-JP', 'zh-CN'],
                    ],
                    'audio' => [
                        'content' => $audioContent,
                    ],
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['results'][0]['languageCode'])) {
                    $langCode = $data['results'][0]['languageCode'];
                    return [
                        'success' => true,
                        'language' => $langCode,
                        'language_name' => $this->getLanguageName($langCode),
                        'confidence' => $data['results'][0]['confidence'] ?? 0.8,
                    ];
                }
            }

            return ['success' => false];

        } catch (\Exception $e) {
            return ['success' => false];
        }
    }

    /**
     * Detect language using Azure API
     */
    private function detectLanguageAzure(string $filePath): array
    {
        try {
            $audioContent = file_get_contents($filePath);
            
            $response = Http::withHeaders([
                'Ocp-Apim-Subscription-Key' => $this->azureKey,
                'Content-Type' => 'audio/wav',
            ])
            ->timeout(30)
            ->post("https://{$this->azureRegion}.stt.speech.microsoft.com/speech/recognition/conversation/cognitiveservices/v1?language=en-US", $audioContent);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['DisplayText']) && !empty($data['DisplayText'])) {
                    return [
                        'success' => true,
                        'language' => 'en-US',
                        'language_name' => 'English (US)',
                        'confidence' => $data['Confidence'] ?? 0.8,
                    ];
                }
            }

            return ['success' => false];

        } catch (\Exception $e) {
            return ['success' => false];
        }
    }

    /**
     * Get supported languages
     */
    public function getSupportedLanguages(): array
    {
        return [
            'en-US' => 'English (US)',
            'en-GB' => 'English (UK)',
            'es-ES' => 'Spanish (Spain)',
            'es-MX' => 'Spanish (Mexico)',
            'fr-FR' => 'French',
            'de-DE' => 'German',
            'it-IT' => 'Italian',
            'pt-BR' => 'Portuguese (Brazil)',
            'pt-PT' => 'Portuguese (Portugal)',
            'ja-JP' => 'Japanese',
            'zh-CN' => 'Chinese (Simplified)',
            'zh-TW' => 'Chinese (Traditional)',
            'ko-KR' => 'Korean',
            'ru-RU' => 'Russian',
            'ar-SA' => 'Arabic',
            'hi-IN' => 'Hindi',
            'nl-NL' => 'Dutch',
            'pl-PL' => 'Polish',
            'tr-TR' => 'Turkish',
            'vi-VN' => 'Vietnamese',
        ];
    }

    /**
     * Get language name from code
     */
    private function getLanguageName(string $code): string
    {
        $languages = $this->getSupportedLanguages();
        return $languages[$code] ?? 'Unknown';
    }

    /**
     * Validate audio file
     */
    public function validateAudioFile(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return [
                'valid' => false,
                'error' => 'File not found',
            ];
        }

        $fileSize = filesize($filePath);
        $maxSize = 100 * 1024 * 1024; // 100MB

        if ($fileSize > $maxSize) {
            return [
                'valid' => false,
                'error' => 'File too large (max 100MB)',
                'size' => $fileSize,
            ];
        }

        $mimeType = mime_content_type($filePath);
        $supportedMimes = [
            'audio/mpeg',
            'audio/wav',
            'audio/ogg',
            'audio/flac',
            'audio/aac',
            'audio/mp4',
            'audio/webm',
        ];

        if (!in_array($mimeType, $supportedMimes)) {
            return [
                'valid' => false,
                'error' => 'Unsupported audio format',
                'mime' => $mimeType,
            ];
        }

        return [
            'valid' => true,
            'size' => $fileSize,
            'mime' => $mimeType,
        ];
    }

    /**
     * Get audio duration
     */
    public function getAudioDuration(string $filePath): float
    {
        try {
            // Validate path is within storage directory to prevent path traversal
            $realPath = realpath($filePath);
            $storagePath = realpath(storage_path());
            $tempPath = realpath(sys_get_temp_dir());

            if (!$realPath || (!str_starts_with($realPath, $storagePath) && !str_starts_with($realPath, $tempPath))) {
                Log::warning('Blocked suspicious file path in getAudioDuration', ['path' => $filePath]);
                return 0;
            }

            $ffprobe = config('services.ffmpeg.path', 'ffprobe');
            $output = shell_exec(escapeshellcmd($ffprobe) . ' -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 ' . escapeshellarg($realPath) . ' 2>/dev/null');
            return (float) trim($output);
        } catch (\Exception $e) {
            Log::warning('Could not get audio duration', ['error' => $e->getMessage()]);
            return 0;
        }
    }

    /**
     * Convert audio to WAV format (standard for APIs)
     */
    public function convertToWav(string $inputPath, string $outputPath): bool
    {
        try {
            // Validate input path is within allowed directories
            $realInput = realpath($inputPath);
            $storagePath = realpath(storage_path());
            $tempPath = realpath(sys_get_temp_dir());

            if (!$realInput || (!str_starts_with($realInput, $storagePath) && !str_starts_with($realInput, $tempPath))) {
                Log::warning('Blocked suspicious input path in convertToWav', ['path' => $inputPath]);
                return false;
            }

            // Output must be within storage/temp
            $outputDir = realpath(dirname($outputPath));
            if (!$outputDir || (!str_starts_with($outputDir, $storagePath) && !str_starts_with($outputDir, $tempPath))) {
                Log::warning('Blocked suspicious output path in convertToWav', ['path' => $outputPath]);
                return false;
            }

            $ffmpeg = config('services.ffmpeg.path', 'ffmpeg');
            $command = sprintf(
                '%s -i %s -acodec pcm_s16le -ar 16000 %s 2>&1',
                escapeshellcmd($ffmpeg),
                escapeshellarg($realInput),
                escapeshellarg($outputPath)
            );

            $output = shell_exec($command);

            if (file_exists($outputPath)) {
                Log::info('Audio converted to WAV');
                return true;
            }

            Log::error('Audio conversion failed', ['output' => $output]);
            return false;

        } catch (\Exception $e) {
            Log::error('Audio conversion exception', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Extract text statistics from transcript
     */
    public function getTranscriptStats(string $transcript): array
    {
        $words = preg_split('/\s+/', trim($transcript), -1, PREG_SPLIT_NO_EMPTY);
        $sentences = preg_split('/[.!?]+/', $transcript, -1, PREG_SPLIT_NO_EMPTY);
        $sentences = array_filter(array_map('trim', $sentences));

        return [
            'word_count' => count($words),
            'character_count' => strlen($transcript),
            'sentence_count' => count($sentences),
            'average_word_length' => count($words) > 0 ? round(strlen($transcript) / count($words), 1) : 0,
            'average_sentence_length' => count($sentences) > 0 ? round(count($words) / count($sentences), 1) : 0,
            'reading_time_minutes' => round(count($words) / 200, 1),
        ];
    }
}
