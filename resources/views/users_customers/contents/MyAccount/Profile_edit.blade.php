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

                <!-- RIGHT CONTENT -->
                <div class="col-lg-9 col-md-8">
                    <div class="edit-profile-wrapper">

                        <div class="edit-profile-card">
                            <div class="edit-header">
                                <h4>Edit Profile</h4>
                                <p>Update your personal information</p>
                            </div>
                            @php
                                $userId = Auth::user()->getRawOriginal('user_id');
                                $client = App\Models\Client::where('client_id', $userId)->first();
                            @endphp
                            <form action="{{ route('Update.UpdateProfile') }}" method="POST" class="edit-profile-form">
                                @csrf

                                <div class="form-grid">

                                    <!-- FIRST NAME -->
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" name="firstname" value="{{ Auth::user()->firstname }}"
                                            placeholder="Enter first name">
                                    </div>

                                    <!-- MIDDLE NAME -->
                                    <div class="form-group">
                                        <label>Middle Name</label>
                                        <input type="text" name="middlename" value="{{ Auth::user()->middlename }}"
                                            placeholder="Enter middle name">
                                    </div>

                                    <!-- LAST NAME -->
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" name="lastname" value="{{ Auth::user()->lastname }}"
                                            placeholder="Enter last name">
                                    </div>

                                    <!-- EMAIL -->
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input disabled type="email" name="email" value="{{ Auth::user()->email }}"
                                            placeholder="Enter email">
                                    </div>

                                    <!-- MOBILE -->
                                    <div class="form-group">
                                        <select id="ph-country" style="width: 100%; height: 100%; margin-right: 10px;"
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

                                            countrySelect.addEventListener('change', () => {
                                                phoneInput.disabled = !countrySelect.value;
                                                updateFullPhone();
                                            });

                                            phoneInput.addEventListener('input', updateFullPhone);
                                        </script>
                                        <script src="{{ asset('js/PhoneState.js') }}"></script>
                                    </div>

                                    <!-- GENDER -->
                                    <div class="form-group full-width">
                                        <label>Gender</label>
                                        <select name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ $client->gender == 'male' ? 'selected' : '' }}>
                                                Male
                                            </option>
                                            <option value="female" {{ $client->gender == 'female' ? 'selected' : '' }}>
                                                Female
                                            </option>
                                        </select>
                                    </div>

                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-save">Save Changes</button>
                                    <a href="javascript:history.back()" class="btn-cancel">Back</a>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </section>


    <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
    <link rel="stylesheet" href="{{ asset('myacc/Myaccount/Edit_Profile.css') }}">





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
