<style>
    /* ============================= 404 NOT FOUND - Lost Explorer (Enhanced) ============================= */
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
        --text-primary: #01579b;
        --text-secondary: #424242;
        --text-muted: #757575;
        --button-border: #90caf9;
        --button-text: #1976d2;
        --button-hover-bg: #e3f2fd;
        --button-hover-border: #42a5f5;
        --svg-sky-start: #e3f2fd;
        --svg-sky-end: #bbdefb;
        --svg-compass-start: #ffb74d;
        --svg-compass-end: #ff9800;
        --svg-ground: #a5d6a7;
        --svg-path: #689f38;
        --svg-explorer-body: #795548;
        --svg-explorer-head: #ffcc80;
        --svg-explorer-eyes: #424242;
        --svg-explorer-hat: #3e2723;
        --svg-explorer-backpack: #8d6e63;
        --svg-compass-stroke: #bf360c;
        --svg-compass-needle: #d32f2f;
        --svg-text-white: #fff;
        --svg-question-mark: #ff7043;
        --svg-map-fill: #fff3e0;
        --svg-map-stroke: #ff9800;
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

    .notfound-wrapper {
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

    /* Floating particles like stars or bubbles */
    .notfound-particle {
        position: absolute;
        width: 10px;
        height: 10px;
        background: var(--particle-base);
        border-radius: 50%;
        animation: notfound-float 8s infinite ease-in-out, pulse 3s infinite;
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.6);
    }

    .notfound-particle:nth-child(1) {
        top: 15%;
        left: 10%;
        animation-delay: 0s;
        background: var(--particle-color-1);
    }

    .notfound-particle:nth-child(2) {
        top: 25%;
        left: 85%;
        animation-delay: 1.5s;
        background: var(--particle-color-2);
    }

    .notfound-particle:nth-child(3) {
        top: 50%;
        left: 15%;
        animation-delay: 3s;
        background: var(--particle-color-3);
    }

    .notfound-particle:nth-child(4) {
        top: 70%;
        left: 90%;
        animation-delay: 4.5s;
        background: var(--particle-color-1);
    }

    .notfound-particle:nth-child(5) {
        top: 35%;
        left: 50%;
        animation-delay: 6s;
        background: var(--particle-color-2);
    }

    .notfound-particle:nth-child(6) {
        top: 20%;
        left: 70%;
        animation-delay: 7.5s;
        background: var(--particle-color-3);
    }

    .notfound-particle:nth-child(7) {
        top: 65%;
        left: 25%;
        animation-delay: 9s;
        background: var(--particle-color-1);
    }

    @keyframes notfound-float {

        0%,
        100% {
            transform: translateY(0) rotate(0deg);
            opacity: 0.4;
        }

        50% {
            transform: translateY(-25px) rotate(360deg);
            opacity: 1;
        }
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.3);
        }
    }

    .notfound-card {
        width: 800px;
        max-width: 96%;
        background: var(--secondary-bg);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 40px;
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 30px;
        align-items: center;
        box-shadow: 0 25px 55px rgba(0, 0, 0, 0.15), 0 0 35px var(--glow-color);
        animation: cardEntrance 1.2s ease-out;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .notfound-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 35px 70px rgba(0, 0, 0, 0.2), 0 0 50px var(--glow-color);
    }

    @keyframes cardEntrance {
        from {
            opacity: 0;
            transform: translateY(40px) scale(0.9);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* SVG container with glow */
    .notfound-art {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        border-radius: 16px;
        background: linear-gradient(180deg, rgba(227, 242, 253, 0.9), rgba(179, 229, 252, 0.9));
        position: relative;
        overflow: hidden;
    }

    .notfound-art svg {
        filter: drop-shadow(0 0 25px var(--glow-color));
        animation: explorerWander 4s infinite ease-in-out;
    }

    @keyframes explorerWander {

        0%,
        100% {
            transform: translateX(0) rotate(0deg);
        }

        25% {
            transform: translateX(10px) rotate(5deg);
        }

        50% {
            transform: translateX(-10px) rotate(-5deg);
        }

        75% {
            transform: translateX(5px) rotate(3deg);
        }
    }

    /* Text area with fade-in */
    .notfound-body h1 {
        margin: 0 0 10px;
        font-size: 3.5rem;
        letter-spacing: -1px;
        color: var(--text-primary);
        animation: textFade 1.4s ease-out;
    }

    .notfound-body p {
        color: var(--text-secondary);
        margin: 0 0 25px;
        line-height: 1.6;
        font-size: 1.1rem;
        animation: textFade 1.6s ease-out;
    }

    @keyframes textFade {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .notfound-actions {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .notfound-btn {
        display: inline-block;
        background: var(--primary-gradient);
        color: white;
        padding: 12px 20px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 10px 25px rgba(41, 182, 246, 0.2);
        transition: transform 0.2s ease, box-shadow 0.2s, background 0.3s;
        position: relative;
        overflow: hidden;
    }

    .notfound-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.7s, height 0.7s;
    }

    .notfound-btn:active::before {
        width: 350px;
        height: 350px;
    }

    .notfound-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(41, 182, 246, 0.25);
        background: linear-gradient(45deg, #29b6f6, #4fc3f7);
    }

    .notfound-secondary {
        background: transparent;
        border: 1px solid var(--button-border);
        color: var(--button-text);
        padding: 12px 18px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .notfound-secondary:hover {
        background: var(--button-hover-bg);
        border-color: var(--button-hover-border);
    }

    /* Small help text */
    .notfound-meta {
        font-size: 0.95rem;
        color: var(--text-muted);
        margin-top: 12px;
        animation: textFade 1.8s ease-out;
    }

    /* Responsive */
    @media (max-width: 720px) {
        .notfound-card {
            grid-template-columns: 1fr;
            text-align: center;
            padding: 28px;
        }

        .notfound-art {
            margin: 0 auto;
            width: calc(100% - 50px);
            max-width: 380px;
        }

        .notfound-body h1 {
            font-size: 2.6rem;
        }
    }
</style>
<div class="notfound-wrapper"> <!-- Particles (purely decorative) -->
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-card" role="region" aria-labelledby="notfound-title" aria-describedby="notfound-desc">
        <!-- SVG Lost Explorer -->
        <div class="notfound-art" aria-hidden="false">
            <svg width="300" height="300" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg" role="img"
                aria-label="Lost explorer illustration for 404 not found">
                <defs>
                    <linearGradient id="sky" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0" stop-color="var(--svg-sky-start)" />
                        <stop offset="1" stop-color="var(--svg-sky-end)" />
                    </linearGradient>
                    <linearGradient id="compass" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="var(--svg-compass-start)" />
                        <stop offset="1" stop-color="var(--svg-compass-end)" />
                    </linearGradient>
                    <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="15" stdDeviation="25" flood-color="#000"
                            flood-opacity="0.1" />
                    </filter>
                </defs>

                <!-- Background sky -->
                <rect x="0" y="0" width="300" height="300" fill="url(#sky)" />

                <!-- Ground/path -->
                <path d="M0 250 Q75 220 150 240 T300 250 L300 300 L0 300 Z" fill="var(--svg-ground)" />

                <!-- Broken path lines -->
                <path d="M50 240 L100 235 M120 238 L180 242 M200 240 L250 245" stroke="var(--svg-path)" stroke-width="3"
                    stroke-linecap="round" stroke-dasharray="10,5" />

                <!-- Explorer figure -->
                <g transform="translate(120,180)" filter="url(#shadow)">
                    <!-- Body -->
                    <ellipse cx="20" cy="25" rx="15" ry="20"
                        fill="var(--svg-explorer-body)" />
                    <!-- Head -->
                    <circle cx="20" cy="10" r="12" fill="var(--svg-explorer-head)" />
                    <!-- Eyes -->
                    <circle cx="16" cy="8" r="2" fill="var(--svg-explorer-eyes)" />
                    <circle cx="24" cy="8" r="2" fill="var(--svg-explorer-eyes)" />
                    <!-- Mouth (confused) -->
                    <path d="M16 14 Q20 18 24 14" stroke="var(--svg-explorer-eyes)" stroke-width="2" fill="none"
                        stroke-linecap="round" />
                    <!-- Hat -->
                    <ellipse cx="20" cy="2" rx="14" ry="6"
                        fill="var(--svg-explorer-hat)" />
                    <!-- Backpack -->
                    <rect x="5" y="20" width="10" height="15" rx="3"
                        fill="var(--svg-explorer-backpack)" />
                </g>

                <!-- Compass -->
                <g transform="translate(180,150)" filter="url(#shadow)">
                    <circle cx="0" cy="0" r="25" fill="url(#compass)" stroke="var(--svg-compass-stroke)"
                        stroke-width="2" />
                    <!-- Compass needle -->
                    <path d="M0 -15 L5 0 L0 15 L-5 0 Z" fill="var(--svg-compass-needle)" />
                    <!-- Cardinal directions -->
                    <text x="0" y="-20" text-anchor="middle" fill="var(--svg-text-white)" font-size="10"
                        font-weight="bold">N</text>
                    <text x="20" y="5" text-anchor="middle" fill="var(--svg-text-white)" font-size="10"
                        font-weight="bold">E</text>
                    <text x="0" y="30" text-anchor="middle" fill="var(--svg-text-white)" font-size="10"
                        font-weight="bold">S</text>
                    <text x="-20" y="5" text-anchor="middle" fill="var(--svg-text-white)" font-size="10"
                        font-weight="bold">W</text>
                </g>

                <!-- Question mark floating -->
                <g transform="translate(60,100)" filter="url(#shadow)">
                    <text x="0" y="0" fill="var(--svg-question-mark)" font-size="60" font-weight="bold"
                        font-family="Arial, sans-serif">?</text>
                </g>

                <!-- Torn map piece -->
                <g transform="translate(200,80)" filter="url(#shadow)">
                    <path d="M0 0 L40 10 L50 40 L20 50 L-10 30 Z" fill="var(--svg-map-fill)"
                        stroke="var(--svg-map-stroke)" stroke-width="2" />
                    <!-- Map lines -->
                    <path d="M5 10 L35 15 M10 20 L40 25 M0 30 L30 35" stroke="var(--svg-map-stroke)"
                        stroke-width="1" />
                </g>
            </svg>
        </div>

        <!-- Text content -->
        <div class="notfound-body">
            <h1 id="notfound-title">404 — Not Found</h1>
            <p id="notfound-desc">
                Oops! It looks like you've wandered off the beaten path. The page you're seeking seems to have vanished
                into the digital wilderness.
            </p>

            <div class="notfound-actions" role="group" aria-label="Actions">
                <a href="/" class="notfound-btn" title="Back to home">Go Home</a>
                <a href="javascript:history.back()" class="notfound-secondary" title="Go back">Go back</a>
            </div>

            <div class="notfound-meta" aria-hidden="true">
                Lost in cyberspace — the requested page could not be found.
            </div>
        </div>
    </div>
</div>
