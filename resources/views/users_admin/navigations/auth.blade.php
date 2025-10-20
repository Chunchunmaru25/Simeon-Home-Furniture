<link rel="stylesheet" href="{{ asset('css/session-notification.css') }}">
<script src="https://cdn.tailwindcss.com"></script>
@include('layouts.additional-sessions')
<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('admin.auth') }}">
        @csrf
        <div>
            <button type="button" onclick="history.back()"
                class="inline-block text-gray-700 hover:text-blue-600 transition">
                <i class="fa-solid fa-arrow-left p-2 hover:bg-gray-100 rounded-full"></i>
            </button>
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                    name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

<div id="successModal" class="hidden fixed inset-0 bg-black/50 z-50">
    <div
        class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 
           bg-white rounded-xl shadow-lg p-6 w-96">

        <h2 class="text-xl font-semibold text-center text-green-600 mb-2">
            {{ session('success') ?? 'Login Successful!' }}
        </h2>
        <p class="text-gray-600 text-center mb-4">
            Please enter your verification code below:
        </p>

        <form id="codeForm" action="{{ route('admin.verify') }}" method="POST">
            @csrf
            <input type="password" name="code" id="codeInput" placeholder="Enter code"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 
               focus:outline-none focus:ring-2 focus:ring-green-500 mb-4"
                required />

            <div class="flex justify-center gap-3">
                <button type="submit" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Submit
                </button>
                <button type="button" onclick="closeModal()"
                    class="px-5 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function showModal() {
        document.getElementById('successModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('successModal').classList.add('hidden');
        document.getElementById('codeForm').reset();
    }

    @if (session('openModal'))
        window.addEventListener('DOMContentLoaded', () => {
            showModal();
        });
    @endif
</script>
