<?php

namespace App\Http\Controllers\MyAccount;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\DeliveryAddress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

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




    // POST METHODS

    public function AddAddress (Request $request){
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'phoneCode' => 'required|string|max:255',
            'phoneNumber' => 'required|string|max:255',
            'fullPhone' => 'required|string|max:255',
            'email' => 'required|string|max:255|email',
            'region' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'municipality' => 'required|string|max:255',
            'barangay' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'postal' => 'required|string|max:255',
        ]);
        $userId = Auth::user()->getRawOriginal('user_id');

        $AddAddress = DeliveryAddress::create([
            'user_id' => $userId,
            'firstname' => $request->input('firstname'),
            'lastname' => $request->input('lastname'),
            'phone' => $request->input('fullPhone'),
            'email' => $request->input('email'),
            'region' => $request->input('region'),
            'province' => $request->input('city'),
            'municipality' => $request->input('municipality'),
            'barangay' => $request->input('barangay'),
            'address' => $request->input('address'),
            'postal' => $request->input('postal'),
        ]);

        if(!$AddAddress){
            return redirect()->route('MyAccount.addresses')->with('error', 'Error Adding Address');
        }
        return redirect()->route('MyAccount.addresses')->with('success', 'Address Added');
    }

    public function UpdateProfile (Request $request){
        $request->validate([
            'firstname' => 'string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'string|max:255',
            'fullPhone' => 'required|string|max:255',
            'gender' => 'required|string|in:male,female',
        ]);
         $userId = Auth::user()->getRawOriginal('user_id');

    try {
        DB::transaction(function () use ($request, $userId) {
            // Encrypt the name fields
            $encryptedFirstname = Crypt::encryptString($request->firstname);
            $encryptedMiddlename = Crypt::encryptString($request->middlename) ?? null;
            $encryptedLastname = Crypt::encryptString($request->lastname);

            // Update User table
            $updatedUser = User::where('user_id', $userId)->update([
                'firstname' => $encryptedFirstname,
                'middlename' => $encryptedMiddlename,
                'lastname' => $encryptedLastname,
            ]);

            if (!$updatedUser) {
                throw new \Exception('Failed to update user.');
            }

            // Update Client table (no encryption for phone/gender)
            $updatedClient = Client::where('client_id', $userId)->update([
                'phone' => $request->fullPhone,
                'gender' => $request->gender,
            ]);

            if (!$updatedClient) {
                throw new \Exception('Failed to update client.');
            }
        });

        return redirect()->route('MyAccount.profile')->with('success', 'Profile updated successfully!');
    } catch (\Exception $e) {
        return redirect()->route('MyAccount.profile')->with('error', $e->getMessage());
    }
    }

        public function setDefault($encryptedId)
    {
        $user = auth::user();


        try {
            $addressId = Crypt::decrypt($encryptedId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(404); 
        }

        $address = DeliveryAddress::findOrFail($addressId);

        if ($address->user_id !== $user->getRawOriginal('user_id')) {
            abort(403);
        }


        DeliveryAddress::where('user_id', $user->getRawOriginal('user_id'))->update(['default' => false]);
        $address->default = true;
        $address->save();

        return redirect()->back()->with('success', 'Default address updated.');
    }

}
