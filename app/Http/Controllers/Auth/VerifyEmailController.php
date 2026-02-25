<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class VerifyEmailController extends Controller
{
  
    public function __invoke(EmailVerificationRequest $request)
{
    $user = $request->user();

    if ($user->hasVerifiedEmail()) {
        return redirect()->intended('/dashboard?verified=1');
    }

    if ($user->markEmailAsVerified()) {
        // Update your custom column
        $user->is_active = 1;
        $user->save();

        event(new Verified($user));
    }

    return redirect()->intended('/dashboard?verified=1');
}

}
