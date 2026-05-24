<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class OtpLoginController extends Controller
{
    public function create()
    {
        return view('auth.otp-login');
    }

    public function send(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $throttleKey = 'otp-send:' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors(['phone' => 'Too many attempts. Try again later.']);
        }

        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            RateLimiter::hit($throttleKey, 600);
            return back()->withErrors(['phone' => 'No account found with this phone number.']);
        }

        $otp = rand(100000, 999999);
        $user->two_factor_code = $otp;
        $user->two_factor_expires_at = now()->addMinutes(5);
        $user->save();

        // Send OTP via SMS (mocking)
        \Illuminate\Support\Facades\Log::info("SMS OTP for {$user->phone}: {$otp}");

        $request->session()->put('otp:user:id', $user->id);

        return view('auth.otp-verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => 'required|numeric|digits:6']);

        $userId = $request->session()->get('otp:user:id');
        if (!$userId) return redirect()->route('otp.login');

        $user = User::find($userId);
        if (!$user || $user->two_factor_code !== $request->otp || $user->two_factor_expires_at < now()) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        // Success
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        $user->last_login_at = now();
        $user->last_login_ip = $request->ip();
        $user->save();

        Auth::loginUsingId($user->id, true);

        $request->session()->forget('otp:user:id');
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        } elseif ($user->role === 'operator') {
            return redirect()->intended(route('operator.dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
