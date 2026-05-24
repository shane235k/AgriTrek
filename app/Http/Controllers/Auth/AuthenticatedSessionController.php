<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\TwoFactorCodeMail;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $user = $request->user();

        // Skip 2FA check in local development to avoid SMTP authentication issues
        if ($user->requires_2fa && ! in_array(config('app.env'), ['local', 'testing'], true)) {
            if ($user->two_factor_locked_until && $user->two_factor_locked_until > now()) {
                Auth::guard('web')->logout();
                return redirect()->route('login')->withErrors(['email' => 'Account locked due to too many failed 2FA attempts. Try again later.']);
            }

            // Generate OTP
            $otp = rand(100000, 999999);
            $user->two_factor_code = $otp;
            $user->two_factor_expires_at = now()->addMinutes(5);
            $user->two_factor_attempts = 0;
            $user->save();

            // Send OTP via Email
            Mail::to($user->email)->send(new TwoFactorCodeMail($otp));
            \Illuminate\Support\Facades\Log::info("2FA OTP for {$user->email}: {$otp}");

            // Store in session and logout temporarily
            $request->session()->put('2fa:user:id', $user->id);
            $request->session()->put('2fa:user:remember', $request->boolean('remember'));
            Auth::guard('web')->logout();

            return redirect()->route('2fa.index');
        }

        // If no 2FA required
        $user->last_login_at = now();
        $user->last_login_ip = $request->ip();
        $user->save();

        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        } elseif ($user->role === 'operator') {
            return redirect()->intended(route('operator.dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
