<?php

namespace App\Services;

use App\Models\AIDetectionFeedback;
use App\Models\PlagiarismFeedback;
use App\Models\MLPerformanceMetric;
use App\Models\MLUserConsent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MLLearningService
{
    /**
     * Record AI detection feedback
     */
    public function recordAIFeedback(array $data): ?AIDetectionFeedback
    {
        try {
            // Check user consent
            if (auth()->check() && !$this->hasUserConsent(auth()->id())) {
                return null;
            }

            // Anonymize text if needed
            $textSample = $this->anonymizeText($data['text']);

            return AIDetectionFeedback::create([
                'user_id' => auth()->id(),
                'text_sample' => $textSample,
                'predicted_score' => $data['predicted_score'],
                'user_says_ai' => $data['user_says_ai'],
                'confidence_rating' => $data['confidence_rating'] ?? null,
                'detection_indicators' => $data['indicators'] ?? null,
                'ip_address' => request()->ip()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to record AI feedback: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Record plagiarism feedback
     */
    public function recordPlagiarismFeedback(array $data): ?PlagiarismFeedback
    {
        try {
            if (auth()->check() && !$this->hasUserConsent(auth()->id())) {
                return null;
            }

            $textSample = $this->anonymizeText($data['text']);

            return PlagiarismFeedback::create([
                'user_id' => auth()->id(),
                'text_sample' => $textSample,
                'predicted_score' => $data['predicted_score'],
                'user_says_plagiarized' => $data['user_says_plagiarized'],
                'confidence_rating' => $data['confidence_rating'] ?? null,
                'matches_found' => $data['matches'] ?? null,
                'ip_address' => request()->ip()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to record plagiarism feedback: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get current accuracy for AI detection
     */
    public function getAIDetectionAccuracy(int $days = 30): array
    {
        $startDate = now()->subDays($days);
        
        $feedback = AIDetectionFeedback::where('created_at', '>=', $startDate)->get();
        
        if ($feedback->isEmpty()) {
            return [
                'accuracy' => 0,
                'total_samples' => 0,
                'correct_predictions' => 0,
                'confidence' => 'insufficient_data'
            ];
        }

        $total = $feedback->count();
        $correct = $feedback->filter->isCorrect()->count();
        $accuracy = ($correct / $total) * 100;

        return [
            'accuracy' => round($accuracy, 2),
            'total_samples' => $total,
            'correct_predictions' => $correct,
            'confidence' => $this->getConfidenceLevel($total),
            'period_days' => $days
        ];
    }

    /**
     * Get current accuracy for plagiarism detection
     */
    public function getPlagiarismAccuracy(int $days = 30): array
    {
        $startDate = now()->subDays($days);
        
        $feedback = PlagiarismFeedback::where('created_at', '>=', $startDate)->get();
        
        if ($feedback->isEmpty()) {
            return [
                'accuracy' => 0,
                'total_samples' => 0,
                'correct_predictions' => 0,
                'confidence' => 'insufficient_data'
            ];
        }

        $total = $feedback->count();
        $correct = $feedback->filter->isCorrect()->count();
        $accuracy = ($correct / $total) * 100;

        return [
            'accuracy' => round($accuracy, 2),
            'total_samples' => $total,
            'correct_predictions' => $correct,
            'confidence' => $this->getConfidenceLevel($total),
            'period_days' => $days
        ];
    }

    /**
     * Analyze patterns and suggest threshold adjustments
     */
    public function analyzeAndAdjustThresholds(string $modelType): array
    {
        $metrics = MLPerformanceMetric::where('model_type', $modelType)
            ->where('date', '>=', now()->subDays(7))
            ->get();

        if ($metrics->isEmpty()) {
            return ['adjusted' => false, 'reason' => 'insufficient_data'];
        }

        $avgAccuracy = $metrics->avg('accuracy_rate');
        $avgPrecision = $metrics->avg('precision');
        $avgRecall = $metrics->avg('recall');

        $adjustments = [];

        // If too many false positives, increase threshold
        if ($avgPrecision < 0.7 && $avgRecall > 0.8) {
            $adjustments['threshold_increase'] = 5;
            $adjustments['reason'] = 'reducing_false_positives';
        }

        // If too many false negatives, decrease threshold
        if ($avgRecall < 0.7 && $avgPrecision > 0.8) {
            $adjustments['threshold_decrease'] = 5;
            $adjustments['reason'] = 'reducing_false_negatives';
        }

        // If overall accuracy is low, suggest retraining
        if ($avgAccuracy < 70) {
            $adjustments['suggest_retrain'] = true;
            $adjustments['reason'] = 'low_accuracy';
        }

        return $adjustments;
    }

    /**
     * Get learning insights
     */
    public function getLearningInsights(): array
    {
        return [
            'ai_detection' => [
                'accuracy' => $this->getAIDetectionAccuracy(30),
                'recent_metrics' => MLPerformanceMetric::where('model_type', 'ai_detection')
                    ->orderBy('date', 'desc')
                    ->take(7)
                    ->get(),
                'total_feedback' => AIDetectionFeedback::count(),
                'feedback_this_week' => AIDetectionFeedback::where('created_at', '>=', now()->subWeek())->count()
            ],
            'plagiarism' => [
                'accuracy' => $this->getPlagiarismAccuracy(30),
                'recent_metrics' => MLPerformanceMetric::where('model_type', 'plagiarism')
                    ->orderBy('date', 'desc')
                    ->take(7)
                    ->get(),
                'total_feedback' => PlagiarismFeedback::count(),
                'feedback_this_week' => PlagiarismFeedback::where('created_at', '>=', now()->subWeek())->count()
            ],
            'users_consented' => MLUserConsent::where('allow_model_training', true)->count()
        ];
    }

    /**
     * Check if user has given consent
     */
    private function hasUserConsent(int $userId): bool
    {
        $consent = MLUserConsent::where('user_id', $userId)->first();
        return $consent && $consent->allow_data_collection;
    }

    /**
     * Anonymize text by removing PII
     */
    private function anonymizeText(string $text): string
    {
        // Remove emails
        $text = preg_replace('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', '[EMAIL]', $text);
        
        // Remove phone numbers
        $text = preg_replace('/\b\d{3}[-.]?\d{3}[-.]?\d{4}\b/', '[PHONE]', $text);
        
        // Remove URLs
        $text = preg_replace('/https?:\/\/[^\s]+/', '[URL]', $text);
        
        // Limit length for storage
        return substr($text, 0, 5000);
    }

    /**
     * Get confidence level based on sample size
     */
    private function getConfidenceLevel(int $sampleSize): string
    {
        if ($sampleSize < 10) return 'very_low';
        if ($sampleSize < 50) return 'low';
        if ($sampleSize < 100) return 'medium';
        if ($sampleSize < 500) return 'high';
        return 'very_high';
    }

    /**
     * Calculate daily metrics (run via cron)
     */
    public function calculateDailyMetrics(): void
    {
        MLPerformanceMetric::calculateDailyMetrics('ai_detection');
        MLPerformanceMetric::calculateDailyMetrics('plagiarism');
        
        Log::info('Daily ML metrics calculated successfully');
    }
}
