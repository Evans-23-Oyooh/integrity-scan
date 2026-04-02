<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class RailwayAIService
{
    private $baseUrl;
    private $timeout = 30;

    public function __construct()
    {
        $this->baseUrl = config('services.railway.base_url', 'http://localhost:8001');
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
    public function summarizeText(string $text, int $maxLength = 150, int $minLength = 40): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/summarize", [
                    'text' => $text,
                    'max_length' => $maxLength,
                    'min_length' => $minLength
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('Summarization API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'summary' => $text,
                'compression_ratio' => 0,
                'error' => true
            ];
        } catch (Exception $e) {
            Log::error('Summarization error', ['message' => $e->getMessage()]);
            return [
                'summary' => $text,
                'compression_ratio' => 0,
                'error' => true
            ];
        }
    }

    /**
     * Detect plagiarism using semantic similarity
     */
    public function detectPlagiarism(string $text, array $documents): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/plagiarism", [
                    'text' => $text,
                    'documents' => $documents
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
                'matches' => [],
                'error' => true
            ];
        } catch (Exception $e) {
            Log::error('Plagiarism Detection error', ['message' => $e->getMessage()]);
            return [
                'similarity_score' => 0,
                'matches' => [],
                'error' => true
            ];
        }
    }

    /**
     * Humanize AI-generated text
     */
    public function humanizeText(string $text, string $intensity = 'moderate'): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/humanize", [
                    'text' => $text,
                    'intensity' => $intensity
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('Humanization API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'humanized' => $text,
                'error' => true
            ];
        } catch (Exception $e) {
            Log::error('Humanization error', ['message' => $e->getMessage()]);
            return [
                'humanized' => $text,
                'error' => true
            ];
        }
    }

    /**
     * Paraphrase text to remove plagiarism
     */
    public function paraphraseText(string $text, string $intensity = 'moderate'): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/paraphrase", [
                    'text' => $text,
                    'intensity' => $intensity
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('Paraphrase API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'paraphrased' => $text,
                'error' => true
            ];
        } catch (Exception $e) {
            Log::error('Paraphrase error', ['message' => $e->getMessage()]);
            return [
                'paraphrased' => $text,
                'error' => true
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
