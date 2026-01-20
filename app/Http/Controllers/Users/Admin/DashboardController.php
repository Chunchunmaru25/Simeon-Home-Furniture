<?php

namespace App\Http\Controllers\Users\Admin;
use App\Models\t_addproduct;
use App\Models\Category\Section\Products_Color;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Cache;
use OpenAI\Exceptions\ErrorException; 

class DashboardController extends Controller
{
    public function allproducts()
    {
        return view('users_admin\navigations\allproducts');
    }

    public function category(){
        return view('users_admin\navigations\category');
    }

    public function productreviews()
    {
        return view('users_admin\navigations\productreviews');
    }

    public function productgallery()
    {
        return view('users_admin\navigations\productgallery');
    }

    public function productdetails(){
         return view('users_admin\navigations\productdetails');
    }

    public function ColorProductDetails(){
        return view('users_admin\navigations\ColorProductDetails');
    }

    public function productcolor(){
         return view('users_admin\navigations\productColor');
    }

    public function productcolorAddImage(){
         return view('users_admin\navigations\productColorAddImage');
    }

    public function AddProductGallery(Request $request){
        return view('users_admin.navigations.productgallery', compact('request'));
    }

    // CONTENT

    // LAYOUTS REMOVE LATER
    public function addColor()
    {
        return view('layouts\dashboard\add-color');
    }

    public function dropZone(){
        return view ('layouts\reusable\dropzone');
    }

    public function hexPicker()
    {
        return view('layouts\hex-color-picker');
    }

    public function addMaterial()
    {
        return view('layouts\dashboard\add-material');
    }

    public function addSlug()
    {
        return view('layouts\dashboard\add-slug');
    }
    public function addType()
    {
        return view('layouts\dashboard\add-type');
    }
    public function addRoom()
    {
        return view('layouts\dashboard\add-room');
    }

    public function Modal (){
        return view ('layouts.reusable.modal');
    }

    public function TryPage() {
        return view('trypage');
    }
}
