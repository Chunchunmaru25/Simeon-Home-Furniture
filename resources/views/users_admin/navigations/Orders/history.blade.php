@extends('users_admin.dashboard_main')

@section('title')
    {{-- EDITABLE --}}
    CATEGORY
@endsection

@section('breadcrumb')
    {{-- EDITABLE --}}

<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="#">Orders</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            Orders History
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

@section('profile-dropdown')a
    {{-- AS IS --}}
    @include('users_admin/components/profiledropdown')
@endsection

@section('card-container')
    {{-- EDITABLE --}}
    @include('users_admin/contents/Orders/history')
@endsection
<script src="{{ asset('js/main.js') }}"></script>
