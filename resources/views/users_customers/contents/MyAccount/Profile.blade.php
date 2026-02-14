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



                <!-- PROFILE DETAILS CONTENT -->
                <div class="col-lg-9 col-md-8">
                    <div class="profile-card">

                        <div class="profile-header">
                            <div>
                                <h4>Profile Details</h4>
                                <p>Personal information</p>
                            </div>

                            <a href="{{ route('MyAccount.profile.edit') }}" class="edit-profile-btn">
                                <i class="fa fa-pen"></i> Edit
                            </a>
                        </div>

                        <div class="profile-body">
                            <div class="profile-group">
                                <label>First Name</label>
                                <p>{{ $user->first_name ?? 'Jerome' }}</p>
                            </div>

                            <div class="profile-group">
                                <label>Email Address</label>
                                <p>{{ $user->email ?? 'jerome@email.com' }}</p>
                            </div>

                            <div class="profile-group">
                                <label>Last Name</label>
                                <p>{{ $user->last_name ?? 'Olaviaga' }}</p>
                            </div>

                            <div class="profile-group">
                                <label>Mobile Number</label>
                                <p>{{ $user->mobile ?? '09452397169' }}</p>
                            </div>

                            <div class="profile-group">
                                <label>Gender</label>
                                <p>{{ $user->gender ?? 'Male' }}</p>
                            </div>
                        </div>

                    </div>
                </div>



            </div>
        </div>
    </section>
  

    <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
    <link rel="stylesheet" href="{{ asset('myacc/Myaccount/Profile.css') }}">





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