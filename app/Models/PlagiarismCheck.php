<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlagiarismCheck extends Model
{
    protected $fillable = [
        'user_id',
        'text',
        'similarity_score',
        'is_plagiarized',
        'matches'
    ];

    protected $casts = [
        'is_plagiarized' => 'boolean',
        'matches' => 'array',
        'similarity_score' => 'float'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
