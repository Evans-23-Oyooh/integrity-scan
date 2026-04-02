<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;
use App\Models\PaymentChannel;

class PlansAndChannelsSeeder extends Seeder
{
    public function run(): void
    {
        // Subscription Plans
        $plans = [
            [
                'name'         => 'Basic',
                'slug'         => 'basic',
                'price'        => 999.00,
                'description'  => 'Perfect for individuals getting started',
                'features'     => ['5 documents/month', 'Basic plagiarism detection', '3 forms', '50 form responses'],
                'max_documents'=> 5,
                'max_forms'    => 3,
                'is_active'    => true,
                'sort_order'   => 1,
            ],
            [
                'name'         => 'Pro',
                'slug'         => 'pro',
                'price'        => 2499.00,
                'description'  => 'For professionals who need more power',
                'features'     => ['100 documents/month', 'Advanced plagiarism detection', 'Unlimited forms', '1,000 form responses', 'AI content detection', 'Excel export', 'Priority support'],
                'max_documents'=> 100,
                'max_forms'    => -1,
                'is_active'    => true,
                'sort_order'   => 2,
            ],
            [
                'name'         => 'Enterprise',
                'slug'         => 'enterprise',
                'price'        => 5999.00,
                'description'  => 'For teams and organizations',
                'features'     => ['Unlimited documents', 'Premium plagiarism detection', 'Unlimited forms', 'Unlimited responses', 'Advanced AI detection', 'Team collaboration', 'API access', '24/7 support'],
                'max_documents'=> -1,
                'max_forms'    => -1,
                'is_active'    => true,
                'sort_order'   => 3,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        // Payment Channel - Paystack
        PaymentChannel::updateOrCreate(
            ['slug' => 'paystack'],
            [
                'name'        => 'Paystack',
                'slug'        => 'paystack',
                'icon'        => 'fas fa-credit-card',
                'description' => 'Accept payments via Paystack (Card, Mobile Money, Bank)',
                'credentials' => [
                    'secret_key' => config('services.paystack.secret_key'),
                    'public_key' => config('services.paystack.public_key'),
                ],
                'is_enabled'  => true,
                'sort_order'  => 1,
            ]
        );

        $this->command->info('Plans and payment channels seeded successfully!');
    }
}
