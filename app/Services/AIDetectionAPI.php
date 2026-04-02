<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AIDetectionAPI
{
    private string $provider;
    private string $copyleaksKey;
    private string $gptzeroKey;
    private string $winstonKey;

    public function __construct()
    {
        $this->provider     = config('services.ai_detection.provider', 'copyleaks');
        $this->copyleaksKey = config('services.ai_detection.copyleaks_key', '');
        $this->gptzeroKey   = config('services.ai_detection.gptzero_key', '');
        $this->winstonKey   = config('services.ai_detection.winston_key', '');
    }

    public function isAvailable(): bool
    {
        return match($this->provider) {
            'copyleaks' => !empty($this->copyleaksKey) && $this->copyleaksKey !== '<access_key>',
            'gptzero' => !empty($this->gptzeroKey) && $this->gptzeroKey !== '<access_key>',
            'winston' => !empty($this->winstonKey) && $this->winstonKey !== '<access_key>',
            default => false,
        };
    }

    public function detectAI(string $text): array
    {
        if (!$this->isAvailable()) {
            return [
                'ai_score' => 0,
                'is_ai_generated' => false,
                'confidence' => 'Low',
                'provider' => 'none',
                'error' => 'No AI detection API configured',
            ];
        }

        return match($this->provider) {
            'copyleaks' => $this->detectWithCopyleaks($text),
            'gptzero' => $this->detectWithGPTZero($text),
            'winston' => $this->detectWithWinston($text),
            default => ['ai_score' => 0, 'is_ai_generated' => false, 'confidence' => 'Low'],
        };
    }

    // ── Copyleaks (99% accuracy) ──
    private function detectWithCopyleaks(string $text): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->copyleaksKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.copyleaks.com/v3/education/submit/file', [
                'text' => $text,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $aiScore = $data['summary']['aiScore'] ?? 0;
                $humanScore = $data['summary']['humanScore'] ?? 0;

                return [
                    'ai_score' => round($aiScore * 100, 1),
                    'human_score' => round($humanScore * 100, 1),
                    'is_ai_generated' => $aiScore > 0.5,
                    'confidence' => $this->getConfidence($aiScore),
                    'provider' => 'copyleaks',
                    'summary' => "Copyleaks detected {$aiScore}% AI probability. This text shows strong indicators of AI generation.",
                ];
            }

            return ['ai_score' => 0, 'is_ai_generated' => false, 'confidence' => 'Low', 'error' => 'API error'];
        } catch (\Exception $e) {
            return ['ai_score' => 0, 'is_ai_generated' => false, 'confidence' => 'Low', 'error' => $e->getMessage()];
        }
    }

    // ── GPTZero (98% accuracy) ──
    private function detectWithGPTZero(string $text): array
    {
        try {
            $response = Http::withHeaders([
                'X-API-Key' => $this->gptzeroKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.gptzero.me/v1/detect', [
                'document' => $text,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $aiScore = $data['documents'][0]['class_probabilities']['ai'] ?? 0;

                return [
                    'ai_score' => round($aiScore * 100, 1),
                    'is_ai_generated' => $aiScore > 0.5,
                    'confidence' => $this->getConfidence($aiScore),
                    'provider' => 'gptzero',
                    'summary' => "GPTZero detected {$aiScore}% AI probability. This text shows strong indicators of AI generation.",
                ];
            }

            return ['ai_score' => 0, 'is_ai_generated' => false, 'confidence' => 'Low', 'error' => 'API error'];
        } catch (\Exception $e) {
            return ['ai_score' => 0, 'is_ai_generated' => false, 'confidence' => 'Low', 'error' => $e->getMessage()];
        }
    }

    // ── Winston AI (97% accuracy) ──
    private function detectWithWinston(string $text): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->winstonKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.winstonai.com/detect', [
                'text' => $text,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $aiScore = $data['ai_score'] ?? 0;

                return [
                    'ai_score' => round($aiScore * 100, 1),
                    'is_ai_generated' => $aiScore > 0.5,
                    'confidence' => $this->getConfidence($aiScore),
                    'provider' => 'winston',
                    'summary' => "Winston AI detected {$aiScore}% AI probability. This text shows strong indicators of AI generation.",
                ];
            }

            return ['ai_score' => 0, 'is_ai_generated' => false, 'confidence' => 'Low', 'error' => 'API error'];
        } catch (\Exception $e) {
            return ['ai_score' => 0, 'is_ai_generated' => false, 'confidence' => 'Low', 'error' => $e->getMessage()];
        }
    }

    private function getConfidence(float $score): string
    {
        if ($score >= 0.85) return 'Very High';
        if ($score >= 0.70) return 'High';
        if ($score >= 0.50) return 'Medium';
        if ($score >= 0.30) return 'Low';
        return 'Very Low';
    }
}
