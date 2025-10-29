<style>
    /* ============================= 403 FORBIDDEN - Gateway + Lock (Enhanced) ============================= */
    :root {
        --primary-gradient: linear-gradient(45deg, #ff8a65, #ff7043);
        --secondary-bg: rgba(255, 255, 255, 0.95);
        --glow-color: rgba(255, 112, 67, 0.4);
        --background-color: #f7f7f7;
        --particle-base: rgba(255, 255, 255, 0.6);
        --particle-color-1: rgba(255, 179, 77, 0.7);
        --particle-color-2: rgba(255, 112, 67, 0.7);
        --particle-color-3: rgba(255, 138, 101, 0.7);
        --particle-color-4: rgba(255, 87, 34, 0.7);
        --text-primary: #222;
        --text-secondary: #555;
        --text-muted: #777;
        --button-border: #e1e1e1;
        --button-text: #555;
        --button-hover-bg: #f5f5f5;
        --button-hover-border: #ccc;
        --svg-bg-start: #fff;
        --svg-bg-end: #f3f3f4;
        --svg-lock-start: #ffb74d;
        --svg-lock-end: #ff7043;
        --svg-gate-fill: #ececec;
        --svg-gate-stroke: #e0e0e0;
        --svg-bars-fill: #d7d7d7;
        --svg-posts-fill: #cfcfcf;
        --svg-lock-stroke: #d35400;
        --svg-keyhole-fill: #fff;
        --svg-shackle-stroke: #b04622;
        --svg-badge-fill: #ff7043;
        --svg-cross-stroke: #fff;
        --box-shadow-base: rgba(0, 0, 0, 0.18);
        --box-shadow-hover: rgba(0, 0, 0, 0.25);
        --glow-shadow: rgba(255, 112, 67, 0.18);
        --glow-shadow-hover: rgba(255, 112, 67, 0.22);
    }

    @keyframes bgShift {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        body {
            animation: none;
        }
    }

    .forbid-wrapper {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: var(--background-color);
        overflow: hidden;
        background: url('{{ asset('images/assets/banner-bed.jpg') }}') no-repeat center center fixed;
        background-size: cover;
    }

    /* Enhanced particles with more variety and pulsing */
    .forbid-particle {
        position: absolute;
        width: 8px;
        height: 8px;
        background: var(--particle-base);
        border-radius: 50%;
        animation: forbid-float 6s infinite ease-in-out, pulse 2s infinite;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
    }

    .forbid-particle:nth-child(1) {
        top: 10%;
        left: 12%;
        animation-delay: 0s;
        background: var(--particle-color-1);
    }

    .forbid-particle:nth-child(2) {
        top: 22%;
        left: 78%;
        animation-delay: 1.1s;
        background: var(--particle-color-2);
    }

    .forbid-particle:nth-child(3) {
        top: 55%;
        left: 18%;
        animation-delay: 2.2s;
        background: var(--particle-color-3);
    }

    .forbid-particle:nth-child(4) {
        top: 72%;
        left: 88%;
        animation-delay: 3.1s;
        background: var(--particle-color-4);
    }

    .forbid-particle:nth-child(5) {
        top: 34%;
        left: 50%;
        animation-delay: 4.3s;
        background: var(--particle-color-1);
    }

    .forbid-particle:nth-child(6) {
        top: 15%;
        left: 65%;
        animation-delay: 5s;
        background: var(--particle-color-2);
    }

    .forbid-particle:nth-child(7) {
        top: 60%;
        left: 30%;
        animation-delay: 6s;
        background: var(--particle-color-3);
    }

    @keyframes forbid-float {

        0%,
        100% {
            transform: translateY(0) rotate(0deg);
            opacity: 0.45;
        }

        50% {
            transform: translateY(-18px) rotate(180deg);
            opacity: 1;
        }
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }
    }

    .forbid-card {
        width: 760px;
        max-width: 96%;
        background: var(--secondary-bg);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 36px;
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 28px;
        align-items: center;
        box-shadow: 0 24px 50px var(--box-shadow-base), 0 0 30px var(--glow-color);
        animation: cardEntrance 1s ease-out;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .forbid-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 60px var(--box-shadow-hover), 0 0 40px var(--glow-color);
    }

    @keyframes cardEntrance {
        from {
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* SVG container with glow */
    .forbid-art {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        border-radius: 14px;
        background: linear-gradient(180deg, rgba(245, 245, 246, 0.9), rgba(235, 235, 236, 0.9));
        position: relative;
        overflow: hidden;
    }

    .forbid-art svg {
        filter: drop-shadow(0 0 20px var(--glow-color));
        animation: lockShake 2s infinite;
    }

    @keyframes lockShake {
        0% {
            transform: translateX(0);
        }

        6.25% {
            transform: translateX(-5px);
        }

        12.5% {
            transform: translateX(5px);
        }

        18.75% {
            transform: translateX(-5px);
        }

        25% {
            transform: translateX(0);
        }

        25.01%,
        100% {
            transform: translateX(0);
        }
    }

    /* Text area with fade-in */
    .forbid-body h1 {
        margin: 0 0 8px;
        font-size: 3.2rem;
        letter-spacing: -1px;
        color: var(--text-primary);
        animation: textFade 1.2s ease-out;
    }

    .forbid-body p {
        color: var(--text-secondary);
        margin: 0 0 20px;
        line-height: 1.5;
        font-size: 1rem;
        animation: textFade 1.4s ease-out;
    }

    @keyframes textFade {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .forbid-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .forbid-btn {
        display: inline-block;
        background: var(--primary-gradient);
        color: white;
        padding: 10px 18px;
        border-radius: 999px;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 8px 22px var(--glow-shadow);
        transition: transform 0.18s ease, box-shadow 0.18s, background 0.3s;
        position: relative;
        overflow: hidden;
    }

    .forbid-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .forbid-btn:active::before {
        width: 300px;
        height: 300px;
    }

    .forbid-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px var(--glow-shadow-hover);
        background: linear-gradient(45deg, #ff7043, #ff8a65);
    }

    .forbid-secondary {
        background: transparent;
        border: 1px solid var(--button-border);
        color: var(--button-text);
        padding: 10px 16px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .forbid-secondary:hover {
        background: var(--button-hover-bg);
        border-color: var(--button-hover-border);
    }

    /* Small help text */
    .forbid-meta {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-top: 10px;
        animation: textFade 1.6s ease-out;
    }

    /* Responsive */
    @media (max-width: 720px) {
        .forbid-card {
            grid-template-columns: 1fr;
            text-align: center;
            padding: 24px;
        }

        .forbid-art {
            margin: 0 auto;
            width: calc(100% - 40px);
            max-width: 360px;
        }

        .forbid-body h1 {
            font-size: 2.4rem;
        }
    }
</style>
<div class="forbid-wrapper"> <!-- Particles (purely decorative) -->
    <div class="forbid-particle"></div>
    <div class="forbid-particle"></div>
    <div class="forbid-particle"></div>
    <div class="forbid-particle"></div>
    <div class="forbid-particle"></div>
    <div class="forbid-particle"></div>
    <div class="forbid-particle"></div>
    <div class="forbid-card" role="region" aria-labelledby="forbid-title" aria-describedby="forbid-desc">
        <!-- SVG Gateway + Lock -->
        <div class="forbid-art" aria-hidden="false">
            <svg width="280" height="280" viewBox="0 0 280 280" xmlns="http://www.w3.org/2000/svg" role="img"
                aria-label="Gateway with lock illustration">
                <defs>
                    <linearGradient id="g1" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="var(--svg-bg-start)" />
                        <stop offset="1" stop-color="var(--svg-bg-end)" />
                    </linearGradient>
                    <linearGradient id="g2" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="var(--svg-lock-start)" />
                        <stop offset="1" stop-color="var(--svg-lock-end)" />
                    </linearGradient>
                    <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="10" stdDeviation="20" flood-color="#000"
                            flood-opacity="0.12" />
                    </filter>
                </defs>

                <!-- background rounded square -->
                <rect x="10" y="10" width="260" height="260" rx="24" fill="url(#g1)" />

                <!-- gateway base (arch) -->
                <g transform="translate(0,10)">
                    <!-- arch outline -->
                    <path d="M40 210 L40 120 C40 88 72 60 140 60 C208 60 240 88 240 120 L240 210 Z"
                        fill="var(--svg-gate-fill)" stroke="var(--svg-gate-stroke)" stroke-width="2" />
                    <!-- inside gate (bars) -->
                    <g transform="translate(56,120)">
                        <!-- 5 vertical bars -->
                        <rect x="0" y="0" width="10" height="90" rx="4" fill="var(--svg-bars-fill)" />
                        <rect x="30" y="0" width="10" height="90" rx="4" fill="var(--svg-bars-fill)" />
                        <rect x="60" y="0" width="10" height="90" rx="4" fill="var(--svg-bars-fill)" />
                        <rect x="90" y="0" width="10" height="90" rx="4" fill="var(--svg-bars-fill)" />
                        <rect x="120" y="0" width="10" height="90" rx="4" fill="var(--svg-bars-fill)" />
                    </g>

                    <!-- gate posts -->
                    <rect x="32" y="108" width="12" height="104" rx="6" fill="var(--svg-posts-fill)" />
                    <rect x="236" y="108" width="12" height="104" rx="6" fill="var(--svg-posts-fill)" />
                </g>

                <!-- lock (in front, centered) -->
                <g transform="translate(90,80)" filter="url(#shadow)">
                    <!-- lock body -->
                    <rect x="40" y="70" width="100" height="76" rx="12" fill="url(#g2)"
                        stroke="var(--svg-lock-stroke)" stroke-width="1" />
                    <!-- lock keyhole circle -->
                    <circle cx="90" cy="110" r="14" fill="var(--svg-keyhole-fill)" opacity="0.95" />
                    <!-- keyhole stem -->
                    <rect x="86" y="116" width="8" height="18" rx="3" fill="var(--svg-keyhole-fill)"
                        opacity="0.95" />
                    <!-- shackle -->
                    <path d="M60 78 C60 54 84 40 110 40 C136 40 160 54 160 78" stroke="var(--svg-shackle-stroke)"
                        stroke-width="10" fill="none" stroke-linecap="round" />
                </g>

                <!-- small badge or crossbar to emphasize locked state -->
                <g transform="translate(0,0)">
                    <circle cx="216" cy="54" r="12" fill="var(--svg-badge-fill)" opacity="0.95" />
                    <path d="M210 50 L222 58 M222 50 L210 58" stroke="var(--svg-cross-stroke)" stroke-width="2"
                        stroke-linecap="round" />
                </g>
            </svg>
        </div>

        <!-- Text content -->
        <div class="forbid-body">
            <h1 id="forbid-title">403 — Forbidden</h1>
            <p id="forbid-desc">
                You don’t have permission to access this resource. If you believe this is an error, contact the site
                owner
                or return to safety.
            </p>

            <div class="forbid-actions" role="group" aria-label="Actions">
                <a href="/" class="forbid-btn" title="Back to home">Go Home</a>
                <a href="javascript:history.back()" class="forbid-secondary" title="Go back">Go Back</a>
            </div>

            <div class="forbid-meta" aria-hidden="true">
                Request blocked — server understood the request but refuses to authorize it.
            </div>
        </div>
    </div>
</div>
