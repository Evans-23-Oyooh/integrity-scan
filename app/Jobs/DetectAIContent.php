<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\PythonMLService;
use App\Services\AIDetector;
use App\Services\AnalysisCache;
use App\Models\AIDetection;

class DetectAIContent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private string $text;
    private int $userId;
    private int $detectionId;

    public function __construct(string $text, int $userId, int $detectionId)
    {
        $this->text = $text;
        $this->userId = $userId;
        $this->detectionId = $detectionId;
    }

    public function handle(): void
    {
        $ml = new PythonMLService();
        $detector = new AIDetector();
        $cache = new AnalysisCache();

        // Check cache first
        if ($cache->has($this->text)) {
            $result = $cache->get($this->text);
        } else {
            // Try ML first, fall back to PHP heuristics
            if ($ml->isAvailable()) {
                $mlResult = $ml->detectAI($this->text);
                $result = $mlResult ?? $detector->detectAI($this->text);
            } else {
                $result = $detector->detectAI($this->text);
            }

            $result['markers'] = $result['markers'] ?? [];
            $cache->put($this->text, $result);
        }

        // Update detection record with results
        AIDetection::find($this->detectionId)?->update([
            'ai_probability' => $result['ai_score'],
            'is_ai_generated' => $result['is_ai_generated'],
            'analysis_data' => $result,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        AIDetection::find($this->detectionId)?->update([
            'analysis_data' => ['error' => $exception->getMessage()],
        ]);
    }
}
