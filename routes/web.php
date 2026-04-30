<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlagiarismController;

use App\Http\Controllers\TextAnalysisController;
use App\Http\Controllers\URLShortenerController;
use App\Http\Controllers\QRGeneratorController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\TextToSpeechController;
use App\Http\Controllers\FormBuilderController;
use App\Http\Controllers\UpgradeController;
use App\Http\Controllers\ImageConverterController;
use App\Http\Controllers\VideoConverterController;
use App\Http\Controllers\DocumentConverterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BillingAuditController;
use App\Http\Controllers\Admin\APIManagementController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\API\InternalAPIController;
use App\Http\Controllers\AIHumanizerController;
use App\Http\Controllers\AIDetectionController;
use App\Http\Controllers\SpeechToTextController;
use App\Http\Controllers\APITestController;
use App\Models\Form;

Route::get('/', function () {
    return view('home');
});

// Sitemap
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// CSRF Token refresh endpoint
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
})->name('csrf-token');

// Short URL redirect (public route)
Route::get('/s/{code}', [URLShortenerController::class, 'redirect'])->name('url.redirect');

// M-Pesa QR Code handler (public route)
Route::get('/mpesa/{till}', [QRGeneratorController::class, 'handleMpesaQR'])->name('mpesa.qr');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Email Verification Routes
Route::get('/email/verify', [AuthController::class, 'showEmailVerifyForm'])->name('email.verify.form');
Route::post('/email/verify', [AuthController::class, 'verifyEmail'])->name('email.verify');
Route::post('/email/resend', [AuthController::class, 'resendVerificationCode'])->name('email.resend');

// ═══════════════════════════════════════════════════════════════════════
// GUEST-ACCESSIBLE FEATURES (3 free uses per feature, then login prompt)
// ═══════════════════════════════════════════════════════════════════════

// Plagiarism Check — guests get 2 free checks
Route::get('/plagiarism-check', [PlagiarismController::class, 'index'])
    ->name('plagiarism.check')
    ->middleware('guest.limit:plagiarism_check');
Route::post('/plagiarism-check', [PlagiarismController::class, 'check'])
    ->middleware(['throttle:20,1', 'guest.limit:plagiarism_check', 'feature:plagiarism_check']);
Route::post('/plagiarism-check/ajax', [PlagiarismController::class, 'checkAjax'])
    ->name('plagiarism.check.ajax')
    ->middleware(['throttle:20,1', 'guest.limit:plagiarism_check', 'feature:plagiarism_check']);
Route::get('/plagiarism-check/recent/ajax', function () {
    return response()->json(['checks' => []]);
})->name('plagiarism.recent.ajax');

// AI Detection — guests get 2 free checks
Route::get('/ai-detection', [TextAnalysisController::class, 'index'])
    ->name('ai.detection')
    ->middleware('guest.limit:ai_detection');
Route::post('/ai-detection', [TextAnalysisController::class, 'detect'])
    ->middleware(['throttle:30,1', 'guest.limit:ai_detection']);
Route::post('/ai-detection/ajax', [TextAnalysisController::class, 'detectAIAjax'])
    ->name('ai.detection.ajax')
    ->middleware(['throttle:30,1', 'guest.limit:ai_detection']);
Route::get('/ai-detection/recent/ajax', function () {
    return response()->json(['detections' => []]);
})->name('ai.detection.recent.ajax');

// Text Summary — guests get 3 free uses
Route::get('/text-summary', [TextAnalysisController::class, 'summary'])
    ->name('text.summary')
    ->middleware('guest.limit:text_summary');
Route::post('/text-summary', [TextAnalysisController::class, 'summarize'])
    ->middleware('guest.limit:text_summary');
Route::post('/text-summary/ajax', [TextAnalysisController::class, 'summarizeAjax'])
    ->name('text.summary.ajax')
    ->middleware(['throttle:30,1', 'guest.limit:text_summary']);

// Sentiment Analysis — guests get 3 free uses
Route::get('/sentiment-analysis', [TextAnalysisController::class, 'sentiment'])
    ->name('sentiment.analysis')
    ->middleware('guest.limit:sentiment_analysis');
Route::post('/sentiment-analysis', [TextAnalysisController::class, 'analyze'])
    ->middleware('guest.limit:sentiment_analysis');
Route::post('/sentiment-analysis/ajax', [TextAnalysisController::class, 'analyzeSentimentAjax'])
    ->name('sentiment.analysis.ajax')
    ->middleware(['throttle:30,1', 'guest.limit:sentiment_analysis']);

