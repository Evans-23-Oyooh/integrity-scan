<?php

namespace App\Http\Controllers;

use App\Services\MLLearningService;
use App\Models\MLUserConsent;
use Illuminate\Http\Request;

class MLFeedbackController extends Controller
{
    private MLLearningService $mlService;

    public function __construct(MLLearningService $mlService)
    {
        $this->mlService = $mlService;
    }

    /**
     * Submit AI detection feedback
     */
    public function submitAIFeedback(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'predicted_score' => 'required|numeric|min:0|max:100',
            'user_says_ai' => 'required|boolean',
            'confidence_rating' => 'nullable|integer|min:1|max:5',
            'indicators' => 'nullable|array'
        ]);

        $feedback = $this->mlService->recordAIFeedback($request->all());

        if (!$feedback) {
            return response()->json([
                'success' => false,
                'message' => 'Feedback not recorded. Please enable data collection in settings.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your feedback helps improve our AI detection.',
            'current_accuracy' => $this->mlService->getAIDetectionAccuracy(30)
        ]);
    }

    /**
     * Submit plagiarism feedback
     */
    public function submitPlagiarismFeedback(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'predicted_score' => 'required|numeric|min:0|max:100',
            'user_says_plagiarized' => 'required|boolean',
            'confidence_rating' => 'nullable|integer|min:1|max:5',
            'matches' => 'nullable|array'
        ]);

        $feedback = $this->mlService->recordPlagiarismFeedback($request->all());

        if (!$feedback) {
            return response()->json([
                'success' => false,
                'message' => 'Feedback not recorded. Please enable data collection in settings.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your feedback helps improve our plagiarism detection.',
            'current_accuracy' => $this->mlService->getPlagiarismAccuracy(30)
        ]);
    }

    /**
     * Update user consent
     */
    public function updateConsent(Request $request)
    {
        $request->validate([
            'allow_data_collection' => 'required|boolean',
            'allow_anonymized_storage' => 'required|boolean',
            'allow_model_training' => 'required|boolean'
        ]);

        $consent = MLUserConsent::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'allow_data_collection' => $request->allow_data_collection,
                'allow_anonymized_storage' => $request->allow_anonymized_storage,
                'allow_model_training' => $request->allow_model_training,
                'consented_at' => now(),
                'ip_address' => $request->ip()
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Your preferences have been saved.',
            'consent' => $consent
        ]);
    }

    /**
     * Get user consent status
     */
    public function getConsent()
    {
        $consent = MLUserConsent::where('user_id', auth()->id())->first();

        return response()->json([
            'consent' => $consent ?? [
                'allow_data_collection' => false,
                'allow_anonymized_storage' => false,
                'allow_model_training' => false
            ]
        ]);
    }

    /**
     * Get learning insights (admin only)
     */
    public function getInsights()
    {
        // Check if user is admin
        if (!auth()->user() || auth()->user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $insights = $this->mlService->getLearningInsights();

        return response()->json($insights);
    }

    /**
     * Get current accuracy metrics
     */
    public function getAccuracy(Request $request)
    {
        $type = $request->input('type', 'both'); // 'ai', 'plagiarism', or 'both'
        $days = $request->input('days', 30);

        $result = [];

        if ($type === 'ai' || $type === 'both') {
            $result['ai_detection'] = $this->mlService->getAIDetectionAccuracy($days);
        }

        if ($type === 'plagiarism' || $type === 'both') {
            $result['plagiarism'] = $this->mlService->getPlagiarismAccuracy($days);
        }

        return response()->json($result);
    }
}
