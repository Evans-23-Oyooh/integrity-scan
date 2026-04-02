<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use PragmaRX\Google2FA\Google2FA;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password changed successfully.');
    }

    // Generate a new 2FA secret and show QR code
    public function setup2fa()
    {
        $user   = Auth::user();
        $google = new Google2FA();
        $secret = $google->generateSecretKey();

        session(['2fa_setup_secret' => $secret]);

        $qrUrl = $google->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        // Generate inline SVG QR code
        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
        );
        $writer = new \BaconQrCode\Writer($renderer);
        $qrSvg  = base64_encode($writer->writeString($qrUrl));

        return response()->json(['secret' => $secret, 'qr' => $qrSvg]);
    }

    // Confirm and enable 2FA
    public function enable2fa(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user   = Auth::user();
        $secret = session('2fa_setup_secret');
        $google = new Google2FA();

        if (!$secret || !$google->verifyKey($secret, $request->code)) {
            return back()->withErrors(['code' => 'Invalid verification code. Please try again.']);
        }

        $user->two_factor_secret  = $secret;
        $user->two_factor_enabled = true;
        $user->save();

        session()->forget('2fa_setup_secret');

        Log::info('2FA enabled for user', ['user_id' => $user->id]);

        return back()->with('success', 'Two-factor authentication enabled successfully. Use your authenticator app to generate codes on login.');
    }

    // Disable 2FA
    public function disable2fa(Request $request)
    {
        $request->validate(['password' => 'required']);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['disable_password' => 'Incorrect password.']);
        }

        $user->two_factor_secret  = null;
        $user->two_factor_enabled = false;
        $user->save();

        Log::info('2FA disabled for user', ['user_id' => $user->id]);

        return back()->with('success', 'Two-factor authentication disabled.');
    }

    // Verify 2FA OTP after login
    public function verify2faForm()
    {
        return view('auth.2fa-verify');
    }

    public function verify2fa(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user   = Auth::user();
        $google = new Google2FA();

        // Verify OTP code from authenticator app
        if (!$google->verifyKey($user->two_factor_secret, $request->code)) {
            Log::warning('Invalid 2FA OTP attempt', ['user_id' => $user->id]);
            return back()->withErrors(['code' => 'Invalid OTP code. Please try again.']);
        }

        Log::info('2FA OTP verified', ['user_id' => $user->id]);

        session(['2fa_verified' => true]);

        return redirect()->intended(route('dashboard'));
    }
}
