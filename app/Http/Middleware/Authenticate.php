<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            
            
            if ($request->is('personel') || $request->is('personel/*')) {
                return route('personel.login');
            }

            // 2. Check if the URL starts with 'pmo'
            if ($request->is('pmo') || $request->is('pmo/*')) {
                return route('pmo.login');
            }

            // 3. Default (Agensi)
            return route('agency.login');
        }
    }
}