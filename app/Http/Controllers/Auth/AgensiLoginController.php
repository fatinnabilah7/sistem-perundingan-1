<?php
// FILE: app/Http/Controllers/Auth/AgensiLoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgensiLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.agensi-login'); // loads your login.blade.php
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('agensi')->attempt([
            'email' => $request->email,
            'password' => $request->password, // Model anda tahu untuk menggunakan 'kata_laluan'
        ], $request->filled('remember'))) {
            
            // --- MULA SEMAKAN PENGESAHAN ---
            $user = Auth::guard('agensi')->user();

            // 'hasVerifiedEmail()' kini menyemak 'is_active == 1'
            if (! $user->hasVerifiedEmail()) { 
                Auth::guard('agensi')->logout(); // Log keluar semula

                return back()->withErrors([
                    'email' => 'Akaun anda belum disahkan. Sila semak emel anda.',
                ])->onlyInput('email');
            }
            // --- TAMAT SEMAKAN PENGESAHAN ---

            // Jika disahkan, teruskan
            $request->session()->regenerate();
            // Gunakan route() untuk rujukan yang lebih selamat
            return redirect()->intended(route('agency.dashboard')); 
        }

        return back()->withErrors(['email' => 'Maklumat log masuk tidak sah.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('agensi')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/agency/login'); 
    }
}