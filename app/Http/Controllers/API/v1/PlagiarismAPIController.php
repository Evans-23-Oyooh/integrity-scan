<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\PlagiarismCheck;
use App\Models\Document;
use App\Services\PlagiarismDetector;
use App\Services\PythonMLService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlagiarismAPIController extends Controller
{
    private PlagiarismDetector $detector;
    private PythonMLService $mlService;
    
    public function __construct()
    {
        $this->detector = new PlagiarismDetector();
        $this->mlService = new PythonMLService();
    }
    
    /**
     * POST /api/v1/plagiarism/check
     * Check text for plagiarism
     */
    public function check(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:30|max:50000',
            'check_database' => 'sometimes|boolean',
            'check_internet' => 'sometimes|boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $text = $request->input('text');
            $checkDatabase = $request->input('check_database', true);
            $checkInternet = $request->input('check_internet', false);
            
            $documents = [];
            $databaseScore = 0;
            $internetScore = 0;
            
            // Check against database documents
            if ($checkDatabase) {
                $documents = Document::where('user_id', '!=', auth()->id())
                    ->orWhereNull('user_id')
                    ->limit(100)
                    ->get();
                
                $databaseScore = $this->detector->detectPlagiarism($text, $documents->toArray());
            }
            
            // Check against internet (if Python service available)
            if ($checkInternet) {
                $internetResult = $this->mlService->detectPlagiarismFromInternet($text);
                if ($internetResult) {
                    $internetScore = $internetResult['overall_score'] / 100;
                }
            }
            
            // Calculate overall score
            $overallScore = max($databaseScore, $internetScore);
            
            // Save to database
            $check = PlagiarismCheck::create([
                'user_id' => auth()->id(),
                'text' => $text,
                'plagiarism_score' => round($overallScore * 100, 2),
                'database_score' => round($databaseScore * 100, 2),
                'internet_score' => round($internetScore * 100, 2),
                'is_plagiarized' => $overallScore >= 0.15,
                'documents_checked' => count($documents),
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $check->id,
                    'plagiarism_score' => $check->plagiarism_score,
                    'database_score' => $check->database_score,
                    'internet_score' => $check->internet_score,
                    'is_plagiarized' => $check->is_plagiarized,
                    'documents_checked' => $check->documents_checked,
                    'created_at' => $check->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/plagiarism/result/{id}
     * Get plagiarism check result
     */
    public function getResult($id)
    {
        $check = PlagiarismCheck::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$check) {
            return response()->json(['success' => false, 'error' => 'Check not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $check->toArray(),
        ]);
    }
    
    /**
     * GET /api/v1/plagiarism/results
     * List all plagiarism checks
     */
    public function listResults(Request $request)
    {
        $checks = PlagiarismCheck::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $checks->items(),
            'pagination' => [
                'total' => $checks->total(),
                'per_page' => $checks->perPage(),
                'current_page' => $checks->currentPage(),
                'last_page' => $checks->lastPage(),
            ],
        ]);
    }
    
    /**
     * POST /api/v1/plagiarism/remove
     * Remove plagiarism from text
     */
    public function remove(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:30|max:50000',
            'intensity' => 'sometimes|in:light,moderate,aggressive',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $text = $request->input('text');
            $intensity = $request->input('intensity', 'moderate');
            
            // Use Python service for paraphrasing
            $result = $this->mlService->paraphrase($text, $intensity, 'all');
            
            if (!$result) {
                return response()->json(['success' => false, 'error' => 'Paraphrasing failed'], 500);
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'original' => $text,
                    'paraphrased' => $result['paraphrased'],
                    'intensity' => $intensity,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/plagiarism/history
     * Get plagiarism check history
     */
    public function history(Request $request)
    {
        $days = $request->input('days', 30);
        
        $checks = PlagiarismCheck::where('user_id', auth()->id())
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_checks' => $checks->count(),
                'average_score' => round($checks->avg('plagiarism_score'), 2),
                'highest_score' => round($checks->max('plagiarism_score'), 2),
                'plagiarized_count' => $checks->where('is_plagiarized', true)->count(),
                'checks' => $checks->toArray(),
            ],
        ]);
    }
    
    /**
     * DELETE /api/v1/plagiarism/result/{id}
     * Delete plagiarism check
     */
    public function deleteResult($id)
    {
        $check = PlagiarismCheck::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$check) {
            return response()->json(['success' => false, 'error' => 'Check not found'], 404);
        }
        
        $check->delete();
        
        return response()->json(['success' => true, 'message' => 'Check deleted']);
    }
}
