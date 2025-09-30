{{-- MODAL POP UP --}}
@if (session('openModal'))
    <script>
        window.addEventListener("load", function() {
            modal.style.display = "flex";
        });
    </script>
@endif


{{-- NOTIFICATION POP UP --}}
@if (session('success') || session('error') || session('warning'))
    <div id="session-alert"
        class="session-alert {{ session('success') ? 'success' : (session('error') ? 'error' : 'warning') }}">
        {{ session('success') ?? (session('error') ?? session('warning')) }}
    </div>
@endif

<div id="session-storage-alert" class="session-alert" style="display: none;"></div>

<script>
    const alertType = sessionStorage.getItem('alert_type');
    const alertText = sessionStorage.getItem('alert_text');

    if (alertType && alertText) {
        const alertBox = document.getElementById('session-storage-alert');
        alertBox.classList.add(alertType);
        alertBox.textContent = alertText;
        alertBox.style.display = 'block';

        requestAnimationFrame(() => {
            alertBox.classList.add('visible');
        });

        setTimeout(() => {
            alertBox.classList.remove('visible');
            alertBox.classList.add('slide-out');
            setTimeout(() => alertBox.remove(), 600);
        }, 3000);

        sessionStorage.removeItem('alert_type');
        sessionStorage.removeItem('alert_text');
    }

    window.addEventListener('DOMContentLoaded', () => {
        const alertBox = document.getElementById('session-alert');
        if (alertBox) {
            alertBox.classList.add('visible');
            setTimeout(() => {
                alertBox.classList.remove('visible');
                alertBox.classList.add('slide-out');
                setTimeout(() => alertBox.remove(), 600);
            }, 3000);
        }
    });
</script>
