<?php

namespace App\Http\Controllers\Users\Admin;

use App\Models\t_addproduct;
use App\Models\Product;
use App\Models\Category\Section\Products_Color;
use App\Models\Category\Section\Products_Material;
use App\Models\Category\Section\Products_Slug;
use App\Models\Category\Section\Products_Type;
use App\Models\Category\Section\Products_Room;

use App\Models\Category\Pivot\Pivot_Color;
use App\Models\Category\Pivot\Pivot_Material;
use App\Models\Category\Pivot\Pivot_Type;
use App\Models\Category\Pivot\Pivot_Slug;
use App\Models\Category\Pivot\Pivot_Room;
use App\Models\Inventory;
use App\Models\discount;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use function Symfony\Component\Translation\t;

class InsertController extends Controller
{

    private function generateUniqueProductId()
    {
        do {
            $letters1 = strtoupper(Str::random(3));
            $numbers  = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
            $letters2 = strtoupper(Str::random(3));

            $id = "{$letters1}-{$numbers}-{$letters2}";

            $exists = Product::where('product_id', Crypt::encryptString($id))->exists();

        } while ($exists);

        return $id;
    }


        private function generateSKU()
    {
        do {
            $sku = strtoupper(Str::random(10));

            $exists = Inventory::where('sku', Crypt::encryptString($sku))->exists();

        } while ($exists);

        return $sku;
    }