// Text Statistics — guests get 3 free uses
Route::get('/text-statistics', [TextAnalysisController::class, 'statistics'])
    ->name('text.statistics')
    ->middleware('guest.limit:text_statistics');
Route::post('/text-statistics', [TextAnalysisController::class, 'calculate'])
    ->middleware('guest.limit:text_statistics');
Route::post('/text-statistics/ajax', [TextAnalysisController::class, 'getStatisticsAjax'])
    ->name('text.statistics.ajax')
    ->middleware(['throttle:30,1', 'guest.limit:text_statistics']);

// URL Shortener — guests get 3 free uses
Route::get('/url-shortener', [URLShortenerController::class, 'index'])
    ->name('url.shortener')
    ->middleware('guest.limit:url_shortener');
Route::post('/url-shortener', [URLShortenerController::class, 'shorten'])
    ->middleware('guest.limit:url_shortener');

// QR Generator — guests get 3 free uses
Route::get('/qr-generator', [QRGeneratorController::class, 'index'])
    ->name('qr.generator')
    ->middleware('guest.limit:qr_generator');
Route::post('/qr-generator', [QRGeneratorController::class, 'generate'])
    ->middleware('guest.limit:qr_generator');

// Text to Speech — guests get 3 free uses
Route::get('/text-to-speech', [TextToSpeechController::class, 'index'])
    ->name('text.tts')
    ->middleware('guest.limit:text_to_speech');
Route::post('/text-to-speech/generate', [TextToSpeechController::class, 'generate'])
    ->name('tts.generate')
    ->middleware('guest.limit:text_to_speech');
Route::get('/text-to-speech/download/{filename}', [TextToSpeechController::class, 'download'])
    ->name('tts.download');

// Speech to Text — guests get 3 free uses
Route::get('/speech-to-text', [SpeechToTextController::class, 'index'])
    ->name('stt.index')
    ->middleware('guest.limit:speech_to_text');
Route::post('/speech-to-text', [SpeechToTextController::class, 'transcribe'])
    ->name('stt.transcribe')
    ->middleware(['throttle:20,1', 'guest.limit:speech_to_text']);
Route::post('/speech-to-text/ajax', [SpeechToTextController::class, 'transcribeAjax'])
    ->name('stt.ajax')
    ->middleware(['throttle:20,1', 'guest.limit:speech_to_text']);
Route::get('/speech-to-text/languages', [SpeechToTextController::class, 'getLanguages'])
    ->name('stt.languages');

