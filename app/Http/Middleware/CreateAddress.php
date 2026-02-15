<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\DeliveryAddress;

class CreateAddress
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

    // Check if the user has a default address
    $defaultAddressExists = DeliveryAddress::where('user_id', $user->getRawOriginal('user_id'))
        ->where('default', true)
        ->exists(); // returns true/false directly

    if ($defaultAddressExists) {
        return $next($request);
    }

    // Redirect to addresses page if no default address
    return redirect()->route('MyAccount.addresses')
        ->with('error', 'You must have a default address.');
    }
}
