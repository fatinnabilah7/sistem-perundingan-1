<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function logout(Request $request)
    {
        Auth::logout();

        // Buang session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/pmo/logout'); // tukar ikut route login awak
    }
}
