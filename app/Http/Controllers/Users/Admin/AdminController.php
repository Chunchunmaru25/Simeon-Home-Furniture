<?php

namespace App\Http\Controllers\Users\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminController extends Controller
{
    public function login(){
        return view("users_admin.navigations.auth");
    }

    public function auth(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::validate($credentials)) {
            $user = User::where('email', $request->email)->first();

            if ($user && $user->role === 'Admin') {
                session(['pending_email' => $request->email]);

                return redirect()
                    ->route('admin.login') 
                    ->with('openModal', true)
                    ->with('success', 'Login successful! Please enter your verification code.');
            } else {
                return redirect()
                ->route('admin.login')
                ->with('openModal', true)
                ->with(['error' => 'Access denied. You are not an admin.']);
            }
        }

        return redirect()
                ->route('admin.login')
                ->with('openModal', false)
                ->with(['error' => 'Invalid credentials.']);
    }
    
        public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        $email = session('pending_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('admin.login')->withErrors(['error' => 'Session expired. Please log in again.']);
        }

        $validCode = '1234';

        if ($request->code === $validCode) {
            Auth::login($user);
            session()->forget('pending_email');
            return redirect()->route('admin.dashboard')->with('success', 'Verification successful! Welcome.');
        }

          return redirect()
                    ->route('admin.login') 
                    ->with('openModal', true)
                    ->with('error', 'Invalid Verification Code.');
    }


    public function dashboard(){
        return view("users_admin.navigations.dashboard");
    }
}
