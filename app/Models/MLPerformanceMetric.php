<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MLPerformanceMetric extends Model
{
    protected $fillable = [
        'model_type',
        'date',
        'total_predictions',
        'correct_predictions',
        'accuracy_rate',
        'true_positives',
        'true_negatives',
        'false_positives',
        'false_negatives',
        'precision',
        'recall',
        'f1_score',
        'threshold_adjustments'
    ];

    protected $casts = [
        'date' => 'date',
        'accuracy_rate' => 'float',
        'precision' => 'float',
        'recall' => 'float',
        'f1_score' => 'float',
        'threshold_adjustments' => 'array'
    ];

    /**
     * Calculate and update metrics for a given date
     */
    public static function calculateDailyMetrics(string $modelType, $date = null)
    {
        $date = $date ?? now()->toDateString();
        
        if ($modelType === 'ai_detection') {
            $feedback = AIDetectionFeedback::whereDate('created_at', $date)->get();
        } else {
            $feedback = PlagiarismFeedback::whereDate('created_at', $date)->get();
        }

        if ($feedback->isEmpty()) {
            return null;
        }

        $total = $feedback->count();
        $correct = $feedback->filter->isCorrect()->count();
        
        // Calculate confusion matrix
        $truePositives = $feedback->filter(function($f) use ($modelType) {
            if ($modelType === 'ai_detection') {
                return $f->predicted_score >= 60 && $f->user_says_ai;
            } else {
                return $f->predicted_score >= 40 && $f->user_says_plagiarized;
            }
        })->count();

        $trueNegatives = $feedback->filter(function($f) use ($modelType) {
            if ($modelType === 'ai_detection') {
                return $f->predicted_score < 60 && !$f->user_says_ai;
            } else {
                return $f->predicted_score < 40 && !$f->user_says_plagiarized;
            }
        })->count();

        $falsePositives = $feedback->filter(function($f) use ($modelType) {
            if ($modelType === 'ai_detection') {
                return $f->predicted_score >= 60 && !$f->user_says_ai;
            } else {
                return $f->predicted_score >= 40 && !$f->user_says_plagiarized;
            }
        })->count();

        $falseNegatives = $feedback->filter(function($f) use ($modelType) {
            if ($modelType === 'ai_detection') {
                return $f->predicted_score < 60 && $f->user_says_ai;
            } else {
                return $f->predicted_score < 40 && $f->user_says_plagiarized;
            }
        })->count();

        // Calculate metrics
        $precision = ($truePositives + $falsePositives) > 0 
            ? $truePositives / ($truePositives + $falsePositives) 
            : 0;
            
        $recall = ($truePositives + $falseNegatives) > 0 
            ? $truePositives / ($truePositives + $falseNegatives) 
            : 0;
            
        $f1Score = ($precision + $recall) > 0 
            ? 2 * ($precision * $recall) / ($precision + $recall) 
            : 0;

        return self::updateOrCreate(
            ['model_type' => $modelType, 'date' => $date],
            [
                'total_predictions' => $total,
                'correct_predictions' => $correct,
                'accuracy_rate' => $total > 0 ? ($correct / $total) * 100 : 0,
                'true_positives' => $truePositives,
                'true_negatives' => $trueNegatives,
                'false_positives' => $falsePositives,
                'false_negatives' => $falseNegatives,
                'precision' => $precision,
                'recall' => $recall,
                'f1_score' => $f1Score
            ]
        );
    }
}
