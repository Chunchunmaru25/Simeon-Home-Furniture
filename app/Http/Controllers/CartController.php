<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\Carts_Information;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrdersHistory;
use App\Models\Order_Details;
use App\Models\OrderDetailsHistory;
use App\Services\MailerService;
class CartController extends Controller
{ 

        private function generateUniqueCartNumber()
    {
        do {
            $letters1 = strtoupper(Str::random(3));
            $numbers  = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
            $letters2 = strtoupper(Str::random(3));

            $cartNumber = "{$letters1}-{$numbers}-{$letters2}";

            $exists = Cart::where('cart_number', $cartNumber)->exists();

        } while ($exists);

        return $cartNumber;
    }
public function addToCart(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->getAttributes()['user_id'];
        $decryptId = Crypt::decryptString($user_id);

        $request->validate([
            'materials' => 'nullable|array',
            'materials.*.index' => 'nullable|integer',
            'materials.*.baseColor' => 'nullable|string',
            'materials.*.metallic' => 'nullable|numeric|min:0|max:1',
            'materials.*.roughness' => 'nullable|numeric|min:0|max:1',
            'materials.*.texture' => 'nullable|file|image|mimes:png,jpg,jpeg,gif|max:5120',
            'width' => 'nullable|numeric|min:1',
            'height' => 'nullable|numeric|min:1',
            'length' => 'nullable|numeric|min:1',
            'productId' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'addinfo' => 'nullable|string', // Added for additional info
        ]);

        $materials = $request->input('materials', []);
        $width = $request->input('width');
        $height = $request->input('height');
        $length = $request->input('length');
        $productId = $request->input('productId');
        $decryptProductId = Crypt::decryptString($productId);
        $quantity = $request->input('quantity');
        $generatedCartNumber = $this->generateUniqueCartNumber();
        $additional_information = $request->input('addinfo');

        try {
            // Create cart information
            $cartInfo = Carts_Information::create([
                'cart_number' => $generatedCartNumber,
                'additional_information' => $additional_information,
            ]);

            if (!$cartInfo) {
                return response()->json(['success' => false, 'message' => 'Failed to create cart information.']);
            }

            // Process each material
            foreach ($materials as $index => $material) {
                $cartCreated = Cart::create([
                    'user_id' => $user_id, // Using encrypted user_id as in original
                    'product_id' => $productId, // Using encrypted productId as in original
                    'cart_number' => $generatedCartNumber,
                    'material_index' => $material['index'] ?? null,
                    'base_color' => $material['baseColor'] ?? null,
                    'texture_path' => $material['textureTitle'], 
                    'metallic' => $material['metallic'] ?? null,
                    'roughness' => $material['roughness'] ?? null,
                    'width' => $width,
                    'height' => $height,
                    'length' => $length,
                    'quantity' => $quantity,
                    'additional_information' => $cartInfo->id,
                ]);

                if (!$cartCreated) {
                    return response()->json(['success' => false, 'message' => 'Failed to add material ' . ($index + 1) . ' to cart.']);
                }
            }

            return response()->json(['success' => true, 'message' => 'Items added to cart successfully!']);
        } catch (\Exception $e) {
            Log::error('Add to cart error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred while adding to cart.']);
        }
    }

    public function addToCartNoAR(Request $request) {
        $request->validate([
            'product_id' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'preferredColor' => 'required|string',
            'width' => 'required|numeric|min:0', 
            'length' => 'required|numeric|min:0', 
            'height' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();
        $user_id = $user->getAttributes()['user_id'];
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');
        $baseColor = $request->input('preferredColor');
        $width = $request->input('width');
        $length = $request->input('length');  
        $height = $request->input('height');
        $generatedCartNumber = $this->generateUniqueCartNumber();
        $additional_information = $request->input('addinfo');

        Carts_Information::create([
            'cart_number' => $generatedCartNumber,
            'additional_information' => $additional_information,
        ]);
        $cartInfoId = Carts_Information::where('cart_number', $generatedCartNumber)->first();

        $existingCart = Cart::where('user_id', $user_id)
                            ->where('product_id', $productId)
                            ->where('base_color', $baseColor)
                            ->where('width', $width)
                            ->where('height', $height)
                            ->where('length', $length)
                            ->first();

        if ($existingCart) {
            $existingCart->quantity += $quantity;
            $existingCart->save();
        } else {
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $productId,
                'cart_number' => $generatedCartNumber,
                'quantity' => $quantity,
                'base_color' => $baseColor,
                'width' => $width,
                'height' => $height,
                'length' => $length,
                'additional_information' => $cartInfoId->id,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Items added to cart successfully!']);
    }

    public function removeCart($cart_number)
    {
        DB::beginTransaction();

        try {
            Cart::where('cart_number', $cart_number)->delete();
            Carts_Information::where('cart_number', $cart_number)->delete();

            DB::commit();

            return back()->with('success', 'Cart Deleted');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Delete failed. Nothing was removed.');
        }
    }

    public function update(Request $request){
           $cartData = json_decode($request->cart_data, true);

    foreach ($cartData as $cartNumber => $items) {
        // Loop through all items in this cart_number
        foreach ($items as $item) {
            Cart::where('cart_number', $cartNumber)
                ->update(['quantity' => $item['quantity']]);
        }
    }

    return redirect()->back()->with('success', 'Cart updated successfully!');
    }


    public function UpdateOrder(Request $request, $id, $orderNumber, $status){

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
            $orderData['reason'] = $request->input('reasonInput', 'Not specified');
            $orderData['orderStatus'] = $status;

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
                "Your order (#{$orderNumber}) has been $status.",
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

    public function cancelOrder($id, $order_number){
 return view('users_customers\contents\MyAccount\components\cancelOrder', compact('id', 'order_number'));
    }
}
