<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\Admin;
use App\Models\Attendance;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $firstLetterFirst = strtoupper(substr($request->firstname, 0, 1));
        $firstLetterLast  = strtoupper(substr($request->lastname, 0, 1));
        $datePart = now()->format('Ymd'); 
        $randomPart = strtoupper(Str::random(4)); 

        $userId = "{$firstLetterFirst}{$firstLetterLast}{$datePart}-{$randomPart}";

        while (User::where('user_id', $userId)->exists()) {
            $randomPart = strtoupper(Str::random(4));
            $userId = "{$firstLetterFirst}{$firstLetterLast}{$datePart}-{$randomPart}";
        }

        $firstname = ucfirst(strtolower($request->firstname));
        $middlename = ucfirst(strtolower($request->middlename));
        $lastname = ucfirst(strtolower($request->lastname));

        // Create the user
        $user = User::create([
            // 'user_id' =>  ($userId),
            // 'user_id_hash' => hash('sha256', strtolower($userId)),

            // 'firstname' => ($firstname),
            // 'firstname_hash' => hash('sha256', strtolower($firstname)),

            // 'middlename' => ($middlename),
            // 'middlename_hash' => hash('sha256', strtolower($middlename)),

            // 'lastname' => ($lastname),
            // 'lastname_hash' => hash('sha256', strtolower($lastname)),

            // 'email' => ($request->email),
            // 'email_enc' => Crypt::encryptString($request->email),

            // 'password' => Hash::make($request->password), 


            'user_id' =>  Crypt::encryptString($userId),
            'user_id_hash' => hash('sha256', strtolower($userId)),

            'firstname' => Crypt::encryptString($firstname),
            'firstname_hash' => hash('sha256', strtolower($firstname)),

            'middlename' => Crypt::encryptString($middlename),
            'middlename_hash' => hash('sha256', strtolower($middlename)),

            'lastname' => Crypt::encryptString($lastname),
            'lastname_hash' => hash('sha256', strtolower($lastname)),

            'email' => ($request->email),
            'email_enc' => Crypt::encryptString($request->email),

            'password' => Hash::make($request->password), 
        ]);

        $client = Client::create([
            // 'client_id' => ($userId),
            // 'client_id_hash' => hash('sha256', strtolower($userId)),
            'client_id' =>  Crypt::encryptString($userId),
            'client_id_hash' => hash('sha256', strtolower($userId)),
        ]);

        $admin = Admin::create([
            // 'admin_id' => ($userId),
            // 'admin_id_hash' => hash('sha256', strtolower($userId)),
            'admin_id' =>  Crypt::encryptString($userId),
            'admin_id_hash' => hash('sha256', strtolower($userId)),
        ]);

        // Attendance::create([
        //     // 'admin_id' => ($userId),
        //     // 'admin_id_hash' => hash('sha256', strtolower($userId)),
        //     'user_id' =>  Crypt::encryptString($userId),
        //     'user_id_hash' => hash('sha256', strtolower($userId)),
        // ]);

        // event(new Registered($user));
        // Auth::login($user);

        // return redirect(route('dashboard.dashboard', absolute: false));

        // event(new Registered($user));

        // Auth::login($user);

        // $user->sendEmailVerificationNotification();

        // $user->setEmailForVerification(strtolower($request->email));

        // $user->sendEmailVerificationNotification();
        return redirect()
            ->route('shop.index')
            ->with('openModal', true)
            ->with('success', 'Your order has been placed successfully!');


    }
}
