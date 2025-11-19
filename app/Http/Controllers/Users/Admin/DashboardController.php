<?php

namespace App\Http\Controllers\Users\Admin;
use App\Models\t_addproduct;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;

class DashboardController extends Controller
{
    public function allproducts()
    {
        return view('users_admin\navigations\allproducts');
    }

    public function addproducts()
    {
        return view('users_admin\navigations\addproducts');
    }

    public function productreviews()
    {
        return view('users_admin\navigations\productreviews');
    }

    public function productgallery()
    {
        return view('users_admin\navigations\productgallery');
    }

    public function Getallproducts(Request $request)
    {
        // Handle the POST request logic here
        // For example, you can retrieve form data using $request->input('field_name');

        //just to create one row
        $id = null;
        $code = Uuid::uuid_create();
        t_addproduct::create([
            'id' => $id,
            'code' => $code
        ]);


        // Return a response or redirect as needed
        return redirect()->route('a.allproducts')->with('success', 'Form submitted successfully!');
    }
    public function saveColor(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'color_name' => 'required',
        'add_price' => 'nullable|numeric',
        'final_color' => 'nullable|string',
        'color_image' => 'nullable|file|image|max:10000',
    ]);

        $image = $request->file('color_image');

        $extension = $image->getClientOriginalExtension();
        $imagename = Str::uuid() . '.' . $extension;
        $storagePath = 'color_images/' . $imagename;

    if ($image) {
        $imageSize = $image->getSize();

        if ($imageSize > 10 * 1024 * 1024) { // 10 MB
            return back()->with('error', 'Image is too large. Maximum allowed is 10 MB.')->with('openColorModal', true);
        }

        // If image is <= 65 KB, store in DB as BLOB
        if ($imageSize <= 65 * 1024) {
            $imageData = file_get_contents($image->getRealPath());
            $storagePath = null;
        } else {
            // Image is > 65 KB but ≤ 10 MB → store in disk
            $extension = $image->getClientOriginalExtension();
            $fileName = Str::uuid() . '.' . $extension;
            $storagePath = $image->storeAs('color_images', $fileName, 'public');
            $imageData = null;
        }
    }


    t_addproduct::create([
        'code' => $request->product_id,
        'color_name' => $request->color_name,
        'color_hex' => $request->final_color,
        'additional_price' => $request->add_price,
        'color_image' => $imageData,
        'color_image_name' => $imagename,
        'color_image_path' => $storagePath,
    ]);

    return redirect()->back()->with('success', 'Color saved!')->with('openColorModal', true);
}

}
