<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->has('2fa:user:id')) {
            return redirect()->route('login');
        }

        return view('auth.2fa');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ]);

        $userId = $request->session()->get('2fa:user:id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        // Check if locked
        if ($user->two_factor_locked_until && $user->two_factor_locked_until > now()) {
            return back()->withErrors(['otp' => 'Account locked due to too many failed 2FA attempts.']);
        }

        // Check expiry
        if (!$user->two_factor_expires_at || $user->two_factor_expires_at < now()) {
            return back()->withErrors(['otp' => 'The OTP has expired. Please log in again to request a new one.']);
        }

        // Check code
        if ($user->two_factor_code !== $request->otp) {
            $user->two_factor_attempts += 1;
            
            if ($user->two_factor_attempts >= 3) {
                $user->two_factor_locked_until = now()->addMinutes(15);
                $user->save();
                return back()->withErrors(['otp' => 'Account locked for 15 minutes due to too many failed attempts.']);
            }
            
            $user->save();
            return back()->withErrors(['otp' => 'Invalid OTP. Attempt ' . $user->two_factor_attempts . ' of 3.']);
        }

        // Success!
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        $user->two_factor_attempts = 0;
        $user->last_login_at = now();
        $user->last_login_ip = $request->ip();
        $user->save();

        Auth::loginUsingId($user->id, $request->session()->get('2fa:user:remember', false));

        $request->session()->forget(['2fa:user:id', '2fa:user:remember']);
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        } elseif ($user->role === 'operator') {
            return redirect()->intended(route('operator.dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
