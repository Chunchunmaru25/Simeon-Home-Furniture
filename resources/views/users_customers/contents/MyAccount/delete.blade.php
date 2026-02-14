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


        <!--Delete Acoount-->
   <div class="col-lg-9 col-md-12">
  <div class="delete-account-wrapper">

    <h2 class="delete-title">Delete account</h2>

    <p class="delete-desc">
      Time to say goodbye? We miss you already! The following happens when you delete your account:
    </p>

    <ul class="delete-list">
      <li>You delete all personal information and your shopping lists.</li>
    </ul>

    <p class="delete-note">
      Remember that you are always welcome back!
    </p>

    <hr>

    <h4 class="password-label">Password</h4>
    <p class="password-sub">
      Confirm with your password to continue and delete your account.
    </p>

    <!-- FRONTEND SAFE FORM (NO ROUTE YET) -->
    <form action="#" method="POST">
      @csrf

      <div class="password-input">
        <input type="password" placeholder="Password">
        <span class="eye-toggle">👁</span>
      </div>

      <button type="submit" class="delete-account-btn">
        Delete account
      </button>
    </form>

  </div>
</div>



      </div>
    </div>
  </section>


  <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
  <link rel="stylesheet" href="{{ asset('myacc/Myaccount/Delete_Acc.css') }}">


<script>
document.querySelector('.eye-toggle').addEventListener('click', function () {
  const input = this.previousElementSibling;
  input.type = input.type === 'password' ? 'text' : 'password';
});
</script>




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