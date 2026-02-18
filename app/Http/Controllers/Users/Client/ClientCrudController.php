<?php

namespace App\Http\Controllers\Users\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\newspaper;

class ClientCrudController extends Controller
{
    public function subscribe(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|max:255|email|unique:newspapers,email',  // Added unique check to prevent duplicates
    ]);

    $create = newspaper::create([  
        'name' => $request->input('name'),
        'email' => $request->input('email'),
    ]);

    return redirect()->intended()->with('success', 'Thank');
}
}