<?php
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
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

$user_id = null;

$user = Auth::user();
if ($user) {
    $user_id = $user->getRawOriginal('user_id');
}
$carts = Cart::where('user_id', $user_id)->get();

$groupedCarts = $carts->groupBy('cart_number')->map(function ($group) {
    $first = $group->first();
    return $first;
});
?>
<!-- Cart -->
<div class="wrap-header-cart js-panel-cart">
    <div class="s-full js-hide-cart"></div>

    <div class="header-cart flex-col-l p-l-65 p-r-25">
        <div class="header-cart-title flex-w flex-sb-m p-b-8">
            <span class="mtext-103 cl2">
                Your Cart
            </span>

            <div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-cart">
                <i class="zmdi zmdi-close"></i>
            </div>
        </div>

        <div class="header-cart-content flex-w js-pscroll">
            <ul class="header-cart-wrapitem w-full">

                @php
                    $totalBill = 0;
                @endphp
                @foreach ($groupedCarts as $cart)
                    @php
                        $product_id = $cart->product_id;
                        $decryptedPid = Crypt::decryptString($cart->product_id);
                        $thumnailpath = 'product_list/' . $decryptedPid . '/' . 'thumbnail';
                        $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                            ->values()
                            ->first();
                        $thumbnailUrl = $thumbnails ? Storage::url($thumbnails) : null;
                        $product_details = Product::where('product_id', $product_id)->first();
                        $inventory_details = Inventory::where('product_id', $product_id)->first();
                        $ProductName = $product_details->name;
                        $cartQuantity = $cart->quantity;
                        $ProductPrice = $inventory_details->price;
                        $totalPrice = $cartQuantity * $ProductPrice;
                        $DefaultLength = $inventory_details->length;
                        $DefaultWidth = $inventory_details->width;
                        $DefaultHeight = $inventory_details->height;
                        $MinimumDimension = $DefaultHeight + $DefaultLength + $DefaultWidth;
                        $cart_details = Cart::where('cart_number', $cart->cart_number)->first();
                        $cartLength = $cart_details->length;
                        $cartWidth = $cart_details->width;
                        $cartHeight = $cart_details->height;
                        $OrderDimension = $cartLength + $cartWidth + $cartHeight;
                        $totalDimension = $OrderDimension - $MinimumDimension;
                        $InchToCm = $inventory_details->perInch * 2.54;
                        $perInch = $InchToCm ?? 0;
                        $additionalPrice = $inventory_details->additionalPrice;

                        $excess = $totalDimension;
                        $additional = 0;
                        if ($perInch > 0 && $excess > 0) {
                            $number = $excess / $perInch;
                            $additional = $number * $additionalPrice;
                        }
                        $totalPrice += $additional;
                        $totalBill += $totalPrice;
                    @endphp
                    <ul class="header-cart-wrapitem w-full">
                        <li class="header-cart-item flex-w flex-t m-b-12">
                            <div class="header-cart-item-img">
                                <img src="{{ $thumbnailUrl ?? asset('images/default/noimage.avif') }}" alt="IMG">
                            </div>
                            <div class="header-cart-item-txt p-t-8">
                                <a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
                                    {{ $ProductName }}
                                </a>
                                <span class="header-cart-item-info">
                                    {{ $cartQuantity }} x {{ number_format($ProductPrice) }}
                                    <span style="position: absolute; right: 20px;">
                                        {{ number_format($totalPrice, 2) }}
                                        <span></span>
                                    </span>
                                </span>
                            </div>
                        </li>
                    </ul>
                    <div class="calculation-summary"
                        style="margin-top: 10px; padding: 5px; border: 1px solid #ddd; background-color: #f0f0f0; font-size: 11px; line-height: 1.2;">
                        <strong>Computation for {{ $ProductName }}:</strong><br>
                        Excess: {{ $totalDimension }} cm | perInch: {{ $perInch }} cm | Units:
                        {{ $perInch > 0 && $totalDimension > 0 ? number_format($totalDimension / $perInch, 4) : '0' }}<br>
                        Additional: {{ number_format($additional, 2) }} | Total: {{ number_format($totalPrice, 2) }}
                    </div>
                    <br>
                    <hr>
                @endforeach
            </ul>

            <div class="w-full">
                <div class="header-cart-total w-full p-tb-40">
                    Total: {{ number_format($totalBill, 2) }}
                </div>

                <div class="header-cart-buttons flex-w w-full">
                    <a href="{{ route('shop.cart') }}"
                        class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-r-8 m-b-10">
                        View Cart
                    </a>

                    <a href="{{ route('shop.checkout') }}"
                        class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-b-10">
                        Check Out
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
