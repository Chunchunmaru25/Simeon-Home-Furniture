<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class CartController extends Controller
{ 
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
            'productId' => 'nullable|string',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $materials = $request->input('materials');
        $width = $request->input('width');
        $height = $request->input('height');
        $length = $request->input('length');
        $productId = $request->input('productId');
        $decryptProductId = Crypt::decryptString($productId);
        $quantity = $request->input('quantity');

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
                'material_index' => $material['index'],
                'base_color' => $material['baseColor'],
                'texture_path' => $texturePath, 
                'metallic' => $material['metallic'],
                'roughness' => $material['roughness'],
                'width' => $width,
                'height' => $height,
                'length' => $length,
                'quantity' => $quantity,
            ]);
        }

        // Return JSON for AJAX success
        return response()->json(['success' => true, 'message' => 'Items added to cart successfully!']);
    }

}
