<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlagiarismCheck;
use App\Models\AIDetection;
use App\Models\Document;
use App\Models\Form;
use App\Models\ShortenedUrl;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $user = auth()->user();
        
        // Get actual statistics from database
        $stats = [
            'plagiarism_checks' => PlagiarismCheck::where('user_id', $userId)->count(),
            'ai_detections'     => AIDetection::where('user_id', $userId)->count(),
            'documents'         => Document::where('user_id', $userId)->count(),
            'forms'             => Form::where('user_id', $userId)->count(),
            'urls'              => ShortenedUrl::where('user_id', $userId)->count(),
        ];
        
        // Get plan usage data
        $planUsage = $user->planUsage();
        
        return view('dashboard', compact('stats', 'planUsage'));
    }
}
