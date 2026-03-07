<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

use Illuminate\Support\Facades\Cookie;
use App\Models\UserEvent;
use App\Models\Cart;
use App\Models\Wishlist;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('users_admin\navigations\auth');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
{
    // 1️⃣ Authenticate
    $request->authenticate();

    $request->session()->regenerate();

    $user = Auth::user();

    if($user->role !== 'Client'){
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('error', 'Unauthorized access. Only clients can log in.');

    }
    $currentUserId = (string) $user->getRawOriginal('user_id');

    $guestUserId = $request->cookie('guest_user_id');

    if ($guestUserId) {
        UserEvent::where('guest_user_id', $guestUserId)
            ->update(['user_id' => $currentUserId, 'guest_user_id' => null]);

        Cart::where('user_id', $guestUserId)
            ->update(['user_id' => $currentUserId]);

        Wishlist::where('user_id', $guestUserId)
            ->update(['user_id' => $currentUserId]);

        UserEvent::where('guest_user_id', $guestUserId)->delete();
        Cart::where('user_id', $guestUserId)->delete();
        Wishlist::where('user_id', $guestUserId)->delete();

        // // 8️⃣ Forget the guest cookie
        // Cookie::queue(Cookie::forget('guest_user_id'));
    }

    return redirect()->intended('/');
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
