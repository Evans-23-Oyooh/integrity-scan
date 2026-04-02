<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\v1\TextAnalysisAPIController;
use App\Http\Controllers\API\v1\PlagiarismAPIController;
use App\Http\Controllers\API\v1\AIDetectionAPIController;
use App\Http\Controllers\API\v1\AIHumanizerAPIController;
use App\Http\Controllers\API\v1\DocumentAPIController;
use App\Http\Controllers\API\v1\ToolsAPIController;
use App\Http\Controllers\API\v1\AudioAPIController;
use App\Http\Controllers\API\v1\ConverterAPIController;
use App\Http\Controllers\API\v1\FormAPIController;
use App\Http\Controllers\API\v1\AnalyticsAPIController;

/**
 * API v1 Routes - All Services
 * 
 * Base URL: /api/v1
 * Authentication: Bearer token (Sanctum)
 */

Route::prefix('api/v1')->middleware('auth:sanctum')->group(function () {
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // TEXT ANALYSIS APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('text-analysis')->name('text-analysis.')->group(function () {
        // Text Summary
        Route::post('/summarize', [TextAnalysisAPIController::class, 'summarize'])->name('summarize');
        Route::get('/summary/{id}', [TextAnalysisAPIController::class, 'getSummary'])->name('get');
        Route::get('/summaries', [TextAnalysisAPIController::class, 'listSummaries'])->name('list');
        Route::delete('/summary/{id}', [TextAnalysisAPIController::class, 'deleteSummary'])->name('delete');
        
        // Sentiment Analysis
        Route::post('/sentiment', [TextAnalysisAPIController::class, 'analyzeSentiment'])->name('sentiment');
        Route::get('/sentiment/{id}', [TextAnalysisAPIController::class, 'getSentiment'])->name('get-sentiment');
        Route::get('/sentiments', [TextAnalysisAPIController::class, 'listSentiments'])->name('list-sentiments');
        
        // Text Statistics
        Route::post('/statistics', [TextAnalysisAPIController::class, 'analyzeStatistics'])->name('statistics');
        Route::get('/statistics/{id}', [TextAnalysisAPIController::class, 'getStatistics'])->name('get-statistics');
        Route::get('/statistics-list', [TextAnalysisAPIController::class, 'listStatistics'])->name('list-statistics');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // PLAGIARISM CHECK APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('plagiarism')->name('plagiarism.')->group(function () {
        Route::post('/check', [PlagiarismAPIController::class, 'check'])->name('check');
        Route::get('/result/{id}', [PlagiarismAPIController::class, 'getResult'])->name('get');
        Route::get('/results', [PlagiarismAPIController::class, 'listResults'])->name('list');
        Route::post('/remove', [PlagiarismAPIController::class, 'remove'])->name('remove');
        Route::get('/history', [PlagiarismAPIController::class, 'history'])->name('history');
        Route::delete('/result/{id}', [PlagiarismAPIController::class, 'deleteResult'])->name('delete');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // AI DETECTION APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('ai-detection')->name('ai-detection.')->group(function () {
        Route::post('/detect', [AIDetectionAPIController::class, 'detect'])->name('detect');
        Route::get('/result/{id}', [AIDetectionAPIController::class, 'getResult'])->name('get');
        Route::get('/results', [AIDetectionAPIController::class, 'listResults'])->name('list');
        Route::get('/history', [AIDetectionAPIController::class, 'history'])->name('history');
        Route::delete('/result/{id}', [AIDetectionAPIController::class, 'deleteResult'])->name('delete');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // AI HUMANIZER APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('ai-humanizer')->name('ai-humanizer.')->group(function () {
        Route::post('/humanize', [AIHumanizerAPIController::class, 'humanize'])->name('humanize');
        Route::get('/result/{id}', [AIHumanizerAPIController::class, 'getResult'])->name('get');
        Route::get('/results', [AIHumanizerAPIController::class, 'listResults'])->name('list');
        Route::post('/compare', [AIHumanizerAPIController::class, 'compare'])->name('compare');
        Route::delete('/result/{id}', [AIHumanizerAPIController::class, 'deleteResult'])->name('delete');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // DOCUMENT APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::post('/upload', [DocumentAPIController::class, 'upload'])->name('upload');
        Route::get('/{id}', [DocumentAPIController::class, 'get'])->name('get');
        Route::get('', [DocumentAPIController::class, 'list'])->name('list');
        Route::put('/{id}', [DocumentAPIController::class, 'update'])->name('update');
        Route::delete('/{id}', [DocumentAPIController::class, 'delete'])->name('delete');
        Route::get('/{id}/download', [DocumentAPIController::class, 'download'])->name('download');
        Route::post('/{id}/share', [DocumentAPIController::class, 'share'])->name('share');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // TOOLS APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('tools')->name('tools.')->group(function () {
        // URL Shortener
        Route::post('/url-shortener/shorten', [ToolsAPIController::class, 'shortenUrl'])->name('shorten-url');
        Route::get('/url-shortener/{code}', [ToolsAPIController::class, 'expandUrl'])->name('expand-url');
        Route::get('/url-shortener', [ToolsAPIController::class, 'listUrls'])->name('list-urls');
        Route::delete('/url-shortener/{code}', [ToolsAPIController::class, 'deleteUrl'])->name('delete-url');
        
        // QR Generator
        Route::post('/qr-generator/generate', [ToolsAPIController::class, 'generateQR'])->name('generate-qr');
        Route::get('/qr-generator/{id}', [ToolsAPIController::class, 'getQR'])->name('get-qr');
        Route::get('/qr-generator', [ToolsAPIController::class, 'listQRs'])->name('list-qrs');
        Route::delete('/qr-generator/{id}', [ToolsAPIController::class, 'deleteQR'])->name('delete-qr');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // AUDIO APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('audio')->name('audio.')->group(function () {
        // Text to Speech
        Route::post('/text-to-speech/generate', [AudioAPIController::class, 'generateSpeech'])->name('generate-speech');
        Route::get('/text-to-speech/{id}', [AudioAPIController::class, 'getSpeech'])->name('get-speech');
        Route::get('/text-to-speech', [AudioAPIController::class, 'listSpeech'])->name('list-speech');
        Route::delete('/text-to-speech/{id}', [AudioAPIController::class, 'deleteSpeech'])->name('delete-speech');
        Route::get('/text-to-speech/{id}/download', [AudioAPIController::class, 'downloadSpeech'])->name('download-speech');
        
        // Speech to Text
        Route::post('/speech-to-text/transcribe', [AudioAPIController::class, 'transcribe'])->name('transcribe');
        Route::get('/speech-to-text/{id}', [AudioAPIController::class, 'getTranscription'])->name('get-transcription');
        Route::get('/speech-to-text', [AudioAPIController::class, 'listTranscriptions'])->name('list-transcriptions');
        Route::put('/speech-to-text/{id}', [AudioAPIController::class, 'updateTranscription'])->name('update-transcription');
        Route::delete('/speech-to-text/{id}', [AudioAPIController::class, 'deleteTranscription'])->name('delete-transcription');
        Route::get('/speech-to-text/{id}/download', [AudioAPIController::class, 'downloadTranscription'])->name('download-transcription');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // CONVERTER APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('converters')->name('converters.')->group(function () {
        // Image Converter
        Route::post('/image/convert', [ConverterAPIController::class, 'convertImage'])->name('convert-image');
        Route::get('/image/{id}', [ConverterAPIController::class, 'getImage'])->name('get-image');
        Route::get('/image', [ConverterAPIController::class, 'listImages'])->name('list-images');
        Route::delete('/image/{id}', [ConverterAPIController::class, 'deleteImage'])->name('delete-image');
        
        // Document Converter
        Route::post('/document/convert', [ConverterAPIController::class, 'convertDocument'])->name('convert-document');
        Route::get('/document/{id}', [ConverterAPIController::class, 'getDocument'])->name('get-document');
        Route::get('/document', [ConverterAPIController::class, 'listDocuments'])->name('list-documents');
        Route::delete('/document/{id}', [ConverterAPIController::class, 'deleteDocument'])->name('delete-document');
        
        // Video to Audio
        Route::post('/video-to-audio/convert', [ConverterAPIController::class, 'convertVideoToAudio'])->name('convert-video');
        Route::get('/video-to-audio/{id}', [ConverterAPIController::class, 'getVideoConversion'])->name('get-video');
        Route::get('/video-to-audio', [ConverterAPIController::class, 'listVideoConversions'])->name('list-videos');
        Route::delete('/video-to-audio/{id}', [ConverterAPIController::class, 'deleteVideoConversion'])->name('delete-video');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // FORM APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('forms')->name('forms.')->group(function () {
        Route::post('/create', [FormAPIController::class, 'create'])->name('create');
        Route::get('/{id}', [FormAPIController::class, 'get'])->name('get');
        Route::get('', [FormAPIController::class, 'list'])->name('list');
        Route::put('/{id}', [FormAPIController::class, 'update'])->name('update');
        Route::delete('/{id}', [FormAPIController::class, 'delete'])->name('delete');
        Route::post('/{id}/submit', [FormAPIController::class, 'submit'])->name('submit');
        Route::get('/{id}/responses', [FormAPIController::class, 'getResponses'])->name('get-responses');
        Route::get('/{id}/analytics', [FormAPIController::class, 'getAnalytics'])->name('get-analytics');
        Route::post('/{id}/toggle', [FormAPIController::class, 'toggleStatus'])->name('toggle-status');
    });
    
    // ═══════════════════════════════════════════════════════════════════════════════
    // ANALYTICS APIs
    // ═══════════════════════════════════════════════════════════════════════════════
    
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/dashboard', [AnalyticsAPIController::class, 'dashboard'])->name('dashboard');
        Route::get('/usage', [AnalyticsAPIController::class, 'usage'])->name('usage');
        Route::get('/documents', [AnalyticsAPIController::class, 'documents'])->name('documents');
        Route::get('/features', [AnalyticsAPIController::class, 'features'])->name('features');
        Route::get('/export', [AnalyticsAPIController::class, 'export'])->name('export');
    });
    
});

