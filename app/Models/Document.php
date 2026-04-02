<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Document extends Model
{
    use HasUuids;

    protected $fillable = ['user_id', 'title', 'content', 'fingerprint'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
