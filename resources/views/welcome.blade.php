<!DOCTYPE html>
<html lang="en">

<head>
    <title>@include('layouts.client_info.bussname') - @include('layouts.client_info.hashtag')</title>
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
    <div class="first">
        <a href="/productA" class="track-behavior"
            data-product="eyJpdiI6IlNGWlFQR3pDNmFGSDZlQjRLL0ZlUFE9PSIsInZhbHVlIjoidHl6QTgwd09KamxkUzdqNis1SEJxZz09IiwibWFjIjoiODk5Njg5YWJhMjFmMWNhYjllOTZiN2Y0YWVmOTJjMjkwNzBiM2ViZjk3MWRkNWY4OTY4ZDFjMDBmYjM5NjE0ZSIsInRhZyI6IiJ9"
            data-action="add-to-favorite" data-weight="1">Product
            A</a>
    </div>
    @include('layouts.additional-sessions')

    <!-- Page Preloder -->
    {{-- <div id="preloder">
        <div class="loader"></div>
    </div> --}}

    <!-- Page Scroll to Top -->
    <div id="backToTop">
        ↑
    </div>

    @include('layouts.header')

    @include('users_customers.contents.index');

    @include('layouts.footer')

    @include('layouts.additional-layouts')

    @include('layouts.js')
</body>
<script src="{{ asset('js\admin\cookie.js') }}"></script>

</html>
