<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * ML Service — Fully self-hosted via local Python microservices.
 *
 * No external API keys. No cloud calls.
 * All intelligence comes from HuggingFace models running locally.
 *
 * Service map:
 *   Port 8001 — Paraphrase / humanize (main.py)
 *   Port 8002 — Plagiarism detection  (plagiarism.py)
 *   Port 8003 — AI detection          (ai_detection.py)
 *   Port 8005 — Summarization         (summarizer.py)
 *   Port 8006 — Sentiment analysis    (sentiment.py)
 *   Port 8007 — Text statistics       (statistics.py)
 *
 * If a service is down, the PHP fallback in each controller is used.
 * The PHP fallback is heuristic-only — less accurate but always available.
 */
class PythonMLService
{
    private int    $timeout;
    private string $pythonBase;

    public function __construct()
    {
        $this->timeout    = (int) config('services.python_ml.timeout', 30);
        $this->pythonBase = env('PYTHON_SERVICE_BASE', 'http://localhost:8001');
    }

    /**
     * Returns true if at least the main Python service is reachable.
     */
    public function isAvailable(): bool
    {
        return $this->isPythonServiceAvailable();
    }

    private function isPythonServiceAvailable(): bool
    {
        try {
            $response = Http::timeout(3)->get("{$this->pythonBase}/health");
            return $response->successful();
        } catch (\Exception) {
            return false;
        }
    }

    // ── 1. AI Detection ───────────────────────────────────────────────────────

    public function detectAI(string $text): ?array
    {
        $result = $this->call('POST', "{$this->pythonBase}/detect-ai", ['text' => $text]);
        if (!$result) return null;

        return [
            'ai_score'        => (float) ($result['ai_score'] ?? 0),
            'is_ai_generated' => (bool)  ($result['is_ai_generated'] ?? false),
            'confidence'      => $result['confidence'] ?? 'Medium',
            'summary'         => $result['summary']    ?? '',
            'markers'         => $result['linguistic_indicators'] ?? [],
        ];
    }

    // ── 2. Sentiment Analysis ─────────────────────────────────────────────────

    public function analyzeSentiment(string $text): ?array
    {
        $result = $this->call('POST', 'http://localhost:8006/analyze', ['text' => $text]);
        if (!$result) return null;

        return [
            'sentiment'          => $result['sentiment']            ?? 'neutral',
            'positive_percent'   => $result['positive_percentage']  ?? 0,
            'negative_percent'   => $result['negative_percentage']  ?? 0,
            'neutral_percent'    => $result['neutral_percentage']   ?? 0,
            'confidence'         => $result['confidence']           ?? 'Medium',
            'polarity_score'     => $result['polarity_score']       ?? 0,
            'subjectivity_score' => $result['subjectivity_score']   ?? 0,
            'dominant_emotion'   => $result['emotions']['dominant'] ?? 'neutral',
            'emotion_scores'     => $result['emotions']             ?? [],
            'positive_words'     => 0,
            'negative_words'     => 0,
            'total_words'        => str_word_count($text),
        ];
    }

    // ── 3. Summarization ──────────────────────────────────────────────────────

    public function summarize(string $text, int $maxLength = 150, int $minLength = 40): ?array
    {
        $result = $this->call('POST', 'http://localhost:8005/summarize', [
            'text'         => $text,
            'max_length'   => $maxLength,
            'min_length'   => $minLength,
            'summary_type' => 'hybrid',
        ]);
        if (!$result) return null;

        return [
            'summary'            => $result['summary']            ?? '',
            'original_length'    => $result['original_length']    ?? strlen($text),
            'summary_length'     => $result['summary_length']     ?? 0,
            'compression_ratio'  => $result['compression_ratio']  ?? 0,
            'sentences_original' => $result['sentences_original'] ?? 0,
            'sentences_summary'  => $result['sentences_summary']  ?? 0,
        ];
    }

    // ── 4. Plagiarism Detection ───────────────────────────────────────────────

    /**
     * Check text against local documents.
     */
    public function detectPlagiarism(string $text, array $documents, float $threshold = 0.50): ?array
    {
        $result = $this->call('POST', 'http://localhost:8002/detect', [
            'text'       => $text,
            'documents'  => $documents,
            'check_web'  => false,
            'threshold'  => $threshold,
        ]);
        if (!$result) return null;

        return [
            'overall_score'            => ($result['overall_plagiarism_score'] ?? 0) * 100,
            'sentence_level_percentage'=> $result['sentence_level_percentage'] ?? 0,
            'is_plagiarized'           => $result['is_plagiarized'] ?? false,
            'matches'                  => $result['matches'] ?? [],
            'plagiarised_sentences'    => [],
            'total_sentences'          => 0,
            'flagged_sentences'        => 0,
        ];
    }

    /**
     * Check text against the web using self-hosted DuckDuckGo crawl.
     * No API key required.
     */
    public function detectPlagiarismFromInternet(string $text): ?array
    {
        $result = $this->call('POST', 'http://localhost:8002/detect', [
            'text'      => $text,
            'documents' => [],
            'check_web' => true,
            'threshold' => 0.50,
        ]);
        if (!$result) return null;

        return [
            'overall_score'         => ($result['overall_plagiarism_score'] ?? 0) * 100,
            'sentence_level_pct'    => $result['sentence_level_percentage'] ?? 0,
            'plagiarised_sentences' => array_map(
                fn($m) => [
                    'text'       => $m['matched_sections'][0]['source_sentence'] ?? '',
                    'similarity' => $m['plagiarism_percentage'] ?? 0,
                    'source'     => $m['source_name'] ?? '',
                    'url'        => $m['source_url']  ?? '',
                ],
                $result['matches'] ?? []
            ),
            'total_sentences'  => 0,
            'flagged_sentences'=> count($result['matches'] ?? []),
        ];
    }

    // ── 5. Paraphrase / Humanize ──────────────────────────────────────────────

    public function paraphrase(string $text, string $intensity = 'moderate', string $method = 'paraphrase'): ?array
    {
        $result = $this->call('POST', 'http://localhost:8001/paraphrase', [
            'text'      => $text,
            'intensity' => $intensity,
            'mode'      => 'standard',
        ]);
        if (!$result) return null;

        return [
            'original'    => $text,
            'paraphrased' => $result['paraphrased'] ?? '',
        ];
    }

    // ── Internal HTTP helper ──────────────────────────────────────────────────

    private function call(string $method, string $url, array $data): ?array
    {
        try {
            $response = Http::timeout($this->timeout)->{$method}($url, $data);
            if ($response->successful()) {
                return $response->json();
            }
            Log::warning("Python service error [{$url}]", ['status' => $response->status()]);
            return null;
        } catch (\Exception $e) {
            Log::warning("Python service unreachable [{$url}]: {$e->getMessage()}");
            return null;
        }
    }
}
