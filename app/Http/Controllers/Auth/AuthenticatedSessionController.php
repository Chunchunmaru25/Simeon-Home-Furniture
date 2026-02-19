<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
         return redirect()->intended('/');
    // return redirect()->intended(route('dashboard.dashboard', absolute: false));
    //    $credentials = $request->validate([
    //         'email' => ['required'],
    //         'password' => ['required'],
    //     ]);

    //     $hashedEmail = hash('sha256', strtolower($credentials['email']));

    //     if (Auth::attempt([
    //         'email' => $hashedEmail,
    //         'password' => $credentials['password'],
    //     ])) {
    //         $request->session()->regenerate();
    //         return redirect()->intended(route('dashboard.dashboard', absolute: false));
    //     }

    //     return back()->withErrors([
    //         'email' => 'The provided credentials do not match our recordsssss.',
    //     ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
