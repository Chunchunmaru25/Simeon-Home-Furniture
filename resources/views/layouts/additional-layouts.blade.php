{{-- MODAL AUTH --}}
@include('layouts.auth')

{{-- COOKIE CONSENT --}}
@include('layouts.reusable.cookie')

<script>
    async function handlePostLogin() {
        // alert('handlePostLogin() called'); 

        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (!csrfMeta) {
            // alert('❌ CSRF meta tag not found!');
            return;
        }
        const csrfToken = csrfMeta.getAttribute('content');

        const raw = localStorage.getItem('guest_user_events');
        if (!raw) return;

        let parsed;
        try {
            parsed = JSON.parse(raw);
        } catch (e) {
            // console.error('Failed to parse user_events:', e);
            return;
        }

        if (!parsed.events || parsed.events.length === 0) return;

        try {
            const response = await fetch('/user-events', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    events: parsed.events
                })
            });

            if (response.ok) {
                localStorage.removeItem('guest_user_events');
                // alert('✅ Guest events migrated');
            } else {
                const text = await response.text();
                // alert('❌ Migration failed: ' + text);
            }

        } catch (err) {
            // alert('❌ Network error: ' + err.message);
        }
    }
</script>

@if (session('just_logged_in'))
    <script>
        handlePostLogin();
    </script>
@endif

<style>
    /* ===== TOP PROGRESS BAR ===== */
    .progress-bar-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: rgba(0, 0, 0, 0.08);
        z-index: 9999;
    }

    .progress-bar {
        height: 100%;
        background: #111;
        width: 0%;
        transition: width 0.15s linear;
    }

    /* ===== PROGRESS CIRCLE ===== */
    .progress-circle-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 56px;
        height: 56px;
        z-index: 9999;
    }

    /* SVG ring */
    .progress-circle {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .progress-background {
        fill: none;
        stroke: #e5e7eb;
        stroke-width: 4;
    }

    .progress-circle-bar {
        fill: none;
        stroke: #111;
        stroke-width: 4;
        stroke-linecap: round;
        stroke-dasharray: 283;
        stroke-dashoffset: 283;
        transition: stroke-dashoffset 0.15s linear;
    }

    /* ===== BACK TO TOP BUTTON ===== */
    .scroll-to-top {
        position: absolute;
        inset: 6px;
        /* makes it smaller inside ring */
        background: #111;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transform: scale(0.85);
        transition: all 0.25s ease;
    }

    .scroll-to-top.visible {
        opacity: 1;
        transform: scale(1);
    }

    .scroll-to-top:hover {
        background: #4f46e5;
    }

    .scroll-to-top svg {
        width: 14px;
        height: 14px;
        stroke: #fff;
    }
</style>
<!-- progress bar -->
<div class="progress-bar-container">
    <div class="progress-bar"></div>
</div>

<!-- progress circle -->
<div class="progress-circle-container">
    <svg class="progress-circle" viewBox="0 0 100 100">
        <circle class="progress-background" cx="50" cy="50" r="45"></circle>
        <circle class="progress-circle-bar" cx="50" cy="50" r="45"></circle>
    </svg>

    <div class="scroll-to-top">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 19V5M5 12l7-7 7 7" />
        </svg>
    </div>
</div>
<script>
    const progressBar = document.querySelector('.progress-bar');
    const progressCircle = document.querySelector('.progress-circle-bar');
    const scrollBtn = document.querySelector('.scroll-to-top');

    const CIRCUMFERENCE = 283;

    function updateProgress() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? scrollTop / docHeight : 0;

        /* top bar */
        progressBar.style.width = (progress * 100) + '%';

        /* circle */
        progressCircle.style.strokeDashoffset =
            CIRCUMFERENCE - (progress * CIRCUMFERENCE);

        /* button visibility */
        if (scrollTop > 300) {
            scrollBtn.classList.add('visible');
        } else {
            scrollBtn.classList.remove('visible');
        }
    }

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    updateProgress();
    window.addEventListener('scroll', updateProgress);
    window.addEventListener('resize', updateProgress);
</script>
