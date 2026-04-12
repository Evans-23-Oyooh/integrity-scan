<!DOCTYPE html>
<html>
<head>
    <title>Video Converter Diagnostic</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .status { padding: 15px; margin: 10px 0; border-radius: 8px; }
        .success { background: #d1fae5; color: #065f46; }
        .error { background: #fee2e2; color: #991b1b; }
        .warning { background: #fef3c7; color: #92400e; }
        .info { background: #dbeafe; color: #1e40af; }
        h1 { color: #1f2937; }
        h2 { color: #374151; margin-top: 30px; }
        code { background: #f3f4f6; padding: 2px 6px; border-radius: 4px; }
        .btn { display: inline-block; padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 6px; margin: 10px 5px 10px 0; }
        .btn:hover { background: #059669; }
    </style>
</head>
<body>
    <h1>🎬 Video Converter Diagnostic</h1>
    
    <?php
    // Check if Laravel is accessible
    $laravelPath = __DIR__ . '/vendor/autoload.php';
    if (!file_exists($laravelPath)) {
        echo '<div class="status error">❌ Laravel not found. Run: <code>composer install</code></div>';
        exit;
    }
    
    require $laravelPath;
    $app = require_once __DIR__.'/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    echo '<div class="status success">✅ Laravel loaded successfully</div>';
    
    // Check authentication
    if (!auth()->check()) {
        echo '<div class="status warning">⚠️ You are not logged in</div>';
        echo '<a href="/login" class="btn">Login</a>';
        echo '<h2>Steps to Fix:</h2>';
        echo '<ol>';
        echo '<li>Click the Login button above</li>';
        echo '<li>Login with your credentials</li>';
        echo '<li>Return to this page</li>';
        echo '</ol>';
        exit;
    }
    
    $user = auth()->user();
    echo '<div class="status success">✅ Logged in as: ' . htmlspecialchars($user->name) . ' (' . htmlspecialchars($user->email) . ')</div>';
    
    // Check subscription
    $subscription = $user->subscription;
    if (!$subscription) {
        echo '<div class="status error">❌ No active subscription found</div>';
        echo '<h2>Fix:</h2>';
        echo '<p>You need an active subscription to use the video converter.</p>';
        echo '<a href="/upgrade" class="btn">Upgrade Plan</a>';
        exit;
    }
    
    echo '<div class="status success">✅ Subscription: ' . htmlspecialchars($subscription->plan->name) . ' (Status: ' . htmlspecialchars($subscription->status) . ')</div>';
    
    // Check feature access
    $features = $subscription->plan->features ?? [];
    $hasVideoFeature = isset($features['video_to_audio']) && $features['video_to_audio'];
    
    if (!$hasVideoFeature) {
        echo '<div class="status error">❌ Video converter feature is NOT enabled in your plan</div>';
        echo '<h2>Available Features in Your Plan:</h2>';
        echo '<ul>';
        foreach ($features as $key => $value) {
            $status = $value ? '✅' : '❌';
            echo '<li>' . $status . ' ' . htmlspecialchars($key) . '</li>';
        }
        echo '</ul>';
        echo '<h2>Fix:</h2>';
        echo '<p>Upgrade to a plan that includes video converter, or contact admin to enable this feature.</p>';
        echo '<a href="/upgrade" class="btn">Upgrade Plan</a>';
        exit;
    }
    
    echo '<div class="status success">✅ Video converter feature is enabled</div>';
    
    // Check FFmpeg
    $ffmpegPath = env('FFMPEG_PATH', 'ffmpeg');
    echo '<div class="status info">ℹ️ FFmpeg path: <code>' . htmlspecialchars($ffmpegPath) . '</code></div>';
    
    // Check if FFmpeg exists
    $ffmpegExists = false;
    if (file_exists($ffmpegPath)) {
        $ffmpegExists = true;
        echo '<div class="status success">✅ FFmpeg executable found</div>';
    } else {
        echo '<div class="status warning">⚠️ FFmpeg executable not found at specified path</div>';
        echo '<h2>Fix FFmpeg:</h2>';
        echo '<ol>';
        echo '<li>Download FFmpeg from <a href="https://ffmpeg.org/download.html" target="_blank">ffmpeg.org</a></li>';
        echo '<li>Extract to <code>C:\\ffmpeg\\</code></li>';
        echo '<li>Update <code>.env</code> file: <code>FFMPEG_PATH=C:\\ffmpeg\\bin\\ffmpeg.exe</code></li>';
        echo '<li>Restart Laravel: <code>php artisan serve</code></li>';
        echo '</ol>';
    }
    
    // Check route
    try {
        $route = route('video.converter');
        echo '<div class="status success">✅ Video converter route exists: <code>' . htmlspecialchars($route) . '</code></div>';
    } catch (Exception $e) {
        echo '<div class="status error">❌ Video converter route not found</div>';
    }
    
    // Check controller
    $controllerPath = __DIR__ . '/app/Http/Controllers/VideoConverterController.php';
    if (file_exists($controllerPath)) {
        echo '<div class="status success">✅ VideoConverterController exists</div>';
    } else {
        echo '<div class="status error">❌ VideoConverterController not found</div>';
    }
    
    // Check view
    $viewPath = __DIR__ . '/resources/views/features/video-converter.blade.php';
    if (file_exists($viewPath)) {
        echo '<div class="status success">✅ Video converter view exists</div>';
    } else {
        echo '<div class="status error">❌ Video converter view not found</div>';
    }
    
    // Final status
    echo '<h2>Summary</h2>';
    if ($hasVideoFeature && $ffmpegExists) {
        echo '<div class="status success">';
        echo '<h3>✅ Everything looks good!</h3>';
        echo '<p>You should be able to access the video converter now.</p>';
        echo '<a href="/video-converter" class="btn">Go to Video Converter</a>';
        echo '</div>';
    } else {
        echo '<div class="status warning">';
        echo '<h3>⚠️ Some issues found</h3>';
        echo '<p>Please fix the issues above and try again.</p>';
        echo '</div>';
    }
    ?>
    
    <h2>Quick Links</h2>
    <a href="/dashboard" class="btn">Dashboard</a>
    <a href="/video-converter" class="btn">Video Converter</a>
    <a href="/upgrade" class="btn">Upgrade Plan</a>
    
</body>
</html>
