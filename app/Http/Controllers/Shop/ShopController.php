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

    public function shopcart(){
        return view('users_customers.navigations.shop-cart');
    }

    public function checkout()
    {
        return view('users_customers.navigations.shop-checkout');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }
}
