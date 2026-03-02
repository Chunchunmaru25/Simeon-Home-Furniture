<?php

namespace App\Http\Controllers\MyAccount;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\DeliveryAddress;
use App\Models\User;
use App\Models\feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Carbon\Carbon;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\Carts_Information;
use App\Models\Order_Details;
use App\Models\OrderDetailsHistory;
use App\Models\OrdersHistory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Services\MailerService;
use App\Models\Notification;
use App\Models\UserEvent;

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

    public function OrderDetails(){
        return view ('users_customers\components\Modal\order_modal');
    }
    
    public function ViewModel (){
        return view ('users_customers\components\Modal\view-model');
    }

    public function rateProduct(){
        return view('users_customers\components\Feedback\feedback');
    }
    




    // POST METHODS

    public function Feedback(Request $request){

        $user = Auth::user();
        $user_id = $user->getRawOriginal('user_id');
        if (!$request->has('products')) {
            return redirect()->route('MyAccount.orders')->with('error', 'No feedback submitted.');
        }
        foreach ($request->products as $encryptedId => $data) {


            $product_id = $data['product_id'];

            $rating = $data['rating'] ?? null;
            $comment = $data['comment'] ?? null;

            if (!$rating) {
                continue;
            }

            $exists = feedback::where('user_id', Auth::id())
                ->where('product_id', $product_id)
                ->exists();

            if ($exists) {
                continue;
            }
            $event = UserEvent::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
                'action' => 'review',
                'category' => 'analytics',
                'weight' => $rating,
                'expires_at' => Carbon::now('Asia/Manila')->addYears(1),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]); 

            if($event){
                $feedback = feedback::create([
                    'user_id' => $user_id,
                    'product_id' => $product_id,
                    'rating' => $rating,
                    'comment' => $comment,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            if($feedback){
                $order_number = $request->order_number;
                $order = Order::where('order_number', $order_number)->first();

                 if (!$order) {
                    return;
                }

                DB::beginTransaction();

                try {
                    $orderData = $order->toArray();
                    unset($orderData['id']); 

                    $orderData['updated_by'] = Auth::user()->getRawOriginal('user_id');
                    $orderData['reason'] = $request->input('reason', 'Not specified');
                    $orderData['orderStatus'] = 'complete';

                    OrdersHistory::create($orderData);

                    $details = Order_Details::where('order_number', $order_number)->get();

                    foreach ($details as $detail) {
                        $detailData = $detail->toArray();
                        unset($detailData['id']);

                        // $detailData['archived_at'] = now();
                        // // Optional: $detailData['declined_by'] = $admin->id;

                        OrderDetailsHistory::create($detailData);
                    }

                    Order_Details::where('order_number', $order_number)->delete();
                    $order->delete();

                    MailerService::send(
                        $order->email,
                        'Thankyou for purchase',
                        "Hi, {$order->firstname}!",
                        "Your order (#{$order_number}) has completed.",
                        route('MyAccount.orders', ['order_number' => $order_number]),
                        "View Order Details"
                    );

                    DB::commit();

                            return redirect()->route('MyAccount.orders')->with('success', 'Feedback submitted successfully.');

                } catch (\Exception $e) {
                    DB::rollBack();

                    Log::error('Failed to decline & archive order #' . $order_number, [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);

                    return redirect()->route('MyAccount.orders')->with('error', 'Failed to feedback. Please try again.');
                }
            }
        }
    }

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
