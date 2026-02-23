{{-- MODAL POP UP --}}
@if (request('openAuthModal') == true)
    <script>
        window.addEventListener("load", function() {
            modal.style.display = "flex";
        });
    </script>
@endif


@if (session('openModal'))
    <script>
        window.addEventListener("load", function() {
            modal.style.display = "flex";
        });
    </script>
@endif


{{-- NOTIFICATION POP UP --}}
@if (session('success') || session('error') || session('warning'))
    @php
        $type = session('success') ? 'success' : (session('error') ? 'error' : 'warning');
        $text = session('success') ?? (session('error') ?? session('warning'));
        $title = ucfirst($type);

        $svgPaths = [
            'success' => asset('images/svg/check-circle-fill.svg'),
            'error' => asset('images/svg/x-circle-fill.svg'),
            'warning' => asset('images/svg/exclamation-circle-fill.svg'),
        ];

        $iconPath = $svgPaths[$type];
    @endphp

    <div id="session-alert" class="toast {{ $type }}">
        <div class="toast-content">
            <img src="{{ $iconPath }}" alt="{{ $title }} icon" class="alert-svg-icon" />

            <div class="message">
                <span class="text text-1">{{ $title }}</span>
                <span class="text text-2">{{ $text }}</span>
            </div>
        </div>

        <div class="toast-actions">
            {{-- <i class="fa-solid fa-arrow-left back-button"></i> --}}
            <i class="fa-solid fa-xmark close"></i>
        </div>

        <div class="progress {{ $type }}"></div>
    </div>
@endif

<div id="session-storage-alert" class="toast" style="display: none;">
    <div class="toast-content">
        <img id="storage-icon" alt="Alert icon" class="alert-svg-icon" />
        <div class="message">
            <span class="text text-1" id="storage-title"></span>
            <span class="text text-2" id="storage-message"></span>
        </div>
    </div>

    <div class="toast-actions">
        {{-- <i class="fa-solid fa-arrow-left back-button"></i> --}}
        <i class="fa-solid fa-xmark close"></i>
    </div>

    <div class="progress"></div>
</div>

<script>
    function activateToast(toastElement, duration = 5000) {
        if (!toastElement) return;

        const progressElement = toastElement.querySelector('.progress');
        const closeIcon = toastElement.querySelector('.close');
        const backButton = toastElement.querySelector('.back-button');

        toastElement.style.display = 'block';

        requestAnimationFrame(() => {
            toastElement.classList.add('active');
            if (progressElement) progressElement.classList.add('active');
        });

        let timer1 = setTimeout(() => {
            toastElement.classList.remove('active');
            if (progressElement) progressElement.classList.remove('active');

            setTimeout(() => toastElement.remove(), 600);
        }, duration);

        const closeHandler = () => {
            clearTimeout(timer1);
            toastElement.classList.remove('active');
            if (progressElement) progressElement.classList.remove('active');
            setTimeout(() => toastElement.remove(), 600);
            closeIcon.removeEventListener('click', closeHandler);
            if (backButton) backButton.removeEventListener('click', backHandler);
        };

        const backHandler = () => {
            history.back();
        };

        if (closeIcon) {
            closeIcon.addEventListener('click', closeHandler);
        }

        if (backButton) {
            backButton.addEventListener('click', backHandler);
        }
    }

    window.addEventListener('DOMContentLoaded', () => {
        const alertBox = document.getElementById('session-alert');
        if (alertBox) {
            activateToast(alertBox);
        }
    });

    (function() {
        const alertType = sessionStorage.getItem('alert_type');
        const alertText = sessionStorage.getItem('alert_text');
        const alertBox = document.getElementById('session-storage-alert');
        const storageIcon = document.getElementById('storage-icon');
        const storageTitle = document.getElementById('storage-title');
        const storageMessage = document.getElementById('storage-message');
        const progressElement = alertBox ? alertBox.querySelector('.progress') : null;

        const svgPaths = {
            'success': '{{ asset('images/svg/check-circle-fill.svg') }}',
            'error': '{{ asset('images/svg/x-circle-fill.svg') }}',
            'warning': '{{ asset('images/svg/exclamation-circle-fill.svg') }}',
        };

        if (alertType && alertText && alertBox) {
            let title = '';
            let iconSrc = '';

            switch (alertType) {
                case 'success':
                    title = 'Success';
                    iconSrc = svgPaths.success;
                    break;
                case 'error':
                    title = 'Error';
                    iconSrc = svgPaths.error;
                    break;
                case 'warning':
                    title = 'Warning';
                    iconSrc = svgPaths.warning;
                    break;
                default:
                    title = 'Info';
                    iconSrc = svgPaths.warning;
                    break;
            }

            alertBox.classList.add(alertType);
            if (progressElement) progressElement.classList.add(alertType);

            storageIcon.src = iconSrc;
            storageIcon.classList.add('alert-svg-icon');

            storageTitle.textContent = title;
            storageMessage.textContent = alertText;

            activateToast(alertBox);

            sessionStorage.removeItem('alert_type');
            sessionStorage.removeItem('alert_text');
        }
    })();
</script>
