    <!-- Js Plugins -->
    <script src="{{ asset('male-fashion/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('male-fashion/js/bootstrap.min.js') }}"></script> {{-- Bootstrap components --}}
    {{-- <script src="{{ asset('male-fashion/js/jquery.nice-select.min.js') }}"></script> custom select boxes --}}
    {{-- <script src="{{ asset('male-fashion/js/jquery.nicescroll.min.js') }}"></script>  --}}
    <script src="{{ asset('male-fashion/js/jquery.magnific-popup.min.js') }}"></script> {{-- image/video lightbox popups --}}
    <script src="{{ asset('male-fashion/js/jquery.slicknav.js') }}"></script> {{-- mobile nav menu --}}
    <script src="{{ asset('male-fashion/js/mixitup.min.js') }}"></script> {{-- filtering/sorting grids --}}
    <script src="{{ asset('male-fashion/js/owl.carousel.min.js') }}"></script> {{-- Owl Carousel sliders --}}
    <script src="{{ asset('male-fashion/js/main.js') }}"></script> {{-- main --}}

    <!-- Cozastore Scripts -->
    <script src="{{ asset('cozastore-master/vendor/animsition/js/animsition.min.js') }}"></script>
    <script src="{{ asset('cozastore-master/js/main.js') }}"></script>

    <script src="{{ asset('js/main.js') }}"></script>

    {{-- AOS --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
    </script>

    <script>
        AOS.init({
            duration: 1000,
            once: false,
        });
    </script>
    <script>
        window.IS_AUTHENTICATED = @json(Auth::check());
    </script>
    <script>
        const VISIT_ID = crypto.randomUUID();
    </script>
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        window.addEventListener('load', () => {
            window.scrollTo(0, 0);
        });
    </script>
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
    <script src="{{ asset('js\admin\cookie.js') }}"></script>
    {{-- <script type="module" src="{{ asset('js/ArModel.js') }}"></script> --}}
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
