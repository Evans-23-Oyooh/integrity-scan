<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SentimentAnalysis extends Model
{
    protected $table = 'sentiment_analyses';

    protected $fillable = [
        'user_id',
        'text',
        'sentiment',
        'positive_score',
        'negative_score',
        'neutral_score',
        'confidence',
        'dominant_emotion',
        'emotion_scores',
        'polarity_score',
        'subjectivity_score',
        'aspects',
        'context_aware_score',
        'intensity',
    ];

    protected $casts = [
        'positive_score' => 'float',
        'negative_score' => 'float',
        'neutral_score' => 'float',
        'confidence' => 'float',
        'emotion_scores' => 'array',
        'polarity_score' => 'float',
        'subjectivity_score' => 'float',
        'aspects' => 'array',
        'context_aware_score' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the analysis
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get sentiment label
     */
    public function getSentimentLabelAttribute(): string
    {
        return match($this->sentiment) {
            'positive' => 'Positive 😊',
            'negative' => 'Negative 😞',
            'neutral' => 'Neutral 😐',
            default => 'Unknown',
        };
    }

    /**
     * Get sentiment color
     */
    public function getSentimentColorAttribute(): string
    {
        return match($this->sentiment) {
            'positive' => '#10b981',
            'negative' => '#ef4444',
            'neutral' => '#6b7280',
            default => '#9ca3af',
        };
    }

    /**
     * Get intensity label
     */
    public function getIntensityLabelAttribute(): string
    {
        return match($this->intensity) {
            'very_high' => 'Very High',
            'high' => 'High',
            'moderate' => 'Moderate',
            'low' => 'Low',
            'very_low' => 'Very Low',
            default => 'Unknown',
        };
    }

    /**
     * Get confidence level label
     */
    public function getConfidenceLevelAttribute(): string
    {
        if ($this->confidence >= 0.8) {
            return 'Very High';
        } elseif ($this->confidence >= 0.6) {
            return 'High';
        } elseif ($this->confidence >= 0.4) {
            return 'Medium';
        } else {
            return 'Low';
        }
    }

    /**
     * Get dominant emotion label
     */
    public function getDominantEmotionLabelAttribute(): string
    {
        return match($this->dominant_emotion) {
            'joy' => 'Joy 😄',
            'sadness' => 'Sadness 😢',
            'anger' => 'Anger 😠',
            'fear' => 'Fear 😨',
            'surprise' => 'Surprise 😲',
            'trust' => 'Trust 🤝',
            'neutral' => 'Neutral 😐',
            default => 'Unknown',
        };
    }

    /**
     * Get text preview
     */
    public function getPreviewAttribute(): string
    {
        $preview = substr($this->text, 0, 150);
        if (strlen($this->text) > 150) {
            $preview .= '...';
        }
        return $preview;
    }

    /**
     * Get polarity label
     */
    public function getPolarityLabelAttribute(): string
    {
        if ($this->polarity_score > 0.5) {
            return 'Strongly Positive';
        } elseif ($this->polarity_score > 0.1) {
            return 'Positive';
        } elseif ($this->polarity_score < -0.5) {
            return 'Strongly Negative';
        } elseif ($this->polarity_score < -0.1) {
            return 'Negative';
        } else {
            return 'Neutral';
        }
    }

    /**
     * Get subjectivity label
     */
    public function getSubjectivityLabelAttribute(): string
    {
        if ($this->subjectivity_score > 0.6) {
            return 'Very Subjective';
        } elseif ($this->subjectivity_score > 0.4) {
            return 'Subjective';
        } elseif ($this->subjectivity_score > 0.2) {
            return 'Balanced';
        } else {
            return 'Objective';
        }
    }

    /**
     * Check if sentiment is positive
     */
    public function isPositive(): bool
    {
        return $this->sentiment === 'positive';
    }

    /**
     * Check if sentiment is negative
     */
    public function isNegative(): bool
    {
        return $this->sentiment === 'negative';
    }

    /**
     * Check if sentiment is neutral
     */
    public function isNeutral(): bool
    {
        return $this->sentiment === 'neutral';
    }

    /**
     * Get aspect sentiments
     */
    public function getAspects(): array
    {
        return $this->aspects ?? [];
    }

    /**
     * Get emotion scores
     */
    public function getEmotions(): array
    {
        return $this->emotion_scores ?? [];
    }

    /**
     * Get top emotion
     */
    public function getTopEmotion(): string
    {
        $emotions = $this->getEmotions();
        if (empty($emotions)) {
            return 'neutral';
        }
        
        arsort($emotions);
        return array_key_first($emotions);
    }

    /**
     * Get sentiment summary
     */
    public function getSummary(): string
    {
        $sentiment = $this->sentiment_label;
        $intensity = $this->intensity_label;
        $emotion = $this->dominant_emotion_label;
        
        return "{$sentiment} ({$intensity} intensity) - Dominant emotion: {$emotion}";
    }
}
