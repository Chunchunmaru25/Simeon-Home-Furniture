<?php

namespace App\Http\Controllers\Users\Admin;
use App\Models\t_addproduct;
use App\Models\Category\Section\Products_Color;
use App\Http\Controllers\Controller;
use App\Models\Category\Pivot\Pivot_Color;
use App\Models\Category\Pivot\Pivot_Material;
use App\Models\Category\Pivot\Pivot_Room;
use App\Models\Category\Pivot\Pivot_Slug;
use App\Models\Category\Pivot\Pivot_Type;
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

    public function productgallery()
    {
        return view('users_admin\navigations\productgallery');
    }

    public function productdetails(){
         return view('users_admin\navigations\productdetails');
    }

    public function productdetailsedit(){
        $request = request('product_id');
        $Pivotcolors = Pivot_Color::where('product_id', $request)->get();
        $Pivotmaterials = Pivot_Material::where('product_id', $request)->get();
        $Pivottypes = Pivot_Type::where('product_id', $request)->get();
        $Pivotrooms = Pivot_Room::where('product_id', $request)->get();
        $Pivotslugs = Pivot_Slug::where('product_id', $request)->get();
        return view ('users_admin/navigations/Products/ProductsDetailsEdit', compact('Pivotcolors','Pivotmaterials','Pivotrooms','Pivotslugs','Pivottypes'));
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

    public function collection(){
        return view('users_admin.navigations.collection');
    }

    public function archive(){
        return view('users_admin.navigations.archive');
    }
    public function ArModel(){
        return view('users_admin.navigations.ArModel');
    }

    public function ArModelUpdate (){
        return view ('users_admin.navigations.ArModel.ArModelUpdate');
    }
    public function reviews(){
        $reviews = collect([
            (object)[
                'id' => 1,
                'date' => '2026-01-12',
                'fullname' => 'jerome',
                'product_name' => 'Sofa',
                'product_image' => 'https://images.unsplash.com/photo-1582582429416-8c3c5d0b7a2e',
                'rating' => 4,
                'review' => 'Damnawdwadwadwadawdwadwadawdawd',
                'helpful' => 12
               
            ],
            (object)[
                'id' => 2,
                'date' => '2026-01-12',
                'fullname' => 'Panget',
                'product_name' => 'Sofa',
                'product_image' => 'https://images.unsplash.com/photo-1582582429416-8c3c5d0b7a2e',
                'rating' => 4,
                'review' => 'Damnawdawdawdawdawda
            awdawdawdawdawdawdawdawdawdaawdawdawdawdawdawdawdawdawda',
                'helpful' => 5
                
            ]
        ]);


        return view('users_admin.navigations.reviews', compact('reviews'));
    }
    // ORDERS
    public function allorders()
    {
        return view('users_admin.navigations.Orders.allorders');
    }

    public function ReturnAndRefunds()
    {
        return view('users_admin.navigations.Orders.returnandrefunds');
    }

    public function OrderTracking()
    {
        return view('users_admin.navigations.Orders.ordertracking');
    }

    public function History (){
        return view('users_admin\navigations\Orders\history');
    }

    // CUSTOMERS
    public function customerList()
    {
        return view('users_admin.navigations.Customers.list');
    }

    // PROMOTION
    public function promotion()
    {
        return view('users_admin.navigations.promotion');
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
