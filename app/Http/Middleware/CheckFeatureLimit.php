<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SubscriptionPlan;

class CheckFeatureLimit
{
    private array $usageMap = [
        'plagiarism_check'   => [\App\Models\PlagiarismCheck::class,     'user_id'],
        'plagiarism_removal' => [\App\Models\PlagiarismCheck::class,     'user_id'],
        'ai_detection'       => [\App\Models\AIDetection::class,         'user_id'],
        'ai_humanizer'       => [\App\Models\AIDetection::class,         'user_id'],
        'text_summary'       => [\App\Models\TextSummary::class,         'user_id'],
        'sentiment_analysis' => [\App\Models\SentimentAnalysis::class,   'user_id'],
        'text_statistics'    => [\App\Models\TextStatistic::class,       'user_id'],
        'url_shortener'      => [\App\Models\ShortenedUrl::class,        'user_id'],
        'qr_generator'       => [\App\Models\ShortenedUrl::class,        'user_id'],
        'add_document'       => [\App\Models\Document::class,            'user_id'],
        'create_form'        => [\App\Models\Form::class,                'user_id'],
        'text_to_speech'     => [\App\Models\SpeechTranscription::class, 'user_id'],
        'speech_to_text'     => [\App\Models\SpeechTranscription::class, 'user_id'],
        'image_converter'    => [\App\Models\Document::class,            'user_id'],
        'doc_converter'      => [\App\Models\Document::class,            'user_id'],
        'video_to_audio'     => [\App\Models\Document::class,            'user_id'],
        'analytics'          => [\App\Models\Document::class,            'user_id'],
    ];

    // Human-readable feature names
    private array $featureNames = [
        'plagiarism_check'   => 'Plagiarism Check',
        'plagiarism_removal' => 'AI Humanizer',
        'ai_detection'       => 'AI Detection',
        'text_summary'       => 'Text Summary',
        'sentiment_analysis' => 'Sentiment Analysis',
        'text_statistics'    => 'Text Statistics',
        'url_shortener'      => 'URL Shortener',
        'qr_generator'       => 'QR Generator',
        'add_document'       => 'Document Upload',
        'create_form'        => 'Form Builder',
        'text_to_speech'     => 'Text to Speech',
        'speech_to_text'     => 'Speech to Text',
        'image_converter'    => 'Image Converter',
        'doc_converter'      => 'Document Converter',
        'video_to_audio'     => 'Video to Audio',
        'analytics'          => 'Analytics Dashboard',
    ];

    public function handle(Request $request, Closure $next, string $feature)
    {
        $user = Auth::user();
        if (!$user) return $next($request);

        $planSlug = $user->subscription_plan ?? 'free';
        $plan     = SubscriptionPlan::where('slug', $planSlug)->first()
                 ?? SubscriptionPlan::where('slug', 'free')->first();

        if (!$plan) return $next($request);

        $access      = $plan->features_access[$feature] ?? null;
        $featureName = $this->featureNames[$feature] ?? ucfirst(str_replace('_', ' ', $feature));

        // Feature disabled on this plan
        if (!$access || !$access['enabled']) {
            return $this->block(
                $request,
                $featureName,
                "The <strong>{$featureName}</strong> feature is not available on the <strong>" . ucfirst($planSlug) . "</strong> plan.",
                $planSlug,
                0,
                0,
                'disabled'
            );
        }

        $limit = (int) $access['limit'];

        // Unlimited — always allow
        if ($limit === -1) return $next($request);

        $used = $this->getUsage($user->id, $feature);

        if ($used >= $limit) {
            return $this->block(
                $request,
                $featureName,
                "You've used all <strong>{$limit}</strong> of your monthly <strong>{$featureName}</strong> allowance on the <strong>" . ucfirst($planSlug) . "</strong> plan.",
                $planSlug,
                $used,
                $limit,
                'exhausted'
            );
        }

        return $next($request);
    }

    private function getUsage(int $userId, string $feature): int
    {
        if (!isset($this->usageMap[$feature])) return 0;

        [$model, $column] = $this->usageMap[$feature];

        return $model::where($column, $userId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    private function block(Request $request, string $featureName, string $message, string $plan, int $used, int $limit, string $reason)
    {
        // AJAX / JSON requests
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'error'       => strip_tags($message),
                'feature'     => $featureName,
                'plan'        => $plan,
                'used'        => $used,
                'limit'       => $limit,
                'reason'      => $reason,
                'upgrade_url' => route('upgrade'),
            ], 403);
        }

        // Full page block view
        return response()->view('errors.feature-blocked', [
            'featureName' => $featureName,
            'message'     => $message,
            'plan'        => $plan,
            'used'        => $used,
            'limit'       => $limit,
            'reason'      => $reason,
        ], 403);
    }
}
