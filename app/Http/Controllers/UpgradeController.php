<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UpgradePageSetting;

class UpgradeController extends Controller
{
    public function index()
    {
        $user        = auth()->user();
        $currentPlan = $user->subscription_plan ?? 'free';
        $plans       = \App\Models\SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();
        
        $headerTitle = UpgradePageSetting::get('header_title', 'Choose Your Plan');
        $headerDescription = UpgradePageSetting::get('header_description', 'All plans include access to IntegrityScan\'s core platform');
        $yearlySavingsText = UpgradePageSetting::get('yearly_savings_text', 'Save 20% yearly');
        $showComparisonTable = UpgradePageSetting::get('show_comparison_table', '1') === '1';
        $showFaqSection = UpgradePageSetting::get('show_faq_section', '1') === '1';
        $faqItems = UpgradePageSetting::getFaqItems();

        // Build per-feature usage counts for the current month
        $now = now();
        $featureUsage = [
            'plagiarism_check'   => \App\Models\PlagiarismCheck::where('user_id', $user->id)->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'ai_detection'       => \App\Models\AIDetection::where('user_id', $user->id)->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'text_summary'       => \App\Models\TextSummary::where('user_id', $user->id)->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'sentiment_analysis' => \App\Models\SentimentAnalysis::where('user_id', $user->id)->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'text_statistics'    => \App\Models\TextStatistic::where('user_id', $user->id)->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'url_shortener'      => \App\Models\ShortenedUrl::where('user_id', $user->id)->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'add_document'       => \App\Models\Document::where('user_id', $user->id)->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'create_form'        => \App\Models\Form::where('user_id', $user->id)->count(),
        ];

        // Get the active plan's features_access for limit display
        $activePlanModel = \App\Models\SubscriptionPlan::where('slug', $currentPlan)->first();
        $activePlanAccess = $activePlanModel?->features_access ?? [];

        return view('upgrade', compact('currentPlan', 'plans', 'featureUsage', 'activePlanAccess', 'headerTitle', 'headerDescription', 'yearlySavingsText', 'showComparisonTable', 'showFaqSection', 'faqItems'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'plan' => 'required|string|exists:subscription_plans,slug',
        ]);

        auth()->user()->update(['subscription_plan' => $request->input('plan')]);

        return response()->json([
            'success' => true,
            'message' => 'Plan updated successfully!'
        ]);
    }

    public function cancel(Request $request)
    {
        auth()->user()->update([
            'subscription_plan'      => 'free',
            'subscription_starts_at' => null,
            'subscription_ends_at'   => null,
            'payment_method'         => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Plan cancelled successfully!'
        ]);
    }

    public function billingHistory()
    {
        $billingHistory = [];
        return view('billing-history', compact('billingHistory'));
    }
}
