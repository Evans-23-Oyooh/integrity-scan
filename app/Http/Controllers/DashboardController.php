<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $user = auth()->user();
        
        $stats = [
            'plagiarism_checks' => 0,
            'ai_detections'     => 0,
            'documents'         => 0,
            'forms'             => 0,
            'urls'              => 0,
        ];
        
        // Get plan usage data
        $planUsage = [];
        
        return view('dashboard', compact('stats', 'planUsage'));
    }
}
