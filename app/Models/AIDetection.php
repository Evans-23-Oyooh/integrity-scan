<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIDetection extends Model
{
    protected $table = 'a_i_detections';
    
    protected $fillable = [
        'user_id',
        'text',
        'ai_probability',
        'is_ai_generated'
    ];

    protected $casts = [
        'is_ai_generated' => 'boolean',
        'ai_probability' => 'float'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
