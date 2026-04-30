<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Allows guests to use certain features up to 3 times per session.
 * On the 4th attempt, redirects to login/register.
 *
 * Usage count is stored in the session under 'guest_usage.{feature}'.
 */
class GuestFeatureLimit
{
    private const LIMIT = 2;

    // Human-readable names for the modal
    private array $names = [
        'plagiarism_check'   => 'Plagiarism Check',
        'ai_detection'       => 'AI Detection',
        'text_summary'       => 'Text Summary',
        'sentiment_analysis' => 'Sentiment Analysis',
        'text_statistics'    => 'Text Statistics',
        'url_shortener'      => 'URL Shortener',
        'qr_generator'       => 'QR Generator',
        'text_to_speech'     => 'Text to Speech',
        'speech_to_text'     => 'Speech to Text',
    ];

    public function handle(Request $request, Closure $next, string $feature)
    {
        // Logged-in users skip this middleware entirely
        if (auth()->check()) {
            return $next($request);
        }

        $key  = "guest_usage.{$feature}";
        $used = session($key, 0);

        // GET requests: always show the page, but inject usage info into the view
        if ($request->isMethod('GET')) {
            view()->share('guestUsed',  $used);
            view()->share('guestLimit', self::LIMIT);
            view()->share('guestFeature', $feature);
            return $next($request);
        }

        // POST / action requests: enforce the limit
        if ($used >= self::LIMIT) {
            $name = $this->names[$feature] ?? ucfirst(str_replace('_', ' ', $feature));

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'guest_limit_reached' => true,
                    'feature'  => $name,
                    'used'     => $used,
                    'limit'    => self::LIMIT,
                    'login_url'    => route('login'),
                    'register_url' => route('register'),
                    'message'  => "You've used your {$used} free {$name} checks. Create a free account to continue.",
                ], 403);
            }

            return redirect()->route('login')
                ->with('guest_limit_message',
                    "You've used your {$used} free {$name} checks. Create a free account to get more.");
        }

        // Increment usage AFTER a successful action (done in response)
        // We use a flag so controllers don't need to change
        $request->attributes->set('_guest_feature_key', $key);
        $request->attributes->set('_guest_feature_used', $used);

        $response = $next($request);

        // Only increment on successful responses (2xx)
        if ($response->getStatusCode() < 300) {
            session([$key => $used + 1]);
        }

        return $response;
    }
}
