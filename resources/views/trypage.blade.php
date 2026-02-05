<?php
use App\Models\t_addproduct;
use App\Models\Product;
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
use App\Models\Inventory;
use App\Models\discount;
use App\Models\UserEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Illuminate\Validation\ValidationException;
use function Symfony\Component\Translation\t;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

$user = Auth::user();
$user_id = $user->getRawOriginal('user_id');

// Get all cart rows for this user
$carts = Cart::where('user_id', $user_id)->get();

// Group by cart_number
$groupedCarts = $carts->groupBy('cart_number')->map(function ($group) {
    $first = $group->first();
    // Don't sum quantity; just use the quantity from the first item
    return $first;
});

?>
@foreach ($groupedCarts as $cart)
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <strong>Product ID:</strong> {{ $cart->product_id }} <br>
        <strong>Cart Number:</strong> {{ $cart->cart_number }} <br>
        <strong>Quantity:</strong> {{ $cart->quantity }}
        <strong>width:</strong> {{ $cart->width }}
        <strong>height:</strong> {{ $cart->height }}
        <strong>length:</strong> {{ $cart->length }}
    </div>
@endforeach
