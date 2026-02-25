<?php

namespace App\Http\Controllers\Personel\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm() {
        return view('personel.auth.forgot-password');
    }
// app/Http/Controllers/Personel/Auth/ForgotPasswordController.php

public function sendResetLinkEmail(Request $request) 
{
    // Validate the raw ID (e.g., hadi.jehmica)
    $request->validate([
        'EmelPer' => 'required|string'
    ], [
        'EmelPer.required' => 'Sila masukkan ID Personel anda.'
    ]);

    // Send Reset Link using the username to search the EmelPer column
    $status = Password::broker('personel')->sendResetLink(
        ['EmelPer' => $request->input('EmelPer')] 
    );

    if ($status === Password::RESET_LINK_SENT) {
        return back()->with('success', 'Pautan set semula kata laluan telah dihantar.');
    }

    // If ID is not found in database, it returns an error
    return back()->withErrors(['EmelPer' => __($status)]);
}
}