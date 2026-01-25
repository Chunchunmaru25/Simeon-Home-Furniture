<!-- Header -->
<header>
    <!-- Header desktop -->
    <div class="container-menu-desktop">
        <!-- Topbar -->
        <div class="top-bar">
            <div class="content-topbar flex-sb-m h-full container">
                <div class="left-top-bar">
                    Enjoy Free Shipping on Orders Over ₱20,000
                </div>

                <div class="right-top-bar flex-w h-full">
                    <a href="#" class="flex-c-m trans-04 p-lr-25">
                        Help & FAQs
                    </a>

                    @auth
                        <a href="{{ route('MyAccount.index') }}" class="flex-c-m trans-04 p-lr-25" style="cursor: pointer;">
                            My Account
                        </a>
                    @else
                        <a class="js-my-account flex-c-m trans-04 p-lr-25" style="cursor: pointer;">
                            My Account
                        </a>
                    @endauth

                    <a href="#" class="flex-c-m trans-04 p-lr-25">
                        EN
                    </a>

                    <a href="#" class="flex-c-m trans-04 p-lr-25">
                        USD
                    </a>

                    @auth
                        <a href="{{ route('logout') }}" class="flex-c-m trans-04 p-lr-25">
                            Logout
                        </a>
                    @endauth

                </div>
            </div>
        </div>

        <div class="wrap-menu-desktop">
            <nav class="limiter-menu-desktop container">

                <!-- Logo desktop -->
                <a href="" class="logo">
                    {{-- <img src="{{ asset('images/main/logo.png') }}" alt=""> --}}
                    <h1>{{ env('APP_NAME') }}</h1>
                    <span>{{ env('APP_BUS') }} {{ env('APP_DEP') }}</span>
                </a>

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

                        <li
                            class="{{ in_array($currentRoute, ['shop/details', 'shop/cart', 'shop/checkout']) ? 'active-menu' : '' }}">
                            <a href="">Pages</a>
                            <ul class="sub-menu">
                                <li class="label1 {{ $currentRoute === 'shop/details' ? 'active-menu' : '' }}"
                                    data-label1="hot">
                                    <a href="{{ route('shop.details') }}">Shop Details</a>
                                </li>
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



                <!-- Icon header -->
                <div class="wrap-icon-header flex-w flex-r-m">
                    <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-modal-search">
                        <i class="zmdi zmdi-search"></i>
                    </div>

                    @auth
                        <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart"
                            data-notify="2">
                            <i class="zmdi zmdi-shopping-cart"></i>
                        </div>
                    @else
                        <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-cart">
                            <i class="zmdi zmdi-shopping-cart"></i>
                        </div>
                    @endauth

                    @auth
                        <a href="#"
                            class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti"
                            data-notify="0">
                            <i class="zmdi zmdi-favorite-outline"></i>
                        </a>
                    @else
                        <a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11">
                            <i class="zmdi zmdi-favorite-outline"></i>
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </div>




    <!-- Header Mobile -->
    <div class="wrap-header-mobile">
        <!-- Logo moblie -->
        <a href="" class="logo-mobile">
            {{-- <img src="{{ asset('images/main/logo.png') }}" alt=""> --}}
            <h1>{{ env('APP_NAME') }}</h1>
            <span>{{ env('APP_BUS') }} {{ env('APP_DEP') }}</span>
        </a>


        <!-- Icon header -->
        <div class="wrap-icon-header flex-w flex-r-m m-r-15">
            <div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 js-show-modal-search">
                <i class="zmdi zmdi-search"></i>
            </div>

            <a href="#" class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti js-show-cart"
                data-notify="2">
                <i class="zmdi zmdi-shopping-cart"></i>
            </a>


            <a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti"
                data-notify="0">
                <i class="zmdi zmdi-favorite-outline"></i>
            </a>
        </div>

        <!-- Button show menu -->
        <div class="btn-show-menu-mobile hamburger hamburger--squeeze">
            <span class="hamburger-box">
                <span class="hamburger-inner"></span>
            </span>
        </div>
    </div>


    <!-- Menu Mobile -->
    <div class="menu-mobile">
        <ul class="topbar-mobile">
            <li>
                <div class="left-top-bar">
                    Free shipping for standard order over 1 Million
                    <a href="{{ route('error.404') }}">gaga</a>
                </div>
            </li>

            <li>
                <div class="right-top-bar flex-w h-full">
                    <a href="#" class="flex-c-m p-lr-10 trans-04">
                        Help & FAQs
                    </a>

                    @auth
                        <a href="{{ route('MyAccount.index') }}" class="flex-c-m trans-04 p-lr-25"
                            style="cursor: pointer;">
                            My Account
                        </a>
                    @else
                        <a class="js-my-account flex-c-m trans-04 p-lr-25" style="cursor: pointer;">
                            My Account
                        </a>
                    @endauth

                    <a href="#" class="flex-c-m p-lr-10 trans-04">
                        EN
                    </a>

                    <a href="#" class="flex-c-m p-lr-10 trans-04">
                        USD
                    </a>

                    @auth
                        <a href="{{ route('logout') }}" class="flex-c-m trans-04 p-lr-25">
                            Logout
                        </a>
                    @endauth

                </div>
            </li>
        </ul>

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


            <li>
                <a href="">Pages</a>
                <ul class="sub-menu-m">
                    <li> <a href="{{ route('shop.details') }}">Shop Details</a>
                    </li>
                    <li><a href="{{ route('shop.cart') }}">Shop Cart</a>
                    </li>
                    <li><a href="{{ route('shop.checkout') }}">Check out</a>
                    </li>
                </ul>
                <span class="arrow-main-menu-m">
                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                </span>
            </li>
        </ul>
    </div>



    <!-- Modal Search -->
    <div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
        <div class="container-search-header">
            <button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
                <img src="{{ asset('cozastore-master/images/icons/icon-close2.png') }}" alt="CLOSE">
            </button>

            <form class="wrap-search-header flex-w p-l-15">
                <button class="flex-c-m trans-04">
                    <i class="zmdi zmdi-search"></i>
                </button>
                <input class="plh3" type="text" name="search" placeholder="Search...">
            </form>
            <h5 class="cat-list-title">Browse Categories</h5>

            <ul class="cat-list">
                <li class="cat-list-item">
                    <a href="#" title="Jackets">Jackets</a>
                </li>
                <li class="cat-list-item">
                    <a href="#" title="T-shirts">T-shirts</a>
                </li>
                <li class="cat-list-item">
                    <a href="#" title="Handbags">Handbags</a>
                </li>
                <li class="cat-list-item">
                    <a href="#" title="Accessories">Accessories</a>
                </li>
                <li class="cat-list-item">
                    <a href="#" title="Cosmetics">Cosmetics</a>
                </li>
                <li class="cat-list-item">
                    <a href="#" title="Dresses">Dresses</a>
                </li>
                <li class="cat-list-item">
                    <a href="#" title="Jumpsuits">Jumpsuits</a>
                </li>
            </ul>
        </div>
    </div>
