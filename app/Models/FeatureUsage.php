<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureUsage extends Model
{
    protected $table = 'feature_usage';

    protected $fillable = [
        'user_id',
        'feature_key',
        'usage_count',
        'usage_date',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'usage_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function incrementUsage(int $userId, string $featureKey, array $metadata = []): void
    {
        $today = now()->toDateString();
        
        $usage = self::where('user_id', $userId)
            ->where('feature_key', $featureKey)
            ->where('usage_date', $today)
            ->first();

        if ($usage) {
            $usage->increment('usage_count');
            if (!empty($metadata)) {
                $usage->metadata = array_merge($usage->metadata ?? [], $metadata);
                $usage->save();
            }
        } else {
            self::create([
                'user_id' => $userId,
                'feature_key' => $featureKey,
                'usage_count' => 1,
                'usage_date' => $today,
                'metadata' => $metadata,
            ]);
        }
    }

    public static function getTodayUsage(int $userId, string $featureKey): int
    {
        return self::where('user_id', $userId)
            ->where('feature_key', $featureKey)
            ->where('usage_date', now()->toDateString())
            ->value('usage_count') ?? 0;
    }
}
