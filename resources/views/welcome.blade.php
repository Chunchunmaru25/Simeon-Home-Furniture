<!DOCTYPE html>
<html lang="en">

<head>
    <title>@include('layouts.client_info.bussname') - @include('layouts.client_info.hashtag')</title>
    <link rel="icon" href="{{ asset('images/main/logo.png') }}" type="image/png">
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
    {{-- <a href="html/slf" class="track-behavior"
        data-product="eyJpdiI6IjE2Vk9DdmVMQW1VTWIxVFhTV204YWc9PSIsInZhbHVlIjoiTkE2Q3dGUGM5YjVaU0ViSHBIbUZnUT09IiwibWFjIjoiNDBhMDFlZWY5Y2QzOGFjY2QwNjE5YTI5YTJkOTAxZGJiNjUwZWMyODE1Yjg1YzM4OWM2N2UyZGUxOWU3YTNjNiIsInRhZyI6IiJ9"
        data-action="clicked">
        Share Product
    </a> --}}
    <script>
        window.APP = {
            guestUserId: "{{ request()->cookie('guest_user_id') ?? '' }}"
        };
    </script>
    {{-- <a href="" class="track-behavior"
        data-product="eyJpdiI6ImRiUDJNYjBhaEJzZDR6MnhCVEtIa3c9PSIsInZhbHVlIjoiOWp4Sk5qa2w4WVVwVEdmbkV1alFsUT09IiwibWFjIjoiMDIwYjcxOTZlZmJkMDIwMzYxOGUxZjJhOWM4MzY4ZjI1ZTU5OTU4NWU0NmY5ZmUxOWE5MDRhZmViOWQ1MjZkNiIsInRhZyI6IiJ9"
        data-action="click" data-weight="0.5">
        Share Product
    </a> --}}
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

</html>
