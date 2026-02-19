<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class CheckCart
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            // Not logged in, redirect to login
            return redirect()->route('login');
        }

        $user_id = $user->getRawOriginal('user_id'); // Or $user->id depending on your table
        $cartCount = Cart::where('user_id', $user_id)->count();

        if ($cartCount < 1) {
            // No carts found, redirect back with a message
            return redirect()->route('shop.index')->with('error', 'Your cart is empty. Add items before checkout.');
        }

        return $next($request);
    }
}
