<link rel="stylesheet" href="{{ asset('css/client/shop-checkout.css') }}">
<?php
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Inventory;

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
@php
    $defaultAddress = App\Models\DeliveryAddress::where('user_id', $user_id)->where('default', true)->first();
@endphp
<!-- Checkout Section Begin -->
<section class="checkout spad">
    <div class="container">
        <div class="checkout__form">
            <form id="PlaceOrder" action="{{ route('shop.PlaceOrder') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-8 col-md-6">
                        <h6 class="coupon__code"><span class="icon_tag_alt"></span> Have a coupon? <a
                                href="#">Click
                                here</a> to enter your code</h6>

                        <!-- Collapsible Delivery Details -->
                        <h6 class="checkout__title">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#deliveryDetails" aria-expanded="true" aria-controls="deliveryDetails">
                                Delivery Details
                            </button>
                        </h6>
                        <div id="deliveryDetails" class="collapse show">
                            <div class="row">
                                {{-- FIRSTNAME --}}
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Fist Name<span>*</span></p>
                                        <input type="text" name="firstname" value="{{ $defaultAddress->firstname }}"
                                            required readonly>
                                    </div>
                                </div>
                                {{-- LASTNAME --}}
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Last Name<span>*</span></p>
                                        <input type="text" name="lastname" value="{{ $defaultAddress->lastname }}"
                                            required readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                {{-- CONTACT --}}
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Phone<span>*</span></p>
                                        <input type="text" name="fullPhone" value="{{ $defaultAddress->phone }}"
                                            required readonly>
                                    </div>
                                </div>
                                {{-- EMAIL --}}
                                <div class="col-lg-6">
                                    <div class="checkout__input">
                                        <p>Email<span>*</span></p>
                                        <input type="text" value="{{ $defaultAddress->email }}" name="email"
                                            required readonly>
                                    </div>
                                </div>
                            </div>
                            <style>
                                .checkout__input select {
                                    padding: 10px 12px;
                                    border: 1px solid #ccc;
                                    font-size: 14px;
                                    color: #ccc;
                                    background-color: #fff;
                                    transition: border-color 0.3s, box-shadow 0.3s;
                                    appearance: none;
                                    -moz-appearance: none;
                                    -webkit-appearance: none;
                                    width: 100%;
                                }

                                .checkout__input select option {
                                    color: #000;
                                }
                            </style>
                            {{-- REGION --}}
                            <div class="checkout__input">
                                <label for="state">State (Region)<span>*</span></label>
                                <select id="state" name="region" required>
                                    <option value="{{ $defaultAddress->region }}" selected readonly>
                                        {{ $defaultAddress->region }}
                                    </option>
                                </select>
                            </div>
                            {{-- PROVINCE --}}
                            <div class="checkout__input">
                                <label for="city">City (Province)<span>*</span></label>
                                <select id="city" name="city" required>
                                    <option value="{{ $defaultAddress->province }}" selected readonly>
                                        {{ $defaultAddress->province }}
                                </select>
                            </div>
                            {{-- CITY --}}
                            <div class="checkout__input">
                                <label for="municipality">Municipality<span>*</span></label>
                                <select id="municipality" name="municipality" required>
                                    <option value="{{ $defaultAddress->municipality }}" selected readonly>
                                        {{ $defaultAddress->municipality }}
                                </select>
                            </div>
                            {{-- BARANGAY --}}
                            <div class="checkout__input">
                                <label for="barangay">Barangay<span>*</span></label>
                                <select id="barangay" name="barangay" required>
                                    <option value="{{ $defaultAddress->barangay }}" selected readonly>
                                        {{ $defaultAddress->barangay }}
                                </select>
                            </div>
                            {{-- POSTCODE / ZIP --}}
                            <div class="checkout__input">
                                <p>Postal<span>*</span></p>
                                <input type="text" name="postal" value="{{ $defaultAddress->postal }}" required
                                    readonly maxlength="10" pattern="\d{1,10}">
                            </div>
                            {{-- STREET NAME, BUILDING, HOUSE NO. --}}
                            <div class="checkout__input">
                                <p>Street name, Building, House No.<span>*</span></p>
                                <input type="text" value="{{ $defaultAddress->address }}" name="address" required
                                    readonly>
                            </div>
                            <div class="checkout__input__checkbox">
                                <label for="diff-acc">
                                    Note about your order, e.g, special note for delivery
                                    <input type="checkbox" id="diff-acc">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <div class="checkout__input">
                                <p>Order notes</p>
                                <input type="text"
                                    placeholder="Notes about your order, e.g. special notes for delivery."
                                    name="OrderNotes" required>
                            </div>
                        </div>

                        <!-- Collapsible Billing Details -->
                        <h6 class="checkout__title">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#billingDetails" aria-expanded="true" aria-controls="billingDetails">
                                Billing Details
                            </button>
                        </h6>
                        <div id="billingDetails" class="collapse show">
                            @include('users_customers\components\shop-checkout\paymentMethod')
                        </div>

                        <h6 class="checkout__title">
                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                data-target="#eRecieptDetails" aria-expanded="true" aria-controls="eRecieptDetails">
                                Request E-Invoice
                            </button>
                        </h6>
                        <div id="eRecieptDetails" class="collapse remove">
                            @include('users_customers\components\shop-checkout\eReceipt')
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="cart__discount">
                            <h6>Discount codes</h6>
                            <div class="discount-row">
                                <input type="text" name="discountCode" placeholder="Coupon code">
                                <button type="submit">Apply</button>
                            </div>
                        </div>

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

                                        $cartNumbers = Cart::groupBy('cart_number')->pluck('cart_number');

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
                                    <li><input type="hidden" name="cartNumber[]" value="{{ $cart->cart_number }}">
                                    </li>
                                @endforeach
                            </ul>
                            <ul class="checkout__total__all">
                                <li>Subtotal <span>&#x20B1; {{ number_format($subtotal, 2) }}</span></li>
                                <li>Additional Costs <span>&#x20B1; {{ number_format($totalAdditional, 2) }}</span>
                                </li>
                                <li>Total <span>&#x20B1; {{ number_format($totalBill, 2) }}</span></li>

                                <input type="hidden" name="subtotal" value="{{ $subtotal }}">
                                <input type="hidden" name="additionalCost" value="{{ $totalAdditional }}">
                                <input type="hidden" name="totalBill" value="{{ $totalBill }}">
                            </ul>
                            {{-- <div class="checkout__input__checkbox">
                                <label for="acc-or">
                                    Create an account?
                                    <input type="checkbox" id="acc-or">
                                    <span class="checkmark"></span>
                                </label>
                            </div> --}}
                            <p>Lorem ipsum dolor sit amet, consectetur adip elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua.</p>
                            <button class="cart-button" id="submitOrder" type="button" modal="modalyarn">
                                <span class="add-to-cart">PLACE ORDER</span> <span class="added">added
                                </span>
                                <i class="fa fa-circle-thin"></i>
                                <i class="fa fa-check"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<script src="{{ asset('js/user/shop-checkout.js') }}"></script>
<script src="{{ asset('js/CountryState.js') }}"></script>
<script>
    document.getElementById('submitOrder').addEventListener('click', async function() {
        console.log('Submit button clicked');

        const form = document.getElementById('PlaceOrder');
        const paymentMethod = document.getElementById('payment-method-input').value;

        console.log('Payment method:', paymentMethod);

        if (!paymentMethod) {
            alert('Please select and confirm a payment method.');
            return;
        }

        if (!form.checkValidity()) {
            console.log('Form is invalid');
            form.reportValidity();
            return;
        }


        const formData = new FormData(form);

        try {
            // 4️⃣ Send async request
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                const submitOrder = document.getElementById('submitOrder');
                submitOrder.classList.add('clicked');
                setTimeout(() => {
                    location.href = '/shop';
                }, 3200);

                setTimeout(() => {
                    submitOrder.classList.remove('clicked');
                }, 3250);
            } else {
                alert('Error: ' + (result.message || 'Something went wrong'));
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred while submitting the order.');
        }
    });
</script>
