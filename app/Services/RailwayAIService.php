<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class RailwayAIService
{
    private $baseUrl;
    private $timeout = 90; // Increased for Render wake-up time

    public function __construct()
    {
        $this->baseUrl = config('services.railway.base_url', 'http://localhost:8001');
        $this->timeout = config('services.ai_detection.timeout', 90);
    }

    /**
     * Check if text is AI-generated
     */
    public function detectAI(string $text): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/detect-ai", [
                    'text' => $text
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('AI Detection API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'ai_score' => 0,
                'is_ai_generated' => false,
                'confidence' => 'Unknown',
                'summary' => 'Unable to analyze text',
                'error' => true
            ];
        } catch (Exception $e) {
            Log::error('AI Detection error', ['message' => $e->getMessage()]);
            return [
                'ai_score' => 0,
                'is_ai_generated' => false,
                'confidence' => 'Unknown',
                'summary' => 'Service temporarily unavailable',
                'error' => true
            ];
        }
    }

    /**
     * Analyze sentiment of text
     */
    public function analyzeSentiment(string $text): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/sentiment", [
                    'text' => $text
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('Sentiment Analysis API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'sentiment' => 'neutral',
                'confidence' => 'Unknown',
                'polarity_score' => 0,
                'error' => true
            ];
        } catch (Exception $e) {
            Log::error('Sentiment Analysis error', ['message' => $e->getMessage()]);
            return [
                'sentiment' => 'neutral',
                'confidence' => 'Unknown',
                'polarity_score' => 0,
                'error' => true
            ];
        }
    }

    /**
     * Summarize text
     */
    public function summarizeText(string $text, int $maxLength = 150, int $minLength = 40, string $summaryType = 'hybrid'): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/summarize", [
                    'text' => $text,
                    'max_length' => $maxLength,
                    'min_length' => $minLength,
                    'summary_type' => $summaryType
                ]);

            if ($response->successful()) {
                $data = $response->json();
                // Ensure summary is different from original text
                if (isset($data['summary']) && $data['summary'] !== $text) {
                    return $data;
                }
            }

            // Get detailed error message from response
            $errorDetail = $response->json('detail') ?? $response->body();
            
            Log::warning('Summarization API failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'detail' => $errorDetail
            ]);

            // Provide user-friendly error messages
            $errorMessage = 'Summarization service is currently unavailable. Please try again later.';
            
            if ($response->status() === 422 || stripos($errorDetail, 'too short') !== false) {
                $errorMessage = 'Text is too short for summarization. Please provide at least 100 words.';
            } elseif ($response->status() === 500) {
                $errorMessage = 'Server error occurred. Please try again in a moment.';
            }

            return [
                'summary' => null,
                'compression_ratio' => 0,
                'error' => true,
                'error_message' => $errorMessage
            ];
        } catch (Exception $e) {
            Log::error('Summarization error', ['message' => $e->getMessage()]);
            return [
                'summary' => null,
                'compression_ratio' => 0,
                'error' => true,
                'error_message' => 'Summarization service is temporarily unavailable: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Detect plagiarism using semantic similarity
     */
    public function detectPlagiarism(string $text, array $documents): array
    {
        try {
            // Format documents for the API
            $formattedDocs = array_map(function($doc) {
                return [
                    'content' => $doc->content ?? '',
                    'title' => $doc->title ?? '',
                ];
            }, $documents);

            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/plagiarism-check", [
                    'text' => $text,
                    'documents' => $formattedDocs
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('Plagiarism Detection API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'similarity_score' => 0,
                'is_plagiarized' => false,
                'matches' => [],
                'error' => true
            ];
        } catch (Exception $e) {
            Log::error('Plagiarism Detection error', ['message' => $e->getMessage()]);
            return [
                'similarity_score' => 0,
                'is_plagiarized' => false,
                'matches' => [],
                'error' => true
            ];
        }
    }

    /**
     * Humanize AI-generated text (with Redis caching)
     */
    public function humanizeText(string $text, string $intensity = 'moderate', string $mode = 'standard'): array
    {
        // Create cache key
        $cacheKey = 'humanize:' . md5($text . $intensity . $mode);
        
        // Check cache first (1 hour TTL)
        if (Cache::has($cacheKey)) {
            Log::info('Humanize cache hit');
            return Cache::get($cacheKey);
        }
        
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/humanize", [
                    'text' => $text,
                    'intensity' => $intensity,
                    'mode' => $mode
                ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Humanize API response', ['keys' => array_keys($data)]);
                
                // Handle different response formats
                $humanized = $data['humanized'] ?? $data['result'] ?? $data['text'] ?? null;
                
                if (!empty($humanized)) {
                    $result = [
                        'humanized' => $humanized,
                        'error' => false
                    ];
                    // Merge any additional fields from API response
                    foreach ($data as $key => $value) {
                        if (!isset($result[$key])) {
                            $result[$key] = $value;
                        }
                    }
                    // Cache the result
                    Cache::put($cacheKey, $result, 3600); // 1 hour
                    return $result;
                }
            }

            Log::warning('Humanization API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'humanized' => null,
                'error' => true,
                'error_message' => 'Humanization service is currently unavailable. Please try again later.'
            ];
        } catch (Exception $e) {
            Log::error('Humanization error', ['message' => $e->getMessage()]);
            return [
                'humanized' => null,
                'error' => true,
                'error_message' => 'Humanization service is temporarily unavailable: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Paraphrase text to remove plagiarism (with Redis caching)
     */
    public function paraphraseText(string $text, string $intensity = 'moderate', string $mode = 'standard'): array
    {
        // Create cache key
        $cacheKey = 'paraphrase:' . md5($text . $intensity . $mode);
        
        // Check cache first (1 hour TTL)
        if (Cache::has($cacheKey)) {
            Log::info('Paraphrase cache hit', ['key' => substr($cacheKey, 0, 20)]);
            return Cache::get($cacheKey);
        }
        
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/paraphrase", [
                    'text' => $text,
                    'intensity' => $intensity,
                    'mode' => $mode
                ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Paraphrase API response', ['keys' => array_keys($data)]);
                
                // Handle different response formats
                $paraphrased = $data['paraphrased'] ?? $data['result'] ?? $data['text'] ?? null;
                
                if (!empty($paraphrased)) {
                    $result = [
                        'paraphrased' => $paraphrased,
                        'error' => false
                    ];
                    // Merge any additional fields from API response
                    foreach ($data as $key => $value) {
                        if (!isset($result[$key])) {
                            $result[$key] = $value;
                        }
                    }
                    // Cache the result
                    Cache::put($cacheKey, $result, 3600); // 1 hour
                    Log::info('Paraphrase cached', ['mode' => $mode]);
                    return $result;
                }
            }

            Log::warning('Paraphrase API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'paraphrased' => null,
                'error' => true,
                'error_message' => 'Paraphrase service is currently unavailable. Please try again later.'
            ];
        } catch (Exception $e) {
            Log::error('Paraphrase error', ['message' => $e->getMessage()]);
            return [
                'paraphrased' => null,
                'error' => true,
                'error_message' => 'Paraphrase service is temporarily unavailable: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get text statistics
     */
    public function getStatistics(string $text): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/statistics", [
                    'text' => $text
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('Statistics API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'word_count' => str_word_count($text),
                'character_count' => strlen($text),
                'error' => true
            ];
        } catch (Exception $e) {
            Log::error('Statistics error', ['message' => $e->getMessage()]);
            return [
                'word_count' => str_word_count($text),
                'character_count' => strlen($text),
                'error' => true
            ];
        }
    }

    /**
     * Health check
     */
    public function healthCheck(): bool
    {
        try {
            $response = Http::timeout(5)
                ->get("{$this->baseUrl}/health");

            return $response->successful();
        } catch (Exception $e) {
            Log::warning('Railway service health check failed', ['message' => $e->getMessage()]);
            return false;
        }
    }
}
