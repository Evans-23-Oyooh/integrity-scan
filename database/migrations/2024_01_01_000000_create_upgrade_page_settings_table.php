<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('upgrade_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        // Insert default values
        $defaults = [
            'header_title' => 'Choose Your Plan',
            'header_description' => 'All plans include access to IntegrityScan\'s core platform',
            'faq_items' => json_encode([
                [
                    'question' => 'Can I change my plan later?',
                    'answer' => 'Yes, you can upgrade at any time. Changes take effect immediately after payment.'
                ],
                [
                    'question' => 'What payment methods do you accept?',
                    'answer' => 'We accept M-Pesa, Visa, Mastercard, and bank transfers via Paystack.'
                ],
                [
                    'question' => 'What happens when I hit a limit?',
                    'answer' => 'You will see a notification and can upgrade anytime or wait for the next billing cycle.'
                ],
                [
                    'question' => 'Is there a free trial for paid plans?',
                    'answer' => 'The Free plan is available forever with no credit card required.'
                ]
            ]),
            'yearly_savings_text' => 'Save 20% yearly',
            'show_comparison_table' => '1',
            'show_faq_section' => '1',
        ];

        foreach ($defaults as $key => $value) {
            \DB::table('upgrade_page_settings')->insert([
                'key' => $key,
                'value' => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('upgrade_page_settings');
    }
};
