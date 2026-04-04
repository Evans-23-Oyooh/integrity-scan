<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentChannel;

class PaymentChannelSeeder extends Seeder
{
    public function run(): void
    {
        PaymentChannel::truncate();

        PaymentChannel::create([
            'name' => 'Paystack',
            'slug' => 'paystack',
            'icon' => 'fas fa-credit-card',
            'description' => 'Accept payments via Paystack (Cards, Bank Transfer, USSD)',
            'credentials' => [
                'public_key' => env('PAYSTACK_PUBLIC_KEY', ''),
                'secret_key' => env('PAYSTACK_SECRET_KEY', ''),
            ],
            'is_enabled' => true,
            'sort_order' => 1,
        ]);

        PaymentChannel::create([
            'name' => 'Credit/Debit Card',
            'slug' => 'card',
            'icon' => 'fas fa-credit-card',
            'description' => 'Accept payments via Visa, Mastercard, and other card networks',
            'credentials' => [
                'api_key' => '',
                'api_secret' => '',
                'merchant_id' => '',
            ],
            'is_enabled' => false,
            'sort_order' => 2,
        ]);

        PaymentChannel::create([
            'name' => 'PayPal',
            'slug' => 'paypal',
            'icon' => 'fab fa-paypal',
            'description' => 'Accept payments through PayPal',
            'credentials' => [
                'client_id' => '',
                'client_secret' => '',
                'mode' => 'sandbox',
            ],
            'is_enabled' => false,
            'sort_order' => 3,
        ]);

        PaymentChannel::create([
            'name' => 'Stripe',
            'slug' => 'stripe',
            'icon' => 'fab fa-stripe',
            'description' => 'Accept payments via Stripe',
            'credentials' => [
                'public_key' => '',
                'secret_key' => '',
                'webhook_secret' => '',
            ],
            'is_enabled' => false,
            'sort_order' => 4,
        ]);

        PaymentChannel::create([
            'name' => 'M-Pesa',
            'slug' => 'mpesa',
            'icon' => 'fas fa-mobile-alt',
            'description' => 'Accept mobile money payments via M-Pesa',
            'credentials' => [
                'consumer_key' => '',
                'consumer_secret' => '',
                'business_shortcode' => '',
                'passkey' => '',
                'environment' => 'sandbox',
            ],
            'is_enabled' => false,
            'sort_order' => 5,
        ]);

        PaymentChannel::create([
            'name' => 'Bank Transfer',
            'slug' => 'bank',
            'icon' => 'fas fa-university',
            'description' => 'Accept direct bank transfers',
            'credentials' => [
                'account_name' => '',
                'account_number' => '',
                'bank_name' => '',
                'swift_code' => '',
                'iban' => '',
            ],
            'is_enabled' => false,
            'sort_order' => 6,
        ]);
    }
}
