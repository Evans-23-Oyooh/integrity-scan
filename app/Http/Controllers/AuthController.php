<?php

namespace App\Http\Controllers;

use App\Mail\EmailVerificationCode;
use App\Models\User;
use App\Rules\ValidationRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            Log::info('Google OAuth callback received', [
                'google_id' => $googleUser->getId(),
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
            ]);

            // Find user by email or google_id
            $user = User::where('email', $googleUser->getEmail())
                ->orWhere('google_id', $googleUser->getId())
                ->first();

            if ($user) {
                Log::info('Existing user found', ['user_id' => $user->id]);

                // Existing user — update google_id if not set and verify email
                if (!$user->google_id) {
                    $user->forceFill([
                        'google_id' => $googleUser->getId(),
                    ])->save();
                    Log::info('Google ID saved for existing user', ['user_id' => $user->id]);
                }

                // Auto-verify email for Google users
                if (!$user->email_verified) {
                    $user->forceFill([
                        'email_verified' => true,
                        'email_verification_code' => null,
                        'email_verification_code_expires_at' => null,
                    ])->save();
                    Log::info('Email verified for Google user', ['user_id' => $user->id]);
                }

                // Update last login
                $user->update(['last_login_at' => now()]);

                Auth::login($user);

                Log::info('User logged in via Google OAuth', [
                    'user_id' => $user->id,
                    'email'   => $user->email,
                ]);
            } else {
                Log::info('Creating new user from Google OAuth');

                // New user — create account
                $user = User::create([
                    'name'     => $googleUser->getName(),
                    'email'    => $googleUser->getEmail(),
                    'password' => Hash::make(str()->random(24)),
                    'google_id' => $googleUser->getId(),
                ]);

                Log::info('User created, setting additional fields', ['user_id' => $user->id]);

                $user->forceFill([
                    'role'              => 'user',
                    'subscription_plan' => 'free',
                    'email_verified'    => true,
                ])->save();

                Log::info('New user created via Google OAuth', [
                    'user_id' => $user->id,
                    'email'   => $user->email,
                ]);

                Auth::login($user);
            }

            request()->session()->regenerate();

            Log::info('Session regenerated, redirecting user', [
                'user_id' => Auth::id(),
                'role' => Auth::user()->role,
            ]);

            // Redirect based on role
            $redirectUrl = Auth::user()->role === 'admin' 
                ? '/admin/dashboard' 
                : '/dashboard';

            return redirect()->intended($redirectUrl)
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');

        } catch (\Exception $e) {
            Log::error('Google OAuth error', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return redirect()->route('login')
                ->with('error', 'Google sign-in failed: ' . $e->getMessage());
        }
    }

    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login with validation and security
     */
    public function login(Request $request)
    {
        // Validate input
        $validated = $request->validate(
            ValidationRules::userLogin(),
            ValidationRules::messages()
        );

        // Check if user exists
        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()
                ->withErrors(['email' => 'Invalid credentials'])
                ->withInput($request->only('email'));
        }

        // Check if email is verified (except for admin)
        if (!$user->isAdmin() && !$user->isEmailVerified()) {
            return back()
                ->withErrors(['email' => 'Please verify your email before logging in.'])
                ->withInput($request->only('email'));
        }

        // Attempt authentication
        if (Auth::attempt($validated, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Update last login timestamp
            $user->update(['last_login_at' => now()]);

            // Log successful login
            Log::info('User login successful', [
                'user_id' => Auth::id(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Check if 2FA is enabled
            if ($user->two_factor_enabled) {
                // Redirect to OTP verification page
                return redirect()->route('2fa.verify')
                    ->with('info', 'Please enter the OTP from your authenticator app.');
            }

            // Redirect based on user role
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            // Check if user has a subscription, if not redirect to upgrade page
            if (!$user->subscription_plan || $user->subscription_plan === 'free') {
                return redirect()->route('upgrade')
                    ->with('info', 'Welcome! Choose a plan to unlock all features.');
            }

            return redirect()->intended('/dashboard');
        }

        // Log failed login attempt
        Log::warning('Failed login attempt', [
            'email' => $validated['email'],
            'ip' => $request->ip(),
        ]);

        return back()
            ->withErrors(['email' => 'Invalid credentials'])
            ->withInput($request->only('email'));
    }

    /**
     * Show registration form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration with validation and security
     */
    public function register(Request $request)
    {
        // Validate input with strong password requirements
        $validated = $request->validate(
            ValidationRules::userRegistration(),
            ValidationRules::messages()
        );

        // Check if user already exists
        if (User::where('email', $validated['email'])->exists()) {
            return back()
                ->withErrors(['email' => 'Email already registered'])
                ->withInput($request->only('name', 'email'));
        }

        // Generate verification code
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Create user
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Set sensitive fields via forceFill (bypasses mass assignment intentionally)
        $user->forceFill([
            'role'                               => 'user',
            'subscription_plan'                  => 'free',
            'email_verification_code'            => $verificationCode,
            'email_verification_code_expires_at' => now()->addMinutes(30),
            'email_verified'                     => false,
        ])->save();

        // Send verification email
        try {
            Mail::to($user->email)->send(new EmailVerificationCode(
                $user->name,
                $verificationCode,
                30
            ));
            Log::info('Verification email sent successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send verification email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        // Log user registration
        Log::info('New user registered', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
        ]);

        // Redirect to verification page
        return redirect()->route('email.verify.form', ['email' => $user->email])
            ->with('success', 'Registration successful! Please check your email for the verification code.');
    }

    /**
     * Show email verification form
     */
    public function showEmailVerifyForm(Request $request)
    {
        $email = $request->query('email');
        
        if (!$email) {
            return redirect()->route('register');
        }

        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return redirect()->route('register');
        }

        return view('auth.verify-email', ['email' => $email]);
    }

    /**
     * Verify email with code
     */
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if code is correct
        if ($user->email_verification_code !== $request->code) {
            return back()
                ->withErrors(['code' => 'Invalid verification code'])
                ->withInput($request->only('email'));
        }

        // Check if code has expired
        if (now()->isAfter($user->email_verification_code_expires_at)) {
            return back()
                ->withErrors(['code' => 'Verification code has expired. Please register again.'])
                ->withInput($request->only('email'));
        }

        // Mark email as verified
        $user->forceFill([
            'email_verified'                     => true,
            'email_verification_code'            => null,
            'email_verification_code_expires_at' => null,
        ])->save();

        Log::info('Email verified', [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);

        return redirect()->route('login')
            ->with('success', 'Email verified successfully! You can now log in.');
    }

    /**
     * Resend verification code
     */
    public function resendVerificationCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if already verified
        if ($user->isEmailVerified()) {
            return back()
                ->withErrors(['email' => 'Email is already verified.']);
        }

        // Generate new verification code
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->forceFill([
            'email_verification_code'            => $verificationCode,
            'email_verification_code_expires_at' => now()->addMinutes(30),
        ])->save();

        // Send verification email
        try {
            Mail::to($user->email)->send(new EmailVerificationCode(
                $user->name,
                $verificationCode,
                30
            ));
            Log::info('Verification email resent successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to resend verification email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return back()
            ->with('success', 'Verification code sent to your email.');
    }

    /**
     * Handle logout with security
     */
    public function logout(Request $request)
    {
        // Log logout
        Log::info('User logout', [
            'user_id' => Auth::id(),
            'ip' => $request->ip(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully');
    }
}
