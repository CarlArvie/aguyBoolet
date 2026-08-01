<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Profile\UpdateRequest;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $remember = $request->boolean('remember', true);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && \Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password)) {
            // Regenerate session to prevent fixation and ensure cookie is set
            $request->session()->regenerate();

            $otp = rand(100000, 999999);
            Cache::put('otp_' . $user->id, $otp, 600);

            Session::put('login_user_id', $user->id);
            Session::put('login_remember', $remember);

            try {
                Mail::to($user->email)->send(new OtpMail($otp));
            } catch (\Exception $e) {
                return back()->withErrors(['email' => 'Failed to send OTP. Please try again.']);
            }

            Session::save();
            return redirect()->route('otp.login.verify');
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::create($validated);

        $otp = rand(100000, 999999);

        Cache::put('otp_' . $user->email, $otp, 600);

        Mail::to($user->email)->send(new OtpMail($otp));

        Session::put('email_to_verify', $user->email);

        return redirect()->route('otp.register.verify');

        // Auth::login($user);
        // $request->session()->regenerate();

        // return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showProfile(Request $request)
    {
        return view('profile', [
            'user' => $request->user(),
            'timeEntryCount' => $request->user()->timeEntries()->count(),
        ]);
    }

    public function updateProfile(UpdateRequest $request)
    {
        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'target_hours' => $validated['target_hours'],
        ];

        if (!empty($validated['new_password'])) {
            $data['password'] = $validated['new_password'];
        }

        $request->user()->update($data);

        return back()->with('status', 'Profile updated successfully.');
    }

    public function resetData(Request $request)
    {
        $request->validateWithBag('resetData', [
            'reset_confirmation' => ['required', 'in:DELETE'],
        ], [
            'reset_confirmation.required' => 'Type DELETE to confirm resetting your data.',
            'reset_confirmation.in' => 'You must type DELETE exactly to remove all time entries.',
        ]);

        $deletedCount = $request->user()->timeEntries()->delete();

        return back()->with(
            'reset_status',
            $deletedCount > 0
                ? 'All time entries have been deleted.'
                : 'No time entries were found to delete.'
        );
    }
}
