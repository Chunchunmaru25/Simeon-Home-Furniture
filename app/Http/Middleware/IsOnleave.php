<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsOnleave
{
    // Active, In-active, Suspended, On-leave, Verifying
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->status === 'On-leave') {
            
            return redirect()->intended()->with('error', 'Unauthorized action.');

        }
            return $next($request);
    }
}