/**
 * Public API Routes (No Authentication Required)
 */
Route::prefix('api/v1/public')->group(function () {
    // Public form submission
    Route::post('/forms/{slug}/submit', [FormAPIController::class, 'publicSubmit'])->name('public-form-submit');
    
    // Public URL redirect
    Route::get('/url/{code}', [ToolsAPIController::class, 'publicExpandUrl'])->name('public-url-redirect');
});

/**
 * API Documentation
 */
Route::prefix('api/v1')->group(function () {
    Route::get('/docs', function () {
        return response()->json([
            'service' => 'IntegrityScan API v1',
            'version' => '1.0.0',
            'base_url' => url('/api/v1'),
            'authentication' => 'Bearer token (Laravel Sanctum)',
            'endpoints' => [
                'text_analysis' => url('/api/v1/text-analysis'),
                'plagiarism' => url('/api/v1/plagiarism'),
                'ai_detection' => url('/api/v1/ai-detection'),
                'ai_humanizer' => url('/api/v1/ai-humanizer'),
                'documents' => url('/api/v1/documents'),
                'tools' => url('/api/v1/tools'),
                'audio' => url('/api/v1/audio'),
                'converters' => url('/api/v1/converters'),
                'forms' => url('/api/v1/forms'),
                'analytics' => url('/api/v1/analytics'),
            ],
        ]);
    })->name('api.docs');
});
