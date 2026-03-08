<?php
use Carbon\Carbon;

$user = Auth::user();

$user_id = $user->user_id;
$timenow = now();
?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .content-section {
        display: none;
    }

    .content-section.active {
        display: block;
    }
</style>

<div class="w-full h-screen bg-gray-50">
    <div class="w-full h-full bg-white lg:flex">
        <!-- Sidebar -->
        <div class="lg:w-64 w-full border-b lg:border-b-0 lg:border-r h-full">
            <!-- User Info -->
            <div class="text-center p-8 border-b">
                <img src="https://bootdey.com/img/Content/avatar/avatar1.png"
                    class="w-28 h-28 rounded-full mx-auto mb-4 object-cover">
                <h2 class="text-gray-700 font-semibold text-lg">
                    {{ $user->firstname }} {{ $user->lastname }}
                </h2>
                <p class="text-gray-500 text-sm mt-2">
                    <a href="#" class="hover:underline">{{ $user->email }}</a>
                </p>
                <p class="text-gray-400 text-xs mt-1">
                    Last logged in: Today {{ Carbon::now()->format('Y-m-d') }}
                </p>
            </div>
            <!-- Menu -->
            <nav class="p-4">
                <ul class="space-y-2 text-gray-500">
                    <li>
                        <a href="#" data-section="settings"
                            class="flex items-center gap-3 p-2 rounded hover:bg-gray-100  bg-gray-100 text-cyan-600 font-medium border-r-4 border-cyan-500">
                            <i class="fa fa-cog"></i> Settings
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="messages"
                            class="flex items-center gap-3 p-2 rounded hover:bg-gray-100">
                            <i class="fa fa-envelope"></i> Messages
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="profile"
                            class="flex items-center gap-3 p-2 rounded hover:bg-gray-100">
                            <i class="bi bi-person-circle"></i> Profile
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Content Panel -->
        <div class="flex-1 p-8 h-full overflow-y-auto">
            {{-- SETTINGS --}}
            <div id="settings-content" class="content-section active">
                @include('users_admin\components\settings\settings')
            </div>
            {{-- MESSAGES --}}
            <div id="messages-content" class="content-section">
                @include('users_admin\components\settings\messages')
            </div>
            {{-- PROFILE --}}
            <div id="profile-content" class="content-section">
                @include('users_admin\components\settings\profile')

            </div>
        </div>
    </div>
</div>

<script>
    const links = document.querySelectorAll('nav a[data-section]');

    const contentSections = document.querySelectorAll('.content-section');

    function removeActiveClasses() {
        links.forEach(link => {
            link.classList.remove('bg-gray-100', 'text-cyan-600', 'font-medium', 'border-r-4',
                'border-cyan-500');
        });
    }

    function hideAllSections() {
        contentSections.forEach(section => {
            section.classList.remove('active');
        });
    }

    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            removeActiveClasses();

            this.classList.add('bg-gray-100', 'text-cyan-600', 'font-medium', 'border-r-4',
                'border-cyan-500');

            const section = this.getAttribute('data-section');

            hideAllSections();

            const targetSection = document.getElementById(section + '-content');
            if (targetSection) {
                targetSection.classList.add('active');
            }
        });
    });
</script>
