<!-- Script to open modal -->
@if (request('openAuthModal') == true)
    <script>
        window.addEventListener("load", function() {
            var modal = document.getElementById('authModal');
            if (modal) modal.style.display = "flex";
        });
    </script>
@endif
<!-- Trigger button -->
<button id="openAuthModal">Open Auth Modal</button>

<!-- Modal -->
<div class="auth-modal" id="authModal">
    <div class="auth-modal-content">
        <span class="auth-close" id="closeAuthModal">&times;</span>

        <div class="auth-container" id="auth-container">
            @if ($errors->any())
                <div id="authErrorPopup" class="auth-error-popup">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Sign Up -->
            <div class="auth-form-container auth-sign-up-container">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <h1>Create Account</h1>
                    <div class="auth-social-container">
                        <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social"><i class="fab fa-google-plus-g"></i></a>
                        <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <span>or use your email for registration</span>
                    <input type="text" placeholder="Firstname" name="firstname" required
                        style="text-transform: capitalize" />
                    <input type="text" placeholder="Lastname" name="lastname" required
                        style="text-transform: capitalize" />
                    <input type="email" placeholder="Email" name="email" required />
                    <input type="password" placeholder="Password" name="password" required />
                    <input type="password" placeholder="ConfirmPassword" name="password_confirmation" required />
                    <a class="HasAccount">Already Have Account?</a>
                    <button type="submit">Sign Up</button>
                </form>
            </div>

            <!-- Sign In -->
            <div class="auth-form-container auth-sign-in-container">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <h1>Sign in</h1>
                    <div class="auth-social-container">
                        <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social"><i class="fab fa-google-plus-g"></i></a>
                        <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <span>or use your account</span>
                    <input type="email" placeholder="Email" name="email" required />
                    <input type="password" placeholder="Password" name="password" required />
                    <a class="CreateAccount">No Account? Register Here!</a>
                    <button type="submit">Sign In</button>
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let popup = document.getElementById("authErrorPopup");
        if (popup) {
            // Show popup with fade+slide
            setTimeout(() => popup.classList.add("show"), 100);

            // Auto-hide after 4 seconds
            setTimeout(() => popup.classList.remove("show"), 4000);
        }
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if ($errors->any())
            // If there are errors, force modal open
            let modal = document.getElementById("authModal");
            if (modal) {
                modal.style.display = "flex"; // fallback if you use display
            }
        @endif
    });
</script>


<script>
    const modal = document.getElementById("authModal");
    const openModalBtn = document.getElementById("openAuthModal");
    const closeModalBtn = document.getElementById("closeAuthModal");
    const container = document.getElementById("auth-container");
    const signUpButton = document.getElementById('auth-signUp');
    const signInButton = document.getElementById('auth-signIn');
    const HasAccount = document.querySelector('.HasAccount');
    const CreateAccount = document.querySelector('.CreateAccount');

    // Open modal
    openModalBtn.onclick = () => {
        modal.style.display = "flex";
    }

    // Close modal
    closeModalBtn.onclick = () => {
        container.classList.remove("right-panel-active");
        modal.style.display = "none";
    }

    // Close when clicking outside
    window.onclick = (e) => {
        if (e.target === modal) {
            container.classList.remove("right-panel-active");
            modal.style.display = "none";
        }
    }

    // Switch panels
    signUpButton.addEventListener('click', () => {
        container.classList.add("right-panel-active");
    });
    CreateAccount.addEventListener('click', () => {
        container.classList.add("right-panel-active");
    });

    signInButton.addEventListener('click', () => {
        container.classList.remove("right-panel-active");
    });
    HasAccount.addEventListener('click', () => {
        container.classList.remove("right-panel-active");
    });
</script>
