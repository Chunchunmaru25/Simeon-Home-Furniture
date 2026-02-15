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

                        <h2 class="page-title">Add delivery address</h2>

                        <form action="{{ route('Update.AddAddress') }}" method="POST">
                            @csrf

                            <div class="form-grid">

                                <!-- FULL NAME -->
                                <div class="form-group">
                                    <label>First Name <span style="color:red">*</span></label>
                                    <input type="text" name="firstname"
                                        value="{{ Auth::user()->firstname ?? old('firstname') }}"
                                        placeholder="Complete name of the person receiving the order">
                                </div>
                                <div class="form-group">
                                    <label>Last Name <span style="color:red">*</span></label>
                                    <input type="text" name="lastname"
                                        value="{{ Auth::user()->lastname ?? old('lastname') }}"
                                        placeholder="Complete name of the person receiving the order">
                                </div>

                                <!-- PHONE -->
                                <div class="form-group">
                                    <label>Phone number <span style="color:red">*</span> </label>
                                    <div style="display: flex;">
                                        <select id="ph-country" style="width: 18%; height: 100%; margin-right: 10px;"
                                            name="phoneCode" required>
                                            <option value="">-- Select Country --</option>
                                        </select>
                                        <input type="text" id="ph-number" name="phoneNumber"
                                            placeholder="Phone Number" style="flex: 1;" maxlength="10" disabled
                                            required>
                                        <input type="hidden" id="full-phone" name="fullPhone" required>
                                        <script>
                                            const countrySelect = document.getElementById('ph-country');
                                            const phoneInput = document.getElementById('ph-number');
                                            const fullPhone = document.getElementById('full-phone');

                                            function updateFullPhone() {
                                                const countryCode = countrySelect.value;
                                                const phoneNumber = phoneInput.value;

                                                if (countryCode && phoneNumber) {
                                                    fullPhone.value = countryCode + phoneNumber;
                                                } else {
                                                    fullPhone.value = '';
                                                }
                                            }

                                            // Enable phone input once country is selected
                                            countrySelect.addEventListener('change', () => {
                                                phoneInput.disabled = !countrySelect.value;
                                                updateFullPhone();
                                            });

                                            phoneInput.addEventListener('input', updateFullPhone);
                                        </script>
                                    </div>
                                    <script src="{{ asset('js/PhoneState.js') }}"></script>
                                    <small>Used for order updates and delivery contact</small>
                                </div>

                                <!-- EMAIL -->
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email"
                                        value="{{ Auth::user()->email ?? old('email') }}" placeholder="Type Email">
                                </div>

                                <!-- REGION -->
                                <div class="form-group">
                                    <label for="state">State (Region)<span>*</span></label>
                                    <select id="state" name="region" required>
                                        <option value="{{ old('region') }}">-- Select State (Region) --</option>
                                    </select>
                                </div>

                                <!-- PROVINCE -->
                                <div class="form-group">
                                    <label for="city">City (Province)<span>*</span></label>
                                    <select id="city" name="city" required>
                                        <option value="{{ old('city') }}">-- Select City (Province) --</option>
                                    </select>
                                </div>

                                <!-- CITY -->
                                <div class="form-group">
                                    <label>City</label>
                                    <select id="municipality" name="municipality" required>
                                        <option value="{{ old('municipality') }}">-- Select Municipality --</option>
                                    </select>
                                </div>

                                <!-- BARANGAY -->
                                <div class="form-group">
                                    <label>Barangay</label>
                                    <select id="barangay" name="barangay" required>
                                        <option value="{{ old('barangay') }}">-- Select Barangay --</option>
                                    </select>
                                </div>

                                <!-- ADDRESS -->
                                <div class="form-group full-width">
                                    <label>Postal</label>
                                    <input type="text" placeholder="Enter Postal" value="{{ old('postal') }}"
                                        name="postal" required maxlength="10" pattern="\d{1,10}">
                                </div>

                                <!-- ADDRESS -->
                                <div class="form-group full-width">
                                    <label>Address</label>
                                    <input type="text" name="address" value="{{ old('address') }}"
                                        placeholder="Street name and house number">
                                </div>
                                <script src="{{ asset('js/CountryState.js') }}"></script>
                            </div>
                            <!-- BUTTONS -->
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
