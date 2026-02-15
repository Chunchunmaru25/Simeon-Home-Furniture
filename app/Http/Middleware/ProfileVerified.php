<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class ProfileVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
{
    // If not logged in
    if (!Auth::check()) {
        return redirect()->route('welcome.index')->with('openModal', true);
    }

    $user = Auth::user();

    // If profile is verified → allow request
    if ($user->profile_verified_at !== null) {
        return $next($request);
    }

    return redirect()->route('MyAccount.addresses.Add_address')
        ->with('error', 'Must Verify Profile before checkout.');
}

}
