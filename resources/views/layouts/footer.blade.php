<!-- Start Footer Section -->
<footer class="footer-section skeleton-container" style="margin-top:200px;">

    <!-- Skeleton Background -->
    {{-- <div class="skeleton skeleton-bg" style="height:350px;"></div> --}}

    <!-- Skeleton Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8">

                <div class="skeleton skeleton-medium"></div>
                <div class="skeleton skeleton-small"></div>

                <div class="d-flex gap-2 mt-2">
                    <div class="skeleton skeleton-small" style="width:150px;"></div>
                    <div class="skeleton skeleton-small" style="width:150px;"></div>
                    <div class="skeleton skeleton-icon"></div>
                </div>

            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-4">
                <div class="skeleton skeleton-medium"></div>
                <div class="skeleton skeleton-medium"></div>
                <div class="skeleton skeleton-medium"></div>

                <div class="mt-3">
                    <span class="skeleton skeleton-icon"></span>
                    <span class="skeleton skeleton-icon"></span>
                    <span class="skeleton skeleton-icon"></span>
                    <span class="skeleton skeleton-icon"></span>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row">
                    <div class="col-3">
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-small"></div>
                    </div>
                    <div class="col-3">
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-small"></div>
                    </div>
                    <div class="col-3">
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-small"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- REAL FOOTER -->
    <div class="real-content">

        <div class="container relative">

            <div class="sofa-img">
                <img src="{{ asset('images/assets/sofa-png.png') }}" class="img-fluid">
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="subscription-form">
                        <h3 class="d-flex align-items-center">
                            <span class="me-1">
                                <img src="{{ asset('images/svg/envelope.svg') }}" class="img-fluid">
                            </span>
                            <span>Subscribe to Newsletter</span>
                        </h3>

                        <form action="{{ route('subscribe') }}" method="post" class="row g-3">
                            @csrf

                            <div class="col-auto">
                                <input type="text" name="name" class="form-control" placeholder="Enter your name"
                                    required>
                            </div>

                            <div class="col-auto">
                                <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                    required>
                            </div>

                            <div class="col-auto">
                                <button id="submit" type="submit" class="btn btn-primary"
                                    style="background-color: black;">
                                    <span class="fa fa-paper-plane"></span>
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>


            <div class="row mb-5">
                <div class="col-lg-4">

                    <div class="mb-4 footer-logo-wrap">
                        <a href="#" class="footer-logo">Simeon Home Furniture<span>.</span></a>
                    </div>

                    <p class="mb-4">
                        Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada.
                    </p>

                    <ul class="list-unstyled custom-social">
                        <li><a href="#"><span class="fa fa-facebook-f"></span></a></li>
                        <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                        <li><a href="#"><span class="fa fa-instagram"></span></a></li>
                        <li><a href="#"><span class="fa fa-linkedin"></span></a></li>
                    </ul>

                </div>

                <div class="col-lg-8">
                    <div class="row links-wrap">

                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="#">About us</a></li>
                                <li><a href="#">Services</a></li>
                                <li><a href="#">Blog</a></li>
                                <li><a href="#">Contact us</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="#">Support</a></li>
                                <li><a href="#">Knowledge base</a></li>
                                <li><a href="#">Live chat</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="#">Jobs</a></li>
                                <li><a href="#">Our team</a></li>
                                <li><a href="#">Leadership</a></li>
                                <li><a href="#">Privacy Policy</a></li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>


            <div class="border-top copyright">
                <div class="row pt-4">
                    <div class="col-lg-6">
                        <p class="mb-2 text-center text-lg-start">
                            Copyright ©
                            <script>
                                document.write(new Date().getFullYear());
                            </script>
                            All Rights Reserved
                        </p>
                    </div>

                    <div class="col-lg-6 text-center text-lg-end">
                        <ul class="list-unstyled d-inline-flex ms-auto">
                            <li class="me-4"><a href="#">Terms & Conditions</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>

    </div>

</footer>
