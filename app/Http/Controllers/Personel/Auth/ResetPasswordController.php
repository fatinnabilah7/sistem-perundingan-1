<?php

namespace App\Http\Controllers\Personel\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    // 1. Show the form
    public function showResetForm(Request $request, $token = null)
    {
        return view('personel.auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    // 2. Handle the reset logic
   public function reset(Request $request)
{
    // Validate input with 12 characters and complexity requirements
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => [
            'required',
            'confirmed',
            'min:12', // Increased to 12 characters
            'regex:/[a-z]/',      // at least one lowercase letter
            'regex:/[A-Z]/',      // at least one uppercase letter
            'regex:/[0-9]/',      // at least one number
            'regex:/[@$!%*#?&]/' // at least one symbol
        ],
    ], [
        // Custom error messages for better user experience
        'password.regex' => 'Kata laluan mestilah mengandungi sekurang-kurangnya satu huruf besar, satu huruf kecil, satu nombor, dan satu simbol.',
        'password.min' => 'Kata laluan mestilah sekurang-kurangnya 12 aksara.'
    ]);

    // Extract ID by removing the domain suffix
    $idOnly = str_replace('@jdn.gov.my', '', $request->email);

    $status = Password::broker('personel')->reset(
        [
            'EmelPer' => $idOnly, // Map to correct DB column
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation,
            'token' => $request->token,
        ],
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->save();
        }
    );

    if ($status == Password::PASSWORD_RESET) {
        return redirect()->route('personel.login')
                         ->with('success', 'Kata laluan berjaya diset semula. Sila log masuk.');
    }

    return back()->withErrors(['email' => __($status)]);
}
}