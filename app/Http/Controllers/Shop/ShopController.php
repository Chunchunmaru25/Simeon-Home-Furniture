<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\rc;
use Illuminate\Http\Request;
use App\Models\UserEvent;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view ('users_customers.navigations.shop');
    }

    public function shopdetails()
    {
        return view('users_customers.navigations.shop-details');
    }

    public function shopdetailsAR (){
        return view ('users_customers.navigations.shop-details.shop-detailsAR');
    }

    public function shopcart(){
        return view('users_customers.navigations.shop-cart');
    }

    public function checkout()
    {
        return view('users_customers.navigations.shop-checkout');
    }
}
