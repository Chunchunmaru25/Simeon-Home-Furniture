<?php
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Carts_Information;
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
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text breadcrumb-margin">
                    <h4>Shopping Cart</h4>
                    <div class="breadcrumb__links">
                        <a href="./index.html">Home</a>
                        <a href="./shop.html">Shop</a>
                        <span>Shopping Cart</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Shopping Cart Section Begin -->
<section class="shopping-cart spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="shopping__cart__table">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalBill = 0;
                                $subtotal = 0;
                                $totalAdditional = 0;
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
                                    $cartInfo = Carts_Information::where('cart_number', $cart->cart_number)->first();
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
                                <tr>
                                    <td class="product__cart__item">
                                        <div class="product__cart__item__pic">
                                            <img style="width: 100px; height: 100px;"
                                                src="{{ $thumbnailUrl ?? asset('images/default/noimage.avif') }}"
                                                alt="">
                                        </div>
                                        <div class="product__cart__item__text">
                                            <h6>{{ $ProductName }}</h6>
                                            <h5>{{ number_format($ProductPrice, 2) }}</h5>
                                        </div>
                                    </td>
                                    <td class="quantity__item">
                                        <div class="quantity">
                                            <div class="pro-qty-2">
                                                <input type="text" value="{{ $cartQuantity }}">
                                            </div>
                                        </div>
                                    </td>
                                    <td class="cart__price">{{ number_format($totalPrice, 2) }}</td>
                                    <td class="cart__close removeCart" data-product-id="{{ $decryptedPid }}">
                                        <i class="fa fa-close"></i>
                                    </td>
                                    <div id="RemoveCartModal-{{ $decryptedPid }}" class="modal">
                                        <div class="modal-container">
                                            <form action="{{ route('cart.removeCart', [$cart->cart_number]) }}"
                                                method="post" enctype="multipart/form-data">
                                                @csrf
                                                @method('DELETE')
                                                <div class="content-header">
                                                    <span class="purchase-modalclose">&times;</span>
                                                    <h2>Remove Cart</h2>
                                                </div>
                                                <div class="modal-content">
                                                    <h3 style="text-align: center">Details</h3>
                                                    <hr>
                                                    <label for="">Product</label>
                                                    <input type="text" value="{{ $ProductName }}" disabled>
                                                    <label for="">Base Price</label>
                                                    <input type="text" value="{{ number_format($ProductPrice, 2) }}"
                                                        disabled>
                                                    <label for="">Quantity:</label>
                                                    <input type="text" value="{{ $cartQuantity }}" disabled>
                                                    <label for="">Total Price:</label>
                                                    <input type="text" value="{{ number_format($totalPrice, 2) }}"
                                                        disabled>
                                                    <h3 style="text-align: center">Dimensions</h3>
                                                    <hr>
                                                    <label for="">Default:</label>
                                                    <input type="text"
                                                        value="{{ $DefaultLength }} x {{ $DefaultWidth }} x {{ $DefaultHeight }}"
                                                        disabled>
                                                    <label for="">Custom:</label>
                                                    <input type="text"
                                                        value="{{ $cartLength }} x {{ $cartWidth }} x {{ $cartHeight }}"
                                                        disabled>
                                                    <label for="">Excess Dimension:</label>
                                                    <input type="text" value="{{ $excess }}" disabled>
                                                    <label for="">Additional Cost:</label>
                                                    <input type="text" value="{{ number_format($additional, 2) }}"
                                                        disabled>
                                                    <h3 style="text-align: center">Additional Info</h3>
                                                    <hr>
                                                    <label for=""></label>
                                                    <textarea name="" id="">{{ $cartInfo->additional_information }}</textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="purchase-button cart-button" id="cartBtn1"
                                                        type="submit" modal="modalyarn">
                                                        <span class="add-to-cart">
                                                            <img style="width: 30px"
                                                                src="{{ asset('images/svg/trash-svgrepo-com.svg') }}">
                                                        </span>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <td class="cart__close">
                                        <i class="fa fa-circle-info cart-details-open"
                                            data-product-id="{{ $decryptedPid }}"></i>
                                    </td>
                                    <div id="CartDetailsModal-{{ $decryptedPid }}" class="modal">
                                        <div class="modal-container">
                                            <form id="purchase-formNoAR" action="{{ route('cart.addToCartNoAR') }}"
                                                method="post" enctype="multipart/form-data">
                                                @csrf
                                                <div class="content-header">
                                                    <span class="purchase-modalclose">&times;</span>
                                                    <h2>Purchase Summary</h2>
                                                </div>
                                                <div class="modal-content">
                                                    <h3 style="text-align: center">Details</h3>
                                                    <hr>
                                                    <label for="">Product</label>
                                                    <input type="text" value="{{ $ProductName }}" disabled>
                                                    <label for="">Base Price</label>
                                                    <input type="text" value="{{ number_format($ProductPrice, 2) }}"
                                                        disabled>
                                                    <label for="">Quantity:</label>
                                                    <input type="text" value="{{ $cartQuantity }}" disabled>
                                                    <label for="">Total Price:</label>
                                                    <input type="text" value="{{ number_format($totalPrice, 2) }}"
                                                        disabled>
                                                    <h3 style="text-align: center">Dimensions</h3>
                                                    <hr>
                                                    <label for="">Default:</label>
                                                    <input type="text"
                                                        value="{{ $DefaultLength }} x {{ $DefaultWidth }} x {{ $DefaultHeight }}"
                                                        disabled>
                                                    <label for="">Custom:</label>
                                                    <input type="text"
                                                        value="{{ $cartLength }} x {{ $cartWidth }} x {{ $cartHeight }}"
                                                        disabled>
                                                    <label for="">Excess Dimension:</label>
                                                    <input type="text" value="{{ $excess }}" disabled>
                                                    <label for="">Additional Cost:</label>
                                                    <input type="text" value="{{ number_format($additional, 2) }}"
                                                        disabled>
                                                    <h3 style="text-align: center">Additional Info</h3>
                                                    <hr>
                                                    <label for=""></label>
                                                    <textarea name="" id="">{{ $cartInfo->additional_information }}</textarea>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="continue__btn">
                            <a href="{{ route('shop.index') }}">Continue Shopping</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="continue__btn update__btn">
                            <a href="{{ route('shop.cart') }}" id="updateCart"><i class="fa fa-spinner"></i> Update
                                cart</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cart__discount">
                    <h6>Discount codes</h6>
                    <form action="#">
                        <input type="text" placeholder="Coupon code">
                        <button type="submit">Apply</button>
                    </form>
                </div>
                <div class="cart__total">
                    <h6>Cart total</h6>
                    <ul>
                        <li>Subtotal <span>{{ number_format($subtotal, 2) }}</span></li>
                        <li>Additional Costs <span>{{ number_format($totalAdditional, 2) }}</span></li>
                        <li>Total <span>{{ number_format($totalBill, 2) }}</span></li>
                    </ul>
                    <div class="cart-breakdown" style="margin-top: 20px;">
                        <h6>Cost Breakdown</h6>
                        @foreach ($groupedCarts as $cart)
                            @php
                                $product_id = $cart->product_id;
                                $product_details = Product::where('product_id', $product_id)->first();
                                $inventory_details = Inventory::where('product_id', $product_id)->first();
                                $ProductName = $product_details->name;
                                $cartQuantity = $cart->quantity;
                                $ProductPrice = $inventory_details->price;
                                $basePrice = $cartQuantity * $ProductPrice;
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
                                $totalPrice = $basePrice + $additional;
                            @endphp
                            <div class="calculation-summary"
                                style="margin-bottom: 10px; padding: 5px; border: 1px solid #ddd; background-color: #f0f0f0; font-size: 11px; line-height: 1.2;">
                                <strong>Computation for {{ $ProductName }}:</strong><br>
                                Base Price: {{ number_format($basePrice, 2) }}<br>
                                Excess: {{ $totalDimension }} cm | perInch: {{ $perInch }} cm | Units:
                                {{ $perInch > 0 && $totalDimension > 0 ? number_format($totalDimension / $perInch, 4) : '0' }}<br>
                                Additional: {{ number_format($additional, 2) }} | Total:
                                {{ number_format($totalPrice, 2) }}
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('shop.checkout') }}" class="primary-btn">Proceed to checkout</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shopping Cart Section End -->
<script>
    // ===================DETAILS PURCHASE SUMMARY ======================= //
    document.addEventListener('DOMContentLoaded', function() {
        const openButtons = document.querySelectorAll('.cart-details-open');
        openButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const modal = document.getElementById('CartDetailsModal-' + productId);
                if (modal) {
                    modal.style.display = 'block';
                }
            });
        });
        const closeButtons = document.querySelectorAll('.purchase-modalclose');
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modal = this.closest('.modal');
                if (modal) {
                    modal.style.display = 'none';
                }
            });
        });
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        });
    });
</script>
<script>
    // ===================REMOVE CART=================== //
    document.addEventListener('DOMContentLoaded', function() {
        const openButtons = document.querySelectorAll('.removeCart');
        openButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const modal = document.getElementById('RemoveCartModal-' + productId);
                if (modal) {
                    modal.style.display = 'block';
                }
            });
        });
        const closeButtons = document.querySelectorAll('.purchase-modalclose');
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modal = this.closest('.modal');
                if (modal) {
                    modal.style.display = 'none';
                }
            });
        });
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        });
    });
</script>
