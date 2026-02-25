<?php
// FILE: app/Http/Controllers/Auth/PmoLoginController.php


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PmoLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.pmo-login'); // pmo login
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('pmo')->attempt([
            'username' => $request->username,
            'password' => $request->password,
        ], $request->remember)) {
            return redirect()->intended('/pmo/dashboard');
        }

        return back()->withErrors(['username' => 'Maklumat log masuk tidak sah.']);
    }


    public function logout(Request $request)
{
    Auth::guard('pmo')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/pmo/login'); // or wherever you want to redirect after logout
}
}

