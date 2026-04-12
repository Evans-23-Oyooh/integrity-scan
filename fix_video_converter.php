<?php

/**
 * Fix Video Converter Access
 * 
 * This script checks and fixes the video converter feature access issue
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║          Video Converter Access Fix                            ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
echo "\n";

// Check if user is logged in
if (!auth()->check()) {
    echo "❌ No user logged in\n";
    echo "\nPlease:\n";
    echo "1. Login to http://127.0.0.1:8000/login\n";
    echo "2. Then try accessing http://127.0.0.1:8000/video-converter\n";
    exit(1);
}

$user = auth()->user();
echo "✅ User: {$user->name} (ID: {$user->id})\n";
echo "✅ Email: {$user->email}\n";
echo "\n";

// Check subscription
$subscription = $user->subscription;
if (!$subscription) {
    echo "⚠️  No active subscription found\n";
    echo "\nCreating FREE plan subscription...\n";
    
    // Get or create FREE plan
    $freePlan = \App\Models\Plan::where('name', 'Free')->first();
    if (!$freePlan) {
        echo "❌ Free plan not found in database\n";
        echo "\nPlease run: php artisan db:seed --class=PlanSeeder\n";
        exit(1);
    }
    
    // Create subscription
    $subscription = \App\Models\Subscription::create([
        'user_id' => $user->id,
        'plan_id' => $freePlan->id,
        'status' => 'active',
        'starts_at' => now(),
        'ends_at' => now()->addYear(),
    ]);
    
    echo "✅ Created FREE plan subscription\n";
} else {
    echo "✅ Subscription: {$subscription->plan->name}\n";
    echo "✅ Status: {$subscription->status}\n";
}

echo "\n";

// Check feature access
$features = $subscription->plan->features ?? [];
echo "Plan Features:\n";
foreach ($features as $key => $value) {
    $status = $value ? '✅' : '❌';
    echo "  {$status} {$key}: " . ($value ? 'Enabled' : 'Disabled') . "\n";
}

echo "\n";

// Check video_to_audio feature
if (!isset($features['video_to_audio']) || !$features['video_to_audio']) {
    echo "⚠️  video_to_audio feature is NOT enabled\n";
    echo "\nEnabling video_to_audio feature...\n";
    
    $features['video_to_audio'] = true;
    $subscription->plan->update(['features' => $features]);
    
    echo "✅ video_to_audio feature enabled\n";
} else {
    echo "✅ video_to_audio feature is already enabled\n";
}

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                    Fix Complete                                 ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "You can now access: http://127.0.0.1:8000/video-converter\n";
echo "\n";
