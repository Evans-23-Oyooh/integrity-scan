<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Services\BillingService;

class ProcessExpiredSubscriptions extends Command
{
    protected $signature   = 'subscriptions:process-expired';
    protected $description = 'Automatically downgrade expired subscriptions to free plan';

    protected BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        parent::__construct();
        $this->billingService = $billingService;
    }

    public function handle(): int
    {
        $processed = 0;
        $failed    = 0;

        // chunk() streams rows in batches of 100 — never loads all users into memory at once
        User::where('subscription_plan', '!=', 'free')
            ->whereNotNull('subscription_ends_at')       // skip admin-granted plans with no expiry
            ->where('subscription_ends_at', '<=', now())
            ->select(['id', 'email', 'subscription_plan', 'subscription_ends_at'])
            ->chunk(100, function ($users) use (&$processed, &$failed) {
                foreach ($users as $user) {
                    // Capture the plan name BEFORE downgrade overwrites it
                    $oldPlan = $user->subscription_plan;

                    try {
                        if ($this->billingService->downgradePlan($user, 'Subscription expired automatically')) {
                            $processed++;
                            $this->info("Downgraded {$user->email} from {$oldPlan}");
                            Log::info('Subscription auto-downgraded', [
                                'user_id'  => $user->id,
                                'old_plan' => $oldPlan,
                            ]);
                        } else {
                            $failed++;
                            $this->warn("Downgrade returned false for {$user->email} (plan: {$oldPlan})");
                            Log::warning('Subscription downgrade returned false', [
                                'user_id'  => $user->id,
                                'old_plan' => $oldPlan,
                            ]);
                        }
                    } catch (\Throwable $e) {
                        $failed++;
                        $this->error("Exception downgrading {$user->email}: {$e->getMessage()}");
                        Log::error('Subscription downgrade exception', [
                            'user_id'  => $user->id,
                            'old_plan' => $oldPlan,
                            'error'    => $e->getMessage(),
                        ]);
                    }
                }
            });

        $this->info("Done — processed: {$processed}, failed: {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
