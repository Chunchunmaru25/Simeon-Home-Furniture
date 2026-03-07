<!-- Menu mobile -->
@php
    $currentRoute = request()->path();
@endphp
<ul class="main-menu-m">
    <li class="{{ $currentRoute === '/' ? 'active-menu' : '' }}">
        <a href="{{ url('/') }}">Home</a>
    </li>

    <li class="{{ $currentRoute === 'shop' ? 'active-menu' : '' }}">
        <a href="{{ route('shop.index') }}">Shop</a>
    </li>

    <li class="{{ $currentRoute === 'features' ? 'active-menu' : '' }}">
        <a href="shoping-cart.html" class="label1 rs1" data-label1="hot">Features</a>
    </li>

    <li class="{{ $currentRoute === 'Blog' ? 'active-menu' : '' }}">
        <a href="">Blog</a>
    </li>

    <li class="{{ $currentRoute === 'About' ? 'active-menu' : '' }}">
        <a href="">About</a>
    </li>

    <li class="{{ $currentRoute === 'Contact' ? 'active-menu' : '' }}">
        <a href="">Contact</a>
    </li>


    <li class="{{ in_array($currentRoute, ['shop/details', 'shop/cart', 'shop/checkout']) ? 'active-menu' : '' }}">
        <a href="">Pages</a>

        <ul class="sub-menu-m">
            {{-- <li class="{{ $currentRoute === 'shop/details' ? 'active-menu' : '' }}">
                <a href="{{ route('shop.details') }}">Shop Details</a>
            </li> --}}

            <li class="{{ $currentRoute === 'shop/cart' ? 'active-menu' : '' }}">
                <a href="{{ route('shop.cart') }}">Shop Cart</a>
            </li>

            <li class="{{ $currentRoute === 'shop/checkout' ? 'active-menu' : '' }}">
                <a href="{{ route('shop.checkout') }}">Check out</a>
            </li>
        </ul>

        <span class="arrow-main-menu-m">
            <i class="fa fa-angle-right" aria-hidden="true"></i>
        </span>
    </li>

</ul>
