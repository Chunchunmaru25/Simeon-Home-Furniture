<style>
    @keyframes jump {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    #global-loader {
        position: fixed;
        inset: 0;
        /* top:0; right:0; bottom:0; left:0; */
        background-color: rgba(0, 0, 0, 0.8);
        z-index: 9999;
        display: none;
        /* Hidden by default */
        align-items: center;
        justify-content: center;
    }

    #global-loader.show {
        display: flex;
    }

    #global-loader>div {
        background-color: rgba(255, 255, 255, 0.9);
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        width: 256px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
    }

    #global-loader .dot {
        width: 12px;
        height: 12px;
        margin: 0 4px;
        background-color: #3b82f6;
        border-radius: 50%;
        animation: jump 1s infinite;
    }

    #global-loader .dot:nth-child(2) {
        animation-delay: 0.2s;
    }

    #global-loader .dot:nth-child(3) {
        animation-delay: 0.4s;
    }

    #global-loader .loading-letter {
        font-weight: 700;
        font-size: 1.5rem;
        color: #1f2937;
        animation: jump 1s infinite;
        display: inline-block;
    }

    #global-loader .loading-letter:nth-child(1) {
        animation-delay: 0s;
    }

    #global-loader .loading-letter:nth-child(2) {
        animation-delay: 0.1s;
    }

    #global-loader .loading-letter:nth-child(3) {
        animation-delay: 0.2s;
    }

    #global-loader .loading-letter:nth-child(4) {
        animation-delay: 0.3s;
    }

    #global-loader .loading-letter:nth-child(5) {
        animation-delay: 0.4s;
    }

    #global-loader .loading-letter:nth-child(6) {
        animation-delay: 0.5s;
    }

    #global-loader .loading-letter:nth-child(7) {
        animation-delay: 0.6s;
    }

    #global-loader .loading-bar-container {
        width: 100%;
        height: 6px;
        background-color: #e5e7eb;
        border-radius: 9999px;
        overflow: hidden;
    }

    #global-loader .loading-bar {
        height: 100%;
        background-color: #3b82f6;
        border-radius: 9999px;
        transition: width 0.2s ease;
        width: 0%;
    }
</style>

<div id="global-loader" aria-hidden="true" role="alert" aria-live="assertive" aria-label="Loading indicator">
    <div>
        <div style="display:flex; justify-content:center;">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>

        <div style="display:flex; justify-content:center; gap:4px;">
            <span class="loading-letter">L</span>
            <span class="loading-letter">O</span>
            <span class="loading-letter">A</span>
            <span class="loading-letter">D</span>
            <span class="loading-letter">I</span>
            <span class="loading-letter">N</span>
            <span class="loading-letter">G</span>
        </div>

        <div class="loading-bar-container" style="margin-top:16px;">
            <div class="loading-bar" id="progress-bar"></div>
        </div>
    </div>
</div>

<script>
    const loader = document.getElementById('global-loader');
    const progressBar = document.getElementById('progress-bar');

    let progress = 0;
    let interval;

    function startProgress() {
        progress = 0;
        progressBar.style.width = '0%';
        loader.classList.add('show');

        interval = setInterval(() => {
            let increment;

            if (progress < 60) {
                // Fast increment in the beginning
                increment = Math.random() * 6 + 3; // 3 to 9%
            } else if (progress < 85) {
                // Medium speed increment in middle
                increment = Math.random() * 3 + 1; // 1 to 4%
            } else if (progress < 98) {
                // Slow increment near the end
                increment = Math.random() * 0.5 + 0.1; // 0.1 to 0.6%
            } else {
                increment = 0; // stop incrementing, wait for real load
            }

            progress = Math.min(progress + increment, 98);
            progressBar.style.width = progress + '%';
        }, 100);
    }

    function completeProgress() {
        clearInterval(interval);
        progressBar.style.width = '100%';
        setTimeout(() => {
            loader.classList.remove('show');
            progressBar.style.width = '0%';
        }, 400); // slight delay to show completion
    }

    // Show loader on navigation away (beforeunload)
    window.addEventListener('beforeunload', () => {
        startProgress();
    });

    // Show loader on form submit
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => {
                startProgress();
            });
        });
    });

    // When page fully loads, complete progress bar immediately
    window.addEventListener('load', () => {
        completeProgress();
    });
</script>
