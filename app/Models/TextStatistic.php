<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TextStatistic extends Model
{
    protected $fillable = [
        'user_id',
        'text',
        'word_count',
        'character_count',
        'sentence_count',
        'paragraph_count',
        'reading_time'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
