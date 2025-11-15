@extends('users_admin.dashboard_main')

@section('title')
    ADD PRODUCTS
@endsection

@section('breadcrumb')
    {{-- EDITABLE --}}
    <a href="#">All prods</a>
@endsection

@section('header-search')
    {{-- AS IS --}}
    @include('users_admin/components/header-search')
@endsection

@section('sidebar-links')
    {{-- AS IS --}}
    @include('users_admin/components/sidebar-link')
@endsection

@section('profile-dropdown')
    {{-- AS IS --}}
    @include('users_admin/components/profiledropdown')
@endsection

@section('card-container')
    {{-- EDITABLE --}}
    @include('users_admin/contents/addproducts')
@endsection
<script src="{{ asset('js/main.js') }}"></script>
