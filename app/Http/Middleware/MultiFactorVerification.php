<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MultiFactorVerification
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if(Auth::user()->google2fa_enabled && tOtpVerified()) {
                return $next($request);
            }elseif(!Auth::user()->google2fa_enabled) {
                return redirect()->route('2fa.create');
            }
            return redirect()->route('2fa.index');
        }

        // Redirect to login if not authenticated or not an admin
        return redirect()->route('admin.login');    }
}
