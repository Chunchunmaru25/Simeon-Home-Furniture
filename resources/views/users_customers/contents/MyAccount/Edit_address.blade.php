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


        <!--Edit_ADDRESS-->
        <div class="col-lg-8">
          <div class="edit-address-wrapper">

            <h2 class="page-title">Edit address</h2>

            @php
            $address = $address ?? (object)[
            'full_name' => 'Jeromealavaga',
            'phone' => '9452397169',
            'province' => 'Laguna',
            'city' => 'Cabuyao',
            'barangay' => 'NUNGAN',
            'address' => 'Southville 1 blk 27 lot 30'
            ];
            @endphp

            <form action="#" method="POST">
              @csrf
              @method('PUT')

              <div class="form-grid">

                <!-- FULL NAME -->
                <div class="form-group">
                  <label>Full name</label>
                  <input type="text"
                    name="full_name"
                    value="{{ old('full_name', $address->full_name ?? '') }}">
                </div>

                <!-- PHONE -->
                <div class="form-group">
                  <label>Phone number</label>
                  <div class="phone-wrapper">
                    <span class="phone-prefix">PH (+63)</span>
                    <input type="text"
                      name="phone"
                      value="{{ old('phone', $address->phone ?? '') }}">
                  </div>
                  <small>Used for order updates and delivery contact</small>
                </div>

                <!-- PROVINCE -->
                <div class="form-group">
                  <label>Province</label>
                  <input type="text"
                    name="province"
                    value="{{ old('province', $address->province ?? '') }}">
                </div>

                <!-- CITY -->
                <div class="form-group">
                  <label>City</label>
                  <input type="text"
                    name="city"
                    value="{{ old('city', $address->city ?? '') }}">
                </div>

                <!-- BARANGAY -->
                <div class="form-group">
                  <label>Barangay</label>
                  <input type="text"
                    name="barangay"
                    value="{{ old('barangay', $address->barangay ?? '') }}">
                </div>

                <!-- ADDRESS -->
                <div class="form-group full-width">
                  <label>Address</label>
                  <input type="text"
                    name="address"
                    value="{{ old('address', $address->address ?? '') }}">
                </div>

              </div>

              <div class="form-actions">
                <button type="submit" class="btn-save">Save</button>
                <a href="#" class="btn-cancel">Cancel</a>
              </div>

            </form>

          </div>
        </div>




      </div>
    </div>
  </section>


  <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
  <link rel="stylesheet" href="{{ asset('myacc/Myaccount/Edit_Address.css') }}">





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