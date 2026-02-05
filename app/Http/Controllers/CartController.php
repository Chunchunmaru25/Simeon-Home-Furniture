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

        $uuid = Str::uuid()->toString();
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
        ]);

        $materials = $request->input('materials');
        $width = $request->input('width');
        $height = $request->input('height');
        $length = $request->input('length');
        $productId = $request->input('productId');
        $decryptProductId = Crypt::decryptString($productId);
        $quantity = $request->input('quantity');
        $generatedCartNumber = $this->generateUniqueCartNumber();
        $additional_information = $request->input('addinfo');

        Carts_Information::create([
            'cart_number' => $generatedCartNumber,
            'additional_information' => $additional_information,
        ]);

        $cartInfoId = Carts_Information::where('cart_number', $generatedCartNumber)->first();

        $disk = Storage::disk('public');

        foreach ($materials as $index => $material) {
            $texturePath = null;

            if ($request->hasFile("materials.$index.texture")) {
                $file = $request->file("materials.$index.texture");

                $folder = "carts/{$decryptId}/{$decryptProductId}/{$uuid}/material_{$material['index']}";

                if (!$disk->exists($folder)) {
                    $disk->makeDirectory($folder);
                }

                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();


                $texturePath = $file->storeAs($folder, $filename, 'public');
            }

            Cart::create([
                'user_id' => $user_id,
                'product_id' => $productId,
                'cart_number' => $generatedCartNumber,
                'material_index' => $material['index'],
                'base_color' => $material['baseColor'],
                'texture_path' => $texturePath, 
                'metallic' => $material['metallic'],
                'roughness' => $material['roughness'],
                'width' => $width,
                'height' => $height,
                'length' => $length,
                'quantity' => $quantity,
                'additional_information' => $cartInfoId->id,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Items added to cart successfully!']);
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
}
