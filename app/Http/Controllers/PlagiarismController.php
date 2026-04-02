<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RailwayAIService;
use App\Services\PlagiarismDetector;
use App\Services\WebPlagiarismDetector;
use App\Services\SecureFileHandler;
use App\Services\AnalysisCache;
use App\Services\AccuracyTracker;
use App\Models\Document;
use App\Models\PlagiarismCheck;

class PlagiarismController extends Controller
{
    private RailwayAIService $railwayAI;
    private PlagiarismDetector $detector;
    private WebPlagiarismDetector $webDetector;
    private SecureFileHandler $fileHandler;
    private AnalysisCache $cache;
    private AccuracyTracker $accuracyTracker;

    public function __construct()
    {
        $this->railwayAI = new RailwayAIService();
        $this->detector = new PlagiarismDetector();
        $this->webDetector = new WebPlagiarismDetector();
        $this->fileHandler = new SecureFileHandler();
        $this->cache = new AnalysisCache();
        $this->accuracyTracker = new AccuracyTracker();
    }

    public function index()
    {
        $recentChecks = PlagiarismCheck::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $documentCount = Document::count();
        $accuracy = $this->accuracyTracker->getFeatureAccuracy('plagiarism_check');

        return view('features.plagiarism-check', compact('recentChecks', 'documentCount', 'accuracy'));
    }

    private function runPlagiarismDetection(string $text, float $threshold): array
    {
        $matches             = [];
        $plagiarizedSections = [];
        $similarityScore     = 0;
        $aiDetectionResult   = $this->railwayAI->detectAI($text);

        try {
            $webResult = $this->webDetector->detect($text);
            if ($webResult['flagged_sentences'] > 0) {
                $similarityScore = $webResult['overall_score'] / 100;
                $sourceGroups    = [];
                $cursor          = 0;

                foreach ($webResult['plagiarised_sentences'] as $item) {
                    $sentence = $item['text'];
                    $pos      = strpos($text, $sentence, max(0, $cursor - 20));
                    if ($pos === false) $pos = $cursor;

                    $plagiarizedSections[] = [
                        'text'       => $sentence,
                        'start'      => $pos,
                        'end'        => $pos + strlen($sentence),
                        'similarity' => $item['similarity'],
                        'source'     => $item['source'] ?? '',
                        'url'        => $item['url'] ?? '',
                    ];
                    $cursor = $pos + strlen($sentence);

                    $src = $item['source'] ?: 'Unknown Source';
                    if (!isset($sourceGroups[$src])) {
                        $sourceGroups[$src] = ['sentences' => [], 'max_sim' => 0, 'url' => $item['url'] ?? ''];
                    }
                    $sourceGroups[$src]['sentences'][] = $sentence;
                    $sourceGroups[$src]['max_sim']      = max($sourceGroups[$src]['max_sim'], $item['similarity']);
                }

                foreach ($sourceGroups as $source => $data) {
                    $matches[] = [
                        'title'           => $source,
                        'similarity'      => round($data['max_sim'], 1),
                        'preview'         => implode(' ', array_slice($data['sentences'], 0, 2)),
                        'matched_phrases' => $data['sentences'],
                        'url'             => $data['url'],
                        'type'            => 'web',
                    ];
                }
                usort($matches, fn($a, $b) => $b['similarity'] <=> $a['similarity']);
            }
        } catch (\Exception $e) {
            // Web detection failed, continue with other methods
        }



        try {
            $documents = Document::all();
            if ($documents->isNotEmpty()) {
                $detailedResults = $this->detector->getDetailedAnalysis($text, $documents);
                foreach ($detailedResults as $result) {
                    $phpSim = round($result['overall_similarity'] * 100, 2);
                    if ($phpSim >= 10) {
                        $matches[] = [
                            'title'           => $result['document']->title,
                            'similarity'      => $phpSim,
                            'preview'         => substr($result['document']->content, 0, 200) . '...',
                            'matched_phrases' => [],
                            'url'             => '',
                            'type'            => 'local',
                        ];
                    }
                }
                if (empty($plagiarizedSections)) {
                    $plagiarizedSections = $this->detector->identifyPlagiarizedSections($text, $documents);
                }
                usort($matches, fn($a, $b) => $b['similarity'] <=> $a['similarity']);
                $topSim          = $matches[0]['similarity'] ?? ($similarityScore * 100);
                $similarityScore = max($similarityScore, $topSim / 100);
            }
        } catch (\Exception $e) {
            // Local document check failed
        }

        $isPlagiarized = ($similarityScore * 100) >= $threshold || ($aiDetectionResult['is_ai_generated'] ?? false);

        return compact('matches', 'plagiarizedSections', 'similarityScore', 'isPlagiarized', 'aiDetectionResult');
    }

