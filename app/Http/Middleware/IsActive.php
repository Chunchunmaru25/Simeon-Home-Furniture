<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsActive
{
    // Active, In-active, Suspended, On-leave, Verifying
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->status === 'Suspended') {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('error', 'ACCESS DENIED.');

        }elseif (Auth::check() && Auth::user()->status === 'In-active') {

            return response()->view('auth.verify-inactive');

        }elseif(Auth::check() && Auth::user()->status === 'Active') {
            return $next($request);
        }
            return $next($request);
    }
}
