<?php
// FILE: app/Http/Controllers/Auth/AuthenticatedSessionController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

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
     * Display the PMO login view.
     */
    public function createPmo(): View
    {
        return view('auth.pmo-login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $loginType = $request->input('login_type');

        if ($loginType === 'pmo') {

            // ===== PMO LOGIN =====
            $credentials = $request->validate([
                'username' => ['required', 'string'],
                'password' => ['required', 'string'],
            ]);

            if (Auth::guard('pmo')->attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();
                return redirect()->intended(route('pmo.dashboard'));
            }

            throw ValidationException::withMessages([
                'username' => __('auth.failed'),
            ]);

        } else {

            // ===== AGENSI LOGIN =====
            $credentials = $request->validate([
                'email' => ['required', 'string', 'email'],
                'password' => ['required', 'string'],
            ]);

            if (Auth::guard('agensi')->attempt($credentials, $request->boolean('remember'))) {

                $user = Auth::guard('agensi')->user();

                // 🔴 EMAIL VERIFICATION CHECK (CRITICAL FIX)
                if (is_null($user->email_verified_at)) {
                    Auth::guard('agensi')->logout();

                    throw ValidationException::withMessages([
                        'email' => 'Akaun anda belum disahkan. Sila semak emel anda.',
                    ]);
                }

                $request->session()->regenerate();
                return redirect()->intended(route('agency.dashboard'));
            }

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::guard('agensi')->check()) {
            Auth::guard('agensi')->logout();
        } elseif (Auth::guard('pmo')->check()) {
            Auth::guard('pmo')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
