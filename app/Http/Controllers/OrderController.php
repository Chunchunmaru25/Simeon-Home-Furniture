<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\Carts_Information;
use App\Models\Order;
use App\Models\Order_Details;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Services\MailerService;

class OrderController extends Controller
{
     private function generateUniqueOrderNumber()
    {
        do {
            $letters1 = strtoupper(Str::random(3));
            $numbers1  = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
            $numbers2  = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
            $letters2 = strtoupper(Str::random(3));

            $cartNumber = "{$letters1}-{$numbers1}-{$letters2}-{$numbers2}";

            $exists = Order::where('order_number', $cartNumber)->exists();

        } while ($exists);

        return $cartNumber;
        
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('users_admin\components\orders\viewModal', compact('order'));
    }

    public function OrderModel (){
        return view ('users_admin\components\ar-model\OrderModel');
    }

    public function details($id)
    {
        $order = Order::findOrFail($id);

        return view('users_admin\components\orders\DetailsModal', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $newStatus = $request->input('status');

        if (!in_array($newStatus, ['topay', 'toprocess', 'toship', 'toreceive', 'torate'])) {
            return response()->json(['error' => 'Invalid status value.'], 400);
        }

        $order->status = $newStatus;
        $order->save();

        return response()->json(['success' => true, 'message' => 'Order status updated successfully.']);
    }


    public function PlaceOrder(Request $request)
    {
        // Validation for request inputs
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'fullPhone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'region' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'municipality' => 'required|string|max:255',
            'barangay' => 'required|string|max:255',
            'postal' => 'required|numeric|digits_between:1,10',
            'address' => 'required|string|max:500',
            'OrderNotes' => 'nullable|string|max:1000',
            'paymentMethod' => 'required|string|max:255',
            'subtotal' => 'required|numeric|min:0',
            'additionalCost' => 'required|numeric|min:0',
            'totalBill' => 'required|numeric|min:0',
            'cartNumber' => 'required|array', // Array from form
            'cartNumber.*' => 'required|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
        $userId = $user->getRawOriginal('user_id');

        $orderNumber = $this->generateUniqueOrderNumber();

        try {
            DB::transaction(function () use ($userId, $orderNumber, $request) {
                $cartDetails = Cart::where('user_id', $userId)
                    ->select([
                        'user_id',
                        'product_id',
                        'cart_number',
                        'material_index',
                        'base_color',
                        'texture_path',
                        'metallic',
                        'roughness',
                        'width',
                        'height',
                        'length',
                        'quantity'
                    ])
                    ->get();

                if ($cartDetails->isEmpty()) {
                    throw new \Exception('Cart is empty.');
                }

                $orderItemsData = $cartDetails->map(function ($cart) use ($orderNumber) {
                    return [
                        'user_id' => $cart->user_id,
                        'product_id' => $cart->product_id,
                        'cart_number' => $cart->cart_number,
                        'material_index' => $cart->material_index,
                        'base_color' => $cart->base_color,
                        'texture_path' => $cart->texture_path,
                        'metallic' => $cart->metallic,
                        'roughness' => $cart->roughness,
                        'width' => $cart->width,
                        'height' => $cart->height,
                        'length' => $cart->length,
                        'quantity' => $cart->quantity,
                        'order_number' => $orderNumber, 
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                });

                $insertedDetails = Order_Details::insert($orderItemsData->toArray());
                if (!$insertedDetails) {
                    throw new \Exception('Failed to insert order details.');
                }

                $orderData = [
                    'user_id' => $userId,
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'fullPhone' => $request->fullPhone,
                    'email' => $request->email,
                    'region' => $request->region,
                    'city' => $request->city,
                    'municipality' => $request->municipality,
                    'barangay' => $request->barangay,
                    'postal' => $request->postal,
                    'address' => $request->address,
                    'OrderNotes' => $request->OrderNotes,
                    'paymentMethod' => $request->paymentMethod,
                    'subtotal' => $request->subtotal,
                    'additionalCost' => $request->additionalCost,
                    'totalBill' => $request->totalBill,
                    'order_number' => $orderNumber,
                    'cart_number' => implode(',', $request->cartNumber),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $insertedOrder = Order::create($orderData);
                if (!$insertedOrder) {
                    throw new \Exception('Failed to insert order.');
                }

                Cart::where('user_id', $userId)->delete();
            });

            MailerService::send(
                $user->email,
                'Placed Order',
                "Hi, {$user->firstname}!",
                "Your Order Successfully Placed. Your Order Number is {$orderNumber}",
                route('MyAccount.orders', ['order_number' => $orderNumber]),
                "Check Here",
                
            );
             return response()->json(['success' => true, 'message' => 'Place Order Success!']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

}
