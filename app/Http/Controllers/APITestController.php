<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RailwayAIService;

class APITestController extends Controller
{
    private $railwayAI;

    public function __construct()
    {
        try {
            $this->railwayAI = new RailwayAIService();
        } catch (\Exception $e) {
            \Log::warning('RailwayAIService initialization failed', ['error' => $e->getMessage()]);
            $this->railwayAI = null;
        }
    }

    public function index()
    {
        return view('api-test-backend');
    }

    public function testHealth()
    {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(10)->get(config('services.railway.base_url') . '/health');
            return response()->json([
                'status' => 'success',
                'code' => $response->status(),
                'data' => $response->json()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function testAIDetection(Request $request)
    {
        $request->validate(['text' => 'required|string|min:10']);
        
        try {
            $result = $this->railwayAI->detectAI($request->input('text'));
            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function testSentiment(Request $request)
    {
        $request->validate(['text' => 'required|string|min:10']);
        
        try {
            $result = $this->railwayAI->analyzeSentiment($request->input('text'));
            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function testSummarize(Request $request)
    {
        $request->validate(['text' => 'required|string|min:50']);
        
        try {
            $result = $this->railwayAI->summarizeText($request->input('text'));
            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function testStatistics(Request $request)
    {
        $request->validate(['text' => 'required|string|min:1']);
        
        try {
            $result = $this->railwayAI->getStatistics($request->input('text'));
            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function testHumanize(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:10',
            'intensity' => 'nullable|in:light,moderate,aggressive'
        ]);
        
        try {
            $result = $this->railwayAI->humanizeText(
                $request->input('text'),
                $request->input('intensity', 'moderate')
            );
            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function testParaphrase(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:10',
            'intensity' => 'nullable|in:light,moderate,aggressive'
        ]);
        
        try {
            $result = $this->railwayAI->paraphraseText(
                $request->input('text'),
                $request->input('intensity', 'moderate')
            );
            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function testPlagiarism(Request $request)
    {
        $request->validate(['text' => 'required|string|min:50']);
        
        try {
            $result = $this->railwayAI->checkPlagiarism($request->input('text'));
            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
