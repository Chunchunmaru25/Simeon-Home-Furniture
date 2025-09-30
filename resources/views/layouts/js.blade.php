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
            // Global settings here (optional)
            duration: 1000, // values from 0 to 3000, with step 50ms
            once: false, // whether animation should happen only once - while scrolling down
        });
    </script>
