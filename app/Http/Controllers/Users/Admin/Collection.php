<?php

namespace App\Http\Controllers\Users\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
class Collection extends Controller
{
public function hero(Request $request)
{
    $productId = $request->product_selection;

    $title = $request->title[$productId] ?? null;
    $description = $request->description[$productId] ?? null;

    Category::create([
        'product_id' => $productId,
        'type' => 'H_K2',
        'title' => $title,
        'description' => $description,
    ]);

    return back()->with('success', 'Success');
}
public function deletehero($id)
{
    $hero = Category::find($id);

    if (!$hero) {
        return back()->with('error', 'Hero not found');
    }

    $hero->delete();

    return back()->with('success', 'Hero deleted successfully');
}

public function shop(Request $request)
{
    $type = $request->input('engine'); // "Table", "Chair", "Sofa", etc.
    $productId = $request->input('product_selection'); // <-- get the checked product id

    if (!$productId) {
        return redirect()->back()->with('error', 'Please select a product.');
    }

    try {
        DB::transaction(function () use ($type, $productId) {
            // Delete existing category for this type
            Category::where('title', $type)->where('description', $type)->delete();

            // Create new category
            $create = Category::create([
                'product_id' => $productId,
                'type' => 'S_2KP', // Or dynamically generate if needed
                'title' => $type,
                'description' => $type,
            ]);

            if (!$create) {
                throw new \Exception('Error in creating category');
            }
        });

        return redirect()->back()->with('success', 'Successfully created category');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}
public function showcase (Request $request){
    $productId = $request->product_selection;

    $title = $request->title[$productId] ?? null;
    $description = $request->description[$productId] ?? null;

    Category::create([
        'product_id' => $productId,
        'type' => 'D_7XZ',
        'title' => $title,
        'description' => $description,
    ]);

    return back()->with('success', 'Success');
}

public function weekly(Request $request){
    $productId = $request->product_selection;

    $title = $request->title[$productId] ?? null;
    $description = $request->description[$productId] ?? null;

    try {
        DB::transaction(function () use ($title, $productId, $description) {
            Category::where('type', 'W_4LK')->delete();

            $create = Category::create([
                'product_id' => $productId,
                'type' => 'W_4LK',
                'title' => $title,
                'description' => $description,
            ]);

            if (!$create) {
                throw new \Exception('Error in creating category');
            }
        });

        return redirect()->back()->with('success', 'Successfully created category');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}
}
