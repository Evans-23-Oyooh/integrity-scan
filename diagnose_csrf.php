<?php
// Diagnostic script to check CSRF and session configuration
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel');

echo "=== CSRF & Session Diagnostic ===\n\n";

// Check environment
echo "1. Environment Configuration:\n";
echo "   APP_ENV: " . env('APP_ENV') . "\n";
echo "   APP_DEBUG: " . env('APP_DEBUG') . "\n";
echo "   APP_URL: " . env('APP_URL') . "\n";
echo "   SESSION_DRIVER: " . env('SESSION_DRIVER') . "\n";
echo "   SESSION_DOMAIN: " . env('SESSION_DOMAIN') . "\n";
echo "   SESSION_SECURE_COOKIE: " . env('SESSION_SECURE_COOKIE') . "\n";
echo "   SESSION_HTTP_ONLY: " . env('SESSION_HTTP_ONLY') . "\n";
echo "   SESSION_SAME_SITE: " . env('SESSION_SAME_SITE') . "\n\n";

// Check database connection
echo "2. Database Connection:\n";
try {
    $count = DB::table('sessions')->count();
    echo "   ✓ Database connected\n";
    echo "   Sessions table count: " . $count . "\n";
} catch (\Exception $e) {
    echo "   ✗ Database error: " . $e->getMessage() . "\n";
}

// Check config values
echo "\n3. Config Values:\n";
echo "   config('session.driver'): " . config('session.driver') . "\n";
echo "   config('session.domain'): " . config('session.domain') . "\n";
echo "   config('session.secure'): " . (config('session.secure') ? 'true' : 'false') . "\n";
echo "   config('session.http_only'): " . (config('session.http_only') ? 'true' : 'false') . "\n";
echo "   config('session.same_site'): " . config('session.same_site') . "\n";

// Check if CSRF middleware is registered
echo "\n4. Middleware Check:\n";
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
echo "   ✓ HTTP Kernel loaded\n";

echo "\n=== End Diagnostic ===\n";
