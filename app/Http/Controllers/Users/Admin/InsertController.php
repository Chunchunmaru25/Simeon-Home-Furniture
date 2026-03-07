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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Illuminate\Validation\ValidationException;
use function Symfony\Component\Translation\t;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;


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
    // ==========================ADD COLOR=========================== //
      public function SaveAddColor(Request $request)
    {
        $request->validate([
            'color_name' => 'required|string|max:255|unique:products_colors,name',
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

        $CreateColor = Products_Color::create([
            'name' => strtolower($request->color_name),
            'hex_code' => $request->hex_code,
            'image' => $imageData,  
            'image_name' => $imageName,
        ]);

        if($CreateColor){
            return redirect()->back()
            ->with('success', 'Color saved!')
            ->with('openColorModal', true);
        }
        else{
             return redirect()->back()
            ->with('error', 'No valid Color was provided.')
            ->with('openColorModal', true);
        }
    }

    // ==========================ADD MATERIAL=========================== //
    public function SaveAddMaterial(Request $request)
    {
        $materials = array_values(array_unique(array_filter(
            array_map(fn($v) => strtolower(trim($v)), $request->input('material_name', []))
        )));

        if (count($materials) === 0) {
            return redirect()->back()
                ->with('error', 'Please add at least one material.');
        }

        $existing = Products_Material::whereIn('name', $materials)
            ->pluck('name')
            ->toArray();

        $toInsert = array_diff($materials, $existing);

        foreach ($toInsert as $material) {
            try {
                Products_Material::create([
                    'name' => strtolower($material),
                ]);
            } catch (QueryException $e) {
                $existing[] = $material;
            }
        }

        if (!empty($existing) && !empty($toInsert)) {
            return redirect()->back()->with([
                'warning' => 'Some materials were skipped because they already exist.',
                'saved_materials' => implode(', ', $toInsert),
                'skipped_materials' => implode(', ', array_unique($existing)),
            ]);
        }

        if (!empty($existing) && empty($toInsert)) {
            return redirect()->back()
                ->with('error', 'All submitted materials already exist: ' . implode(', ', $existing));
        }

        return redirect()->back()
            ->with('success', 'Material saved successfully: ' . implode(', ', $toInsert));
    }

    // ==========================ADD SLUG=========================== //
    public function SaveAddSlug(Request $request)
    {
        $slugs = array_values(array_unique(array_filter(
            array_map(fn($v) => strtolower(trim($v)), $request->input('slug_name', []))
        )));

        if (count($slugs) === 0) {
            return redirect()->back()
                ->with('error', 'Please add at least one slug.');
        }

        $existing = Products_Slug::whereIn('name', $slugs)
            ->pluck('name')
            ->toArray();

        $toInsert = array_diff($slugs, $existing);

        foreach ($toInsert as $slug) {
            try {
                Products_Slug::create([
                    'name' => strtolower($slug),
                ]);
            } catch (QueryException $e) {
                $existing[] = $slug;
            }
        }

        if (!empty($existing) && !empty($toInsert)) {
            return redirect()->back()->with([
                'warning' => 'Some slugs were skipped because they already exist.',
                'saved_slugs' => implode(', ', $toInsert),
                'skipped_slugs' => implode(', ', array_unique($existing)),
            ]);
        }

        if (!empty($existing) && empty($toInsert)) {
            return redirect()->back()
                ->with('error', 'All submitted slugs already exist: ' . implode(', ', $existing));
        }

        return redirect()->back()
            ->with('success', 'Slug saved successfully: ' . implode(', ', $toInsert));
    }

    // ==========================ADD TYPE=========================== //
        public function SaveAddType(Request $request)
    {
        $types = array_values(array_unique(array_filter(
            array_map(fn($v) => strtolower(trim($v)), $request->input('type_name', []))
        )));

        if (count($types) === 0) {
            return redirect()->back()
                ->with('error', 'Please add at least one type.');
        }

        $existing = Products_Type::whereIn('name', $types)
            ->pluck('name')
            ->toArray();

        $toInsert = array_diff($types, $existing);

        foreach ($toInsert as $type) {
            try {
                Products_Type::create([
                    'name' => strtolower($type),
                ]);
            } catch (QueryException $e) {
                $existing[] = $type;
            }
        }

        if (!empty($existing) && !empty($toInsert)) {
            return redirect()->back()->with([
                'warning' => 'Some types were skipped because they already exist.',
                'saved_types' => implode(', ', $toInsert),
                'skipped_types' => implode(', ', array_unique($existing)),
            ]);
        }

        if (!empty($existing) && empty($toInsert)) {
            return redirect()->back()
                ->with('error', 'All submitted types already exist: ' . implode(', ', $existing));
        }

        return redirect()->back()
            ->with('success', 'Type saved successfully: ' . implode(', ', $toInsert));
    }

        // ==========================ADD ROOM=========================== //
        public function SaveAddRoom(Request $request)
    {
        $rooms = array_values(array_unique(array_filter(
            array_map(fn($v) => strtolower(trim($v)), $request->input('room_name', []))
        )));

        if (count($rooms) === 0) {
            return redirect()->back()
                ->with('error', 'Please add at least one room.');
        }

        $existing = Products_Room::whereIn('name', $rooms)
            ->pluck('name')
            ->toArray();

        $toInsert = array_diff($rooms, $existing);

        foreach ($toInsert as $room) {
            try {
                Products_Room::create([
                    'name' => strtolower($room),
                ]);
            } catch (QueryException $e) {
                $existing[] = $room;
            }
        }

        if (!empty($existing) && !empty($toInsert)) {
            return redirect()->back()->with([
                'warning' => 'Some rooms were skipped because they already exist.',
                'saved_rooms' => implode(', ', $toInsert),
                'skipped_rooms' => implode(', ', array_unique($existing)),
            ]);
        }

        if (!empty($existing) && empty($toInsert)) {
            return redirect()->back()
                ->with('error', 'All submitted rooms already exist: ' . implode(', ', $existing));
        }

        return redirect()->back()
            ->with('success', 'Room saved successfully: ' . implode(', ', $toInsert));
    }


   public function DeleteColor(Request $request)
{
    $id = $request->input('id');
    $name = $request->input('name');

    $color = Pivot_Color::find($id);

    if (!$color) {
        return redirect()->back()->with('error', 'Color not found');
    }

    $delete = $color->delete();

    if (!$delete) {
        return redirect()->back()->with('error', 'Failed to delete');
    }

    return redirect()->back()->with('success', 'Color Deleted');
}
     public function addNewColor(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'colors' => 'nullable|array',
            'colors.*' => 'exists:products_colors,id',
        ]);

        $productId = $validated['product_id'];
        $colors = $validated['colors'] ?? [];

        // Optional: remove previous pivot entries for this product to avoid duplicates
        Pivot_Color::where('product_id', $productId)->delete();

        // Insert new selections
        $insertData = [];
        foreach ($colors as $colorId) {
            $insertData[] = [
                'product_id' => $productId,
                'color_id' => $colorId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($insertData)) {
            Pivot_Color::insert($insertData);
        }

        return redirect()->back()->with('success', 'Colors updated successfully!');
    }
}
