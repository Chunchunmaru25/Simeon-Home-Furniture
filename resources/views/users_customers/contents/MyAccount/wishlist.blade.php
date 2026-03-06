<!DOCTYPE html>
<html lang="en">

<head>
    <title>@include('layouts.client_info.bussname') - Shopping Cart</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="author" content="TemplatesJungle">
    <meta name="keywords"
        content="furniture, home furniture, modern furniture, office furniture, bedroom furniture, living room furniture, dining sets, sofas, chairs, tables, cabinets, wardrobes, beds, outdoor furniture, custom furniture, interior design, home decor, furniture store, augmented reality furniture, 3D furniture view">
    <meta name="description"
        content="Shop premium furniture with modern designs for your living room, bedroom, and office. Explore sofas, tables, and chairs in 3D with augmented reality.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('layouts.css')
</head>


<body>
    @include('layouts.additional-sessions')

    @include('layouts.header')

    <section class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text breadcrumb-margin">
                        <h4>My Account</h4>
                        <div class="breadcrumb__links">
                            <a href="./index.html">Home</a>
                            <a href="./shop.html">Shop</a>
                            <span>My Account</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @php
        $wishlists = App\Models\Wishlist::where('user_id', Auth::user()->getRawOriginal('user_id'))->get();
    @endphp

    <section class="account-section py-2">
        <!-- MOBILE MENU BUTTON -->
        <div class="mobile-account-card d-lg-none">
            <div class="mobile-card-left">
                <h5>
                    Hi, {{ $user->first_name ?? 'User' }}!
                </h5>
            </div>
            <button class="mobile-card-toggle" id="openAccountMenu">
                <img src="{{ asset('myacc/Sidebar.svg') }}" alt="menu">
            </button>
        </div>

        <div class="container">
            <div class="row g-4">
                @include('users_customers.contents.MyAccount.Sidebar')

                <!-- WishList -->
                <div class="col-lg-9 col-md-12">
                    <div class="wishlist-wrapper">
                        <div class="wishlist-header">
                            <h2>My Wishlist</h2>
                        </div>

                        <div class="row g-3">
                            @forelse ($wishlists as $wishlist)
                                @php
                                    $product_details = App\Models\Product::where(
                                        'product_id',
                                        $wishlist->product_id,
                                    )->first();

                                    $inventory_details = App\Models\Inventory::where(
                                        'product_id',
                                        $wishlist->product_id,
                                    )->first();
                                @endphp
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                                    <div class="card">
                                        <div class="card-img">
                                            <img src="{{ asset('images/assets/inst-sofa2.jpg') }}" alt="">
                                        </div>
                                        <div class="card-info">
                                            <p class="text-title">{{ $product_details->name }}</p>
                                            <p class="text-body">{{ $product_details->description }}
                                            </p>
                                        </div>
                                        <div class="card-footer">
                                            <span
                                                class="text-title">{{ number_format($inventory_details->price) }}</span>
                                            <a href="{{ route('shop.details', ['product_id' => $wishlist->product_id]) }}"
                                                class="card-button">
                                                <svg width="64px" height="64px" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                        stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M9 6C9 4.34315 7.65685 3 6 3H4C2.34315 3 1 4.34315 1 6V8C1 9.65685 2.34315 11 4 11H6C7.65685 11 9 9.65685 9 8V6ZM7 6C7 5.44772 6.55228 5 6 5H4C3.44772 5 3 5.44772 3 6V8C3 8.55228 3.44772 9 4 9H6C6.55228 9 7 8.55228 7 8V6Z"
                                                            fill="#0F0F0F"></path>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M9 16C9 14.3431 7.65685 13 6 13H4C2.34315 13 1 14.3431 1 16V18C1 19.6569 2.34315 21 4 21H6C7.65685 21 9 19.6569 9 18V16ZM7 16C7 15.4477 6.55228 15 6 15H4C3.44772 15 3 15.4477 3 16V18C3 18.5523 3.44772 19 4 19H6C6.55228 19 7 18.5523 7 18V16Z"
                                                            fill="#0F0F0F"></path>
                                                        <path
                                                            d="M11 7C11 6.44772 11.4477 6 12 6H22C22.5523 6 23 6.44772 23 7C23 7.55228 22.5523 8 22 8H12C11.4477 8 11 7.55228 11 7Z"
                                                            fill="#0F0F0F"></path>
                                                        <path
                                                            d="M11 17C11 16.4477 11.4477 16 12 16H22C22.5523 16 23 16.4477 23 17C23 17.5523 22.5523 18 22 18H12C11.4477 18 11 17.5523 11 17Z"
                                                            fill="#0F0F0F"></path>
                                                    </g>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <span>No Wishlist</span>
                            @endforelse
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>


    <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
    <link rel="stylesheet" href="{{ asset('myacc/Myaccount/WishList.css') }}">





    <script>
        window.APP = {
            guestUserId: "{{ request()->cookie('guest_user_id') ?? '' }}"
        };
    </script>

    <script src="{{ asset('js/admin/cookie.js') }}"></script>

    @include('layouts.footer')

    @include('layouts.additional-layouts')

    @include('layouts.js')
</body>

</html>
