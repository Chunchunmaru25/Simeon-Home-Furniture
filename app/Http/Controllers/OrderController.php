<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\Carts_Information;
use App\Models\Order;
use App\Models\Order_Details;
use App\Models\OrderDetailsHistory;
use App\Models\OrdersHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Services\MailerService;
use App\Models\Notification;
use App\Models\User;
use App\Models\Product;
use App\Models\Inventory;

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
    public function showHistory($id)
    {
        $order = OrdersHistory::findOrFail($id);
        return view('users_admin\contents\Orders\history', compact('order'));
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
            'cartNumber' => 'required|array', 
            'cartNumber.*' => 'required|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('welcome.index')->with('error', "You're not authenticated");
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

            $firstname = $request->input('firstname');
            $order_number = $orderNumber;

            // send notification to all admins about the new order
            User::where('role', 'admin')->get()->each(function ($admin) use ($order_number, $firstname) {
                Notification::create([
                    'user_id' => $admin->getRawOriginal('user_id'),
                    'message' => "New order placed by {$firstname}. Order Number: {$order_number}",
                    'link' => route('orders.allorders', ['order_number' => Crypt::encrypt($order_number)]),
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

            // send notification to the user about the successful order placement
            MailerService::send(
                $user->email,
                'Placed Order',
                "Hi, {$user->firstname}!",
                "Your Order Successfully Placed. Your Order Number is {$order_number}",
                route('MyAccount.orders', ['order_number' => Crypt::encrypt($order_number)]),
                "Check Here",
                
            );
             return response()->json(['success' => true, 'message' => 'Place Order Success!']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    public function declineOrder(Request $request)
    {
        $admin = Auth::user();

        $id = $request->input('id');
        $orderNumber = $request->input('order');
        $order = Order::where('id', $id)
            ->where('order_number', $orderNumber)
            ->first();

        if (!$order) {
            return back()->with('error', 'Order not found.');
        }

        DB::beginTransaction();

        try {
            $orderData = $order->toArray();
            unset($orderData['id']); 

            $orderData['updated_by'] = Auth::user()->getRawOriginal('user_id');
            $orderData['reason'] = $request->input('reason', 'Not specified');
            $orderData['orderStatus'] = 'declined';

            OrdersHistory::create($orderData);

            $details = Order_Details::where('order_number', $orderNumber)->get();

            foreach ($details as $detail) {
                $detailData = $detail->toArray();
                unset($detailData['id']);

                // $detailData['archived_at'] = now();
                // // Optional: $detailData['declined_by'] = $admin->id;

                OrderDetailsHistory::create($detailData);
            }

            Order_Details::where('order_number', $orderNumber)->delete();
            $order->delete();

            MailerService::send(
                $order->email,
                'Order Declined',
                "Hi, {$order->firstname}!",
                "Your order (#{$orderNumber}) has been declined.",
                route('MyAccount.orders', ['order_number' => $orderNumber]),
                "View Order Details"
            );

            DB::commit();

            return back()->with('success', 'Order declined and archived successfully.');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to decline & archive order #' . $orderNumber, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Failed to decline order. Please try again.');
        }
    }

    public function approveOrder(Request $request, $id, $orderNumber){
        $user = Auth::user();
        $update = Order::where('id', $id)->update(['status' => 'toprocess']);

        if($update){
            MailerService::send(
                $user->email,
                'Order Approved',
                "Hi, {$user->firstname}!",
                "Your Order has been Approved. Your Order Number is {$orderNumber}",
                route('MyAccount.orders', ['order_number' => $orderNumber]),
                "Check Here",
            );
            return back()->with('success', 'Order approved successfully.');
        } else {
            return back()->with('error', 'Failed to approve order.');
        }   
    }

    public function shipOrder(Request $request, $id, $orderNumber){
        $user = Auth::user();
        $update = Order::where('id', $id)->update(['status' => 'toship']);

        if($update){
            MailerService::send(
                $user->email,
                'Order Shipped',
                "Hi, {$user->firstname}!",
                "Your Order has been Shipped. Your Order Number is {$orderNumber}",
                route('MyAccount.orders', ['order_number' => $orderNumber]),
                "Check Here",
                
            );
            return back()->with('success', 'Order shipped successfully.');
        } else {
            return back()->with('error', 'Failed to ship order.');
        }
    }

    public function pickupOrder(Request $request, $id, $orderNumber){
        $user = Auth::user();
        $update = Order::where('id', $id)->update(['status' => 'toreceive']);

        if($update){
            MailerService::send(
                $user->email,
                'Order Picked Up',
                "Hi, {$user->firstname}!",
                "Your Order has been Picked Up. Your Order Number is {$orderNumber}",
                route('MyAccount.orders', ['order_number' => $orderNumber]),
                "Check Here",
            );
            return back()->with('success', 'Order picked up successfully.');
        } else {
            return back()->with('error', 'Failed to pick up order.');
        }
    }

    public function receivedOrder(Request $request, $id, $orderNumber){
        $user = Auth::user();
        $update = Order::where('id', $id)->update(['status' => 'torate']);

        if($update){
            MailerService::send(
                $user->email,
                'Order Received',
                "Hi, {$user->firstname}!",
                "Your Order has been Recevied. Your Order Number is {$orderNumber}",
                route('MyAccount.orders', ['order_number' => $orderNumber]),
                "Check Here",
            );
            return back()->with('success', 'Order picked up successfully.');
        } else {
            return back()->with('error', 'Failed to pick up order.');
        }
    }


    public function markAsRead($notificationId)
    {
        $notification = Notification::findOrFail($notificationId);
        // Optionally, authorize: if ($notification->user_id !== auth()->id()) { abort(403); }
        if (!$notification) {
            return response()->json(['error' => 'Notification not found.'], 404);
        }
        
        $notification->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }

    public function passId($userId)
    {
        $orders = Order::where('user_id', $userId)
            ->with(['orderDetails']) 
            ->get()
            ->map(function ($order) {
                return [
                    'id'            => $order->order_number,
                    'firstname'     => $order->firstname ?? '—',
                    'lastname'      => $order->lastname ?? '—',
                    'subtotal'      => number_format($order->subtotal ?? 0, 2),
                    'additionalCost'=> number_format($order->additionalCost ?? 0, 2),
                    'totalBill'     => number_format($order->totalBill ?? 0, 2),
                    'paymentMethod' => $order->paymentMethod ?? '—',
                    'paymentStatus' => $order->PaymentStatus ?? '—',
                    'date'          => $order->created_at?->format('Y-m-d') ?? '—',
                    'status'        => $order->status ?? 'Unknown',
                    'status_class'  => match($order->status) {
                        'topay'       => 'bg-success',
                        'toprocess'   => 'bg-success',
                        'toship'      => 'bg-success',
                        'toreceive'   => 'bg-success',
                        'torate'      => 'bg-success',
                        default       => 'bg-secondary',
                    },
                ];
            });

        $orderHistory = OrdersHistory::where('user_id', $userId)
            ->with(['orderDetailsHistory']) 
            ->get()
            ->map(function ($order) {
                return [
                    'id'            => $order->order_number,
                    'firstname'     => $order->firstname ?? '—',
                    'lastname'      => $order->lastname ?? '—',
                    'subtotal'      => number_format($order->subtotal ?? 0, 2),
                    'additionalCost'=> number_format($order->additionalCost ?? 0, 2),
                    'totalBill'     => number_format($order->totalBill ?? 0, 2),
                    'paymentMethod' => $order->paymentMethod ?? '—',
                    'paymentStatus' => $order->PaymentStatus ?? '—',
                    'date'          => $order->created_at?->format('Y-m-d') ?? '—',
                    'status'        => $order->ordeStatus ?? 'Unknown',
                    'status_class'  => match($order->ordeStatus) {
                        'cancelled'   => 'bg-error',
                        'denied'      => 'bg-error',
                        'rejected'    => 'bg-error',
                        'declined'    => 'bg-error',
                        'completed'   => 'bg-success',
                        default       => 'bg-secondary',
                    },
                ];
            });
        return response()->json([
            'currentOrders' => $orders,
            'orderHistory'  => $orderHistory
        ]);
    }
}
