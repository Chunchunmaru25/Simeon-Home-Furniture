<?php
use App\Models\Cart;
use App\Models\Wishlist;
$user_id = null;

$user = Auth::user();
if ($user) {
    $user_id = $user->getRawOriginal('user_id');
}
$carts = Cart::where('user_id', $user_id)->get();

$cartCount = Cart::where('user_id', $user_id)->distinct('cart_number')->count('cart_number');

$wishlists = Wishlist::where('user_id', $user_id)->get();

$wishlistCount = Wishlist::where('user_id', $user_id)->count('product_id');
?>
<!-- Icon Mobile -->
<div class="wrap-icon-header flex-w flex-r-m m-r-15">
    {{-- SEARCH MOBILE LOGO --}}
    <div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 js-show-modal-search">
        <i class="zmdi zmdi-search"></i>
    </div>

    {{-- CART MOBILE LOGO --}}
    @auth
        <a href="#"
            class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 {{ $cartCount > 0 ? 'icon-header-noti' : '' }}  js-show-cart"
            data-notify="{{ $cartCount }}">
            <i class="zmdi zmdi-shopping-cart"></i>
        </a>
    @else
        <a href="#" class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 js-show-cart">
            <i class="zmdi zmdi-shopping-cart"></i>
        </a>
    @endauth

    {{-- FAVORITE MOBILE LOGO --}}
    @auth
        <a href="{{ route('MyAccount.wishlist') }}"
            class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 {{ $wishlistCount > 0 ? 'icon-header-noti' : '' }} "
            data-notify="{{ $wishlistCount }}">
            <i class="zmdi zmdi-favorite-outline"></i>
        </a>
    @else
        <button class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 js-show-wishlist">
            <i class="zmdi zmdi-favorite-outline"></i>
        </button>
    @endauth
</div>

<!-- Button show menu -->
<div class="btn-show-menu-mobile hamburger hamburger--squeeze">
    <span class="hamburger-box">
        <span class="hamburger-inner"></span>
    </span>
</div>
