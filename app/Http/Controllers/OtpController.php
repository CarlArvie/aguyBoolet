<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class OtpController extends Controller
{
    public function show()
    {
        \Log::info('Reaching Registration OTP page');
        return view('auth.verify-otp');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $email = Session::get('email_to_verify');

        if (!$email) {
            return redirect('/login')->with('error', 'Session expired. Please register again.');
        }

        $cachedOtp = Cache::get('otp_' . $email);

        if ($request->otp == $cachedOtp) {
            $user = User::where('email', $email)->first();

            if (!$user->email_verified_at) {
                $user->email_verified_at = now();
                $user->save();
            }

            Auth::login($user, true);

            Cache::forget('otp_' . $email);
            Session::forget('email_to_verify');
            Session::save();

            return redirect('/dashboard');
        }

        return back()->withErrors(['otp' => 'The provided OTP is incorrect.']);
    }


    public function showLoginOtp()
    {
        \Log::info('Reaching Login OTP page. Session User ID: ' . Session::get('login_user_id'));
        return view('auth.verify-otp');
    }

    public function verifyLoginOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $userId = Session::get('login_user_id');
        $remember = Session::get('login_remember', true);

        if (!$userId) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        $cachedOtp = Cache::get('otp_' . $userId);

        if ($request->otp == $cachedOtp) {
            Auth::loginUsingId($userId, $remember);

            $user = Auth::user();
            $user->update([
                'last_login_at' => now(),
            ]);

            Cache::forget('otp_' . $userId);
            Session::forget('login_user_id');
            Session::forget('login_remember');

            $request->session()->regenerate();
            Session::save();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['otp' => 'Invalid OTP code.']);
    }

    public function resend(Request $request)
    {
        $email = Session::get('email_to_verify');
        $userId = Session::get('login_user_id');

        $identifier = $email ?? $userId;

        if (!$identifier) {
            return redirect()->route('login')->with('error', 'Session expired. Please try again.');
        }

        // Rate limiting: 60 seconds cooldown
        $cooldownKey = 'otp_resend_cooldown_' . $identifier;
        if (Cache::has($cooldownKey)) {
            $remaining = Cache::get($cooldownKey) - time();
            if ($remaining > 0) {
                return back()->with('error', "Please wait {$remaining} seconds before requesting another code.");
            }
        }

        // Generate new OTP
        $otp = rand(100000, 999999);
        Cache::put('otp_' . $identifier, $otp, 600);

        // Set cooldown (60 seconds)
        Cache::put($cooldownKey, time() + 60, 60);

        // Get actual email
        $targetEmail = $email;
        if (!$targetEmail && $userId) {
            $targetEmail = User::find($userId)?->email;
        }

        if ($targetEmail) {
            try {
                \Illuminate\Support\Facades\Mail::to($targetEmail)->send(new \App\Mail\OtpMail($otp));
            } catch (\Exception $e) {
                return back()->with('error', 'Failed to send OTP. Please try again.');
            }
        }

        return back()->with('status', 'A new OTP has been sent to your email.');
    }
}
