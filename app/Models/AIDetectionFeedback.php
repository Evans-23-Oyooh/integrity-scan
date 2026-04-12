<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIDetectionFeedback extends Model
{
    protected $table = 'ai_detection_feedback';
    
    protected $fillable = [
        'user_id',
        'text_sample',
        'predicted_score',
        'user_says_ai',
        'confidence_rating',
        'detection_indicators',
        'ip_address'
    ];

    protected $casts = [
        'user_says_ai' => 'boolean',
        'predicted_score' => 'float',
        'detection_indicators' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if prediction was correct
     */
    public function isCorrect(): bool
    {
        $predictedAI = $this->predicted_score >= 60;
        return $predictedAI === $this->user_says_ai;
    }
}
