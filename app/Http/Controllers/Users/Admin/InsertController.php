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
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;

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
                    ->with('error', 'Image is too large. Max 64kb.')
                    ->with('openColorModal', true);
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
        // $request->validate([
        //     'images'              => 'required|array',
        //     'images.*'            => 'image|mimes:jpg,jpeg,png,webp',
        //     'product-id'          => 'required|string|max:255',
        //     'product-description' => 'required|string',
        //     'price'       => 'required|array',           // price must be an array
        //     'price.*'     => 'required|numeric|min:0',   // each price element
        //     'color-code'  => 'required|array',           // color-code must be an array
        //     'color-code.*'=> 'required|string',
        //     'color-name'  => 'required|array',           // color-name must be an array
        //     'color-name.*'=> 'required|string',
        // ]);

        
    }
 public function storeColors(Request $request)
    {
        // Step 1: Validate the form data
        $request->validate([
            // COLORS
            'color-code' => 'required|array|min:1',
            'color-code.*' => 'required|integer|exists:products_colors,id', // Ensure color IDs exist
            'price' => 'nullable|array',
            'price.*' => 'nullable|numeric|min:0',

            // MATERIAL
            'material-code' => 'required|array|min:1',
            'material-code.*' => 'required|integer|exists:products_materials,id', // Ensure color IDs exist
            'Materialprice' => 'nullable|array',
            'Materialprice.*' => 'nullable|numeric|min:0',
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
        ]);
        // Step 2: Generate a unique product ID
        $generatedProductId = $this->generateUniqueProductId();
        $encryptedProductId = Crypt::encryptString($generatedProductId);

        // Step 3: Save the product with the generated ID (only the ID for now)
        $product = Product::create([
            'product_id' => $encryptedProductId, // Encrypt and save
            'name' => 'hehehe',
            // Add other product fields here if needed (e.g., 'name' => $request->input('name'))
        ]);
        // Step 4: Get the validated data
        $colorCodes = $request->input('color-code'); // Array of color IDs, e.g., [1, 2]
        $prices = $request->input('price', []); // Prices keyed by ID, e.g., [1 => 30]
        $success = true;
        // Step 5: Save each color to 'pivots_colors'
        foreach ($colorCodes as $colorId) {
            $additionalPrice = $prices[$colorId] ?? null; // Get price for this color ID
            $SavePivotColor = Pivot_Color::create([
                'product_id' => $encryptedProductId, // Plain ID for the pivot
                'colors_code' => $colorId, // The ID from the array
                'additional_price' => $additionalPrice, // The price entered in HTML
            ]);
            if(!$SavePivotColor){
                $success = false;
            }
        }
        // Step 6: Redirect with success
        return redirect()->back()->with('success', 'Product and colors saved successfully! Product ID: ' . $generatedProductId);
    }
    
}
