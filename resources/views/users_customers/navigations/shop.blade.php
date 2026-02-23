<!DOCTYPE html>
<html lang="en">

<head>
    <title>Shop Products</title>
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
    {{-- <a href="html/slf" class="track-behavior"
        data-product="eyJpdiI6IjRtb2FYa3hYNVJvbi9KcEJ3RW42c2c9PSIsInZhbHVlIjoiV21YZ2JvQ09aTWI1UWR2cXlIWXY3QT09IiwibWFjIjoiMzkwYzEwMWY0NTRhZWNjYTUxM2NlZGVjNjZkZDRiYTBmOGU0NmFlYTkwNTc2ZDM4N2FkMzAzYjAyOWM1ZDhiZiIsInRhZyI6IiJ9"
        data-action="like">
        Share Product
    </a> --}}
    @include('layouts.additional-sessions')

    @include('layouts.header')

    @include('users_customers.contents.shop-contents');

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
<!-- Page Preloder -->
{{-- <div id="preloder">
        <div class="loader"></div>
    </div> --}}

<!-- Page Scroll to Top -->
{{-- <div id="backToTop">
        ↑
    </div> --}}
