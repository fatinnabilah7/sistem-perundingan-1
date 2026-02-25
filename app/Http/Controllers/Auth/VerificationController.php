<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SppPengguna;
use Illuminate\Auth\Events\Verified;

class VerificationController extends Controller
{
   public function verify(Request $request, $id)
{
    if (! $request->hasValidSignature()) {
        return redirect()->route('agency.login')
            ->withErrors(['email' => 'Pautan tidak sah.']);
    }

    $user = SppPengguna::findOrFail($id);

    if ($user->hasVerifiedEmail()) {
        return redirect()->route('agency.login')
            ->with('status', 'Akaun anda telah pun disahkan. Sila log masuk.');
    }

    $user->markEmailAsVerified();
    event(new Verified($user));

    return redirect()->route('agency.login')
        ->with('status', 'Akaun anda telah berjaya disahkan! Sila log masuk.');
}

}
