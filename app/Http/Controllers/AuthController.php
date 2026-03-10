<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\UserEvent;
use App\Models\Product;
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

use App\Models\Category\Pivot\Pivot_Color;
use App\Models\Category\Pivot\Pivot_Material;
use App\Models\Category\Pivot\Pivot_Type;
use App\Models\Category\Pivot\Pivot_Slug;
use App\Models\Category\Pivot\Pivot_Room;
use App\Services\RecommendationService;
class AuthController extends Controller
{
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/')->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function welcome(){
        $UBCF = app(RecommendationService::class)->recommendation(); 
        $ContentBased = app(RecommendationService::class)->ContentBased(); 

        $UBCF = is_array($UBCF) ? array_keys($UBCF) : [];        
        $ContentBased = is_array($ContentBased) ? array_keys($ContentBased) : []; 

        $excludedIds = array_merge($UBCF, $ContentBased);

        $remaining = Product::when(!empty($excludedIds), function ($query) use ($excludedIds) {
            $query->whereNotIn('product_id', $excludedIds);
        })->pluck('product_id')->toArray();

        $Products = array_merge($UBCF, $ContentBased, $remaining);

        return view('welcome', compact('UBCF', 'ContentBased', 'remaining', 'Products'));
        
    }

    public function DiffUser(){
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/403')->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
    public function welcomeOpenModal(){
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('welcome.index', ['openAuthModal' => true])->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
