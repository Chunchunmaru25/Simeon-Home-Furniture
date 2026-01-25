<?php

namespace App\Http\Controllers\MyAccount;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Account extends Controller
{
    public function MyAccount()
    {
        return view('users_customers.navigations.MyAccount.Account');
    }
}
