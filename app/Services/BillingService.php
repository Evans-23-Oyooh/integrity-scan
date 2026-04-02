<?php

namespace App\Services;

use App\Models\User;
use App\Models\SubscriptionPlan;
use App\Models\BillingAuditLog;
use App\Models\FeatureUsage;
use Illuminate\Support\Facades\DB;

class BillingService
{
    /**
     * Upgrade user to a paid plan with payment verification
     */
    public function upgradePlan(User $user, string $planSlug, string $paymentReference, float $amount, ?int $adminId = null, string $billingPeriod = 'monthly'): bool
    {
        $plan = SubscriptionPlan::where('slug', $planSlug)->firstOrFail();

        // Verify payment amount matches plan price (supports monthly and yearly billing)
        $expectedMonthly = (float) $plan->price;
        $expectedYearly  = round($expectedMonthly * 12 * 0.8, 2);
        $paid            = round((float) $amount, 2);

        if ($paid !== $expectedMonthly && $paid !== $expectedYearly) {
            \Log::warning("Payment amount mismatch for user {$user->id}: expected {$expectedMonthly} or {$expectedYearly}, got {$paid}");
            return false;
        }

        $isYearly = ($paid === $expectedYearly && $paid !== $expectedMonthly);

        DB::beginTransaction();
        try {
            $oldPlan = $user->subscription_plan;
            $oldPrice = $this->getPlanPrice($oldPlan);

            $user->update([
                'subscription_plan'      => $planSlug,
                'subscription_starts_at' => now(),
                'subscription_ends_at'   => $isYearly ? now()->addYear() : now()->addMonth(),
                'payment_method'         => 'paystack',
            ]);

            // Log the change
            BillingAuditLog::create([
                'user_id' => $user->id,
                'admin_id' => $adminId,
                'action' => 'plan_upgrade',
                'old_plan' => $oldPlan,
                'new_plan' => $planSlug,
                'old_price' => $oldPrice,
                'new_price' => $plan->price,
                'payment_status' => 'verified',
                'payment_reference' => $paymentReference,
                'reason' => 'User payment processed',
                'metadata' => [
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Plan upgrade failed for user {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Downgrade user to free plan
     */
    public function downgradePlan(User $user, string $reason = 'Subscription expired', ?int $adminId = null): bool
    {
        DB::beginTransaction();
        try {
            $oldPlan = $user->subscription_plan;
            $oldPrice = $this->getPlanPrice($oldPlan);

            $user->update([
                'subscription_plan' => 'free',
                'subscription_starts_at' => null,
                'subscription_ends_at' => null,
                'payment_method' => null,
            ]);

            BillingAuditLog::create([
                'user_id' => $user->id,
                'admin_id' => $adminId,
                'action' => 'plan_downgrade',
                'old_plan' => $oldPlan,
                'new_plan' => 'free',
                'old_price' => $oldPrice,
                'new_price' => 0,
                'payment_status' => 'downgraded',
                'reason' => $reason,
                'metadata' => [
                    'ip_address' => request()->ip(),
                ],
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Plan downgrade failed for user {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if user can access a feature
     */
    public function canAccessFeature(User $user, string $featureKey): bool
    {
        $plan = $user->activePlan();
        if (!$plan) {
            return false;
        }

        $access = $plan->features_access[$featureKey] ?? null;
        return $access ? (bool) $access['enabled'] : false;
    }

    /**
     * Check if user has reached feature limit
     */
    public function hasReachedFeatureLimit(User $user, string $featureKey): bool
    {
        $plan = $user->activePlan();
        if (!$plan) {
            return true;
        }

        $access = $plan->features_access[$featureKey] ?? null;
        if (!$access || !$access['enabled']) {
            return true;
        }

        $limit = (int) $access['limit'];
        if ($limit === -1) {
            return false; // Unlimited
        }

        $usage = FeatureUsage::getTodayUsage($user->id, $featureKey);
        return $usage >= $limit;
    }

    /**
     * Get remaining feature usage for today
     */
    public function getRemainingUsage(User $user, string $featureKey): int
    {
        $plan = $user->activePlan();
        if (!$plan) {
            return 0;
        }

        $access = $plan->features_access[$featureKey] ?? null;
        if (!$access || !$access['enabled']) {
            return 0;
        }

        $limit = (int) $access['limit'];
        if ($limit === -1) {
            return PHP_INT_MAX; // Unlimited
        }

        $usage = FeatureUsage::getTodayUsage($user->id, $featureKey);
        return max(0, $limit - $usage);
    }

    /**
     * Record feature usage
     */
    public function recordFeatureUsage(User $user, string $featureKey, array $metadata = []): void
    {
        if ($this->canAccessFeature($user, $featureKey)) {
            FeatureUsage::incrementUsage($user->id, $featureKey, $metadata);
        }
    }

    /**
     * Get billing history for user
     */
    public function getBillingHistory(User $user, int $limit = 50)
    {
        return BillingAuditLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get admin audit trail
     */
    public function getAdminAuditTrail(int $adminId, int $limit = 100)
    {
        return BillingAuditLog::where('admin_id', $adminId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Verify subscription is still valid
     */
    public function verifySubscriptionValidity(User $user): bool
    {
        if ($user->subscription_plan === 'free') {
            return true;
        }

        if (!$user->subscription_ends_at) {
            return false;
        }

        if (now()->gt($user->subscription_ends_at)) {
            $this->downgradePlan($user, 'Subscription expired automatically');
            return false;
        }

        return true;
    }

    /**
     * Get plan price
     */
    private function getPlanPrice(?string $planSlug): float
    {
        if (!$planSlug || $planSlug === 'free') {
            return 0;
        }

        return (float) (SubscriptionPlan::where('slug', $planSlug)->value('price') ?? 0);
    }
}
