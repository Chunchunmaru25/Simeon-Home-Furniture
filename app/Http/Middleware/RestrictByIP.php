<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RestrictByIP
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // dd($request->ip());

        $allowedIps = [
            '192.168.1.9',
            '127.0.0.1',
            '192.168.1.7',
            '192.168.1.3',
            '192.168.1.10',
            '192.168.1.2',   // your LAN / office IP

            '172.20.10.4'
        ];

        if (!in_array($request->ip(), $allowedIps)) {
            return redirect()->route('welcome.index')->with('error', 'Access Denied');
        }

        return $next($request);
    }
}
