<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpeechTranscription extends Model
{
    protected $table = 'speech_transcriptions';

    protected $fillable = [
        'user_id',
        'transcript',
        'language',
        'confidence',
        'provider',
        'duration',
        'word_count',
        'metadata',
        'edited_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'confidence' => 'float',
        'duration' => 'float',
        'word_count' => 'integer',
        'edited_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the transcription
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get confidence level label
     */
    public function getConfidenceLevelAttribute(): string
    {
        if ($this->confidence >= 90) {
            return 'Very High';
        } elseif ($this->confidence >= 75) {
            return 'High';
        } elseif ($this->confidence >= 60) {
            return 'Medium';
        } else {
            return 'Low';
        }
    }

    /**
     * Get duration formatted
     */
    public function getFormattedDurationAttribute(): string
    {
        $seconds = (int) $this->duration;
        $minutes = intdiv($seconds, 60);
        $secs = $seconds % 60;
        
        return sprintf('%d:%02d', $minutes, $secs);
    }

    /**
     * Get file name from metadata
     */
    public function getFileNameAttribute(): string
    {
        return $this->metadata['file_name'] ?? 'Unknown';
    }

    /**
     * Get file size from metadata
     */
    public function getFileSizeAttribute(): int
    {
        return $this->metadata['file_size'] ?? 0;
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Check if transcription was edited
     */
    public function isEdited(): bool
    {
        return $this->edited_at !== null;
    }

    /**
     * Get word-level details
     */
    public function getWords(): array
    {
        return $this->metadata['words'] ?? [];
    }

    /**
     * Get transcript preview
     */
    public function getPreviewAttribute(): string
    {
        $preview = substr($this->transcript, 0, 150);
        if (strlen($this->transcript) > 150) {
            $preview .= '...';
        }
        return $preview;
    }
}