// ═══════════════════════════════════════════════════════════════════════
// AUTHENTICATED ROUTES
// ═══════════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'two_factor'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // API Test (for development)
    Route::get('/api-test', [APITestController::class, 'index'])->name('api.test');
    Route::get('/api-test/health', [APITestController::class, 'testHealth'])->name('api.test.health');
    Route::post('/api-test/ai-detection', [APITestController::class, 'testAIDetection'])->name('api.test.ai-detection');
    Route::post('/api-test/sentiment', [APITestController::class, 'testSentiment'])->name('api.test.sentiment');
    Route::post('/api-test/summarize', [APITestController::class, 'testSummarize'])->name('api.test.summarize');
    Route::post('/api-test/statistics', [APITestController::class, 'testStatistics'])->name('api.test.statistics');
    Route::post('/api-test/humanize', [APITestController::class, 'testHumanize'])->name('api.test.humanize');
    Route::post('/api-test/paraphrase', [APITestController::class, 'testParaphrase'])->name('api.test.paraphrase');
    Route::post('/api-test/plagiarism', [APITestController::class, 'testPlagiarism'])->name('api.test.plagiarism');

    // Plagiarism (auth versions — history, removal, feedback)
    Route::get('/plagiarism-removal', [PlagiarismController::class, 'removal'])->name('plagiarism.removal')->middleware('feature:plagiarism_removal');
    Route::post('/plagiarism-removal', [PlagiarismController::class, 'remove'])->middleware(['throttle:20,1', 'feature:plagiarism_removal']);
    Route::post('/plagiarism-removal/ajax', [PlagiarismController::class, 'removeAjax'])->name('plagiarism.remove.ajax')->middleware(['throttle:20,1', 'feature:plagiarism_removal']);

    // AI Detection (auth versions — feedback)
    Route::post('/ai-detection/{id}/feedback', [AIDetectionController::class, 'feedback'])->name('ai.detection.feedback')->middleware('throttle:60,1');

    // AI Humanizer
    Route::get('/ai-humanizer', [AIHumanizerController::class, 'index'])->name('humanizer.index')->middleware('feature:ai_humanizer');
    Route::post('/ai-humanizer', [AIHumanizerController::class, 'humanize'])->name('humanizer.humanize')->middleware(['throttle:30,1', 'feature:ai_humanizer']);
    Route::post('/ai-humanizer/ajax', [AIHumanizerController::class, 'humanizeAjax'])->name('humanizer.ajax')->middleware(['throttle:30,1', 'feature:ai_humanizer']);
    Route::post('/ai-humanizer/compare', [AIHumanizerController::class, 'compare'])->name('humanizer.compare')->middleware('feature:ai_humanizer');

    // Audio (auth-only: history, show, edit, export, delete)
    Route::post('/text-to-speech/clone', [TextToSpeechController::class, 'cloneVoice'])->name('tts.clone')->middleware('feature:text_to_speech');
    Route::get('/audio-recorder', function() { return view('features.audio-recorder'); })->name('audio.recorder')->middleware('feature:speech_to_text');
    Route::post('/speech-to-text/detect-language', [SpeechToTextController::class, 'detectLanguage'])->name('stt.detect-language')->middleware('feature:speech_to_text');
    Route::get('/speech-to-text/history', [SpeechToTextController::class, 'history'])->name('stt.history')->middleware('feature:speech_to_text');
    Route::get('/speech-to-text/{transcription}', [SpeechToTextController::class, 'show'])->name('stt.show')->middleware('feature:speech_to_text');
    Route::get('/speech-to-text/{transcription}/edit', [SpeechToTextController::class, 'edit'])->name('stt.edit')->middleware('feature:speech_to_text');
    Route::put('/speech-to-text/{transcription}', [SpeechToTextController::class, 'update'])->name('stt.update')->middleware('feature:speech_to_text');
    Route::get('/speech-to-text/{transcription}/export', [SpeechToTextController::class, 'export'])->name('stt.export')->middleware('feature:speech_to_text');
    Route::post('/speech-to-text/{transcription}/copy', [SpeechToTextController::class, 'copy'])->name('stt.copy')->middleware('feature:speech_to_text');
    Route::delete('/speech-to-text/{transcription}', [SpeechToTextController::class, 'destroy'])->name('stt.destroy')->middleware('feature:speech_to_text');

    // Documents
    Route::get('/documents/add', [DocumentController::class, 'create'])->name('documents.create')->middleware('feature:add_document');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store')->middleware('feature:add_document');
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.list');
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('/analytics', [DocumentController::class, 'analytics'])->name('analytics')->middleware('feature:analytics');

    // Image Converter
    Route::get('/image-converter', [ImageConverterController::class, 'index'])->name('image.converter')->middleware('feature:image_converter');
    Route::post('/image-converter', [ImageConverterController::class, 'convert'])->name('image.convert')->middleware(['throttle:50,1', 'feature:image_converter']);

    // Document Converter
    Route::get('/document-converter', [DocumentConverterController::class, 'index'])->name('document.converter')->middleware('feature:doc_converter');
    Route::post('/document-converter', [DocumentConverterController::class, 'convert'])->name('document.convert')->middleware('feature:doc_converter');

    // Video to Audio
    Route::get('/video-converter', [VideoConverterController::class, 'index'])->name('video.converter')->middleware('feature:video_to_audio');
    Route::post('/video-converter', [VideoConverterController::class, 'convert'])->name('video.convert')->middleware('feature:video_to_audio');

    // Form Builder
    Route::get('/forms', [FormBuilderController::class, 'index'])->name('forms.index');
    Route::get('/forms/templates', [FormBuilderController::class, 'templates'])->name('forms.templates');
    Route::get('/forms/create', [FormBuilderController::class, 'create'])->name('forms.create')->middleware('feature:create_form');
    Route::get('/forms/create/{template}', [FormBuilderController::class, 'createFromTemplate'])->name('forms.create.template')->middleware('feature:create_form');
    Route::post('/forms', [FormBuilderController::class, 'store'])->name('forms.store')->middleware('feature:create_form');
    Route::get('/forms/{form}/edit', [FormBuilderController::class, 'edit'])->name('forms.edit');
    Route::put('/forms/{form}', [FormBuilderController::class, 'update'])->name('forms.update');
    Route::delete('/forms/{form}', [FormBuilderController::class, 'destroy'])->name('forms.destroy');
    Route::post('/forms/{form}/toggle', [FormBuilderController::class, 'toggleStatus'])->name('forms.toggle');
    Route::put('/forms/{form}/settings', [FormBuilderController::class, 'updateSettings'])->name('forms.settings.update');
    Route::get('/forms/{form}/collaborators', [FormBuilderController::class, 'getCollaborators'])->name('forms.collaborators.index');
    Route::post('/forms/{form}/collaborators', [FormBuilderController::class, 'addCollaborator'])->name('forms.collaborators.add');
    Route::delete('/forms/{form}/collaborators/{collaborator}', [FormBuilderController::class, 'removeCollaborator'])->name('forms.collaborators.remove');
    Route::get('/forms/{form}/responses', [FormBuilderController::class, 'responses'])->name('forms.responses');
    Route::get('/forms/{form}/export', [FormBuilderController::class, 'exportResponses'])->name('forms.export');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/profile/2fa/setup', [ProfileController::class, 'setup2fa'])->name('profile.2fa.setup');
    Route::post('/profile/2fa/enable', [ProfileController::class, 'enable2fa'])->name('profile.2fa.enable');
    Route::post('/profile/2fa/disable', [ProfileController::class, 'disable2fa'])->name('profile.2fa.disable');

    // 2FA verification (after login)
    Route::get('/2fa/verify', [ProfileController::class, 'verify2faForm'])->name('2fa.verify')->withoutMiddleware('two_factor');
    Route::post('/2fa/verify', [ProfileController::class, 'verify2fa'])->name('2fa.verify.post')->withoutMiddleware('two_factor');

    // Upgrade Plan
    Route::get('/upgrade', [UpgradeController::class, 'index'])->name('upgrade');
    Route::post('/upgrade/subscribe', [UpgradeController::class, 'subscribe'])->name('upgrade.subscribe');
    Route::post('/upgrade/cancel', [UpgradeController::class, 'cancel'])->name('upgrade.cancel');

    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::post('/support', [SupportController::class, 'store'])->name('support.store');
    Route::get('/support/messages', [SupportController::class, 'myMessages'])->name('support.my-messages');
    Route::get('/support/{message}', [SupportController::class, 'show'])->name('support.show');

    // Payments
    Route::post('/payment/initialize', [PaymentController::class, 'initializePayment'])->name('payment.initialize');
    Route::get('/payment/history', [PaymentController::class, 'history'])->name('payment.history');
    Route::get('/payment/test', [PaymentController::class, 'testPaystack'])->name('payment.test')->middleware('admin');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/subscriptions', [AdminController::class, 'subscriptions'])->name('subscriptions');
        Route::get('/subscriptions/create', [AdminController::class, 'createSubscription'])->name('subscriptions.create');
        Route::post('/subscriptions', [AdminController::class, 'storeSubscription'])->name('subscriptions.store');
        Route::delete('/subscriptions/{id}/cancel', [AdminController::class, 'cancelSubscription'])->name('subscriptions.cancel');
        Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
        Route::get('/payments/pending', [AdminController::class, 'pendingPayments'])->name('payments.pending');
        Route::get('/revenue', [AdminController::class, 'revenue'])->name('revenue');
        Route::get('/documents', [AdminController::class, 'documents'])->name('documents');
        Route::get('/forms', [AdminController::class, 'forms'])->name('forms');
        Route::post('/forms/{form}/toggle', function(Form $form) {
            $form->update(['is_active' => !$form->is_active]);
            return back()->with('success', 'Form "' . $form->title . '" ' . ($form->fresh()->is_active ? 'activated' : 'deactivated') . ' successfully.');
        })->name('forms.toggle');
        Route::get('/forms/{form}/responses', function(Form $form) {
            $responses = $form->responses()->orderBy('created_at', 'desc')->paginate(50);
            return view('forms.responses', compact('form', 'responses') + [
                'analytics' => [], 'allResponses' => $form->responses()->get(),
                'dailyTimeline' => collect(), 'hourlyData' => array_fill(0,24,0),
                'dowData' => array_fill(0,7,0), 'overallCompletion' => 0,
                'avgGap' => null, 'total' => $form->responses()->count(),
            ]);
        })->name('forms.responses');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/plans', [AdminController::class, 'storePlan'])->name('plans.store');
        Route::put('/plans/{id}', [AdminController::class, 'updatePlan'])->name('plans.update');
        Route::delete('/plans/{id}', [AdminController::class, 'deletePlan'])->name('plans.delete');
        Route::put('/payment-channels/{id}', [AdminController::class, 'updatePaymentChannel'])->name('channels.update');
        Route::get('/upgrade-settings', [AdminController::class, 'upgradePageSettings'])->name('upgrade.settings');
        Route::post('/upgrade-settings', [AdminController::class, 'updateUpgradePageSettings'])->name('upgrade.settings.update');
        Route::get('/support', [AdminController::class, 'supportMessages'])->name('support.index');
        Route::get('/support/{message}', [AdminController::class, 'showSupportMessage'])->name('support.show');
        Route::post('/support/{message}/reply', [AdminController::class, 'replySupportMessage'])->name('support.reply');
        Route::put('/support/{message}/status', [AdminController::class, 'updateSupportMessageStatus'])->name('support.update-status');
        Route::get('/billing-audit', [BillingAuditController::class, 'index'])->name('billing.audit');
        Route::get('/billing-audit/export', [BillingAuditController::class, 'exportAudit'])->name('billing.audit.export');
        Route::get('/billing-audit/{log}', [BillingAuditController::class, 'show'])->name('billing.audit.show');
        Route::get('/feature-usage', [BillingAuditController::class, 'featureUsage'])->name('feature.usage');
        Route::get('/api', [APIManagementController::class, 'index'])->name('api.index');
        Route::get('/api/status', [APIManagementController::class, 'status'])->name('api.status');
        Route::get('/api/status/fetch', [APIManagementController::class, 'fetchStatus'])->name('api.status.fetch');
        Route::get('/api/logs', [APIManagementController::class, 'logs'])->name('api.logs');
        Route::get('/api/logs/fetch', [APIManagementController::class, 'fetchLogs'])->name('api.logs.fetch');
        Route::post('/api/update', [APIManagementController::class, 'update'])->name('api.update');
        Route::post('/api/test/{key}', [APIManagementController::class, 'testAPI'])->name('api.test');
        
        // Blog/Newsletter Management
        Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/create', [BlogController::class, 'create'])->name('blog.create');
        Route::post('/blog', [BlogController::class, 'store'])->name('blog.store');
        Route::get('/blog/{post}/edit', [BlogController::class, 'edit'])->name('blog.edit');
        Route::get('/blog/{post}/preview', [BlogController::class, 'preview'])->name('blog.preview');
        Route::get('/blog/{post}/replies', [BlogController::class, 'showReplies'])->name('blog.replies');
        Route::get('/blog/{post}/send', [BlogController::class, 'showSendForm'])->name('blog.send');
        Route::post('/blog/{post}/send', [BlogController::class, 'sendEmail'])->name('blog.send.post');
        Route::put('/blog/{post}', [BlogController::class, 'update'])->name('blog.update');
        Route::delete('/blog/{post}', [BlogController::class, 'destroy'])->name('blog.destroy');
    });
});

