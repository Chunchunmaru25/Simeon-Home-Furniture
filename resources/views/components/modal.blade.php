<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <style>
        .hidden {
            display: none !important;
        }

        .modal {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 0, 0, 0.25);
            z-index: 9999999999999;
        }

        .modal-container {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 520px;
            max-height: 92vh;
            margin: 1rem;
            background-color: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
        }

        @media (max-width: 600px) {
            .modal-container {
                margin: 0.5rem;
                max-width: 96%;
            }
        }

        .modal-container-header {
            padding: 16px 32px;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .modal-container-title {
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1;
            font-weight: 700;
            font-size: 1.125rem;
        }

        .modal-container-title svg {
            width: 32px;
            height: 32px;
            color: #750550;
        }

        .modal-container-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            padding: 24px 32px;
            -webkit-overflow-scrolling: touch;
        }

        .modal-container-body::-webkit-scrollbar {
            width: 10px;
        }

        .modal-container-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .modal-container-body::-webkit-scrollbar-thumb {
            background-color: #ddd;
            border-radius: 9999px;
            border: 3px solid #fff;
        }

        .modal-container-footer {
            padding: 20px 32px;
            border-top: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-shrink: 0;
        }

        .button {
            padding: 12px 20px;
            border-radius: 8px;
            background-color: transparent;
            border: 0;
            font-weight: 600;
            cursor: pointer;
            transition: 0.15s ease;
            font: inherit;
        }

        .button.is-ghost:hover,
        .button.is-ghost:focus {
            background-color: #dfdad7;
        }

        .button.is-primary {
            background-color: #750550;
            color: #fff;
        }

        .button.is-primary:hover,
        .button.is-primary:focus {
            background-color: #4a0433;
        }

        .icon-button {
            padding: 0;
            border: 0;
            background-color: transparent;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            cursor: pointer;
            border-radius: 8px;
            transition: 0.15s ease;
        }

        .icon-button svg {
            width: 24px;
            height: 24px;
        }

        .icon-button:hover,
        .icon-button:focus {
            background-color: #dfdad7;
        }
    </style>

    <div class="modal hidden" id="{{ $id }}">
        <article class="modal-container">
            <header class="modal-container-header">
                <h1 class="modal-container-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                        aria-hidden="true">
                        <path fill="none" d="M0 0h24v24H0z" />
                        <path fill="currentColor"
                            d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                    </svg>
                    {{ $title }}
                </h1>
                <button type="button" onclick="closeModal('{{ $id }}')" class="icon-button">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                        <path fill="none" d="M0 0h24v24H0z" />
                        <path fill="currentColor"
                            d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                    </svg>
                </button>
            </header>

            <form method="POST" action="{{ $action }}" class="flex flex-col flex-1 min-h-0">
                @csrf
                <section class="modal-container-body rtf">
                    <!-- CONTENT -->
                    {{ $slot }}
                </section>

                <footer class="modal-container-footer">
                    <button type="button" class="button is-ghost"
                        onclick="closeModal('{{ $id }}')">{{ $secondaryBtn }}</button>
                    <button type="submit" class="button is-primary">{{ $primaryBtn }}</button>
                </footer>
            </form>
        </article>
    </div>

    <script>
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
    </script>

</body>

</html>
