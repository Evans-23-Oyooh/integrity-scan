<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Form extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'fields',
        'settings',
        'slug',
        'is_active',
        'allow_multiple_submissions',
        'closes_at'
    ];

    protected $casts = [
        'fields' => 'array',
        'settings' => 'array',
        'is_active' => 'boolean',
        'allow_multiple_submissions' => 'boolean',
        'closes_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function responses()
    {
        return $this->hasMany(FormResponse::class);
    }

    public function collaborators()
    {
        return $this->hasMany(FormCollaborator::class);
    }

    public function isCollaborator($userId)
    {
        return $this->collaborators()->where('user_id', $userId)->exists();
    }

    public function canEdit($userId)
    {
        if ($this->user_id === $userId) {
            return true;
        }
        
        return $this->collaborators()
            ->where('user_id', $userId)
            ->where('role', 'editor')
            ->exists();
    }

    public function canView($userId)
    {
        if ($this->user_id === $userId) {
            return true;
        }
        
        return $this->collaborators()->where('user_id', $userId)->exists();
    }
}
