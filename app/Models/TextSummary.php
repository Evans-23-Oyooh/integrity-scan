<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TextSummary extends Model
{
    protected $table = 'text_summaries';

    protected $fillable = [
        'user_id',
        'original_text',
        'summary',
        'compression_ratio',
        'method',
        'quality_score',
        'keywords',
        'statistics',
    ];

    protected $casts = [
        'compression_ratio' => 'float',
        'quality_score' => 'float',
        'keywords' => 'array',
        'statistics' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the summary
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get quality level label
     */
    public function getQualityLevelAttribute(): string
    {
        if ($this->quality_score >= 80) {
            return 'Excellent';
        } elseif ($this->quality_score >= 60) {
            return 'Good';
        } elseif ($this->quality_score >= 40) {
            return 'Fair';
        } else {
            return 'Poor';
        }
    }

    /**
     * Get compression percentage
     */
    public function getCompressionPercentageAttribute(): float
    {
        return round((1 - $this->compression_ratio) * 100, 1);
    }

    /**
     * Get original word count
     */
    public function getOriginalWordCountAttribute(): int
    {
        return str_word_count($this->original_text);
    }

    /**
     * Get summary word count
     */
    public function getSummaryWordCountAttribute(): int
    {
        return str_word_count($this->summary);
    }

    /**
     * Get top keywords
     */
    public function getTopKeywordsAttribute(): array
    {
        if (!$this->keywords) {
            return [];
        }
        return array_slice($this->keywords, 0, 5);
    }

    /**
     * Get summary preview
     */
    public function getPreviewAttribute(): string
    {
        $preview = substr($this->summary, 0, 150);
        if (strlen($this->summary) > 150) {
            $preview .= '...';
        }
        return $preview;
    }

    /**
     * Get method label
     */
    public function getMethodLabelAttribute(): string
    {
        return match($this->method) {
            'extractive' => 'Extractive',
            'abstractive' => 'Abstractive',
            'abstractive_ml' => 'AI Abstractive',
            'bullet' => 'Bullet Points',
            default => 'Unknown',
        };
    }

    /**
     * Check if summary is high quality
     */
    public function isHighQuality(): bool
    {
        return $this->quality_score >= 70;
    }

    /**
     * Get statistics
     */
    public function getStats(): array
    {
        return $this->statistics ?? [];
    }
}
