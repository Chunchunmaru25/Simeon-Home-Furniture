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
                    {{-- Hi, {{ $user->first_name ?? 'User' }}! --}}
                </h5>
            </div>

            <button class="mobile-card-toggle" id="openAccountMenu">
                <img src="{{ asset('myacc/Sidebar.svg') }}" alt="menu">
            </button>

        </div>


        <div class="container">
            <div class="row g-4">

                @include('users_customers.contents.MyAccount.Sidebar')

                <div class="col-lg-8">
                    <div class="add-address-wrapper">

                        <h2 class="page-title">Cancel Order</h2>
                        <form action="{{ route('c_Order.UpdateOrder', [$id, $order_number, 'cancelled']) }}"
                            method="POST">
                            @csrf

                            <div class="form-grid">

                                <!-- FULL NAME -->
                                <div class="form-group">
                                    <label>ID <span style="color:red">*</span></label>
                                    <input type="text" name="id" value="{{ $id ?? old($id) }}"
                                        placeholder="Complete name of the person receiving the order" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Order #<span style="color:red">*</span></label>
                                    <input type="text" name="order_number"
                                        value="{{ $order_number ?? old($order_number) }}"
                                        placeholder="Complete name of the person receiving the order" readonly>
                                </div>

                                <!-- ADDRESS -->
                                <div class="form-group full-width">
                                    <label>Cancel Reason</label>
                                    <select name="reasonInput" id="reasonSelect" required>
                                        <option value="">Select a reason</option>
                                        <option value="ordered_by_mistake">Ordered by mistake</option>
                                        <option value="better_price">Found a better price elsewhere</option>
                                        <option value="late_delivery">Item will not arrive on time</option>
                                        <option value="out_of_stock">Product out of stock</option>
                                        <option value="changed_mind">Changed mind</option>
                                        <option value="high_shipping">Shipping cost too high</option>
                                        <option value="wrong_item">Wrong item selected</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                            </div>
                            <!-- BUTTONS -->
                            <div class="form-actions">
                                <button type="submit" class="btn-save">Submit</button>
                                <a href="javascript:history.back()" class="btn-cancel">Cancel</a>
                            </div>

                        </form>

                    </div>
                </div>



            </div>
        </div>
    </section>


    <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
    <link rel="stylesheet" href="{{ asset('myacc/Myaccount/Add_address.css') }}">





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
