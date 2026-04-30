<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'attachments',
        'status',
        'send_email',
        'published_at'
    ];

    protected $casts = [
        'attachments' => 'array',
        'send_email' => 'boolean',
        'published_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class);
    }

    public function emailLogs()
    {
        return $this->hasMany(BlogEmailLog::class);
    }

    public function isPublished()
    {
        return $this->status === 'published' && $this->published_at !== null;
    }
}
