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
                                    <input type="text">
                                </div>
                            </div>
                            {{-- LASTNAME --}}
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Last Name<span>*</span></p>
                                    <input type="text">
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
                                <li>01. Wooden Bed Frame <span>&#x20B1; 7,500.00</span></li>
                                <li>02. Modern Dining Table <span>&#x20B1; 5,200.00</span></li>
                                <li>03. Fabric Sofa Set <span>&#x20B1; 8,900.00</span></li>
                                <li>04. Office Chair <span>&#x20B1; 2,800.00</span></li>
                                <li>05. Wardrobe Cabinet <span>&#x20B1; 6,300.00</span></li>
                            </ul>
                            <ul class="checkout__total__all">
                                <li>Subtotal <span>&#x20B1;750.99</span></li>
                                <li>Total <span>&#x20B1;750.99</span></li>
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
                            <button type="submit" class="site-btn">PLACE ORDER</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Checkout Section End -->