// Password Reset
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// Google OAuth
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Payment callback is outside auth middleware (Paystack redirects here)
Route::get('/payment/callback', [PaymentController::class, 'handleCallback'])->name('payment.callback');

// Public form submission (outside auth middleware)
Route::get('/f/{slug}', [FormBuilderController::class, 'show'])->name('forms.show');
Route::post('/f/{slug}', [FormBuilderController::class, 'submit'])->name('forms.submit');

// Internal API Routes (can be accessed programmatically)

// ML Feedback System Routes
Route::middleware('auth')->group(function () {
    Route::post('/ml/feedback/ai-detection', [App\Http\Controllers\MLFeedbackController::class, 'submitAIFeedback'])->name('ml.feedback.ai');
    Route::post('/ml/feedback/plagiarism', [App\Http\Controllers\MLFeedbackController::class, 'submitPlagiarismFeedback'])->name('ml.feedback.plagiarism');
    Route::post('/ml/consent', [App\Http\Controllers\MLFeedbackController::class, 'updateConsent'])->name('ml.consent.update');
    Route::get('/ml/consent', [App\Http\Controllers\MLFeedbackController::class, 'getConsent'])->name('ml.consent.get');
    Route::get('/ml/accuracy', [App\Http\Controllers\MLFeedbackController::class, 'getAccuracy'])->name('ml.accuracy');
});

// Admin ML Insights
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/ml-insights', [App\Http\Controllers\MLFeedbackController::class, 'getInsights'])->name('admin.ml.insights');
});

// Internal API Routes (can be accessed programmatically)
Route::prefix('api/internal')->name('api.internal.')->group(function () {
    Route::get('/status', [InternalAPIController::class, 'status'])->name('status');
    Route::get('/docs', [InternalAPIController::class, 'docs'])->name('docs');
    
    // Authenticated endpoints
    Route::middleware('auth')->group(function () {
        Route::post('/ai-detection', [InternalAPIController::class, 'detectAI'])->name('ai-detection');
        Route::post('/humanize', [InternalAPIController::class, 'humanize'])->name('humanize');
        Route::post('/plagiarism', [InternalAPIController::class, 'plagiarism'])->name('plagiarism');
        Route::post('/shorten-url', [InternalAPIController::class, 'shortenURL'])->name('shorten-url');
        Route::post('/translate', [InternalAPIController::class, 'translate'])->name('translate');
    });
});
