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



        // PRODUCT TABLE INSERTION
    public function SaveNewProduct(Request $request){
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'nullable|string',
        ]);
        
        $t_product = t_addproduct::all();
        $grouped = $t_product->groupBy('code');
        $colors = t_addproduct::whereNotNull('colors_code')
            ->pluck('colors_code')
            ->toArray();


        $product_id = Crypt::decryptString($grouped->keys()->first());



        $SaveNewProduct = Product::create([
            'product_id'  => Crypt::encryptString($product_id),
            'name'        => $request->product_name,
            'description' => $request->product_description,
        ]);

        if ($SaveNewProduct) {
            $success = true;
            // inventory
            $inventory = inventory::create([
                'product_id' => $SaveNewProduct->product_id,
                'sku' => crypt::encryptString($this->generateSKU())
            ]);
            if (!$inventory) $success = false;

            // colors
            $colors = t_addproduct::whereNotNull('colors_code')
                ->pluck('colors_code')
                ->toArray();

            foreach ($colors as $color) {
                $transferColor = Pivot_Color::create([
                    'product_id'  => $SaveNewProduct->product_id,
                    'colors_code' => $color
                ]);
                if (!$transferColor) $success = false;
            }

            // materials
            $materials = t_addproduct::whereNotNull('materials_code')
                ->pluck('materials_code')
                ->toArray();

            foreach($materials as $material){
                $transferMaterial = Pivot_Material::create([
                    'product_id' => $SaveNewProduct->product_id,
                    'materials_code' => $material
                ]);
                 if (!$transferMaterial) $success = false;
            }

            // slugs
            $slugs = t_addproduct::whereNotNull('slugs_code')
                ->pluck('slugs_code')
                ->toArray();

            foreach($slugs as $slug){
                $transferSlug = Pivot_Slug::create([
                    'product_id' => $SaveNewProduct->product_id,
                    'slugs_code' => $slug
                ]);
                if (!$transferSlug) $success = false;
            }

            // type
            $types = t_addproduct::whereNotNull('types_code')
            ->pluck('types_code')
            ->toArray();

            foreach ($types as $type){
                $transferType = Pivot_Type::create([
                    'product_id' => $SaveNewProduct->product_id,
                    'types_code' => $type
                ]);
                 if (!$transferType) $success = false;
            }

            // rooms
            $rooms = t_addproduct::whereNotNull('rooms_code')
            ->pluck('rooms_code')
            ->toArray();

            foreach ($rooms as $room){
                $transferRoom = Pivot_Room::create([
                    'product_id' => $SaveNewProduct->product_id,
                    'rooms_code' => $room
                ]);
                 if (!$transferRoom) $success = false;
            }

            if ($success === true) {
                t_addproduct::query()->delete();
                return back()->with('success','New Product Saved');
            } elseif ($success === false) {
                t_addproduct::query()->delete();
                return back()->with('error', 'Saving Pivots Errors');
            }
        }else{
            t_addproduct::query()->delete();
            return back()->with('error', 'Creating New Product Errors');
        }
    }

    // OPEN MODAL
    public function AddNewColumn(){

        if(t_addproduct::count() >= 1){
            return redirect()->back()
            ->with('openColorModal', true)
            ->with('removeProductId', true);
        }
        elseif(t_addproduct::count() == 0){
            $product_id = $this->generateUniqueProductId();
            $createnewcolumn = t_addproduct::create([
                'code' => Crypt::encryptString($product_id),
            ]);
                if($createnewcolumn){
                return redirect()->back()
                    ->with('openColorModal', true)
                    ->with('removeProductId', true);
            }
        }

    }

    // T_PRODUCT COLOR
    public function ProductAddColors(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'selected_colors' => 'array'
        ]);

        $productId = $request->product_id;
        $colors = $request->selected_colors ?? [];

        foreach ($colors as $color) {
            t_addproduct::create([
                'code' => $productId,
                'colors_code' => $color
            ]);
        }

        return back()->with('success', 'Colors saved successfully!');
    }


    // T_PRODUCT MATERIAL
    public function ProductAddMaterials(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'selected_materials' => 'array'
        ]);

        $productId = $request->product_id;
        $materials = $request->selected_materials ?? [];

        foreach ($materials as $material) {
            t_addproduct::create([
                'code' => $productId,
                'materials_code' => $material
            ]);
        }

        return back()->with('success', 'Materials saved successfully!');
    }

    // T_PRODUCT SLUGS
    public function ProductAddSlugs(Request $request)
    {
       $request->validate([
            'product_id' => 'required',
            'selected_slugs' => 'array'
        ]);

        $productId = $request->product_id;
        $slugs = $request->selected_slugs ?? [];

        foreach ($slugs as $slug) {
            t_addproduct::create([
                'code' => $productId,
                'slugs_code' => $slug
            ]);
        }

        return back()->with('success', 'Slug saved successfully!');
    }

    // T_PRODUCT TYPES
    public function ProductAddTypes(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'selected_types' => 'array'
        ]);

        $productId = $request->product_id;
        $types = $request->selected_types ?? [];

        foreach ($types as $type) {
            t_addproduct::create([
                'code' => $productId,
                'types_code' => $type
            ]);
        }

        return back()->with('success', 'Types saved successfully!');
    }

    // T_PRODUCT ROOMS
    public function ProductAddRooms(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'selected_rooms' => 'array'
        ]);

        $productId = $request->product_id;
        $rooms = $request->selected_rooms ?? [];

        foreach ($rooms as $room) {
            t_addproduct::create([
                'code' => $productId,
                'rooms_code' => $room
            ]);
        }

        return back()->with('success', 'Rooms saved successfully!');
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

}
