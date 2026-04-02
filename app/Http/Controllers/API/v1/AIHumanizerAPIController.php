<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\AIDetection;
use App\Services\AIHumanizer;
use App\Services\PythonMLService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AIHumanizerAPIController extends Controller
{
    private AIHumanizer $humanizer;
    private PythonMLService $mlService;
    
    public function __construct()
    {
        $this->humanizer = new AIHumanizer();
        $this->mlService = new PythonMLService();
    }
    
    /**
     * POST /api/v1/ai-humanizer/humanize
     * Humanize AI-generated text
     */
    public function humanize(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:10|max:50000',
            'intensity' => 'sometimes|in:light,moderate,aggressive',
            'use_python' => 'sometimes|boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $text = $request->input('text');
            $intensity = $request->input('intensity', 'moderate');
            $usePython = $request->input('use_python', true);
            
            $humanized = null;
            $model = 'php';
            
            // Try Python service first if available
            if ($usePython) {
                $pythonResult = $this->mlService->paraphrase($text, $intensity, 'humanize');
                if ($pythonResult) {
                    $humanized = $pythonResult['paraphrased'];
                    $model = 'python';
                }
            }
            
            // Fallback to PHP humanizer
            if (!$humanized) {
                $humanized = $this->humanizer->humanize($text, $intensity);
                $model = 'php';
            }
            
            // Get metrics
            $metrics = $this->humanizer->getMetrics($text, $humanized);
            
            // Save to database
            $result = AIDetection::create([
                'user_id' => auth()->id(),
                'text' => $text,
                'humanized_text' => $humanized,
                'ai_score' => $metrics['original_ai_score'],
                'humanized_ai_score' => $metrics['humanized_ai_score'],
                'improvement' => $metrics['ai_score_reduction'],
                'intensity' => $intensity,
                'model_used' => $model,
                'is_humanized' => true,
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $result->id,
                    'original' => $text,
                    'humanized' => $humanized,
                    'metrics' => [
                        'original_ai_score' => $metrics['original_ai_score'],
                        'humanized_ai_score' => $metrics['humanized_ai_score'],
                        'improvement' => $metrics['ai_score_reduction'],
                        'contractions_added' => $metrics['contractions_added'],
                        'personal_pronouns_added' => $metrics['personal_pronouns_added'],
                        'word_count_change' => $metrics['word_count_change'],
                    ],
                    'intensity' => $intensity,
                    'model_used' => $model,
                    'created_at' => $result->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/ai-humanizer/result/{id}
     * Get humanization result
     */
    public function getResult($id)
    {
        $result = AIDetection::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('is_humanized', true)
            ->first();
        
        if (!$result) {
            return response()->json(['success' => false, 'error' => 'Result not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $result->id,
                'original' => $result->text,
                'humanized' => $result->humanized_text,
                'original_ai_score' => $result->ai_score,
                'humanized_ai_score' => $result->humanized_ai_score,
                'improvement' => $result->improvement,
                'intensity' => $result->intensity,
                'model_used' => $result->model_used,
                'created_at' => $result->created_at,
            ],
        ]);
    }
    
    /**
     * GET /api/v1/ai-humanizer/results
     * List all humanization results
     */
    public function listResults(Request $request)
    {
        $results = AIDetection::where('user_id', auth()->id())
            ->where('is_humanized', true)
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $results->items(),
            'pagination' => [
                'total' => $results->total(),
                'per_page' => $results->perPage(),
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
            ],
        ]);
    }
    
    /**
     * POST /api/v1/ai-humanizer/compare
     * Compare original and humanized text
     */
    public function compare(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'original' => 'required|string|min:10|max:50000',
            'humanized' => 'required|string|min:10|max:50000',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $original = $request->input('original');
            $humanized = $request->input('humanized');
            
            // Get metrics
            $metrics = $this->humanizer->getMetrics($original, $humanized);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'metrics' => [
                        'original_ai_score' => $metrics['original_ai_score'],
                        'humanized_ai_score' => $metrics['humanized_ai_score'],
                        'improvement' => $metrics['ai_score_reduction'],
                        'contractions_added' => $metrics['contractions_added'],
                        'personal_pronouns_added' => $metrics['personal_pronouns_added'],
                        'word_count_change' => $metrics['word_count_change'],
                        'original_confidence' => $metrics['original_confidence'],
                        'humanized_confidence' => $metrics['humanized_confidence'],
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * DELETE /api/v1/ai-humanizer/result/{id}
     * Delete humanization result
     */
    public function deleteResult($id)
    {
        $result = AIDetection::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('is_humanized', true)
            ->first();
        
        if (!$result) {
            return response()->json(['success' => false, 'error' => 'Result not found'], 404);
        }
        
        $result->delete();
        
        return response()->json(['success' => true, 'message' => 'Result deleted']);
    }
}
