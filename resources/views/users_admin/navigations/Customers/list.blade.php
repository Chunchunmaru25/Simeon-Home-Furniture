@extends('users_admin.dashboard_main')

{{-- Sidebar --}}
@section('sidebar-links')
@include('users_admin/components/sidebar-link')
@endsection

{{-- Profile Dropdown --}}
@section('profile-dropdown')
@include('users_admin/components/profiledropdown')
@endsection

{{-- Header Search (optional) --}}
@section('header-search')
@include('users_admin/components/header-search')
@endsection

{{-- Breadcrumb (optional) --}}
@section('breadcrumb')
<a href="#">Dashboard</a> / <a href="#">Customers</a>
@endsection

{{-- Main Content --}}
@section('card-container')

<div class="bg-gray-200 p-4 sm:p-6 rounded-md">

  {{-- HEADER --}}
  <div class="row align-items-center mb-4 gy-3">

    {{-- LEFT : TITLE --}}
    <div class="col-12 col-lg-3">
      <div class="d-flex align-items-center gap-3">
        <div class="w-1 h-10 bg-primary rounded"></div>

        <div>
          <h1 class="h3 fw-bold mb-0">
            Customers List
          </h1>
          <small class="text-muted">
            Overview of registered users
          </small>
        </div>
      </div>
    </div>

    {{-- CENTER : SEARCH --}}
    <div class="col-12 col-lg-6">
      <form method="GET"
        action="{{ route('customers.list') }}"
        class="d-flex align-items-center gap-2">

        <input type="text"
          name="search"
          value="{{ request('search') }}"
          placeholder="Search customer"
          class="form-control form-control-sm">

        <button type="submit"
          class="btn btn-outline-secondary btn-sm px-3">
          Search
        </button>

      </form>
    </div>


    {{-- RIGHT : EXPORT + FILTER --}}
    <div class="col-12 col-lg-3">
      <div class="d-flex flex-column flex-sm-row justify-content-lg-end gap-2">

        <a href="{{ route('admin.customers.export') }}"
          class="btn btn-light btn-sm text-primary border">
          Export
        </a>

        <form method="GET"
          action="{{ route('customers.list') }}"
          class="d-flex gap-2">

          <input type="date"
            name="date"
            value="{{ request('date') }}"
            class="form-control form-control-sm">

          <button type="submit"
            class="btn btn-secondary btn-sm">
            Filter
          </button>
          <a href="{{ route('customers.list')}}"
            class="btn btn-outline-secondary btn-sm">
            reset
          </a>

        </form>
      </div>
    </div>

  </div>



  {{-- TABLE --}}
  @include('users_admin.contents.customers.Table')


</div>
@endsection

<!-- VIEW CUSTOMER MODAL -->
@include('users_admin.contents.customers.Modal')


<!-- VIEW Modal JS -->
<script src="{{ asset('customers/view-modal.js') }}"></script>

{{-- JS Scripts --}}
@push('scripts')
<script src="{{ asset('js/main.js') }}"></script>
@endpush