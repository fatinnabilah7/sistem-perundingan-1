<?php
// FILE: app/Http/Controllers/Auth/PasswordResetLinkController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;; 
use Illuminate\Support\Str;
use App\Models\SppPengguna; 
use App\Models\SppPmo;
use Illuminate\Auth\Events\PasswordReset; 


class PasswordResetLinkController extends Controller
{

    
    public function create()
    {
        return view('auth.forgot-password');
    }

 

public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }



    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    // Reset password form
    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

// Handle reset for Agensi
public function resetPassword(Request $request)
{
    // Validate input with 12 characters and strict complexity
    $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => [
            'required', 
            'confirmed', 
            'min:12',             // Requirement: 12 characters
            'regex:/[a-z]/',      // Requirement: 1 lowercase
            'regex:/[A-Z]/',      // Requirement: 1 uppercase
            'regex:/[0-9]/',      // Requirement: 1 number
            'regex:/[@$!%*#?&]/' // Requirement: 1 symbol
        ],
    ], [
        // Custom error messages in Malay
        'password.min' => 'Kata laluan mestilah sekurang-kurangnya 12 aksara.',
        'password.regex' => 'Kata laluan mestilah mengandungi huruf besar, huruf kecil, nombor, dan simbol.',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                // Using your specific column name 'kata_laluan'
                'kata_laluan' => Hash::make($password),
            ])->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', 'Kata laluan berjaya ditetapkan semula.')
        : back()->withErrors(['email' => [__($status)]]);
}
}

