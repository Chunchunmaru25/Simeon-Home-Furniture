<?php

namespace App\Http\Controllers\Users\Admin;
use App\Models\t_addproduct;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;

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
    public function storeColor (Request $request){
        $addcolor = t_addproduct::create([
            'code' => $request->product_id,
            'color_name'       => $request->color_name,
            'color_hex'  => $request->final_color,
            'color_image'  => $request->color_image,
            'color_image_path'  => null,
            'additional_price' => $request->add_price,
            'materials'      => null,
        ]);

        if($addcolor){
            return redirect()->route('a.allproducts')->with('success', 'Color Updated!')->with('openColorModal', true);
        }

    }
}
