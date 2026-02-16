<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\rc;
use Illuminate\Http\Request;
use App\Models\UserEvent;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Wishlist;
use App\Services\MailerService;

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

    public function wishlistAdd($productID)
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        $userId = $user->getRawOriginal('user_id');

        $exist = Wishlist::where('product_id', $productID)
                        ->where('user_id', $userId)
                        ->first();

        if ($exist) {
            return redirect()->back()->with('error', 'Product Already Exist');
        }

        $wishlist = Wishlist::create([
            'user_id'    => $userId,
            'product_id' => $productID,
        ]);

        if (!$wishlist) {
            return redirect()->back()->with('error', 'Wishlist Not Added');
        }

        /*
        |--------------------------------------------------------------------------
        | SEND EMAIL AFTER SUCCESS
        |--------------------------------------------------------------------------
        */

        $product = Product::where('product_id', $productID)->first();

        MailerService::send(
            $user->email,
            'Product Added to Wishlist ❤️',
            'Wishlist Updated',
            "Hello {$user->name},\n\nYou successfully added \"{$product->product_name}\" to your wishlist.\n\nYou can view it anytime from your account.",
            'View Wishlist',
            route('MyAccount.wishlist')
        );

        return redirect()->back()->with('success', 'Wishlist Added');
    }
}
