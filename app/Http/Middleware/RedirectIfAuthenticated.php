<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                
                
                if ($guard === 'personel') {
                    return redirect()->route('personel.dashboard');
                }

                // 2. If PMO is logged in, go to PMO Dashboard
                if ($guard === 'pmo') {
                    return redirect()->route('pmo.dashboard');
                }

                // 3. Default (Agensi)
                if ($guard === 'agensi') {
                    return redirect()->route('agency.dashboard');
                }
            }
        }

        return $next($request);
    }
}