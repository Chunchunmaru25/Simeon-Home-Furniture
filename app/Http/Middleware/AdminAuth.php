<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if(!$user){
            return redirect()->route('admin.login')->with('error', 'Please login your account');
        }
        if($user->role !== 'Admin'){
            return redirect()->route('admin.login')->with('error', 'Unauthorized access');

        }
        return $next($request);
    }
}
