<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function logout(){
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    // return view('/welcome');
    return view("components.web-logout");
    }

    public function welcome(){
        return view ('welcome');
    }
}
