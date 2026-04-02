<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AccuracyTracker;
use App\Services\RailwayAIService;

class AccuracyDashboardController extends Controller
{
    private AccuracyTracker $accuracyTracker;
    private RailwayAIService $railwayAI;

    public function __construct()
    {
        $this->accuracyTracker = new AccuracyTracker();
        $this->railwayAI = new RailwayAIService();
    }

    /**
     * Display accuracy dashboard
     */
    public function index()
    {
        $accuracyRatings = $this->accuracyTracker->getAllAccuracyRatings();
        $trackingStats = $this->accuracyTracker->getAllTrackingStats();
        $overallAccuracy = $this->accuracyTracker->getOverallAccuracy();
        $serviceHealth = $this->railwayAI->healthCheck();

        return view('dashboard.accuracy', compact(
            'accuracyRatings',
            'trackingStats',
            'overallAccuracy',
            'serviceHealth'
        ));
    }

    /**
     * Get accuracy data via AJAX
     */
    public function getAccuracyData()
    {
        return response()->json([
            'ratings' => $this->accuracyTracker->getAllAccuracyRatings(),
            'tracking' => $this->accuracyTracker->getAllTrackingStats(),
            'overall' => $this->accuracyTracker->getOverallAccuracy(),
            'service_health' => $this->railwayAI->healthCheck()
        ]);
    }

    /**
     * Get feature accuracy
     */
    public function getFeatureAccuracy(string $feature)
    {
        return response()->json([
            'accuracy' => $this->accuracyTracker->getFeatureAccuracy($feature),
            'tracking' => $this->accuracyTracker->getTrackingStats($feature)
        ]);
    }

    /**
     * Get accuracy report
     */
    public function getReport()
    {
        $report = $this->accuracyTracker->getAccuracyReport();
        
        return response()->json($report);
    }

    /**
     * Download accuracy report
     */
    public function downloadReport()
    {
        $report = $this->accuracyTracker->getAccuracyReport();
        
        $filename = 'accuracy_report_' . date('Y-m-d_H-i-s') . '.json';
        
        return response()->json($report)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

    /**
     * Reset tracking statistics
     */
    public function resetTracking(Request $request)
    {
        $feature = $request->input('feature');
        
        $this->accuracyTracker->resetTracking($feature);
        
        return response()->json([
            'success' => true,
            'message' => $feature 
                ? "Tracking reset for {$feature}" 
                : 'All tracking statistics reset'
        ]);
    }
}
