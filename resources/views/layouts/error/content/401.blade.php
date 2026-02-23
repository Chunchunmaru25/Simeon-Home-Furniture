<style>
    /* ============================= 401 UNAUTHORIZED - Key + Shield (Enhanced) ============================= */
    :root {
        --primary-gradient: linear-gradient(45deg, #42a5f5, #1976d2);
        --secondary-bg: rgba(255, 255, 255, 0.95);
        --glow-color: rgba(66, 165, 245, 0.4);
        --background-color: #f0f4f8;
        --particle-base: rgba(255, 255, 255, 0.6);
        --particle-color-1: rgba(100, 181, 246, 0.7);
        --particle-color-2: rgba(66, 165, 245, 0.7);
        --particle-color-3: rgba(41, 121, 255, 0.7);
        --particle-color-4: rgba(25, 118, 210, 0.7);
        --text-primary: #222;
        --text-secondary: #555;
        --text-muted: #777;
        --button-border: #e1e1e1;
        --button-text: #555;
        --button-hover-bg: #f5f5f5;
        --button-hover-border: #ccc;
        --svg-bg-start: #fff;
        --svg-bg-end: #f3f3f4;
        --svg-shield-start: #90caf9;
        --svg-shield-end: #42a5f5;
        --svg-shield-stroke: #1976d2;
        --svg-key-start: #ffe082;
        --svg-key-end: #ffb300;
        --svg-key-stroke: #f57f17;
        --svg-glow-fill: rgba(66, 165, 245, 0.15);
        --svg-question-fill: #fff;
        --box-shadow-base: rgba(0, 0, 0, 0.18);
        --box-shadow-hover: rgba(0, 0, 0, 0.25);
        --glow-shadow: rgba(66, 165, 245, 0.18);
        --glow-shadow-hover: rgba(66, 165, 245, 0.22);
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

    .unauth-wrapper {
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
    .unauth-particle {
        position: absolute;
        width: 8px;
        height: 8px;
        background: var(--particle-base);
        border-radius: 50%;
        animation: auth-float 6s infinite ease-in-out, pulse 2s infinite;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
    }

    .unauth-particle:nth-child(1) {
        top: 10%;
        left: 12%;
        animation-delay: 0s;
        background: var(--particle-color-1);
    }

    .unauth-particle:nth-child(2) {
        top: 22%;
        left: 78%;
        animation-delay: 1.1s;
        background: var(--particle-color-2);
    }

    .unauth-particle:nth-child(3) {
        top: 55%;
        left: 18%;
        animation-delay: 2.2s;
        background: var(--particle-color-3);
    }

    .unauth-particle:nth-child(4) {
        top: 72%;
        left: 88%;
        animation-delay: 3.1s;
        background: var(--particle-color-4);
    }

    .unauth-particle:nth-child(5) {
        top: 34%;
        left: 50%;
        animation-delay: 4.3s;
        background: var(--particle-color-1);
    }

    .unauth-particle:nth-child(6) {
        top: 15%;
        left: 65%;
        animation-delay: 5s;
        background: var(--particle-color-2);
    }

    .unauth-particle:nth-child(7) {
        top: 60%;
        left: 30%;
        animation-delay: 6s;
        background: var(--particle-color-3);
    }

    @keyframes auth-float {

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

    .unauth-card {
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

    .unauth-card:hover {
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
    .unauth-art {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        border-radius: 14px;
        background: linear-gradient(180deg, rgba(245, 245, 246, 0.9), rgba(235, 235, 236, 0.9));
        position: relative;
        overflow: hidden;
    }

    .unauth-art svg {
        filter: drop-shadow(0 0 20px var(--glow-color));
        animation: keyFloat 3s infinite ease-in-out;
    }

    @keyframes keyFloat {
        0% {
            transform: translateY(0) rotate(0deg);
        }

        25% {
            transform: translateY(-8px) rotate(5deg);
        }

        50% {
            transform: translateY(0) rotate(0deg);
        }

        75% {
            transform: translateY(-8px) rotate(-5deg);
        }

        100% {
            transform: translateY(0) rotate(0deg);
        }
    }

    /* Text area with fade-in */
    .unauth-body h1 {
        margin: 0 0 8px;
        font-size: 3.2rem;
        letter-spacing: -1px;
        color: var(--text-primary);
        animation: textFade 1.2s ease-out;
    }

    .unauth-body p {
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

    .unauth-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .unauth-btn {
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

    .unauth-btn::before {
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

    .unauth-btn:active::before {
        width: 300px;
        height: 300px;
    }

    .unauth-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px var(--glow-shadow-hover);
        background: linear-gradient(45deg, #1976d2, #42a5f5);
    }

    .unauth-secondary {
        background: transparent;
        border: 1px solid var(--button-border);
        color: var(--button-text);
        padding: 10px 16px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .unauth-secondary:hover {
        background: var(--button-hover-bg);
        border-color: var(--button-hover-border);
    }

    /* Small help text */
    .unauth-meta {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-top: 10px;
        animation: textFade 1.6s ease-out;
    }

    /* Responsive */
    @media (max-width: 720px) {
        .unauth-card {
            grid-template-columns: 1fr;
            text-align: center;
            padding: 24px;
        }

        .unauth-art {
            margin: 0 auto;
            width: calc(100% - 40px);
            max-width: 360px;
        }

        .unauth-body h1 {
            font-size: 2.4rem;
        }
    }
</style>
<div class="unauth-wrapper">
    <!-- Particles (purely decorative) -->
    <div class="unauth-particle"></div>
    <div class="unauth-particle"></div>
    <div class="unauth-particle"></div>
    <div class="unauth-particle"></div>
    <div class="unauth-particle"></div>
    <div class="unauth-particle"></div>
    <div class="unauth-particle"></div>

    <div class="unauth-card" role="region" aria-labelledby="unauth-title" aria-describedby="unauth-desc">
        <!-- SVG Shield + Key -->
        <div class="unauth-art" aria-hidden="false">
            <svg width="280" height="280" viewBox="0 0 280 280" xmlns="http://www.w3.org/2000/svg" role="img"
                aria-label="Shield with key illustration">
                <defs>
                    <linearGradient id="g1" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="var(--svg-bg-start)" />
                        <stop offset="1" stop-color="var(--svg-bg-end)" />
                    </linearGradient>
                    <linearGradient id="g2" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="var(--svg-shield-start)" />
                        <stop offset="1" stop-color="var(--svg-shield-end)" />
                    </linearGradient>
                    <linearGradient id="g3" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="var(--svg-key-start)" />
                        <stop offset="1" stop-color="var(--svg-key-end)" />
                    </linearGradient>
                    <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="10" stdDeviation="20" flood-color="#000"
                            flood-opacity="0.12" />
                    </filter>
                </defs>

                <!-- background rounded square -->
                <rect x="10" y="10" width="260" height="260" rx="24" fill="url(#g1)" />

                <!-- shield outline (background glow) -->
                <ellipse cx="140" cy="150" rx="90" ry="100" fill="var(--svg-glow-fill)" />

                <!-- shield body -->
                <path
                    d="M140 60 C200 60 220 100 220 140 C220 190 140 230 140 230 C140 230 60 190 60 140 C60 100 80 60 140 60 Z"
                    fill="url(#g2)" stroke="var(--svg-shield-stroke)" stroke-width="3" filter="url(#shadow)" />

                <!-- shield inner highlight -->
                <path
                    d="M140 75 C185 75 205 110 205 140 C205 175 140 210 140 210 C140 210 75 175 75 140 C75 110 95 75 140 75 Z"
                    fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="2" />

                <!-- key (horizontal, centered) -->
                <g transform="translate(0, 10)">
                    <!-- key head (bow) -->
                    <circle cx="95" cy="140" r="28" fill="url(#g3)" stroke="var(--svg-key-stroke)"
                        stroke-width="2" />
                    <!-- key hole -->
                    <circle cx="95" cy="140" r="8" fill="var(--svg-shield-stroke)" />
                    <rect x="93" y="148" width="4" height="12" rx="2" fill="var(--svg-shield-stroke)" />

                    <!-- key stem -->
                    <rect x="120" y="134" width="80" height="12" rx="6" fill="url(#g3)"
                        stroke="var(--svg-key-stroke)" stroke-width="2" />

                    <!-- key teeth -->
                    <rect x="165" y="146" width="8" height="14" rx="2" fill="url(#g3)"
                        stroke="var(--svg-key-stroke)" stroke-width="1" />
                    <rect x="180" y="146" width="8" height="10" rx="2" fill="url(#g3)"
                        stroke="var(--svg-key-stroke)" stroke-width="1" />
                    <rect x="150" y="146" width="8" height="18" rx="2" fill="url(#g3)"
                        stroke="var(--svg-key-stroke)" stroke-width="1" />
                </g>

                <!-- question mark badge -->
                <g transform="translate(0, 0)">
                    <circle cx="216" cy="54" r="14" fill="#fff" stroke="var(--svg-shield-stroke)"
                        stroke-width="2" />
                    <text x="216" y="62" font-family="Arial, sans-serif" font-size="20" font-weight="bold"
                        fill="var(--svg-shield-stroke)" text-anchor="middle">?</text>
                </g>
            </svg>
        </div>

        <!-- Text content -->
        <div class="unauth-body">
            <h1 id="unauth-title">401 — Unauthorized</h1>
            <p id="unauth-desc">
                Authentication is required to access this resource. Please sign in with valid credentials or contact
                your administrator for access.
            </p>

            <div class="unauth-actions" role="group" aria-label="Actions">
                <a href="{{ route('welcomeOpenModal') }}" class="unauth-btn" title="Sign in to your account">Sign
                    In</a>
                <a href="{{ route('welcome.index') }}" class="unauth-secondary" title="Back to home">Go Home</a>
                <a href="javascript:history.back()" class="unauth-secondary" title="Go back">Go Back</a>
            </div>

            <div class="unauth-meta" aria-hidden="true">
                Authentication required — server needs to verify your identity before granting access.
            </div>
        </div>
    </div>
</div>
