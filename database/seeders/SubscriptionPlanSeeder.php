<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        // Only update/create the free plan — never touch admin-created plans
        SubscriptionPlan::updateOrCreate(
            ['slug' => 'free'],
            [
                'name'          => 'Free',
                'price'         => 0,
                'description'   => 'Essential tools, no credit card required',
                'sort_order'    => 1,
                'is_active'     => true,
                'max_documents' => 5,
                'max_forms'     => 5,
                'features'      => [
                    '5 uses per service/month',
                    'All features included',
                    'No credit card required',
                ],
                'features_access' => [
                    'plagiarism_check'   => ['enabled' => true, 'limit' => 5],
                    'plagiarism_removal' => ['enabled' => true, 'limit' => 5],
                    'ai_detection'       => ['enabled' => true, 'limit' => 5],
                    'ai_humanizer'       => ['enabled' => true, 'limit' => 5],
                    'text_summary'       => ['enabled' => true, 'limit' => 5],
                    'sentiment_analysis' => ['enabled' => true, 'limit' => 5],
                    'text_statistics'    => ['enabled' => true, 'limit' => 5],
                    'text_to_speech'     => ['enabled' => true, 'limit' => 5],
                    'speech_to_text'     => ['enabled' => true, 'limit' => 5],
                    'url_shortener'      => ['enabled' => true, 'limit' => 5],
                    'qr_generator'       => ['enabled' => true, 'limit' => 5],
                    'add_document'       => ['enabled' => true, 'limit' => 5],
                    'create_form'        => ['enabled' => true, 'limit' => 5],
                    'analytics'          => ['enabled' => true, 'limit' => 5],
                    'image_converter'    => ['enabled' => true, 'limit' => 5],
                    'doc_converter'      => ['enabled' => true, 'limit' => 5],
                    'video_to_audio'     => ['enabled' => true, 'limit' => 5],
                ],
            ]
        );
    }
}
