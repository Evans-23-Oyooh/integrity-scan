<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIHumanizer;
use App\Services\SecureFileHandler;
use Illuminate\Support\Facades\Log;

class AIHumanizerController extends Controller
{
    private AIHumanizer $humanizer;
    private SecureFileHandler $fileHandler;

    public function __construct()
    {
        $this->humanizer = new AIHumanizer();
        $this->fileHandler = new SecureFileHandler();
    }

    /**
     * Show humanizer page
     */
    public function index()
    {
        return view('features.ai-humanizer');
    }

    /**
     * Humanize text
     */
    public function humanize(Request $request)
    {
        $request->validate([
            'text' => 'required_without:document|nullable|string|min:50',
            'document' => 'required_without:text|nullable|file|mimes:txt,pdf,doc,docx|max:4096',
            'intensity' => 'required|in:light,moderate,aggressive'
        ]);

        $text = $request->input('text');
        
        if ($request->hasFile('document')) {
            try {
                $text = $this->fileHandler->validateAndExtractText($request->file('document'));
            } catch (\Exception $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        if (empty(trim($text)) || strlen(trim($text)) < 50) {
            return back()->with('error', 'Text must be at least 50 characters long.');
        }

        $intensity = $request->input('intensity', 'moderate');

        try {
            $humanizedText = $this->humanizer->humanize($text, $intensity);
            $metrics = $this->humanizer->getMetrics($text, $humanizedText);

            Log::info('Text humanized', [
                'user_id' => auth()->id(),
                'intensity' => $intensity,
                'original_length' => strlen($text),
                'humanized_length' => strlen($humanizedText),
            ]);

            return view('features.ai-humanizer-result', [
                'original_text' => $text,
                'humanized_text' => $humanizedText,
                'intensity' => $intensity,
                'metrics' => $metrics,
                'original_word_count' => str_word_count($text),
                'humanized_word_count' => str_word_count($humanizedText),
                'original_char_count' => strlen($text),
                'humanized_char_count' => strlen($humanizedText),
            ]);

        } catch (\Exception $e) {
            Log::error('Humanization failed', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Humanization failed. Please try again.');
        }
    }

    /**
     * Humanize via AJAX
     */
    public function humanizeAjax(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:50',
            'intensity' => 'required|in:light,moderate,aggressive'
        ]);

        $text = trim($request->input('text'));
        $intensity = $request->input('intensity', 'moderate');

        try {
            $humanizedText = $this->humanizer->humanize($text, $intensity);
            $metrics = $this->humanizer->getMetrics($text, $humanizedText);

            return response()->json([
                'success' => true,
                'humanized_text' => $humanizedText,
                'metrics' => $metrics,
                'word_count_original' => str_word_count($text),
                'word_count_humanized' => str_word_count($humanizedText),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Compare two texts
     */
    public function compare(Request $request)
    {
        $request->validate([
            'original' => 'required|string|min:50',
            'humanized' => 'required|string|min:50'
        ]);

        $original = trim($request->input('original'));
        $humanized = trim($request->input('humanized'));

        try {
            $metrics = $this->humanizer->getMetrics($original, $humanized);

            return response()->json([
                'success' => true,
                'metrics' => $metrics,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
