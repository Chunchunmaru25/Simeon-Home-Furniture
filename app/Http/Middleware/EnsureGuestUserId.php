<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;

class EnsureGuestUserId
{
    public function handle(Request $request, Closure $next)
    {
        $guestUserId = $request->cookie('guest_user_id');

        // make it available to Blade via view()->share
        view()->share('guest_user_id', $guestUserId);

        return $next($request);
    }
}
