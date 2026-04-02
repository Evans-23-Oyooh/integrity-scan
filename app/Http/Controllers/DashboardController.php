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
            'plagiarism_checks' => \App\Models\PlagiarismCheck::where('user_id', $userId)->count(),
            'ai_detections'     => \App\Models\AIDetection::where('user_id', $userId)->count(),
            'documents'         => \App\Models\Document::where('user_id', $userId)->count(),
            'forms'             => \App\Models\Form::where('user_id', $userId)->count(),
            'urls'              => \App\Models\ShortenedUrl::where('user_id', $userId)->count(),
        ];
        
        // Get plan usage data
        $planUsage = $user->planUsage();
        
        return view('dashboard', compact('stats', 'planUsage'));
    }
}
