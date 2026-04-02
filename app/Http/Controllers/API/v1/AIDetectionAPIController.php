<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\AIDetection;
use App\Services\AIDetector;
use App\Services\PythonMLService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AIDetectionAPIController extends Controller
{
    private AIDetector $detector;
    private PythonMLService $mlService;
    
    public function __construct()
    {
        $this->detector = new AIDetector();
        $this->mlService = new PythonMLService();
    }
    
    /**
     * POST /api/v1/ai-detection/detect
     * Detect AI-generated text
     */
    public function detect(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:10|max:50000',
            'use_python' => 'sometimes|boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $text = $request->input('text');
            $usePython = $request->input('use_python', true);
            
            $result = null;
            $model = 'php';
            
            // Try Python service first if available
            if ($usePython) {
                $pythonResult = $this->mlService->detectAI($text);
                if ($pythonResult) {
                    $result = $pythonResult;
                    $model = 'python';
                }
            }
            
            // Fallback to PHP detector
            if (!$result) {
                $result = $this->detector->detectAI($text);
                $model = 'php';
            }
            
            // Save to database
            $detection = AIDetection::create([
                'user_id' => auth()->id(),
                'text' => $text,
                'ai_score' => $result['ai_score'],
                'is_ai_generated' => $result['is_ai_generated'],
                'confidence' => $result['confidence'],
                'summary' => $result['summary'],
                'markers' => json_encode($result['markers'] ?? []),
                'model_used' => $model,
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $detection->id,
                    'ai_score' => $result['ai_score'],
                    'is_ai_generated' => $result['is_ai_generated'],
                    'confidence' => $result['confidence'],
                    'summary' => $result['summary'],
                    'markers' => $result['markers'] ?? [],
                    'model_used' => $model,
                    'created_at' => $detection->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/ai-detection/result/{id}
     * Get AI detection result
     */
    public function getResult($id)
    {
        $detection = AIDetection::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$detection) {
            return response()->json(['success' => false, 'error' => 'Detection not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $detection->id,
                'text' => $detection->text,
                'ai_score' => $detection->ai_score,
                'is_ai_generated' => $detection->is_ai_generated,
                'confidence' => $detection->confidence,
                'summary' => $detection->summary,
                'markers' => json_decode($detection->markers, true),
                'model_used' => $detection->model_used,
                'created_at' => $detection->created_at,
            ],
        ]);
    }
    
    /**
     * GET /api/v1/ai-detection/results
     * List all AI detections
     */
    public function listResults(Request $request)
    {
        $detections = AIDetection::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $detections->items(),
            'pagination' => [
                'total' => $detections->total(),
                'per_page' => $detections->perPage(),
                'current_page' => $detections->currentPage(),
                'last_page' => $detections->lastPage(),
            ],
        ]);
    }
    
    /**
     * GET /api/v1/ai-detection/history
     * Get AI detection history
     */
    public function history(Request $request)
    {
        $days = $request->input('days', 30);
        
        $detections = AIDetection::where('user_id', auth()->id())
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_detections' => $detections->count(),
                'average_score' => round($detections->avg('ai_score'), 2),
                'highest_score' => round($detections->max('ai_score'), 2),
                'ai_generated_count' => $detections->where('is_ai_generated', true)->count(),
                'human_written_count' => $detections->where('is_ai_generated', false)->count(),
                'confidence_breakdown' => [
                    'very_high' => $detections->where('confidence', 'Very High')->count(),
                    'high' => $detections->where('confidence', 'High')->count(),
                    'medium' => $detections->where('confidence', 'Medium')->count(),
                    'low' => $detections->where('confidence', 'Low')->count(),
                ],
                'detections' => $detections->toArray(),
            ],
        ]);
    }
    
    /**
     * DELETE /api/v1/ai-detection/result/{id}
     * Delete AI detection
     */
    public function deleteResult($id)
    {
        $detection = AIDetection::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$detection) {
            return response()->json(['success' => false, 'error' => 'Detection not found'], 404);
        }
        
        $detection->delete();
        
        return response()->json(['success' => true, 'message' => 'Detection deleted']);
    }
}
