<style>
    /* ============================= 503 SERVICE UNAVAILABLE - Server Maintenance (Enhanced) ============================= */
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
        --svg-server-fill: #ececec;
        --svg-server-stroke: #e0e0e0;
        --svg-rack-fill: #d7d7d7;
        --svg-wrench-fill: #ffb74d;
        --svg-wrench-stroke: #ff9800;
        --svg-sparks: #ff7043;
        --svg-badge-fill: #ff7043;
        --svg-text-white: #fff;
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

    .service-wrapper {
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
    .service-particle {
        position: absolute;
        width: 8px;
        height: 8px;
        background: var(--particle-base);
        border-radius: 50%;
        animation: service-float 6s infinite ease-in-out, pulse 2s infinite;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
    }

    .service-particle:nth-child(1) {
        top: 10%;
        left: 12%;
        animation-delay: 0s;
        background: var(--particle-color-1);
    }

    .service-particle:nth-child(2) {
        top: 22%;
        left: 78%;
        animation-delay: 1.1s;
        background: var(--particle-color-2);
    }

    .service-particle:nth-child(3) {
        top: 55%;
        left: 18%;
        animation-delay: 2.2s;
        background: var(--particle-color-3);
    }

    .service-particle:nth-child(4) {
        top: 72%;
        left: 88%;
        animation-delay: 3.1s;
        background: var(--particle-color-4);
    }

    .service-particle:nth-child(5) {
        top: 34%;
        left: 50%;
        animation-delay: 4.3s;
        background: var(--particle-color-1);
    }

    .service-particle:nth-child(6) {
        top: 15%;
        left: 65%;
        animation-delay: 5s;
        background: var(--particle-color-2);
    }

    .service-particle:nth-child(7) {
        top: 60%;
        left: 30%;
        animation-delay: 6s;
        background: var(--particle-color-3);
    }

    @keyframes service-float {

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

    .service-card {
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

    .service-card:hover {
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
    .service-art {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        border-radius: 14px;
        background: linear-gradient(180deg, rgba(245, 245, 246, 0.9), rgba(235, 235, 236, 0.9));
        position: relative;
        overflow: hidden;
    }

    .service-art svg {
        filter: drop-shadow(0 0 20px var(--glow-color));
        animation: serverShake 2s infinite;
    }

    @keyframes serverShake {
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
    .service-body h1 {
        margin: 0 0 8px;
        font-size: 3.2rem;
        letter-spacing: -1px;
        color: var(--text-primary);
        animation: textFade 1.2s ease-out;
    }

    .service-body p {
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

    .service-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .service-btn {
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

    .service-btn::before {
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

    .service-btn:active::before {
        width: 300px;
        height: 300px;
    }

    .service-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px var(--glow-shadow-hover);
        background: linear-gradient(45deg, #ff7043, #ff8a65);
    }

    .service-secondary {
        background: transparent;
        border: 1px solid var(--button-border);
        color: var(--button-text);
        padding: 10px 16px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .service-secondary:hover {
        background: var(--button-hover-bg);
        border-color: var(--button-hover-border);
    }

    /* Small help text */
    .service-meta {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-top: 10px;
        animation: textFade 1.6s ease-out;
    }

    /* Responsive */
    @media (max-width: 720px) {
        .service-card {
            grid-template-columns: 1fr;
            text-align: center;
            padding: 24px;
        }

        .service-art {
            margin: 0 auto;
            width: calc(100% - 40px);
            max-width: 360px;
        }

        .service-body h1 {
            font-size: 2.4rem;
        }
    }
</style>
<div class="service-wrapper"> <!-- Particles (purely decorative) -->
    <div class="service-particle"></div>
    <div class="service-particle"></div>
    <div class="service-particle"></div>
    <div class="service-particle"></div>
    <div class="service-particle"></div>
    <div class="service-particle"></div>
    <div class="service-particle"></div>
    <div class="service-card" role="region" aria-labelledby="service-title" aria-describedby="service-desc">
        <!-- SVG Server Maintenance -->
        <div class="service-art" aria-hidden="false">
            <svg width="280" height="280" viewBox="0 0 280 280" xmlns="http://www.w3.org/2000/svg" role="img"
                aria-label="Server maintenance illustration">
                <defs>
                    <linearGradient id="g1" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="var(--svg-bg-start)" />
                        <stop offset="1" stop-color="var(--svg-bg-end)" />
                    </linearGradient>
                    <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="10" stdDeviation="20" flood-color="#000"
                            flood-opacity="0.12" />
                    </filter>
                </defs>

                <!-- background rounded square -->
                <rect x="10" y="10" width="260" height="260" rx="24" fill="url(#g1)" />

                <!-- server rack -->
                <g transform="translate(50,50)" filter="url(#shadow)">
                    <!-- rack outline -->
                    <rect x="0" y="0" width="180" height="180" rx="10" fill="var(--svg-server-fill)"
                        stroke="var(--svg-server-stroke)" stroke-width="2" />
                    <!-- server units -->
                    <rect x="10" y="20" width="160" height="30" rx="5" fill="var(--svg-rack-fill)" />
                    <rect x="10" y="60" width="160" height="30" rx="5" fill="var(--svg-rack-fill)" />
                    <rect x="10" y="100" width="160" height="30" rx="5" fill="var(--svg-rack-fill)" />
                    <!-- lights/indicators -->
                    <circle cx="20" cy="35" r="3" fill="#4caf50" />
                    <circle cx="35" cy="35" r="3" fill="#ff9800" />
                    <circle cx="20" cy="75" r="3" fill="#f44336" />
                    <circle cx="35" cy="75" r="3" fill="#ff9800" />
                    <circle cx="20" cy="115" r="3" fill="#4caf50" />
                    <circle cx="35" cy="115" r="3" fill="#ff9800" />
                </g>

                <!-- wrench/spanner -->
                <g transform="translate(120,120)" filter="url(#shadow)">
                    <path d="M20 10 L30 0 L40 10 L30 20 Z" fill="var(--svg-wrench-fill)"
                        stroke="var(--svg-wrench-stroke)" stroke-width="2" />
                    <rect x="25" y="20" width="10" height="40" rx="5" fill="var(--svg-wrench-fill)"
                        stroke="var(--svg-wrench-stroke)" stroke-width="2" />
                </g>

                <!-- sparks or maintenance indicator -->
                <g transform="translate(80,80)">
                    <circle cx="0" cy="0" r="2" fill="var(--svg-sparks)" />
                    <circle cx="10" cy="-5" r="1.5" fill="var(--svg-sparks)" />
                    <circle cx="-8" cy="8" r="1" fill="var(--svg-sparks)" />
                    <circle cx="15" cy="10" r="1.5" fill="var(--svg-sparks)" />
                </g>

                <!-- small badge with 503 -->
                <g transform="translate(0,0)">
                    <circle cx="216" cy="54" r="16" fill="var(--svg-badge-fill)" opacity="0.95" />
                    <text x="216" y="60" text-anchor="middle" fill="var(--svg-text-white)" font-size="12"
                        font-weight="bold">503</text>
                </g>
            </svg>
        </div>

        <!-- Text content -->
        <div class="service-body">
            <h1 id="service-title">503 — Service Unavailable</h1>
            <p id="service-desc">
                The server is temporarily unable to handle your request due to maintenance or overload. Please try again
                later.
            </p>

            <div class="service-actions" role="group" aria-label="Actions">
                <a href="/" class="service-btn" title="Back to home">Go Home</a>
                <a href="javascript:history.back()" class="service-secondary" title="Go back">Go Back</a>
            </div>

            <div class="service-meta" aria-hidden="true">
                Service temporarily down — the server is currently unable to process requests.
            </div>
        </div>
    </div>
</div>
