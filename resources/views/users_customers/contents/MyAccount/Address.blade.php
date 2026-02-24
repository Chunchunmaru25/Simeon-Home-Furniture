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


                <!--ADDRESS-->
                <div class="col-lg-8">
                    <div class="address-wrapper">

                        <div class="address-header">
                            <div>
                                <h2>Addresses</h2>
                                <p>Manage your saved addresses for quick and easy checkout experience</p>
                            </div>

                            <button class="btn-add-address">
                                <a href="{{ route('MyAccount.addresses.Add_address') }}" class="btn-add-address">+ Add
                                    delivery address</a>
                            </button>
                        </div>
                        @php
                            $user = Auth::user();
                            $user_id = $user->getRawOriginal('user_id');
                            $addresses = App\Models\DeliveryAddress::where('user_id', $user_id)->get();
                        @endphp
                        @forelse ($addresses as $address)
                            <div class="address-card {{ $address->default ? 'active' : '' }}">

                                <div class="address-top">
                                    <div class="address-info">
                                        <h5>{{ $address->firstname }} {{ $address->lastname }} </h5>
                                        {{ $address->address }}
                                        <p>
                                            {{ $address->region }},<br>
                                            {{ $address->province }}, <br>
                                            {{ $address->municipality }},<br>
                                            {{ $address->barangay }},<br>
                                            {{ $address->postal }}
                                            <br><br>
                                            {{ $address->phone }}
                                        </p>
                                    </div>



                                    <div class="address-actions">

                                        <button class="icon-btn">
                                            <a href="{{ route('MyAccount.addresses.Edit_address') }}"
                                                class="icon-btn">✏️</a>
                                        </button>

                                        <button class="icon-btn">✕</button>
                                    </div>
                                </div>

                                <div class="address-bottom">
                                    <form action="{{ route('MyAccount.setDefault', ['id' => encrypt($address->id)]) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <label class="default-option">
                                            <input type="radio" name="default_address" onchange="this.form.submit()"
                                                @checked($address->default)>
                                            <span>
                                                {{ $address->default ? 'Use as default address' : 'Set as default address' }}
                                            </span>
                                        </label>
                                    </form>
                                </div>

                            </div>
                        @empty
                            <div>
                                <p>No addresses found. Please add a delivery address to manage your orders effectively.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </div>


            </div>
        </div>
    </section>


    <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
    <link rel="stylesheet" href="{{ asset('myacc/Myaccount/Address.css') }}">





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
