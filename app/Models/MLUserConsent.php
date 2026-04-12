<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MLUserConsent extends Model
{
    protected $table = 'ml_user_consent';
    
    protected $fillable = [
        'user_id',
        'allow_data_collection',
        'allow_anonymized_storage',
        'allow_model_training',
        'consented_at',
        'ip_address'
    ];

    protected $casts = [
        'allow_data_collection' => 'boolean',
        'allow_anonymized_storage' => 'boolean',
        'allow_model_training' => 'boolean',
        'consented_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user has given full consent
     */
    public function hasFullConsent(): bool
    {
        return $this->allow_data_collection 
            && $this->allow_anonymized_storage 
            && $this->allow_model_training;
    }
}
