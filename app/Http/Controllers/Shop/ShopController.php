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
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\ProductRecommendationService;
use App\Models\Category\Section\Products_Color;
use App\Models\Category\Section\Products_Material;
use App\Models\Category\Section\Products_Slug;
use App\Models\Category\Section\Products_Type;
use App\Models\Category\Section\Products_Room;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Category\Pivot\Pivot_Color;
use App\Models\Category\Pivot\Pivot_Material;
use App\Models\Category\Pivot\Pivot_Type;
use App\Models\Category\Pivot\Pivot_Slug;
use App\Models\Category\Pivot\Pivot_Room;
use App\Services\RecommendationService;
use App\Services\ProductSearch;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
public function index()
    {
        $searchQuery = request()->query('search');
        $allProducts = [];
        if ($searchQuery !== null && trim($searchQuery) !== '') {
            $allProducts = app(ProductSearch::class)->search($searchQuery);
        return view('users_customers.navigations.shop', compact('allProducts'));
    } else {
        $UBCF = app(RecommendationService::class)->recommendation(); 
        $ContentBased = app(RecommendationService::class)->ContentBased(); 

        $UBCF = is_array($UBCF) ? array_keys($UBCF) : [];        
        $ContentBased = is_array($ContentBased) ? array_keys($ContentBased) : []; 

        $excludedIds = array_merge($UBCF, $ContentBased);

        $remaining = Product::when(!empty($excludedIds), function ($query) use ($excludedIds) {
            $query->whereNotIn('product_id', $excludedIds);
        })->pluck('product_id')->toArray();

        $allProducts = array_merge($UBCF, $ContentBased, $remaining);

        // dd([
        //     'UBCF' => $UBCF,
        //     'ContentBased' => $ContentBased,
        //     'Remaining' => $remaining,
        // ]);

        return view('users_customers.navigations.shop', compact('UBCF', 'ContentBased', 'remaining', 'allProducts'));
    }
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

        return redirect()->back()->with('success', 'Wishlist Added');
    }
}
