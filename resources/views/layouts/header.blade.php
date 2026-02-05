<header>
    {{-- ==========================START OF DESKTOP===================================== --}}
    <div class="container-menu-desktop">
        @include('layouts\header\desktop\content-topbar')
        <div class="wrap-menu-desktop">

            <nav class="limiter-menu-desktop container">
                <a href="{{ route('welcome.index') }}" class="logo">
                    {{-- <img src="{{ asset('images/main/logo.png') }}" alt=""> --}}
                    <h1>{{ env('APP_NAME') }}</h1>
                    <span>{{ env('APP_BUS') }} {{ env('APP_DEP') }}</span>
                </a>
                @include('layouts\header\desktop\menu')
                @include('layouts\header\desktop\icon')
            </nav>

        </div>
    </div>

    {{-- ==========================END OF DESKTOP===================================== --}}

    {{-- ==========================START OF MOBILE===================================== --}}
    <div class="wrap-header-mobile">
        <a href="{{ route('welcome.index') }}" class="logo-mobile">
            {{-- <img src="{{ asset('images/main/logo.png') }}" alt=""> --}}
            <h1>{{ env('APP_NAME') }}</h1>
            <span>{{ env('APP_BUS') }} {{ env('APP_DEP') }}</span>
        </a>
        @include('layouts\header\mobile\icon')
    </div>


    <!-- Menu Mobile -->
    <div class="menu-mobile">
        @include('layouts\header\mobile\content-topbar')

        @include('layouts\header\mobile\menu')
    </div>
    {{-- ==========================END OF MOBILE===================================== --}}
</header>
@include('layouts\header\search')
@include('layouts\header\cart')

<script src="{{ asset('cozastore-master/js/main.js') }}"></script>
