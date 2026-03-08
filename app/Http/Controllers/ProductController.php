<?php

namespace App\Http\Controllers;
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
use Illuminate\Validation\ValidationException;
use function Symfony\Component\Translation\t;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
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

    public function displayProduct($product_id)
    {
        $update = Product::where('product_id', $product_id)
            ->update([
                'display' => true
            ]);

        return redirect()->back()->with(
            $update ? 'success' : 'error',
            $update ? 'Product Published Successfully' : 'Product not found'
        );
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
            'color-name' => 'required|array',
            'color-name.*' => 'required|string|exists:products_colors,name',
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

            // LENGTH
            'lengthInput' => 'required|numeric|min:1',

            // WIDTH
            'widthInput' => 'required|numeric|min:1',

            // HEIGHT
            'heightInput' => 'required|numeric|min:1',

            // ADDPRICE
            'additionalPrice' => 'required|numeric|min:0',

            // QUANTITY
            'quantityInput' => 'required|numeric|min:0',

            // STATUS
            'statusInput' => 'required|string|max:255',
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

            // LENGTH
            'lengthInput.required' => 'Length is required.',
            'lengthInput.numeric' => 'Length must be number.',
            'lengthInput.min' => 'Length cannot be negative.',
            // WIDTH
            'widthInput.required' => 'Length is required.',
            'widthInput.numeric' => 'Length must be number.',
            'widthInput.min' => 'Length cannot be negative.',
            // HEIGHT
            'heightInput.required' => 'Length is required.',
            'heightInput.numeric' => 'Length must be number.',
            'heightInput.min' => 'Length cannot be negative.',
            // ADDPRICE
            'additionalPrice.required' => 'Price is required.',
            'additionalPrice.numeric' => 'Price must be number.',
            'additionalPrice.min' => 'Price cannot be negative.',
        ]);
        if ($validator->fails()) {
            $errors =  $validator->errors()->first();
            return back()->with('alert', $errors)->with('OpenAddProductModal', true);
        }

        // VARIABLES
        $disk = Storage::disk('public');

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

        // CREATE A FOLDER
        $folderColorPath = 'product_list/' . $generatedProductId . '/Color';
        $folderModelPath = 'product_list/' . $generatedProductId . '/Model';

        if (!$disk->exists($folderColorPath)) {
            $disk->makeDirectory($folderColorPath);
        }

        if (!$disk->exists($folderModelPath)) {
            $disk->makeDirectory($folderModelPath);
        }
        $colorNames = $request->input('color-name');

        foreach($colorNames as $colorName){
            $disk->makeDirectory($folderColorPath . '/' . $colorName);
        }
        // CREATE A FOLDER

        // PRODUCT TABLE
        $product = Product::create([
            'product_id' => $encryptedProductId, 
            'name' => $request->product_name,
            'description' => $request->product_description,
            'additional_information' => $request->additional_information,
        ]);
        // PRODUCT TABLE

        // INVENTORY TABLE
        $inventory = Inventory::create([
            'product_id' => $encryptedProductId,
            'length' => $request->lengthInput,
            'width' => $request->widthInput,
            'height' => $request->heightInput,
            'additionalPrice' => $request->additionalPrice,
            'perInch' => $request->perInch,
            'sku' => $encryptedSKU,
            'price' => $request->priceInput,
            'quantity' => $request->quantityInput,
            'status' => $request->statusInput,
        ]);
        // INVENTORY TABLE

        // DISCOUNT TABLE
        $discountInput = $request->input('discountInput');
        $starts_at = $request->input('startsInput');
        $ends_at = $request->input('endsInput');
        if ($discountInput !== null && $discountInput !== '' && $discountInput > 0) {
            $SaveDiscount = Discount::create([
                'product_id' => $encryptedProductId,
                'discount_value' => $discountInput,
                'starts_at' => $starts_at,
                'ends_at' => $ends_at,
            ]);
        }else {
            $SaveDiscount = Discount::create([
                'product_id' => $encryptedProductId,
                'discount_value' => null,
            ]);
        }
        // DISCOUNT TABLE

        // PIVOT SAVING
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
                    $success = false;
                }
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
        // PIVOT SAVING

        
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
