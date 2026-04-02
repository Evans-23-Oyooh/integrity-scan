<?php
/**
 * 419 CSRF Token Diagnostic & Fix Script
 * Run this locally to diagnose and fix session/CSRF issues
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║         419 CSRF Token - Diagnostic & Fix Report              ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// ============================================================================
// 1. ENVIRONMENT CONFIGURATION CHECK
// ============================================================================
echo "┌─ 1. ENVIRONMENT CONFIGURATION\n";
echo "├─ APP_ENV: " . env('APP_ENV') . "\n";
echo "├─ APP_DEBUG: " . (env('APP_DEBUG') ? 'true' : 'false') . "\n";
echo "├─ APP_URL: " . env('APP_URL') . "\n";
echo "└─ Is HTTPS: " . (strpos(env('APP_URL'), 'https') === 0 ? 'YES ✓' : 'NO ✗') . "\n\n";

// ============================================================================
// 2. SESSION CONFIGURATION CHECK
// ============================================================================
echo "┌─ 2. SESSION CONFIGURATION\n";
echo "├─ SESSION_DRIVER: " . env('SESSION_DRIVER') . "\n";
echo "├─ SESSION_DOMAIN: " . (env('SESSION_DOMAIN') ?: '(empty)') . "\n";
echo "├─ SESSION_SECURE_COOKIE: " . (env('SESSION_SECURE_COOKIE') ? 'true' : 'false') . "\n";
echo "├─ SESSION_HTTP_ONLY: " . (env('SESSION_HTTP_ONLY') ? 'true' : 'false') . "\n";
echo "├─ SESSION_SAME_SITE: " . env('SESSION_SAME_SITE') . "\n";
echo "├─ SESSION_LIFETIME: " . env('SESSION_LIFETIME') . " minutes\n";
echo "└─ SESSION_ENCRYPT: " . (env('SESSION_ENCRYPT') ? 'true' : 'false') . "\n\n";

// ============================================================================
// 3. LOADED CONFIG VALUES CHECK
// ============================================================================
echo "┌─ 3. LOADED CONFIG VALUES (from config/session.php)\n";
echo "├─ config('session.driver'): " . config('session.driver') . "\n";
echo "├─ config('session.domain'): " . (config('session.domain') ?: '(empty)') . "\n";
echo "├─ config('session.secure'): " . (config('session.secure') ? 'true' : 'false') . "\n";
echo "├─ config('session.http_only'): " . (config('session.http_only') ? 'true' : 'false') . "\n";
echo "├─ config('session.same_site'): " . config('session.same_site') . "\n";
echo "└─ config('session.cookie'): " . config('session.cookie') . "\n\n";

// ============================================================================
// 4. DATABASE CONNECTION CHECK
// ============================================================================
echo "┌─ 4. DATABASE CONNECTION\n";
try {
    $pdo = DB::connection()->getPdo();
    echo "├─ Connection: ✓ Connected\n";
    echo "├─ Host: " . env('DB_HOST') . "\n";
    echo "├─ Database: " . env('DB_DATABASE') . "\n";
    echo "├─ Username: " . env('DB_USERNAME') . "\n";
    
    // Check sessions table
    $sessionCount = DB::table('sessions')->count();
    echo "├─ Sessions Table: ✓ Exists\n";
    echo "└─ Sessions Count: " . $sessionCount . "\n\n";
} catch (\Exception $e) {
    echo "├─ Connection: ✗ FAILED\n";
    echo "└─ Error: " . $e->getMessage() . "\n\n";
}

// ============================================================================
// 5. CSRF TOKEN GENERATION CHECK
// ============================================================================
echo "┌─ 5. CSRF TOKEN GENERATION\n";
try {
    $token = csrf_token();
    echo "├─ Token Generated: ✓ YES\n";
    echo "├─ Token Length: " . strlen($token) . " characters\n";
    echo "├─ Token (first 20 chars): " . substr($token, 0, 20) . "...\n";
    echo "└─ Token Valid: " . (strlen($token) >= 40 ? '✓ YES' : '✗ NO') . "\n\n";
} catch (\Exception $e) {
    echo "├─ Token Generated: ✗ FAILED\n";
    echo "└─ Error: " . $e->getMessage() . "\n\n";
}

// ============================================================================
// 6. SESSION STORAGE CHECK
// ============================================================================
echo "┌─ 6. SESSION STORAGE\n";
try {
    $sessionPath = storage_path('framework/sessions');
    if (is_dir($sessionPath)) {
        $files = count(glob($sessionPath . '/*'));
        echo "├─ Session Path: ✓ Exists\n";
        echo "├─ Path: " . $sessionPath . "\n";
        echo "├─ Session Files: " . $files . "\n";
        echo "└─ Writable: " . (is_writable($sessionPath) ? '✓ YES' : '✗ NO') . "\n\n";
    } else {
        echo "├─ Session Path: ✗ Does not exist\n";
        echo "└─ Path: " . $sessionPath . "\n\n";
    }
} catch (\Exception $e) {
    echo "├─ Session Storage: ✗ Error\n";
    echo "└─ Error: " . $e->getMessage() . "\n\n";
}

// ============================================================================
// 7. RECOMMENDATIONS
// ============================================================================
echo "┌─ 7. RECOMMENDATIONS\n";

$issues = [];

// Check environment
if (env('APP_ENV') !== 'production' && strpos(env('APP_URL'), 'https') === 0) {
    $issues[] = "Local development using HTTPS - SESSION_SECURE_COOKIE should be FALSE for local HTTP";
}

// Check session domain
if (env('SESSION_DOMAIN') === 'LOCALHOST' || env('SESSION_DOMAIN') === 'localhost') {
    $issues[] = "SESSION_DOMAIN is set to 'localhost' - should be empty for local or '.domain.com' for production";
}

// Check secure cookie for HTTPS
if (strpos(env('APP_URL'), 'https') === 0 && !env('SESSION_SECURE_COOKIE')) {
    $issues[] = "HTTPS detected but SESSION_SECURE_COOKIE is FALSE - should be TRUE for HTTPS";
}

// Check secure cookie for HTTP
if (strpos(env('APP_URL'), 'http://') === 0 && env('SESSION_SECURE_COOKIE')) {
    $issues[] = "HTTP detected but SESSION_SECURE_COOKIE is TRUE - should be FALSE for HTTP";
}

if (empty($issues)) {
    echo "├─ ✓ No issues detected!\n";
    echo "└─ Configuration looks correct\n\n";
} else {
    foreach ($issues as $i => $issue) {
        $isLast = ($i === count($issues) - 1);
        echo ($isLast ? "└─" : "├─") . " ⚠ " . $issue . "\n";
    }
    echo "\n";
}

// ============================================================================
// 8. QUICK FIX SUGGESTIONS
// ============================================================================
echo "┌─ 8. QUICK FIX SUGGESTIONS\n";
echo "├─ For LOCAL DEVELOPMENT (HTTP):\n";
echo "│  SESSION_DOMAIN=\n";
echo "│  SESSION_SECURE_COOKIE=false\n";
echo "│  SESSION_SAME_SITE=lax\n";
echo "│\n";
echo "├─ For PRODUCTION (HTTPS):\n";
echo "│  SESSION_DOMAIN=.yourdomain.com\n";
echo "│  SESSION_SECURE_COOKIE=true\n";
echo "│  SESSION_SAME_SITE=lax\n";
echo "│\n";
echo "├─ After changing .env:\n";
echo "│  1. php artisan config:clear\n";
echo "│  2. php artisan config:cache\n";
echo "│  3. php artisan cache:clear\n";
echo "│  4. Clear browser cookies\n";
echo "│  5. Test in incognito window\n";
echo "│\n";
echo "└─ If still failing:\n";
echo "   1. Check storage/logs/laravel.log\n";
echo "   2. Verify database sessions table exists\n";
echo "   3. Check browser DevTools > Application > Cookies\n\n";

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                    Diagnostic Complete                        ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";
