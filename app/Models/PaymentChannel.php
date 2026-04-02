<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PaymentChannel extends Model
{
    protected $fillable = [
        'name', 'slug', 'icon', 'description',
        'credentials', 'is_enabled', 'sort_order',
    ];

    protected $casts = [
        'credentials' => 'array',
        'is_enabled'  => 'boolean',
    ];

    /**
     * Encrypt credentials before storing
     */
    public function setCredentialsAttribute($value)
    {
        if (is_array($value)) {
            $value = json_encode($value);
        }
        $this->attributes['credentials'] = Crypt::encryptString($value);
    }

    /**
     * Decrypt credentials when retrieving
     */
    public function getCredentialsAttribute($value)
    {
        if (!$value) {
            return [];
        }
        try {
            $decrypted = Crypt::decryptString($value);
            return json_decode($decrypted, true) ?? [];
        } catch (\Exception $e) {
            \Log::warning('Failed to decrypt payment channel credentials', [
                'channel_id' => $this->id,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }
}
