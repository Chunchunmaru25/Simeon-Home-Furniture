<?php
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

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

$cartCount = $groupedCarts->count();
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
                @if ($cartCount > 0)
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
                                    <img src="{{ $thumbnailUrl ?? asset('images/default/noimage.avif') }}"
                                        alt="IMG">
                                </div>
                                <div class="header-cart-item-txt p-t-8">
                                    <a href="{{ route('shop.details', ['product_id' => $product_id]) }}"
                                        class="header-cart-item-name m-b-18 hov-cl1 trans-04">
                                        {{ $ProductName }}
                                    </a>
                                    <span class="header-cart-item-info">
                                        {{ $cartQuantity }} x {{ number_format($ProductPrice) }} =
                                        {{ number_format($totalPrice, 2) }}
                                    </span>
                                </div>
                            </li>
                        </ul>
                        <div class="calculation-summary"
                            style="margin-top: 10px; padding: 5px; border: 1px solid #ddd; background-color: #f0f0f0; font-size: 11px; line-height: 1.2;">
                            <strong>Computation for {{ $ProductName }}:</strong><br>
                            Excess: {{ $totalDimension }} cm | perInch: {{ $perInch }} cm | Units:
                            {{ $perInch > 0 && $totalDimension > 0 ? number_format($totalDimension / $perInch, 4) : '0' }}<br>
                            Additional: {{ number_format($additional, 2) }} | Total:
                            {{ number_format($totalPrice, 2) }}
                        </div>
                        <hr>
                    @endforeach
                @else
                    <style>
                        .card {
                            width: 190px;
                            height: 254px;
                            background: #ffffff;
                            border-radius: 15px;
                        }

                        .card .card-border-top {
                            width: 60%;
                            height: 3%;
                            background: #525255;
                            margin: auto;
                            border-radius: 0px 0px 15px 15px;
                        }

                        .card span {
                            font-weight: 600;
                            color: rgb(0, 0, 0);
                            text-align: center;
                            display: block;
                            padding-top: 10px;
                            font-size: 16px;
                        }

                        .card .job {
                            font-weight: 400;
                            color: rgb(0, 0, 0);
                            display: block;
                            text-align: center;
                            padding-top: 3px;
                            font-size: 12px;
                        }

                        .card .img {
                            width: 100%;
                            height: 80px;
                            background: #020203;
                            border-radius: 15px;
                            margin: auto;
                            margin-top: 25px;
                        }

                        .card a {
                            padding: 8px 25px;
                            display: block;
                            margin: auto;
                            border-radius: 8px;
                            border: none;
                            margin-top: 30px;
                            background: #000000;
                            color: white;
                            font-weight: 600;
                        }

                        .card a:hover {
                            background: #3a3a44;
                        }
                    </style>
                    <div class="card">
                        <div class="card-border-top">
                        </div>

                        <img class="img" style="object-fit: cover;" src="{{ asset('images/main/logo.png') }}"
                            alt="">
                        {{-- <span>Hi! {{ $user->firstname ?? 'User' }}</span> --}}
                        <p class="job">It seems you cart doesn't have item yet.</p>
                        <a href="{{ route('shop.index') }}">Shop</a>
                    </div>
                @endif
            </ul>


        </div>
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