    // SLUG>MATERIAL>TYPE>ROOM>COLOR ->>>>>> ADDING NEW CATEGORY ITEMS
      public function SaveAddColor(Request $request)
    {
        $request->validate([
            'color_name' => 'required|string|max:255',
            'hex_code' => 'nullable|regex:/^#?[0-9A-Fa-f]{6}$/',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $image = $request->file('image');

        $imageName = null;
        $imageData = null;

        if ($image) {
            if ($image->getSize() > 64 * 1024) {
                return back()
                    ->with('error', 'Image is too large. Max 64kb.');
            }
            $imageName = (string) Str::uuid() . '.' . $image->getClientOriginalExtension();
            $imageData = file_get_contents($image);
        }

        Products_Color::create([
            'name' => $request->color_name,
            'hex_code' => $request->hex_code,
            'image' => $imageData,  
            'image_name' => $imageName,
        ]);

        return redirect()->back()
            ->with('success', 'Color saved!')
            ->with('openColorModal', true)
            ->with('removeProductId', true);
    }


        public function SaveAddMaterial(Request $request)
    {
        $request->validate([
            'material_name' => 'required|string|max:255',
        ]);

        $materialName = $request->material_name;

        Products_Material::create([
            'name' => $materialName,
        ]);

        return redirect()->back()
            ->with('success', 'Material saved successfully!');
    }

    public function SaveAddSlug(Request $request)
    {
        $request->validate([
            'slug_name' => 'required|array',
            'slug_name.*' => 'required|string|max:255|unique:products_slugs,name',

        ]);

        $slugs = $request->slug_name ?? [];

        foreach ($slugs as $slug) {
            $createSlug = Products_Slug::create([
                'name' => $slug,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Slugs saved successfully!');
    }

    public function SaveAddType(Request $request)
    {
        $request->validate([
            'type_name' => 'required|array',
            'type_name.*' => 'required|string|max:255|unique:products_types,name',
        ]);

        $types = $request->type_name ?? [];

        foreach ($types as $type) {
            $createType = Products_Type::create([
                'name' => $type,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Types saved successfully!');
    }

    public function SaveAddRoom(Request $request)
    {
        $request->validate([
            'room_name' => 'required|array',
            'room_name.*' => 'required|string|max:255|unique:products_rooms,name',
        ]);

        $rooms = $request->room_name ?? [];

        foreach ($rooms as $room) {
            $createRoom = Products_Room::create([
                'name' => $room,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Rooms saved successfully!');
    }

        // ADD NEW PRODUCT ->>>>>> ADDING NEW CATEGORY ITEMS
    public function SaveNewProduct(Request $request){
            $validator = Validator::make($request->all(), [    
            // IMAGES
            'images'   => 'required|array|min:1|max:5',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp',

            // COLORS
            'color-code' => 'required|array|min:1',
            'color-code.*' => 'required|integer|exists:products_colors,id',
            'price' => 'nullable|array',
            'price.*' => 'nullable|numeric|min:0',

            // MATERIAL
            'material-code' => 'required|array|min:1',
            'material-code.*' => 'required|integer|exists:products_materials,id',
            'Materialprice' => 'nullable|array',
            'Materialprice.*' => 'nullable|numeric|min:0',

            // SLUGS
            'slug-code' => 'required|array|min:1',
            'slug-code.*' => 'required|integer|exists:products_slugs,id',

            // TYPE
            'type-code' => 'required|array|min:1',
            'type-code.*' => 'required|integer|exists:products_types,id',

            // ROOM
            'room-code' => 'required|array|min:1',
            'room-code.*' => 'required|integer|exists:products_rooms,id',

            // PRODUCT PRICE
            'priceInput' => 'required|numeric|min:0',
            'discountInput' => 'nullable|numeric|min:0',
            'totalInput' => 'required|numeric|min:0',

            // SKU
            'GeneratedSKU' => 'required|string|max:255',
        ], [
            // COLORS
            'color-code.required' => 'Please select at least one color.',
            'color-code.*.exists' => 'One or more selected colors do not exist.',
            'price.*.numeric' => 'Prices must be numbers.',
            'price.*.min' => 'Prices cannot be negative.',

            // MATERIAL
            'material-code.required' => 'Please select at least one Material.',
            'material-code.*.exists' => 'One or more selected materials do not exist.',
            'Materialprice.*.numeric' => 'Prices must be numbers.',
            'Materialprice.*.min' => 'Prices cannot be negative.',

            // SLUGS
            'slug-code.required' => 'Please select at least one Slug.',
            'slug-code.*.exists' => 'One or more selected slugs do not exist.',

            // TYPE
            'type-code.required' => 'Please select at least one Type.',
            'type-code.*.exists' => 'One or more selected types do not exist.',

            // ROOM
            'room-code.required' => 'Please select at least one Room.',
            'room-code.*.exists' => 'One or more selected room do not exist.',

            // PRODUCT PRICE
            'priceInput.required' => 'Price is required.',
            'priceInput.numeric' => 'Price must be a number.',
            'priceInput.min' => 'Price cannot be negative.',
            'discountInput.numeric' => 'Discount must be a number.',
            'discountInput.min' => 'Discount cannot be negative.',
            'totalInput.required' => 'Total is required.',
            'totalInput.numeric' => 'Total must be a number.',
            'totalInput.min' => 'Total cannot be negative.',

            // SKU
            'GeneratedSKU.required' => 'Generated SKU is required.',
            'GeneratedSKU.string' => 'Generated SKU must be a string.',
            'GeneratedSKU.max' => 'Generated SKU may not be greater than 255 characters.',
        ]);
        if ($validator->fails()) {
            $errors =  $validator->errors()->first();
            return back()->with('alert', $errors)->with('OpenAddProductModal', true);
        }

        $generatedProductId = $this->GenerateUniqueProductId();
        $encryptedProductId = Crypt::encryptString($generatedProductId);

        $RecoSKU = $request->GeneratedSKU;

        $existSKU = Inventory::where('sku', $RecoSKU)->exists();

        if ($existSKU) {
             $GeneratedSKU = $this->generateSKU();
             $encryptedSKU = Crypt::encryptString($GeneratedSKU);
        }else{
            $GeneratedSKU = $RecoSKU;
            $encryptedSKU = Crypt::encryptString($GeneratedSKU);
        }

        $success = true;

        $product = Product::create([
            'product_id' => $encryptedProductId, 
            'name' => $request->product_name,
            'description' => $request->product_description,
        ]);
        $inventory = Inventory::create([
            'product_id' => $encryptedProductId,
            'sku' => $encryptedSKU,
            'price' => $request->priceInput,
            'status' => 'in_stock',
        ]);

        $discountInput = $request->input('discountInput');

        if ($discountInput !== null && $discountInput !== '' && $discountInput > 0) {
            $SaveDiscount = Discount::create([
                'product_id' => $encryptedProductId,
                'discount_value' => $discountInput,
            ]);
        }else {
            $SaveDiscount = Discount::create([
                'product_id' => $encryptedProductId,
                'discount_value' => null,
            ]);
        }

        if($product && $inventory && $SaveDiscount){ 
            $colorCodes = $request->input('color-code');
            $prices = $request->input('price', []);
            foreach ($colorCodes as $colorId) {
                $additionalPrice = $prices[$colorId] ?? null; 
                $SavePivotColor = Pivot_Color::create([
                    'product_id' => $encryptedProductId, 
                    'colors_code' => $colorId,
                    'additional_price' => $additionalPrice,
                ]);
                if(!$SavePivotColor){
                    $success = false;}
            }
            $MaterialCodes = $request->input('material-code');
            $Materialprices = $request->input('Materialprice', []);
            foreach ($MaterialCodes as $MaterialCode) {
                $MaterialPrice = $Materialprices[$MaterialCode] ?? null; 
                $SavePivotMaterial = Pivot_Material::create([
                    'product_id' => $encryptedProductId, 
                    'materials_code' => $MaterialCode,
                    'additional_price' => $MaterialPrice,
                ]);
                if(!$SavePivotMaterial){
                    $success = false;}
            }
            $SlugsCodes = $request->input('slug-code');
            foreach ($SlugsCodes as $SlugsCode) {
                $SavePivotSlug = Pivot_Slug::create([
                    'product_id' => $encryptedProductId, 
                    'slugs_code' => $SlugsCode,
                ]);
                if(!$SavePivotSlug){
                    $success = false;}
            }
            $TypeCodes = $request->input('type-code');
            foreach ($TypeCodes as $TypeCode) {
                $SavePivotType = Pivot_Type::create([
                    'product_id'  => $encryptedProductId,
                    'types_code'  => $TypeCode,
                ]);

                if (!$SavePivotType) {
                    $success = false;
                }
            }
            $RoomCodes = $request->input('room-code');
            foreach ($RoomCodes as $RoomCode) {
                $SavePivotRoom = Pivot_Room::create([
                    'product_id' => $encryptedProductId,
                    'rooms_code' => $RoomCode,
                ]);

                if (!$SavePivotRoom) {
                    $success = false;
                }
            }
        }else{
             return redirect()->back()->with('error', 'Saving Product Error');
        }

        
        if($success == true){
            try {
                foreach ($request->file('images') as $image) {
                    $filename = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)
                                . '_' . time() . '_' . uniqid()
                                . '.' . $image->getClientOriginalExtension();

                    $image->storeAs('product_list/' . $generatedProductId, $filename, 'public');
                }

            return redirect()->back()->with('success', 'Product saved successfully!');

            } catch (\Exception $e) {
                return back()->with('error', 'Product saved, image error ' . $e->getMessage());
            }
        }else{
            return redirect()->back()->with('error', 'Invalid input!');
        }
    }
}
