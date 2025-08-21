<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>WEBSITE</title>
    <script src="{{ asset('js/darkmodeflicker.js') }}"></script>

    <!-- ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_right_alt" />

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/bootstrap-wrapper.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Alumni+Sans+SC:ital,wght@0,100..900;1,100..900&family=Carrois+Gothic+SC&family=Cinzel+Decorative:wght@400;700;900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">

    {{-- PUBLIC CSS --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fit-container.css') }}">
    <link rel="stylesheet" href="{{ asset('css/btn.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/session-notification.css') }}">
    <link rel="stylesheet" href="{{ asset('css/client/attendance-cards.css') }}">
    <link id="theme-style" rel="stylesheet" />

    @include('components/session-notification')
    {{-- @include('components/loading-overlay') --}}

    @php
        $user = Auth::user();
        $storagePath = 'profile_images/' . $user->user_id . '/' . $user->image_name;
    @endphp
</head>

<body>
    <div class="whole">
        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar collapsed">
            <div class="sidebar-header">
                <img src="{{ asset('images/runvali_logo.jpg') }}" alt="Logo" class="logo-img" />
                <div class="logo-text">
                    <p>
                        COZIER
                    </p>
                    <small class="logo-subtext">HEHEHE</small>
                </div>
            </div>

            <ul class="menu">
                @yield('sidebar-links')
                @include('components/darkmode')
            </ul>

        </nav>

        <!-- Main Content -->
        <div class="main">
            <header class="topbar">
                <div class="header-menubtn" id="menuToggle">
                    <svg class="MenuBtn" xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960"
                        width="40px" fill="#ffff">
                        <path
                            d="M286.67-613.33V-680H840v66.67H286.67Zm0 166.66v-66.66H840v66.66H286.67Zm0 166.67v-66.67H840V-280H286.67ZM153.33-613.33q-13.66 0-23.5-9.84Q120-633 120-647q0-14 9.83-23.5 9.84-9.5 23.84-9.5t23.5 9.58q9.5 9.59 9.5 23.75 0 13.67-9.59 23.5-9.58 9.84-23.75 9.84Zm0 166.66q-13.66 0-23.5-9.83-9.83-9.83-9.83-23.83 0-14 9.83-23.5 9.84-9.5 23.84-9.5t23.5 9.58q9.5 9.58 9.5 23.75 0 13.67-9.59 23.5-9.58 9.83-23.75 9.83Zm0 166.67q-13.66 0-23.5-9.83-9.83-9.84-9.83-23.84t9.83-23.5q9.84-9.5 23.84-9.5t23.5 9.59q9.5 9.58 9.5 23.75 0 13.66-9.59 23.5-9.58 9.83-23.75 9.83Z" />
                    </svg>
                </div>

                <div class="header-text">
                    <h1>
                        WELCOME, {{ $user->firstname }}!
                    </h1>
                    <p>
                        @if ($user->role === 'Admin')
                            DITO KA ADMIN
                        @elseif($user->role === 'Client')
                            DITO KA CLIENT
                        @endif
                    </p>
                </div>

                @yield('header-search')


                <div class="header-profile">
                    <div class="profile text-header">
                        <h1 class="profile-name">
                            {{ $user->firstname }} {{ $user->middlename }} {{ $user->lastname }}
                        </h1>
                        <p class="profile-subname">
                            @if ($user->role === 'Admin')
                                ADMIN
                            @elseif($user->role === 'Client')
                                USER
                            @endif
                        </p>
                    </div>
                    <div class="profile image-header" id="profileToggle" tabindex="0">
                        @if ($user->profile_image)
                            <img src="data:image/jpeg;base64,{{ base64_encode($user->profile_image) }}" alt="DB">
                        @elseif ($user->image_name && Storage::disk('public')->exists($storagePath))
                            <img src="{{ asset('storage/' . $storagePath) }}" alt="ST">
                        @else
                            <img src="{{ asset('images/profile.png') }}" alt="Default">
                        @endif

                        @if ($user->profile_verified_at && $user->email_verified_at)
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="blue"
                                class="info bi bi-patch-check-fill" viewBox="0 0 16 16">
                                <path
                                    d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708" />
                            </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="yellow"
                                class="info bi bi-patch-exclamation-fill" viewBox="0 0 16 16">
                                <path
                                    d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zM8 4c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995A.905.905 0 0 1 8 4m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                            </svg>
                        @endif

                        <svg class="arrowdown" xmlns="http://www.w3.org/2000/svg" height="24px"
                            viewBox="0 -960 960 960" width="24px">
                            <path d="M480-360 280-560h400L480-360Z" />
                        </svg>
                    </div>
                    <div class="profile-dropdown" id="profileDropdown">
                        @yield('profile-dropdown')
                    </div>
                </div>
            </header>

            <main class="content">
                <small class="breadcrumb-container">
                    @yield('breadcrumb')
                </small>
                <div class="fit-container">
                    @yield('card-container')
                    USERID: {{ $user->user_id }}
                    <!-- Modal -->
                    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    ...
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary">Understood</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </main>


            <!-- Overlay -->
            <div class="overlay" id="overlay"></div>
        </div>
    </div>



</body>
<script src="{{ asset('js/iconhover.js') }}"></script>
<script src="{{ asset('js/sidebar.js') }}"></script>
<script src="{{ asset('js/profiletoggle.js') }}"></script>
<script src="{{ asset('js/darkmode.js') }}"></script>


</html>
