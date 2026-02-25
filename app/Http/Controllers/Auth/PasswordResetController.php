<?php


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function create()
    {
        return view('auth.pmo.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

      
        $status = Password::broker('spp_pmo')
            ->sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'Pautan set semula kata laluan PMO telah dihantar.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, $token)
    {
        return view('auth.pmo.reset-pmo', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

   public function resetPassword(Request $request)
{
    // Validate input with 12 characters and strict complexity rules
    $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => [
            'required', 
            'confirmed', 
            'min:12',             // Requirement: 12 characters
            'regex:/[a-z]/',      // Requirement: At least 1 lowercase
            'regex:/[A-Z]/',      // Requirement: At least 1 uppercase
            'regex:/[0-9]/',      // Requirement: At least 1 number
            'regex:/[@$!%*#?&]/' // Requirement: At least 1 symbol
        ],
    ], [
        // Custom error messages in Malay
        'password.min' => 'Kata laluan PMO mestilah sekurang-kurangnya 12 aksara.',
        'password.regex' => 'Kata laluan mestilah mengandungi huruf besar, huruf kecil, nombor, dan simbol.',
    ]);

    // Handle the reset using the 'spp_pmo' broker
    $status = Password::broker('spp_pmo')->reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($pmo, $password) {
            $pmo->password = Hash::make($password);
            $pmo->save();

            event(new PasswordReset($pmo));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('personel.login')->with('status', 'Kata laluan PMO berjaya ditetapkan semula.')
        : back()->withErrors(['email' => __($status)]);
}
}