    public function checkAjax(Request $request)
    {
        try {
            $request->validate([
                'text'      => 'required|string|min:10',
                'threshold' => 'nullable|numeric|min:0|max:100'
            ]);

            $text      = trim($request->input('text'));
            $threshold = (float) $request->input('threshold', 70);

            set_time_limit(30);
            $result = $this->runPlagiarismDetection($text, $threshold);
            
            // Track accuracy
            $this->accuracyTracker->trackAnalysis('plagiarism_check', $result);

            PlagiarismCheck::create([
                'user_id'          => auth()->id(),
                'text'             => $text,
                'similarity_score' => round($result['similarityScore'] * 100, 2),
                'is_plagiarized'   => $result['isPlagiarized'],
                'matches'          => $result['matches'],
            ]);
            
            // Add accuracy rating
            $result['accuracy_rating'] = $this->accuracyTracker->getFeatureAccuracy('plagiarism_check');

            return response()->json([
                'similarity_score'     => round($result['similarityScore'] * 100, 2),
                'is_plagiarized'       => $result['isPlagiarized'],
                'matches'              => $result['matches'],
                'plagiarized_sections' => $result['plagiarizedSections'],
                'word_count'           => str_word_count($text),
                'sentence_count'       => count(preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY)),
                'accuracy_rating'      => $result['accuracy_rating'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Plagiarism detection failed. Please try again.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function check(Request $request)
    {
        try {
            $request->validate([
                'text'      => 'required|string|min:10',
                'threshold' => 'nullable|numeric|min:0|max:100'
            ]);

            $text      = trim($request->input('text'));
            $threshold = (float) $request->input('threshold', 70);

            if (strlen($text) < 10) {
                return back()->with('error', 'Text must be at least 10 characters long.');
            }

            set_time_limit(30);
            $result = $this->runPlagiarismDetection($text, $threshold);

            $check = PlagiarismCheck::create([
                'user_id'          => auth()->id(),
                'text'             => $text,
                'similarity_score' => round($result['similarityScore'] * 100, 2),
                'is_plagiarized'   => $result['isPlagiarized'],
                'matches'          => $result['matches'],
            ]);

            return view('features.plagiarism-result', [
                'text'                => $text,
                'similarity_score'    => round($result['similarityScore'] * 100, 2),
                'is_plagiarized'      => $result['isPlagiarized'],
                'matches'             => $result['matches'],
                'word_count'          => str_word_count($text),
                'char_count'          => strlen($text),
                'sentence_count'      => count(preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY)),
                'check'               => $check,
                'threshold'           => $threshold,
                'plagiarized_sections'=> $result['plagiarizedSections'],
                'ai_detection'        => $result['aiDetectionResult'],
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Plagiarism detection failed: ' . $e->getMessage());
        }
    }

    public function removeAjax(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:10']);

            $text      = trim($request->input('text'));
            $intensity = $request->input('intensity', 'moderate');

            $result = $this->railwayAI->paraphraseText($text, $intensity);
            $rewritten = $result['paraphrased'] ?? $text;

            return response()->json(['rewritten' => $rewritten]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function removal()
    {
        return view('features.plagiarism-removal');
    }

    public function remove(Request $request)
    {
        try {
            $request->validate([
                'text' => 'required_without:document|nullable|string|min:10',
                'document' => 'required_without:text|nullable|file|mimes:txt,pdf,doc,docx|max:4096',
                'method' => 'required|in:synonym,restructure,paraphrase,voice,all,humanize',
                'intensity' => 'required|in:light,moderate,aggressive'
            ]);

            $originalText = $request->input('text');
            
            if ($request->hasFile('document')) {
                try {
                    $originalText = $this->fileHandler->validateAndExtractText($request->file('document'));
                } catch (\Exception $e) {
                    return back()->with('error', $e->getMessage());
                }
            }

            if (empty(trim($originalText)) || strlen(trim($originalText)) < 10) {
                return back()->with('error', 'Text must be at least 10 characters long.');
            }

            $method = $request->input('method');
            $intensity = $request->input('intensity');

            if ($method === 'humanize') {
                $result = $this->railwayAI->humanizeText($originalText, $intensity);
                $rewrittenText = $result['humanized'] ?? $originalText;
            } else {
                $result = $this->railwayAI->paraphraseText($originalText, $intensity);
                $rewrittenText = $result['paraphrased'] ?? $originalText;
            }

            $documents = Document::all();
            $remover = new \App\Services\PlagiarismRemover();
            $improvement = $remover->calculateImprovement($originalText, $rewrittenText, $documents);
            $diff        = $remover->computeDiff($originalText, $rewrittenText);

            return view('features.plagiarism-removal-result', [
                'original_text'          => $originalText,
                'rewritten_text'         => $rewrittenText,
                'original_score'         => $improvement['original_score'],
                'new_score'              => $improvement['new_score'],
                'improvement'            => $improvement['improvement'],
                'improvement_percentage' => $improvement['improvement_percentage'],
                'method'                 => $method,
                'intensity'              => $intensity,
                'original_words'         => str_word_count($originalText),
                'rewritten_words'        => str_word_count($rewrittenText),
                'diff'                   => $diff,
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Plagiarism removal failed: ' . $e->getMessage());
        }
    }
}
