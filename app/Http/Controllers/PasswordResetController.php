<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    private const TOKEN_EXPIRY_MINUTES = 60;
    private const TOKEN_BYTES          = 32; // 32 random bytes = 64 hex chars

    // ── Show forgot password form ─────────────────────────────────────────────
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // ── Send reset link ───────────────────────────────────────────────────────
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc|max:255',
        ]);

        // Rate-limit: max 5 attempts per email per 15 minutes
        $rateLimitKey = 'password-reset:' . Str::lower($request->email);
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return back()->with('status', 'Too many requests. Please wait ' . ceil($seconds / 60) . ' minute(s) before trying again.');
        }
        RateLimiter::hit($rateLimitKey, 15 * 60);

        $user = User::where('email', $request->email)->first();

        // Always show success to prevent email enumeration
        if (!$user) {
            return back()->with('status', 'If that email exists, a reset link has been sent.');
        }

        // Delete any existing token for this email
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Use cryptographically secure random bytes, stored as hex
        $token    = bin2hex(random_bytes(self::TOKEN_BYTES));
        $tokenHash = Hash::make($token);

        DB::table('password_reset_tokens')->insert([
            'email'      => $request->email,
            'token'      => $tokenHash,
            'created_at' => now(),
        ]);

        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $request->email,
        ], false));

        try {
            Mail::send('emails.reset-password', ['resetUrl' => $resetUrl], function ($mail) use ($user) {
                $mail->to($user->email, $user->name)
                     ->subject('Reset Your IntegrityScan Password');
            });
        } catch (\Exception $e) {
            Log::error('Password reset email failed', ['error' => $e->getMessage()]);
        }

        Log::info('Password reset requested', ['email' => $request->email]);

        return back()->with('status', 'If that email exists, a reset link has been sent.');
    }

    // ── Show reset password form ──────────────────────────────────────────────
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    // ── Handle password reset ─────────────────────────────────────────────────
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required|string|size:64',
            'email'    => 'required|email:rfc|max:255',
            'password' => 'required|min:8|confirmed',
        ]);

        // Rate-limit reset attempts: max 10 per IP per 15 minutes
        $rateLimitKey = 'password-reset-attempt:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 10)) {
            return back()->withErrors(['email' => 'Too many attempts. Please try again later.']);
        }
        RateLimiter::hit($rateLimitKey, 15 * 60);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Invalid or expired reset link.']);
        }

        // Check token expiry
        if (now()->diffInMinutes($record->created_at) > self::TOKEN_EXPIRY_MINUTES) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'This reset link has expired. Please request a new one.']);
        }

        // Constant-time hash comparison prevents timing attacks
        if (!Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Invalid or expired reset link.']);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No account found with that email.']);
        }

        // Update password and invalidate the token atomically
        DB::transaction(function () use ($user, $request) {
            $user->update(['password' => Hash::make($request->password)]);
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        });

        // Clear the rate-limit for this email so they can request again if needed
        RateLimiter::clear('password-reset:' . Str::lower($request->email));

        Log::info('Password reset successful', ['user_id' => $user->id]);

        return redirect()->route('login')
            ->with('success', 'Password reset successfully. You can now sign in.');
    }
}
