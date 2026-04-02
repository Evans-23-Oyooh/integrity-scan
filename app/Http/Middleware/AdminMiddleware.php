<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (auth()->user()->role !== 'admin') {
            $this->sendUnauthorizedAccessEmail($request);
            abort(403, 'Unauthorized access. Admin privileges required.');
        }

        return $next($request);
    }

    private function sendUnauthorizedAccessEmail(Request $request)
    {
        try {
            $user = auth()->user();
            $subject = '🚨 Unauthorized Admin Access Attempt';
            $message = "
                <h2 style='color: #dc2626;'>Unauthorized Admin Access Attempt</h2>
                
                <p><strong>User Details:</strong></p>
                <ul>
                    <li><strong>Name:</strong> {$user->name}</li>
                    <li><strong>Email:</strong> {$user->email}</li>
                    <li><strong>User ID:</strong> {$user->id}</li>
                    <li><strong>Role:</strong> {$user->role}</li>
                </ul>
                
                <p><strong>Access Attempt Details:</strong></p>
                <ul>
                    <li><strong>URL:</strong> {$request->fullUrl()}</li>
                    <li><strong>Method:</strong> {$request->method()}</li>
                    <li><strong>IP Address:</strong> {$request->ip()}</li>
                    <li><strong>User Agent:</strong> {$request->userAgent()}</li>
                    <li><strong>Timestamp:</strong> " . now()->format('Y-m-d H:i:s') . "</li>
                </ul>
                
                <p style='color: #666; font-size: 12px; margin-top: 20px;'>
                    This is an automated security alert. Please investigate if this was an unauthorized attempt.
                </p>
            ";

            Mail::html($message, function ($mail) use ($subject) {
                $mail->to('integrityscan@vla-software.com')
                    ->subject($subject);
            });

            Log::warning('Unauthorized admin access attempt', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send unauthorized access email', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