</header>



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
                <li class="header-cart-item flex-w flex-t m-b-12">
                    <div class="header-cart-item-img">
                        <img src="{{ asset('images/assets/banner-sofa.jpg') }}" alt="IMG">
                    </div>

                    <div class="header-cart-item-txt p-t-8">
                        <a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
                            White Shirt Pleat
                        </a>

                        <span class="header-cart-item-info">
                            1 x $19.00
                        </span>
                    </div>
                </li>

                <li class="header-cart-item flex-w flex-t m-b-12">
                    <div class="header-cart-item-img">
                        <img src="{{ asset('images/assets/banner-sofa.jpg') }}" alt="IMG">
                    </div>

                    <div class="header-cart-item-txt p-t-8">
                        <a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
                            Converse All Star
                        </a>

                        <span class="header-cart-item-info">
                            1 x $39.00
                        </span>
                    </div>
                </li>

                <li class="header-cart-item flex-w flex-t m-b-12">
                    <div class="header-cart-item-img">
                        <img src="{{ asset('images/assets/banner-sofa.jpg') }}" alt="IMG">
                    </div>

                    <div class="header-cart-item-txt p-t-8">
                        <a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
                            Nixon Porter Leather
                        </a>

                        <span class="header-cart-item-info">
                            1 x $17.00
                        </span>
                    </div>
                </li>
            </ul>

            <div class="w-full">
                <div class="header-cart-total w-full p-tb-40">
                    Total: $75.00
                </div>

                <div class="header-cart-buttons flex-w w-full">
                    <a href="shoping-cart.html"
                        class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-r-8 m-b-10">
                        View Cart
                    </a>

                    <a href="shoping-cart.html"
                        class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-b-10">
                        Check Out
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('cozastore-master/js/main.js') }}"></script>
