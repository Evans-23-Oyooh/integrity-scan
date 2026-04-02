<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'reference',
        'plan',
        'amount',
        'currency',
        'status',
        'channel',
        'billing_period',
        'paystack_data',
    ];

    protected $casts = [
        'paystack_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
