<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingAuditLog extends Model
{
    protected $table = 'billing_audit_logs';

    protected $fillable = [
        'user_id',
        'admin_id',
        'action',
        'old_plan',
        'new_plan',
        'old_price',
        'new_price',
        'payment_status',
        'payment_reference',
        'reason',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
