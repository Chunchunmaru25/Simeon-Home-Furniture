@extends('users_admin.dashboard_main')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="#">Products</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('products.allproducts') }}">All Products</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            Product Details
        </li>
    </ol>
</nav>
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
    @include('users_admin\contents\productdetails')
@endsection
