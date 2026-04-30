<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogEmailLog extends Model
{
    protected $fillable = [
        'blog_post_id',
        'user_id',
        'sent_at',
        'status',
        'opened_at',
        'clicked_at'
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'opened_at' => 'datetime',
        'clicked_at' => 'datetime',
    ];

    public function post()
    {
        return $this->belongsTo(BlogPost::class, 'blog_post_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
