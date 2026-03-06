<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glassmorphism Login</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/session-notification.css') }}">
    @include('layouts.additional-sessions')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #080710;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: white;
            position: relative;
        }

        .background {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: -1;
        }

        .background .shape {
            position: absolute;
            border-radius: 50%;
        }

        .shape:first-child {
            width: 200px;
            height: 200px;
            background: linear-gradient(#1845ad, #23a2f6);
            left: -80px;
            top: -80px;
        }

        .shape:last-child {
            width: 200px;
            height: 200px;
            background: linear-gradient(to right, #ff512f, #f09819);
            right: -30px;
            bottom: -80px;
        }

        .login-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            max-width: 90%;
            background: rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            box-shadow: 0 0 40px rgba(8, 7, 16, 0.6);
            padding: 50px 35px;
            z-index: 10;
        }

        .login-container h3 {
            font-size: 32px;
            font-weight: 500;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .login-container label {
            display: block;
            margin-top: 30px;
            font-size: 16px;
            font-weight: 500;
        }

        .login-container input {
            width: 100%;
            height: 50px;
            background: rgba(255, 255, 255, 0.07);
            border: none;
            border-radius: 3px;
            padding: 0 10px;
            margin-top: 8px;
            color: white;
            font-size: 14px;
        }

        .login-container input::placeholder {
            color: #e5e5e5;
        }

        .login-container button {
            margin-top: 50px;
            width: 100%;
            background: white;
            color: #080710;
            padding: 15px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Your nice checkbox */
        .checkbox-wrapper input[type="checkbox"] {
            display: none;
        }

        .checkbox-wrapper .terms-label {
            cursor: pointer;
            display: flex;
            align-items: center;
            margin-top: 1.5rem;
            font-size: 14px;
        }

        .checkbox-wrapper .checkbox-svg {
            width: 20px;
            height: 20px;
            margin-right: 10px;
        }

        .checkbox-wrapper .checkbox-box {
            fill: rgba(207, 205, 205, 0.425);
            stroke: #8c00ff;
            stroke-width: 40;
            stroke-dasharray: 800;
            stroke-dashoffset: 800;
            transition: stroke-dashoffset 0.6s ease-in;
        }

        .checkbox-wrapper .checkbox-tick {
            stroke: #8c00ff;
            stroke-width: 15;
            stroke-dasharray: 172;
            stroke-dashoffset: 172;
            transition: stroke-dashoffset 0.6s ease-in;
        }

        .checkbox-wrapper input:checked+.terms-label .checkbox-box,
        .checkbox-wrapper input:checked+.terms-label .checkbox-tick {
            stroke-dashoffset: 0;
        }

        /* ──────────────────────────────────────── */
        /*             Modal improvements            */
        /* ──────────────────────────────────────── */

        #successModal {
            transition: opacity 0.3s ease;
        }

        #successModal:not(.hidden) {
            opacity: 1;
        }

        .modal-content {
            background: rgba(20, 20, 35, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            color: white;
        }

        .modal-input {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .modal-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>

<body>

    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="login-container">
        <form method="POST" action="{{ route('admin.auth') }}">
            @csrf

            <h3>Login Here</h3>

            <label for="username">Username / Email</label>
            <input type="email" name="email" id="username" placeholder="Email or Phone" required
                value="{{ old('email') }}">

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Password" required>

            <a href="{{ route('password.request') }}"
                class="block mt-3 text-sm text-gray-300 hover:text-white underline">
                Forgot your password?
            </a>

            <div class="checkbox-wrapper">
                <input id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }}>
                <label class="terms-label" for="remember">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 200 200" class="checkbox-svg">
                        <mask fill="white" id="path-1-inside-1_476_5-37">
                            <rect height="200" width="200"></rect>
                        </mask>
                        <rect mask="url(#path-1-inside-1_476_5-37)" stroke-width="40" class="checkbox-box"
                            height="200" width="200"></rect>
                        <path stroke-width="15" d="M52 111.018L76.9867 136L149 64" class="checkbox-tick"></path>
                    </svg>
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit">Log In</button>
        </form>
    </div>

    <!-- ─── 2FA Modal ──────────────────────────────────────────────── -->
    <div id="successModal"
        class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 transition-opacity duration-300 {{ session('openModal') ? '' : 'hidden opacity-0' }}">
        <div class="modal-content p-8 w-full max-w-md mx-4">

            <h2 class="text-2xl font-semibold text-center mb-2 text-green-400">
                {{ session('success') ?? 'Login Successful!' }}
            </h2>

            <p class="text-center text-gray-300 mb-6">
                Please enter your verification code
            </p>

            <form id="codeForm" action="{{ route('admin.verify') }}" method="POST">
                @csrf

                <input type="password" name="code" id="codeInput" placeholder="Enter verification code"
                    class="modal-input block w-full px-4 py-3 rounded-lg text-center text-xl tracking-widest focus:outline-none focus:ring-2 focus:ring-green-500 mb-6"
                    required autocomplete="one-time-code">

                <div class="flex justify-center gap-4">
                    <button type="submit"
                        class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                        Verify
                    </button>

                    <button type="button" onclick="closeModal()"
                        class="px-8 py-3 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded-lg transition">
                        Cancel
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
        function showModal() {
            const modal = document.getElementById('successModal');
            modal.classList.remove('hidden');
            setTimeout(() => modal.classList.remove('opacity-0'), 10);
            document.getElementById('codeInput')?.focus();
        }

        function closeModal() {
            const modal = document.getElementById('successModal');
            modal.classList.add('opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
            document.getElementById('codeForm')?.reset();
        }

        // Auto-open if coming from successful login
        @if (session('openModal'))
            document.addEventListener('DOMContentLoaded', () => {
                showModal();
            });
        @endif
    </script>

</body>

</html>
