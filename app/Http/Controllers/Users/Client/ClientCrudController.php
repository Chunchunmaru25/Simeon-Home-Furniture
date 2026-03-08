<?php

namespace App\Http\Controllers\Users\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\newspaper;
use App\Services\MailerService;

class ClientCrudController extends Controller
{
    public function subscribe(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|max:255|email|unique:newspapers,email',  
    ]);

    $create = newspaper::create([  
        'name' => $request->input('name'),
        'email' => $request->input('email'),
    ]);

    MailerService::send(
        $request->input('email'),
        'Subscribed',
        "Hi, $request->input('name')!",
        "Thanks for subscribing! We’re excited to have you with us. Stay tuned for the latest updates, special offers, and curated content delivered straight to your inbox.",
        route('welcome.index'),
        "Unsubscribe",
    );

    return redirect()->intended();
}
}