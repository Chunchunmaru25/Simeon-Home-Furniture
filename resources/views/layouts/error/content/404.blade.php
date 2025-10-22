<style>
    /* ===============================
       404 PAGE - Furniture Theme
       =============================== */
    .notfound-wrapper {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: #f7f7f7;
        overflow: hidden;
        background: url('{{ asset('images/assets/banner-bed.jpg') }}') no-repeat center center fixed;
        background-size: cover;
    }

    /* Floating particles */
    .notfound-particle {
        position: absolute;
        width: 10px;
        height: 10px;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        animation: notfound-float 6s infinite ease-in-out;
    }

    .notfound-particle:nth-child(1) {
        top: 10%;
        left: 10%;
        animation-delay: 0s;
    }

    .notfound-particle:nth-child(2) {
        top: 20%;
        left: 80%;
        animation-delay: 1s;
    }

    .notfound-particle:nth-child(3) {
        top: 50%;
        left: 20%;
        animation-delay: 2s;
    }

    .notfound-particle:nth-child(4) {
        top: 70%;
        left: 90%;
        animation-delay: 3s;
    }

    .notfound-particle:nth-child(5) {
        top: 30%;
        left: 50%;
        animation-delay: 4s;
    }

    @keyframes notfound-float {

        0%,
        100% {
            transform: translateY(0) rotate(0);
            opacity: 0.5;
        }

        50% {
            transform: translateY(-20px) rotate(180deg);
            opacity: 1;
        }
    }

    /* Container */
    .notfound-container {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        width: 600px;
        max-width: 90%;
        text-align: center;
        padding: 80px 20px 60px;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
        animation: notfound-slideIn 1s ease-out;
    }

    @keyframes notfound-slideIn {
        from {
            transform: translateY(50px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* 404 Title */
    .notfound-title {
        font-size: 12rem;
        color: #b4b3b3;
        position: absolute;
        top: 40px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 0;
        user-select: none;
        pointer-events: none;
        animation: notfound-glitch 2s infinite;
    }

    @keyframes notfound-glitch {

        0%,
        100% {
            transform: translateX(-50%) skew(0deg);
        }

        10% {
            transform: translateX(-50%) skew(-2deg);
        }

        20% {
            transform: translateX(-50%) skew(2deg);
        }

        30% {
            transform: translateX(-50%) skew(-1deg);
        }

        40% {
            transform: translateX(-50%) skew(1deg);
        }

        50% {
            transform: translateX(-50%) skew(0deg);
        }
    }

    /* Image */
    .notfound-img {
        width: 220px;
        position: relative;
        top: 60px;
        z-index: 2;
        pointer-events: none;
        user-drag: none;
        -webkit-user-drag: none;
        animation: notfound-bounce 3s infinite;
    }

    @keyframes notfound-bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: translateY(0);
        }

        40% {
            transform: translateY(-10px);
        }

        60% {
            transform: translateY(-5px);
        }
    }

    /* Heading & text */
    .notfound-heading {
        font-size: 2rem;
        color: #333;
        margin-top: 40px;
        z-index: 3;
        position: relative;
        animation: notfound-fadeInUp 1.5s ease-out;
    }

    .notfound-text {
        color: #666;
        margin: 10px 0 35px;
        font-size: 1rem;
        position: relative;
        z-index: 3;
        animation: notfound-fadeInUp 2s ease-out;
    }

    @keyframes notfound-fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Button */
    .notfound-btn {
        display: inline-block;
        background: linear-gradient(45deg, #ffb300, #ff9a00);
        color: #fff;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        z-index: 3;
        box-shadow: 0 4px 15px rgba(255, 179, 0, 0.3);
    }

    .notfound-btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .notfound-btn:hover::before {
        left: 100%;
    }

    .notfound-btn:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 8px 25px rgba(255, 179, 0, 0.4);
    }
</style>

<div class="notfound-wrapper">
    {{-- Floating particles --}}
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>
    <div class="notfound-particle"></div>

    {{-- 404 content --}}
    <div class="notfound-container">
        <h1 class="notfound-title">404</h1>
        <img src="{{ asset('images/assets/sofa-png.png') }}" alt="Broken furniture" class="notfound-img">
        <h2 class="notfound-heading">Page Not Found</h2>
        <p class="notfound-text">Sorry, the page you’re looking for doesn’t exist or has been moved.</p>
        <a href="{{ url('/') }}" class="notfound-btn">Back to Home</a>
    </div>
</div>
