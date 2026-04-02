<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Rules\ValidationRules;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DocumentController extends Controller
{
    private $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Show documents list
     */
    public function index()
    {
        $documents = Document::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('features.documents', compact('documents'));
    }

    /**
     * Show create document form
     */
    public function create()
    {
        return view('features.add-document');
    }

    /**
     * Store document with validation and authorization
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required_without:file|nullable|string|min:10',
            'file'     => 'required_without:content|nullable|file|mimes:txt,pdf,doc,docx|max:10240',
        ]);

        try {
            // Get content from text input or file
            if ($request->hasFile('file')) {
                $content = $this->fileUploadService->extractText($request->file('file'));
                if (empty(trim($content))) {
                    return back()
                        ->withErrors(['file' => 'Could not extract text from the file. Please ensure it contains readable text.'])
                        ->withInput();
                }
            } else {
                $content = $request->input('content');
            }

            // Create document
            $document = Document::create([
                'user_id'     => auth()->id(),
                'title'       => $request->input('title'),
                'content'     => $content,
                'fingerprint' => hash('sha256', $content),
            ]);

            Log::info('Document created', [
                'document_id' => $document->id,
                'user_id'     => auth()->id(),
            ]);

            return redirect()->route('documents.list')
                ->with('success', 'Document added successfully.');

        } catch (\Exception $e) {
            Log::error('Document upload failed', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['file' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Show document details
     */
    public function show(Document $document)
    {
        return view('features.documents', compact('document'));
    }

    /**
     * Delete document with authorization
     */
    public function destroy($id)
    {
        $document = Document::findOrFail($id);

        if ($document->user_id !== auth()->id()) {
            return back()->withErrors(['error' => 'Unauthorized']);
        }

        try {
            $document->delete();

            // Log document deletion
            Log::info('Document deleted', [
                'document_id' => $document->id,
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', 'Document deleted successfully');
        } catch (\Exception $e) {
            Log::error('Document deletion failed', [
                'document_id' => $document->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Failed to delete document']);
        }
    }

    /**
     * Show analytics
     */
    public function analytics()
    {
        $userId = auth()->id();

        $plagiarismChecks = \App\Models\PlagiarismCheck::where('user_id', $userId);
        $aiDetections     = \App\Models\AIDetection::where('user_id', $userId);
        $summaries        = \App\Models\TextSummary::where('user_id', $userId);
        $sentiments       = \App\Models\SentimentAnalysis::where('user_id', $userId);
        $urls             = \App\Models\ShortenedUrl::where('user_id', $userId);

        $totalChecks = $plagiarismChecks->count();

        $stats = [
            'total_documents'          => Document::where('user_id', $userId)->count(),
            'total_plagiarism_checks'  => $totalChecks,
            'checks_this_week'         => (clone $plagiarismChecks)->where('created_at', '>=', now()->startOfWeek())->count(),
            'checks_this_month'        => (clone $plagiarismChecks)->where('created_at', '>=', now()->startOfMonth())->count(),
            'avg_plagiarism_score'     => (clone $plagiarismChecks)->avg('similarity_score') ?? 0,
            'low_plagiarism_count'     => (clone $plagiarismChecks)->where('similarity_score', '<', 40)->count(),
            'medium_plagiarism_count'  => (clone $plagiarismChecks)->whereBetween('similarity_score', [40, 70])->count(),
            'high_plagiarism_count'    => (clone $plagiarismChecks)->where('similarity_score', '>', 70)->count(),
            'recent_checks'            => (clone $plagiarismChecks)->latest()->take(5)->get(),
            'total_ai_detections'      => $aiDetections->count(),
            'avg_ai_probability'       => $aiDetections->avg('ai_probability') ?? 0,
            'recent_detections'        => \App\Models\AIDetection::where('user_id', $userId)->latest()->take(5)->get(),
            'total_summaries'          => $summaries->count(),
            'total_sentiment_analyses' => $sentiments->count(),
            'total_urls'               => $urls->count(),
        ];

        return view('features.analytics', compact('stats'));
    }
}
