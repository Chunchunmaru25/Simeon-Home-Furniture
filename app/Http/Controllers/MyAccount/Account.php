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

    public function overview()
    {
        return view('users_customers.navigations.MyAccount.Account');
    }
    public function profile()
    {
        return view('users_customers.contents.MyAccount.Profile');
    }

    public function addresses()
    {
        return view('users_customers.contents.MyAccount.Address');
    }

    public function wishlist()
    {
        return view('users_customers.contents.MyAccount.wishlist');
    }

    public function orders()
    {
        return view('users_customers.contents.MyAccount.order');
    }

    public function changePassword()
    {
        return view('users_customers.contents.MyAccount.change');
    }

    public function deleteAccount()
    {
        return view('users_customers.contents.MyAccount.delete');
    }

    public function edit()
    {

        return view('users_customers.contents.MyAccount.Profile_edit');
    }

        public function Add_address()
    {

        return view('users_customers.contents.MyAccount.Add_Address');
    }

        public function edit_address()
    {

        return view('users_customers.contents.MyAccount.Edit_address');
    }
            public function Show_Order()
    {

        return view('users_customers.contents.MyAccount.Show_Order');
    }

}
