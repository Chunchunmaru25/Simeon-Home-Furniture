<!-- Menu desktop -->
@php
    $currentRoute = request()->path();
@endphp

<div class="menu-desktop">
    <ul class="main-menu">
        <li class="{{ $currentRoute === '/' ? 'active-menu' : '' }}">
            <a href="{{ url('/') }}">Home</a>
        </li>

        <li class="{{ $currentRoute === 'shop' ? 'active-menu' : '' }}">
            <a href="{{ route('shop.index') }}">Shop</a>
        </li>

        <li class="label1 {{ $currentRoute === 'features' ? 'active-menu' : '' }}" data-label1="hot">
            <a href="">Features</a>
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
            <ul class="sub-menu">
                {{-- <li class="label1 {{ $currentRoute === 'shop/details' ? 'active-menu' : '' }}" data-label1="hot">
                    <a href="{{ route('shop.details') }}">Shop Details</a>
                </li> --}}
                <li class="{{ $currentRoute === 'shop/cart' ? 'active-menu' : '' }}">
                    <a href="{{ route('shop.cart') }}">Shop Cart</a>
                </li>
                <li class="{{ $currentRoute === 'shop/checkout' ? 'active-menu' : '' }}">
                    <a href="{{ route('shop.checkout') }}">Check out</a>
                </li>
            </ul>
        </li>
    </ul>
</div>
