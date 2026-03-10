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
{{-- <a href="html/slf" class="track-behavior"
    data-product="eyJpdiI6IkNCeDRhdU1YQlJlYkdvSC9weXBObFE9PSIsInZhbHVlIjoiU2VITkZpVWxuZjNvSDZrUmtBRGVXUT09IiwibWFjIjoiZTUyYTUzZWYxODE4MTVjNDQ4ZjhjNWE1NmQ0YmIxYTc3MDQyZjU2OGRiYTIyNTEwNDVjYWY0YTFkYzEzOGE2NyIsInRhZyI6IiJ9"
    data-action="add-to-cart">
    Share Product
</a> --}}

<body>
    @include('layouts.additional-sessions')

    @include('layouts.header')

    @include('users_customers.contents.index', ['Products' => $Products])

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
{{-- <a href="html/slf" class="track-behavior"
    data-product="eyJpdiI6IjRUMWZDN2gxcDQ5ZXNNdnByUTZjMXc9PSIsInZhbHVlIjoiZzBHT0t6WExjUEJlVW5kWDZZUXVKUT09IiwibWFjIjoiODY5NTA1NThkYzNhMWQ4MTgyODE3NDIzYjU4YWU4ZGU0YTkxMTRhNzQ5NjgyNzkyNjkxOWY5NGNhMjRjN2Y5NCIsInRhZyI6IiJ9"
    data-action="clicked">
    Share Product
</a> --}}
