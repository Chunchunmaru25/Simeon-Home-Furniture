<?php

namespace App\Http\Controllers\Users\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;

class InsertImageController extends Controller
{
    public function SaveProductImage(Request $request)
{
    $request->validate([
        'product_id' => 'required|string',
        'images'     => 'required|array',
        'images.*'   => 'image|mimes:jpg,jpeg,png,webp',
    ]);

    try {
        $decryptProdID = Crypt::decryptString($request->product_id);

        if (!$request->hasFile('images')) {
            return back()->with('error', 'No Image Uploaded!');
        }

        foreach ($request->file('images') as $image) {
            $filename = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)
                        . '_' . time() . '_' . uniqid()
                        . '.' . $image->getClientOriginalExtension();

            $image->storeAs('product_list/' . $decryptProdID, $filename, 'public');
        }

        return redirect()->route('products.productgallery')->with('success', 'Images uploaded successfully!');

    } catch (\Exception $e) {
        return back()->with('error', 'Upload failed: ' . $e->getMessage());
    }
}


    public function SaveThumbnail(Request $request)
    {
        $request->validate([
            'product_id_thumbnail' => 'required|string',
            'fileName_thumbnail'   => 'required|string',
        ]);

        $productId = $request->product_id_thumbnail;

        $sourcePath = 'product_list/' . $productId . '/' . $request->fileName_thumbnail;
        $thumbDir   = 'product_list/' . $productId . '/thumbnail';
        $thumbPath  = $thumbDir . '/' . $request->fileName_thumbnail;

        if (!Storage::disk('public')->exists($sourcePath)) {
            return back()->with('error', 'Source image not found!');
        }

        if (Storage::disk('public')->exists($thumbDir)) {
            Storage::disk('public')->deleteDirectory($thumbDir);
        }

        Storage::disk('public')->makeDirectory($thumbDir);
        Storage::disk('public')->copy($sourcePath, $thumbPath);

        return back()->with('success', 'Thumbnail created!');
    }

public function SaveproductcolorAddImage(Request $request, $Request_productId, $ColorName)
{
    $request->validate([
        'InputFileImages' => 'required|array|min:1',
        'InputFileImages.*' => 'image|mimes:jpeg,png,jpg,webp',
    ]);

    $DecryptedId = Crypt::decryptString($Request_productId);
    $SafeColorName = Str::slug($ColorName);

    $ColorPath = "product_list/{$DecryptedId}/Color/{$SafeColorName}";

    Storage::disk('public')->makeDirectory($ColorPath);

    if (!$request->hasFile('InputFileImages')) {
        return redirect()->route('products.productcolor', ['product_id' => $Request_productId,'colorName' => $ColorName])->with('error', 'No Image Uploaded');
    }


    foreach ($request->file('InputFileImages') as $image) {
        $image->storeAs(
            $ColorPath,
            uniqid() . '.' . $image->getClientOriginalExtension(),
            'public'
        );
    }
    return redirect()->route('products.productcolor', ['product_id' => $Request_productId,'colorName' => $ColorName])->with('success', 'Image Added');

}


}
