<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /** Failed attempts allowed per email+IP before a lockout. */
    protected const MAX_ATTEMPTS = 5;

    /** Lockout length, in seconds. */
    protected const DECAY_SECONDS = 60;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $this->ensureIsNotRateLimited($request);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($this->throttleKey($request));
            $request->session()->regenerate();
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['email' => 'Your account is disabled.']);
            }

            $user->forceFill(['last_login_at' => now()])->save();

            \App\Models\ActivityLog::create([
                'user_id'     => $user->id,
                'action'      => 'login',
                'description' => $user->name.' signed in',
            ]);

            return redirect()->intended($this->homeFor($user));
        }

        RateLimiter::hit($this->throttleKey($request), self::DECAY_SECONDS);

        return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
    }

    /**
     * Stop password guessing. Without this the login form accepts unlimited
     * attempts, which matters more than usual here because portal accounts can
     * be created with a default password.
     */
    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), self::MAX_ATTEMPTS)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => "Too many login attempts. Please try again in {$seconds} second"
                . ($seconds === 1 ? '' : 's') . '.',
        ]);
    }

    /**
     * Keyed on email *and* IP: keying on email alone would let anyone lock a
     * known user out of their own account by failing logins on their behalf.
     */
    protected function throttleKey(Request $request): string
    {
        return 'login:' . Str::transliterate(Str::lower($request->input('email', ''))) . '|' . $request->ip();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /** Decide landing page based on role. */
    protected function homeFor($user): string
    {
        return $user->isClient() ? route('client.dashboard') : route('admin.dashboard');
    }
}
