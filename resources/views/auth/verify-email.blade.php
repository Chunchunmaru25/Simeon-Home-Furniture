<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    @include('components.loading-overlay')

    <style media="screen">
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #080710;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .background {
            width: 480px;
            height: 580px;
            position: absolute;
            transform: translate(-50%, -50%);
            left: 50%;
            top: 50%;
            pointer-events: none;
            z-index: 1;
        }

        .background .shape {
            height: 220px;
            width: 220px;
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.7;
        }

        .shape:first-child {
            background: linear-gradient(135deg, #1845ad, #23a2f6);
            left: -100px;
            top: -100px;
        }

        .shape:last-child {
            background: linear-gradient(to bottom right, #ff512f, #f09819);
            right: -80px;
            bottom: -120px;
        }

        .container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 420px;
            background-color: rgba(255, 255, 255, 0.09);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.5);
            padding: 48px 36px;
            text-align: center;
        }

        h2 {
            font-size: 28px;
            font-weight: 500;
            margin-bottom: 24px;
            color: #e0e0ff;
        }

        .message {
            font-size: 15px;
            line-height: 1.6;
            color: #d0d0ff;
            margin-bottom: 32px;
            opacity: 0.92;
        }

        .status-message {
            margin: 20px 0;
            padding: 12px;
            border-radius: 8px;
            font-size: 15px;
        }

        .status-success {
            background: rgba(0, 200, 80, 0.18);
            color: #a0ffcc;
            border: 1px solid rgba(0, 220, 100, 0.3);
        }

        .error-message {
            color: #ff9999;
            font-size: 14px;
            margin-top: 8px;
            margin-bottom: 16px;
        }

        button {
            width: 100%;
            padding: 16px;
            margin: 12px 0;
            font-size: 17px;
            font-weight: 500;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        button.primary {
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            color: white;
        }

        button.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }

        button.secondary {
            background: rgba(255, 255, 255, 0.12);
            color: #e0e0ff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        button.secondary:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        button.logout {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
            font-weight: 400;
            margin-top: 40px;
            padding: 12px;
        }

        button.logout:hover {
            background: rgba(239, 68, 68, 0.32);
        }
    </style>
</head>

<body>

    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="container">

        <h2>Email Verification</h2>

        <div class="message">
            Thanks for signing up!<br>
            Before getting started, please verify your email address by clicking the link we just sent you.<br><br>
            Didn't receive the email? No problem — we can send another one.
        </div>
        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif


        <x-auth-session-status class="status-message status-success" :status="session('status')" />

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="primary">
                Resend Verification Email
            </button>

            <x-input-error :messages="$errors->get('email')" class="error-message" />
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">
                Logout
            </button>
        </form>

    </div>

</body>

</html>
{{-- <x-guest-layout>
    @include('components.loading-overlay')
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout> --}}
