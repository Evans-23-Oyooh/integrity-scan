<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name', 'slug', 'price', 'description',
        'features', 'features_access', 'max_documents', 'max_forms',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'features'        => 'array',
        'features_access' => 'array',
        'is_active'       => 'boolean',
        'price'           => 'decimal:2',
    ];

    public function canAccess(string $feature): bool
    {
        $access = $this->features_access[$feature] ?? null;
        return $access ? (bool) $access['enabled'] : false;
    }

    public function getLimit(string $feature): int
    {
        $access = $this->features_access[$feature] ?? null;
        return $access ? (int) $access['limit'] : 0;
    }
}
