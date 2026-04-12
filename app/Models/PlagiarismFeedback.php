<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlagiarismFeedback extends Model
{
    protected $table = 'plagiarism_feedback';
    
    protected $fillable = [
        'user_id',
        'text_sample',
        'predicted_score',
        'user_says_plagiarized',
        'confidence_rating',
        'matches_found',
        'ip_address'
    ];

    protected $casts = [
        'user_says_plagiarized' => 'boolean',
        'predicted_score' => 'float',
        'matches_found' => 'array'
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
        $predictedPlagiarized = $this->predicted_score >= 40;
        return $predictedPlagiarized === $this->user_says_plagiarized;
    }
}
