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

<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-option">
    <div class="container breadcrumb-margin">
        <div class="row">
            <div class="col-lg-12 breadcumb-margin">
                <div class="breadcrumb__text">
                    <h4>Check Out</h4>
                    <div class="breadcrumb__links">
                        <a href="./index.html">Home</a>
                        <a href="./shop.html">Shop</a>
                        <span>Check Out</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Checkout Section Begin -->
<section class="checkout spad">
    <div class="container">
        <div class="checkout__form">
            <form action="#">
                <div class="row">
                    <div class="col-lg-8 col-md-6">
                        <h6 class="coupon__code"><span class="icon_tag_alt"></span> Have a coupon? <a
                                href="#">Click
                                here</a> to enter your code</h6>
                        <h6 class="checkout__title">Billing Details</h6>
                        <div class="row">
                            {{-- FIRSTNAME --}}
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Fist Name<span>*</span></p>
                                    <input type="text" value="{{ $user->firstname }}">
                                </div>
                            </div>
                            {{-- LASTNAME --}}
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Last Name<span>*</span></p>
                                    <input type="text" value="{{ $user->lastname }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            {{-- CONTACT --}}
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Phone<span>*</span></p>
                                    <input type="text">
                                </div>
                            </div>
                            {{-- EMAIL --}}
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Email<span>*</span></p>
                                    <input type="text">
                                </div>
                            </div>
                        </div>
                        {{-- REGION --}}
                        <div class="checkout__input">
                            <p>Region<span>*</span></p>
                            <input type="text">
                        </div>
                        {{-- PROVINCE --}}
                        <div class="checkout__input">
                            <p>Province <span>*<span> </p>
                            <input type="text">
                        </div>
                        {{-- CITY --}}
                        <div class="checkout__input">
                            <p>City<span>*</span></p>
                            <input type="text">
                        </div>
                        {{-- BARANGAY --}}
                        <div class="checkout__input">
                            <p>Barangay<span>*</span></p>
                            <input type="text">
                        </div>
                        {{-- POSTCODE / ZIP --}}
                        <div class="checkout__input">
                            <p>Postal<span>*</span></p>
                            <input type="text">
                        </div>
                        {{-- STREET NAME, BUILDING, HOUSE NO. --}}
                        <div class="checkout__input">
                            <p>Street name, Building, House No.<span>*</span></p>
                            <input type="text">
                        </div>
                        <div class="checkout__input__checkbox">
                            <label for="diff-acc">
                                Note about your order, e.g, special note for delivery
                                <input type="checkbox" id="diff-acc">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="checkout__input">
                            <p>Order notes<span>*</span></p>
                            <input type="text"
                                placeholder="Notes about your order, e.g. special notes for delivery.">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="checkout__order">
                            <h4 class="order__title">Your order</h4>
                            <div class="checkout__order__products">Product <span>Total</span></div>
                            <ul class="checkout__total__products">
                                @php
                                    $subtotal = 0;
                                    $totalAdditional = 0;
                                    $totalBill = 0;
                                @endphp
                                @foreach ($groupedCarts as $cart)
                                    @php
                                        $product_id = $cart->product_id;
                                        $product_details = Product::where('product_id', $product_id)->first();
                                        $inventory_details = Inventory::where('product_id', $product_id)->first();
                                        $ProductName = $product_details->name;
                                        $cartQuantity = $cart->quantity;
                                        $ProductPrice = $inventory_details->price;
                                        $basePrice = $cartQuantity * $ProductPrice;
                                        $subtotal += $basePrice;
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
                                        $totalAdditional += $additional;
                                        $totalPrice = $basePrice + $additional;
                                        $totalBill += $totalPrice;
                                    @endphp
                                    <li>{{ $ProductName }} (Qty: {{ $cartQuantity }}) <span>&#x20B1;
                                            {{ number_format($totalPrice, 2) }}</span></li>
                                @endforeach
                            </ul>
                            <ul class="checkout__total__all">
                                <li>Subtotal <span>&#x20B1; {{ number_format($subtotal, 2) }}</span></li>
                                <li>Additional Costs <span>&#x20B1; {{ number_format($totalAdditional, 2) }}</span></li>
                                <li>Total <span>&#x20B1; {{ number_format($totalBill, 2) }}</span></li>
                            </ul>
                            <div class="checkout__input__checkbox">
                                <label for="acc-or">
                                    Create an account?
                                    <input type="checkbox" id="acc-or">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <p>Lorem ipsum dolor sit amet, consectetur adip elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua.</p>
                            <div class="checkout__input__checkbox">
                                <label for="payment">
                                    Check Payment
                                    <input type="checkbox" id="payment">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <div class="checkout__input__checkbox">
                                <label for="paypal">
                                    Paypal
                                    <input type="checkbox" id="paypal">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <button type="submit" class="site-btn" style="color: white">PLACE ORDER</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Checkout Section End -->
