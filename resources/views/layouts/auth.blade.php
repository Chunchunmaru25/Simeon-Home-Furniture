<!-- Trigger button -->
<button id="openAuthModal">Open Auth Modal</button>

<!-- Modal -->
<div class="auth-modal" id="authModal">
    <div class="auth-modal-content">
        <span class="auth-close" id="closeAuthModal">&times;</span>

        <div class="auth-container" id="auth-container">
            <!-- Sign Up -->
            <div class="auth-form-container auth-sign-up-container">
                <form action="#">
                    <h1>Create Account</h1>
                    <div class="auth-social-container">
                        <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social"><i class="fab fa-google-plus-g"></i></a>
                        <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <span>or use your email for registration</span>
                    <input type="text" placeholder="Name" />
                    <input type="email" placeholder="Email" />
                    <input type="password" placeholder="Password" />
                    <button>Sign Up</button>
                </form>
            </div>

            <!-- Sign In -->
            <div class="auth-form-container auth-sign-in-container">
                <form action="#">
                    <h1>Sign in</h1>
                    <div class="auth-social-container">
                        <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social"><i class="fab fa-google-plus-g"></i></a>
                        <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <span>or use your account</span>
                    <input type="email" placeholder="Email" />
                    <input type="password" placeholder="Password" />
                    <a href="#">Forgot your password?</a>
                    <button>Sign In</button>
                </form>
            </div>

            <!-- Overlay -->
            <div class="auth-overlay-container">
                <div class="auth-overlay">
                    <div class="auth-overlay-panel auth-overlay-left">
                        <h1>Welcome Back!</h1>
                        <p>To keep connected with us please login with your personal info</p>
                        <button class="auth-ghost" id="auth-signIn">Sign In</button>
                    </div>
                    <div class="auth-overlay-panel auth-overlay-right">
                        <h1>Hello, Friend!</h1>
                        <p>Enter your personal details and start journey with us</p>
                        <button class="auth-ghost" id="auth-signUp">Sign Up</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modal background */
    .auth-modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        justify-content: center;
        align-items: center;
    }

    /* Modal content with animation */
    .auth-modal-content {
        background: transparent;
        width: 768px;
        max-width: 95%;
        position: relative;
        animation: modalFadeIn 0.4s ease;
        transform: scale(0.8);
        animation-fill-mode: forwards;
    }

    /* Close button */
    .auth-close {
        color: #fff;
        font-size: 28px;
        font-weight: bold;
        position: absolute;
        right: -40px;
        top: 0;
        cursor: pointer;
        transition: 0.3s;
    }

    .auth-close:hover {
        color: #FF4B2B;
    }

    /* Animation keyframes */
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.8);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .auth-modal-content {
            width: 95%;
        }

        #auth-container.auth-container {
            width: 100% !important;
            min-height: 500px;
        }

        #auth-container .auth-overlay-container {
            display: none;
            /* Hide overlay for small screens */
        }

        #auth-container .auth-form-container {
            width: 100% !important;
            position: relative;
            opacity: 1 !important;
            transform: translateX(0) !important;
        }
    }

    @media (max-width: 480px) {
        #auth-container form {
            padding: 20px;
        }

        #auth-container h1 {
            font-size: 20px;
        }

        #auth-container input {
            padding: 10px;
        }

        #auth-container button {
            padding: 10px 25px;
        }
    }

    @import url('https://fonts.googleapis.com/css?family=Montserrat:400,800');

    * {
        box-sizing: border-box;
    }

    body {
        background: #f6f5f7;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        font-family: 'Montserrat', sans-serif;
        height: 100vh;
        margin: -20px 0 50px;
    }

    /* Headings */
    #auth-container h1 {
        font-weight: bold;
        margin: 0;
    }

    #auth-container h2 {
        text-align: center;
    }

    /* Paragraphs */
    #auth-container p {
        font-size: 14px;
        font-weight: 100;
        line-height: 20px;
        letter-spacing: 0.5px;
        margin: 20px 0 30px;
    }

    /* Span text */
    #auth-container span {
        font-size: 12px;
    }

    /* Links */
    #auth-container a {
        color: #333;
        font-size: 14px;
        text-decoration: none;
        margin: 15px 0;
    }

    /* Buttons */
    #auth-container button {
        border-radius: 20px;
        border: 1px solid #FF4B2B;
        background-color: #FF4B2B;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: bold;
        padding: 12px 45px;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: transform 80ms ease-in;
    }

    #auth-container button:active {
        transform: scale(0.95);
    }

    #auth-container button:focus {
        outline: none;
    }

    #auth-container button.auth-ghost {
        background-color: transparent;
        border-color: #FFFFFF;
    }

    /* Forms */
    #auth-container form {
        background-color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 50px;
        height: 100%;
        text-align: center;
    }

    /* Inputs */
    #auth-container input {
        background-color: #eee;
        border: none;
        padding: 12px 15px;
        margin: 8px 0;
        width: 100%;
    }

    /* Container */
    #auth-container.auth-container {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25),
            0 10px 10px rgba(0, 0, 0, 0.22);
        position: relative;
        overflow: hidden;
        width: 768px;
        max-width: 100%;
        min-height: 480px;
    }

    /* Form Panels */
    #auth-container .auth-form-container {
        position: absolute;
        top: 0;
        height: 100%;
        transition: all 0.6s ease-in-out;
    }

    #auth-container .auth-sign-in-container {
        left: 0;
        width: 50%;
        z-index: 2;
    }

    #auth-container.right-panel-active .auth-sign-in-container {
        transform: translateX(100%);
    }

    #auth-container .auth-sign-up-container {
        left: 0;
        width: 50%;
        opacity: 0;
        z-index: 1;
    }

    #auth-container.right-panel-active .auth-sign-up-container {
        transform: translateX(100%);
        opacity: 1;
        z-index: 5;
        animation: auth-show 0.6s;
    }

    @keyframes auth-show {

        0%,
        49.99% {
            opacity: 0;
            z-index: 1;
        }

        50%,
        100% {
            opacity: 1;
            z-index: 5;
        }
    }

    /* Overlay */
    #auth-container .auth-overlay-container {
        position: absolute;
        top: 0;
        left: 50%;
        width: 50%;
        height: 100%;
        overflow: hidden;
        transition: transform 0.6s ease-in-out;
        z-index: 100;
    }

    #auth-container.right-panel-active .auth-overlay-container {
        transform: translateX(-100%);
    }

    #auth-container .auth-overlay {
        background: linear-gradient(to right, #FF4B2B, #FF416C);
        color: #FFFFFF;
        position: relative;
        left: -100%;
        height: 100%;
        width: 200%;
        transform: translateX(0);
        transition: transform 0.6s ease-in-out;
    }

    #auth-container.right-panel-active .auth-overlay {
        transform: translateX(50%);
    }

    /* Overlay Panels */
    #auth-container .auth-overlay-panel {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 40px;
        text-align: center;
        top: 0;
        height: 100%;
        width: 50%;
        transform: translateX(0);
        transition: transform 0.6s ease-in-out;
    }

    #auth-container .auth-overlay-left {
        transform: translateX(-20%);
    }

    #auth-container.right-panel-active .auth-overlay-left {
        transform: translateX(0);
    }

    #auth-container .auth-overlay-right {
        right: 0;
        transform: translateX(0);
    }

    #auth-container.right-panel-active .auth-overlay-right {
        transform: translateX(20%);
    }

    /* Social Icons */
    #auth-container .auth-social-container {
        margin: 20px 0;
    }

    #auth-container .auth-social-container a {
        border: 1px solid #DDDDDD;
        border-radius: 50%;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        margin: 0 5px;
        height: 40px;
        width: 40px;
    }
</style>

<script>
    const modal = document.getElementById("authModal");
    const openModalBtn = document.getElementById("openAuthModal");
    const closeModalBtn = document.getElementById("closeAuthModal");
    const container = document.getElementById("auth-container");
    const signUpButton = document.getElementById('auth-signUp');
    const signInButton = document.getElementById('auth-signIn');

    // Open modal
    openModalBtn.onclick = () => {
        modal.style.display = "flex";
    }

    // Close modal
    closeModalBtn.onclick = () => {
        modal.style.display = "none";
    }

    // Close when clicking outside
    window.onclick = (e) => {
        if (e.target === modal) modal.style.display = "none";
    }

    // Switch panels
    signUpButton.addEventListener('click', () => {
        container.classList.add("right-panel-active");
    });
    signInButton.addEventListener('click', () => {
        container.classList.remove("right-panel-active");
    });
</script>
