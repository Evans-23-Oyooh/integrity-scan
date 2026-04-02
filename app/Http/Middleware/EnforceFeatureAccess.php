<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\BillingService;

class EnforceFeatureAccess
{
    protected $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function handle(Request $request, Closure $next, string $featureKey)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Verify subscription is still valid
        if (!$this->billingService->verifySubscriptionValidity($user)) {
            return response()->json(['error' => 'Subscription expired'], 403);
        }

        // Check if user can access feature
        if (!$this->billingService->canAccessFeature($user, $featureKey)) {
            return response()->json([
                'error' => 'Feature not available in your plan',
                'feature' => $featureKey,
                'upgrade_url' => route('upgrade'),
            ], 403);
        }

        // Check if user has reached daily limit
        if ($this->billingService->hasReachedFeatureLimit($user, $featureKey)) {
            $remaining = $this->billingService->getRemainingUsage($user, $featureKey);
            return response()->json([
                'error' => 'Daily limit reached for this feature',
                'feature' => $featureKey,
                'remaining' => $remaining,
                'upgrade_url' => route('upgrade'),
            ], 429);
        }

        return $next($request);
    }
}
