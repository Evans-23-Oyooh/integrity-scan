<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortenedUrl extends Model
{
    protected $fillable = [
        'user_id',
        'original_url',
        'short_code',
        'custom_alias',
        'clicks',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function incrementClicks()
    {
        $this->increment('clicks');
    }

    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function getShortUrl()
    {
        $code = $this->custom_alias ?? $this->short_code;
        return url('/s/' . $code);
    }
}
