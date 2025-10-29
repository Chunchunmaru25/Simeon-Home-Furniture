    <link rel="stylesheet" href="{{ asset('css/skeleton.css') }}">
    <script src="{{ asset('js/main.js') }}"></script>

    <section class="hero">
        <div class="hero__slider owl-carousel">
            <!-- HERO ITEM 1 -->
            <div class="hero__items set-bg skeleton-container" data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                <div class="skeleton skeleton-bg"></div>

                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-7 col-md-8">
                            <div class="hero__text">
                                <div class="skeleton skeleton-small"></div>
                                <div class="skeleton skeleton-large"></div>
                                <div class="skeleton skeleton-medium"></div>
                                <div class="skeleton skeleton-medium"></div>
                                <div class="skeleton skeleton-button"></div>
                                <div class="mt-3">
                                    <span class="skeleton skeleton-icon"></span>
                                    <span class="skeleton skeleton-icon"></span>
                                    <span class="skeleton skeleton-icon"></span>
                                    <span class="skeleton skeleton-icon"></span>
                                </div>

                                <div class="real-content">
                                    <h6>Collection</h6>
                                    <h2>Sofa Bed</h2>
                                    <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Vero sunt placeat dolor
                                        inventore, dolore nostrum? Inventore ex autem quo! Natus unde ducimus eveniet in
                                        amet ea
                                        inventore quo quod error?</p>
                                    <a href="#" class="primary-btn">Shop now <span class="arrow_right"></span></a>
                                    <div class="hero__social">
                                        <a href="{{ route('admin.auth') }}"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-pinterest"></i></a>
                                        <a href="#"><i class="fa fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HERO ITEM 2 -->
            <div class="hero__items set-bg skeleton-container"
                data-setbg="{{ asset('images/assets/banner-table.jpg') }}">
                <div class="skeleton skeleton-bg"></div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-5 col-lg-7 col-md-8">
                            <div class="hero__text">
                                <!-- Skeleton placeholders for text -->
                                <div class="skeleton skeleton-small"></div>
                                <div class="skeleton skeleton-large"></div>
                                <div class="skeleton skeleton-medium"></div>
                                <div class="skeleton skeleton-medium"></div>
                                <div class="skeleton skeleton-button"></div>
                                <div class="mt-3">
                                    <span class="skeleton skeleton-icon"></span>
                                    <span class="skeleton skeleton-icon"></span>
                                    <span class="skeleton skeleton-icon"></span>
                                    <span class="skeleton skeleton-icon"></span>
                                </div>

                                <!-- Real content -->
                                <div class="real-content">
                                    <h6>ASDASDASDASDSAD</h6>
                                    <h2>ASDASDSADADSSAD</h2>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi quisquam porro
                                        accusantium explicabo, quasi nulla nesciunt voluptatum dicta repellat
                                        consectetur
                                        asperiores quos earum fugiat, a reprehenderit tempore? Eos, voluptates sint.</p>
                                    <a href="#" class="primary-btn">Shop now <span class="arrow_right"></span></a>
                                    <div class="hero__social">
                                        <a href="#"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-pinterest"></i></a>
                                        <a href="#"><i class="fa fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->


    <!-- Banner Section Begin -->
    <section class="banner spad">
        <div class="container">
            <div class="row">
                <!-- First Banner Item -->
                <div class="col-lg-7 offset-lg-4">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div>
                        <div class="skeleton skeleton-text"></div>

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="banner__item">
                                <div class="banner__item__pic" data-aos="fade-left">
                                    <img src="{{ asset('images/assets/banner-bed.jpg') }}" alt=""
                                        style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                        loading="lazy">
                                </div>
                                <div class="banner__item__text" data-aos="fade-right">
                                    <h2>SOFA</h2>
                                    <a href="#">Shop now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Second Banner Item -->
                <div class="col-lg-5">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div>
                        <div class="skeleton skeleton-text"></div>

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="banner__item banner__item--middle">
                                <div class="banner__item__pic" data-aos="fade-right">
                                    <img src="{{ asset('images/assets/banner-sofa.jpg') }}" alt=""
                                        style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                        loading="lazy">
                                </div>
                                <div class="banner__item__text" data-aos="fade-right">
                                    <h2>TABLES</h2>
                                    <a href="#">Shop now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Third Banner Item -->
                <div class="col-lg-7">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div>
                        <div class="skeleton skeleton-text"></div>

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="banner__item banner__item--last">
                                <div class="banner__item__pic" data-aos="fade-left">
                                    <img src="{{ asset('images/assets/banner-table.jpg') }}" alt=""
                                        style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                        loading="lazy">
                                </div>
                                <div class="banner__item__text" data-aos="fade-left">
                                    <h2>CHAIRS</h2>
                                    <a href="#">Shop now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner Section End -->


    <!-- Start Product Section -->
    <div class="product-section">
        <div class="container">
            <div class="row">

                <!-- Start Column 1 -->
                <div class="col-md-12 col-lg-3 mb-5 mb-lg-0" data-aos="fade-right">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-large"></div> <!-- Title -->
                        <div class="skeleton skeleton-medium"></div> <!-- Paragraph 1 -->
                        <div class="skeleton skeleton-medium"></div> <!-- Paragraph 2 -->
                        <div class="skeleton skeleton-button"></div> <!-- Button -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <h2 class="mb-4 section-title">Crafted with excellent material.</h2>
                            <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea laborum fugit
                                iure
                                quod,
                                sunt ducimus voluptatibus quisquam aut mollitia obcaecati, quae, ipsam vel fugiat? Quia
                                inventore
                                hic aliquid cupiditate quaerat.</p>
                            <p><a href="#" class="explore-btn">Explore</a></p>
                        </div>
                    </div>
                </div>
                <!-- End Column 1 -->

                <!-- Start Column 2 -->
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0" data-aos="fade-up">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div>
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-icon"></div>

                        <!-- Real Content -->
                        <div class="real-content">
                            <a class="product-item" href="cart.html">
                                <img src="{{ asset('images/assets/product-bed.jpg') }}"
                                    class="img-fluid product-thumbnail"
                                    style="width: 400px; height: 500px; object-fit: cover;" loading="lazy">
                                <h3 class="product-title">Nordic Chair</h3>
                                <strong class="product-price">123</strong>

                                <span class="icon-cross">
                                    <img src="{{ asset('images/svg/plus.svg') }}" class="img-fluid" loading="lazy">
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- End Column 2 -->

                <!-- Start Column 3 -->
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0" data-aos="fade-up">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div>
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-icon"></div>

                        <!-- Real Content -->
                        <div class="real-content">
                            <a class="product-item" href="cart.html">
                                <img src="{{ asset('images/assets/product-bed.jpg') }}"
                                    class="img-fluid product-thumbnail"
                                    style="width: 400px; height: 500px; object-fit: cover;" loading="lazy">
                                <h3 class="product-title">Nordic Chair</h3>
                                <strong class="product-price">123</strong>

                                <span class="icon-cross">
                                    <img src="{{ asset('images/svg/plus.svg') }}" class="img-fluid" loading="lazy">
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- End Column 3 -->

                <!-- Start Column 4 -->
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0" data-aos="fade-up">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div>
                        <div class="skeleton skeleton-small"></div>
                        <div class="skeleton skeleton-icon"></div>

                        <!-- Real Content -->
                        <div class="real-content">
                            <a class="product-item" href="cart.html">
                                <img src="{{ asset('images/assets/product-bed.jpg') }}"
                                    class="img-fluid product-thumbnail"
                                    style="width: 400px; height: 500px; object-fit: cover;" loading="lazy">
                                <h3 class="product-title">Nordic Chair</h3>
                                <strong class="product-price">123</strong>

                                <span class="icon-cross">
                                    <img src="{{ asset('images/svg/plus.svg') }}" class="img-fluid" loading="lazy">
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- End Column 4 -->

            </div>
        </div>
    </div>
    <!-- End Product Section -->


    <!-- Deals Section Begin -->
    <section class="categories spad">
        <div class="container">
            <div class="row">
                <!-- Column 1: Text -->
                <div class="col-lg-3" data-aos="fade-right">
                    <div class="skeleton-container">
                        <div class="skeleton skeleton-large"></div>
                        <div class="real-content">
                            <div class="categories__text">
                                <h2>Sofa<br /> <span>Bed Collection</span> <br /> Accessories</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Hot Deal Image -->
                <div class="col-lg-4" data-aos="flip-right" data-aos-anchor-placement="top-bottom">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image" style="height: 400px; width: 400px;"></div>
                        <!-- Image -->
                        <div class="skeleton skeleton-text" style="position: absolute; top: 10px; right: 10px;"></div>
                        <!-- Sticker -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="categories__hot__deal">
                                <img src="{{ asset('images/assets/deals-table.jpg') }}" alt=""
                                    style="width: 400px; height: 400px; object-fit: cover;">
                                <div class="hot__deal__sticker">
                                    <span>Sale Of</span>
                                    <h5>123</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Column 3: Countdown -->
                <div class="col-lg-4 offset-lg-1">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-medium"></div> <!-- "Deal Of The Week" span -->
                        <div class="skeleton skeleton-large"></div> <!-- h2 -->
                        <div class="skeleton skeleton-small" style="display: inline-block; margin-right: 10px;"></div>
                        <!-- Days -->
                        <div class="skeleton skeleton-small" style="display: inline-block; margin-right: 10px;"></div>
                        <!-- Hours -->
                        <div class="skeleton skeleton-small" style="display: inline-block; margin-right: 10px;"></div>
                        <!-- Minutes -->
                        <div class="skeleton skeleton-small" style="display: inline-block;"></div> <!-- Seconds -->
                        <div class="skeleton skeleton-button"></div> <!-- Button -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="categories__deal__countdown">
                                <span data-aos="fade-left">Deal Of The Week</span>
                                <h2 data-aos="fade-left">Multi-pocket Chest Bag Black</h2>
                                <div class="categories__deal__countdown__timer" id="countdown" data-aos="fade-left">
                                    <div class="cd-item">
                                        <span>3</span>
                                        <p>Days</p>
                                    </div>
                                    <div class="cd-item">
                                        <span>1</span>
                                        <p>Hours</p>
                                    </div>
                                    <div class="cd-item">
                                        <span>50</span>
                                        <p>Minutes</p>
                                    </div>
                                    <div class="cd-item">
                                        <span>18</span>
                                        <p>Seconds</p>
                                    </div>
                                </div>
                                <a href="#" class="primary-btn" data-aos="fade-up">Shop now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Deals Section End -->



    <!-- Product Section Begin -->
    <section class="product spad" style="background-color: rgb(235, 222, 219)">
        <div class="container">
            <div class="row">
                <div class="col-lg-12" style="margin-top: 100px">
                    <ul class="filter__controls">
                        <li class="active" data-filter="*">Best Sellers</li>
                        <li data-filter=".new-arrivals">New Arrivals</li>
                        <li data-filter=".hot-sales">Hot Sales</li>
                    </ul>
                </div>
            </div>
            <div class="row product__filter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix new-arrivals">
                    <div class="product__item">
                        <div class="product__item__pic set-bg"
                            data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}" style="background-color: #fff">
                            <span class="label">New</span>
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Piqué Biker Jacket</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>123</h5>
                            <div class="product__color__select">
                                <label for="pc-1">
                                    <input type="radio" id="pc-1">
                                </label>
                                <label class="active black" for="pc-2">
                                    <input type="radio" id="pc-2">
                                </label>
                                <label class="grey" for="pc-3">
                                    <input type="radio" id="pc-3">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix hot-sales">
                    <div class="product__item">
                        <div class="product__item__pic set-bg"
                            data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Piqué Biker Jacket</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>123</h5>
                            <div class="product__color__select">
                                <label for="pc-4">
                                    <input type="radio" id="pc-4">
                                </label>
                                <label class="active black" for="pc-5">
                                    <input type="radio" id="pc-5">
                                </label>
                                <label class="grey" for="pc-6">
                                    <input type="radio" id="pc-6">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix new-arrivals">
                    <div class="product__item sale">
                        <div class="product__item__pic set-bg"
                            data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                            <span class="label">Sale</span>
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Multi-pocket Chest Bag</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>123</h5>
                            <div class="product__color__select">
                                <label for="pc-7">
                                    <input type="radio" id="pc-7">
                                </label>
                                <label class="active black" for="pc-8">
                                    <input type="radio" id="pc-8">
                                </label>
                                <label class="grey" for="pc-9">
                                    <input type="radio" id="pc-9">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix hot-sales">
                    <div class="product__item">
                        <div class="product__item__pic set-bg"
                            data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Diagonal Textured Cap</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>123</h5>
                            <div class="product__color__select">
                                <label for="pc-10">
                                    <input type="radio" id="pc-10">
                                </label>
                                <label class="active black" for="pc-11">
                                    <input type="radio" id="pc-11">
                                </label>
                                <label class="grey" for="pc-12">
                                    <input type="radio" id="pc-12">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix new-arrivals">
                    <div class="product__item">
                        <div class="product__item__pic set-bg"
                            data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Lether Backpack</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>123</h5>
                            <div class="product__color__select">
                                <label for="pc-13">
                                    <input type="radio" id="pc-13">
                                </label>
                                <label class="active black" for="pc-14">
                                    <input type="radio" id="pc-14">
                                </label>
                                <label class="grey" for="pc-15">
                                    <input type="radio" id="pc-15">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix hot-sales">
                    <div class="product__item sale">
                        <div class="product__item__pic set-bg"
                            data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                            <span class="label">Sale</span>
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Ankle Boots</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>123</h5>
                            <div class="product__color__select">
                                <label for="pc-16">
                                    <input type="radio" id="pc-16">
                                </label>
                                <label class="active black" for="pc-17">
                                    <input type="radio" id="pc-17">
                                </label>
                                <label class="grey" for="pc-18">
                                    <input type="radio" id="pc-18">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix new-arrivals">
                    <div class="product__item">
                        <div class="product__item__pic set-bg"
                            data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>T-shirt Contrast Pocket</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>123</h5>
                            <div class="product__color__select">
                                <label for="pc-19">
                                    <input type="radio" id="pc-19">
                                </label>
                                <label class="active black" for="pc-20">
                                    <input type="radio" id="pc-20">
                                </label>
                                <label class="grey" for="pc-21">
                                    <input type="radio" id="pc-21">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix hot-sales">
                    <div class="product__item">
                        <div class="product__item__pic set-bg"
                            data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Basic Flowing Scarf</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>123</h5>
                            <div class="product__color__select">
                                <label for="pc-22">
                                    <input type="radio" id="pc-22">
                                </label>
                                <label class="active black" for="pc-23">
                                    <input type="radio" id="pc-23">
                                </label>
                                <label class="grey" for="pc-24">
                                    <input type="radio" id="pc-24">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Product Section End -->


    <!-- Start Why Choose Us Section -->
    <div class="why-choose-section">
        <div class="container">
            <div class="row justify-content-between">
                <!-- Left Column: Text and Features -->
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-large"></div> <!-- h2 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- Intro paragraph -->
                        <div class="skeleton skeleton-medium"></div> <!-- (Optional: If paragraph is long) -->

                        <!-- Feature 1 Skeletons -->
                        <div class="skeleton skeleton-icon"></div>
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Feature 2 Skeletons -->
                        <div class="skeleton skeleton-icon"></div>
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Feature 3 Skeletons -->
                        <div class="skeleton skeleton-icon"></div>
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Feature 4 Skeletons -->
                        <div class="skeleton skeleton-icon"></div>
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <h2 class="section-title">Why Choose Us</h2>
                            <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Autem numquam neque sapiente
                                animi,
                                voluptatibus cum velit soluta expedita aspernatur necessitatibus, obcaecati et aliquid
                                delectus
                                accusantium cupiditate, maiores dolorum earum magni.</p>

                            <div class="row my-5">
                                <div class="col-6 col-md-6">
                                    <div class="feature">
                                        <div class="icon">
                                            <img src="{{ asset('images/svg/truck.svg') }}" alt="Image"
                                                class="imf-fluid">
                                        </div>
                                        <h3>Fast &amp; Free Shipping</h3>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quidem, fugit!
                                            Eligendi,
                                            expedita rerum sed voluptatem veniam odit dignissimos. Assumenda quibusdam
                                            voluptatibus
                                            obcaecati ratione inventore nam ad cumque consectetur nulla sunt.</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-6">
                                    <div class="feature">
                                        <div class="icon">
                                            <img src="{{ asset('images/svg/cart.svg') }}" alt="Image"
                                                class="imf-fluid">
                                        </div>
                                        <h3>Easy to Shop</h3>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore neque
                                            quisquam nulla
                                            quos
                                            eligendi ipsum esse reiciendis! Voluptatem saepe magnam voluptatibus, in
                                            modi ex
                                            repellat, vitae velit suscipit laborum necessitatibus?</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-6">
                                    <div class="feature">
                                        <div class="icon">
                                            <img src="{{ asset('images/svg/support.svg') }}" alt="Image"
                                                class="imf-fluid">
                                        </div>
                                        <h3>24/7 Support</h3>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Officiis sapiente
                                            placeat
                                            alias
                                            iusto? Quam, aliquid eveniet magni fugiat magnam culpa numquam blanditiis
                                            sapiente
                                            a,
                                            omnis, debitis eaque. Eius, odit dignissimos?</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-6">
                                    <div class="feature">
                                        <div class="icon">
                                            <img src="{{ asset('images/svg/return.svg') }}" alt="Image"
                                                class="imf-fluid">
                                        </div>
                                        <h3>Hassle Free Returns</h3>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo, facere.
                                            Aperiam
                                            dolorum
                                            quam voluptatum sint, qui accusantium laborum voluptatem velit natus
                                            voluptates vel
                                            fuga. At, velit expedita! Recusandae, fugiat a!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Image -->
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div> <!-- Main image -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="img-wrap">
                                <img src="{{ asset('images/assets/why-choose-us.png') }}" alt="Image"
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Why Choose Us Section -->


    <!-- Start We Help Section -->
    <div class="we-help-section">
        <div class="container">
            <div class="row justify-content-between">
                <!-- Left Column: Image Grid -->
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div> <!-- Grid 1 -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="imgs-grid">
                                <div class="grid grid-1"><img src="{{ asset('images/assets/interior-bed.jpg') }}"
                                        alt="">
                                </div>
                                <div class="grid grid-2"><img src="{{ asset('images/assets/interior-sofa.jpg') }}"
                                        alt="">
                                </div>
                                <div class="grid grid-3"><img src="{{ asset('images/assets/interior-table.jpg') }}"
                                        alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Text -->
                <div class="col-lg-5 ps-lg-5">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-large"></div> <!-- h2 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- Intro paragraph -->
                        <div class="skeleton skeleton-medium"></div> <!-- List item 1 -->
                        <div class="skeleton skeleton-medium"></div> <!-- List item 2 -->
                        <div class="skeleton skeleton-medium"></div> <!-- List item 3 -->
                        <div class="skeleton skeleton-medium"></div> <!-- List item 4 -->
                        <div class="skeleton skeleton-button"></div> <!-- Button -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <h2 class="section-title mb-4">We Help You Make Modern Interior Design</h2>
                            <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus
                                malesuada.
                                Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.
                                Pellentesque
                                habitant morbi tristique senectus et netus et malesuada</p>

                            <ul class="list-unstyled custom-list my-4">
                                <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quis similique laboriosam,
                                    impedit
                                    assumenda voluptas nostrum repellendus rem veritatis fugit facilis quam a deleniti,
                                    quia
                                    beatae
                                    dolorum aspernatur consectetur doloremque eaque?</li>
                                <li>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Suscipit a molestias vero
                                    temporibus
                                    hic voluptas, velit laborum optio consequatur aut modi deleniti culpa perspiciatis,
                                    voluptate
                                    possimus consectetur perferendis cupiditate cum.</li>
                                <li>Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus architecto
                                    et odio
                                    nostrum suscipit atque repudiandae sapiente voluptatibus voluptates aliquam nihil
                                    possimus
                                    quam
                                    fugit temporibus laudantium similique officia, dolor iure?</li>
                                <li>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempore aspernatur porro
                                    tempora
                                    dolorum perspiciatis libero modi aut cum neque consequuntur hic, tenetur nulla
                                    impedit,
                                    aliquam
                                    laborum quos nisi, quaerat similique.</li>
                            </ul>
                            <p><a href="#" class="explore-btn">Explore</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End We Help Section -->


    <!-- Start Popular Product -->
    <div class="popular-product">
        <div class="container">
            <div class="row">

                <!-- Product Item 1 -->
                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"
                            style="height: 100px; width: 100px; border-radius: 10px;"></div> <!-- Thumbnail -->
                        <div class="skeleton skeleton-text"></div> <!-- h3 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- p description -->
                        <div class="skeleton skeleton-small"></div> <!-- a link -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="product-item-sm d-flex">
                                <div class="thumbnail">
                                    <img src="{{ asset('images/assets/popular-bed.jpg') }}" alt="Image"
                                        class="img-fluid"
                                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                                </div>
                                <div class="pt-3">
                                    <h3>Nordic Chair</h3>
                                    <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio </p>
                                    <p><a href="#">Read More</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Item 2 -->
                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"
                            style="height: 100px; width: 100px; border-radius: 10px;"></div> <!-- Thumbnail -->
                        <div class="skeleton skeleton-text"></div> <!-- h3 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- p description -->
                        <div class="skeleton skeleton-small"></div> <!-- a link -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="product-item-sm d-flex">
                                <div class="thumbnail">
                                    <img src="{{ asset('images/assets/popular-sofa.jpg') }}" alt="Image"
                                        class="img-fluid"
                                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                                </div>
                                <div class="pt-3">
                                    <h3>Kruzo Aero Chair</h3>
                                    <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio </p>
                                    <p><a href="#">Read More</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Item 3 -->
                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"
                            style="height: 100px; width: 100px; border-radius: 10px;"></div> <!-- Thumbnail -->
                        <div class="skeleton skeleton-text"></div> <!-- h3 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- p description -->
                        <div class="skeleton skeleton-small"></div> <!-- a link -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="product-item-sm d-flex">
                                <div class="thumbnail">
                                    <img src="{{ asset('images/assets/popular-table.jpg') }}" alt="Image"
                                        class="img-fluid"
                                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                                </div>
                                <div class="pt-3">
                                    <h3>Ergonomic Chair</h3>
                                    <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio </p>
                                    <p><a href="#">Read More</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Popular Product -->


    <!-- Instagram Section Begin -->
    <section class="instagram spad">
        <div class="container">
            <div class="row">
                <!-- Left Column: Image Grid -->
                <div class="col-lg-8">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders (one for each background image) -->
                        <div class="skeleton skeleton-image"></div> <!-- Item 1 -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="instagram__pic">
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-bed.jpg') }}">
                                </div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-bed2.jpg') }}">
                                </div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-sofa.jpg') }}">
                                </div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-sofa2.jpg') }}"></div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-table.jpg') }}"></div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-table2.jpg') }}"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Text -->
                <div class="col-lg-4">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-large"></div> <!-- h2 -->
                        <div class="skeleton skeleton-medium"></div> <!-- p -->
                        <div class="skeleton skeleton-text"></div> <!-- h3 -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="instagram__text">
                                <h2>Instagram</h2>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut
                                    labore et dolore magna aliqua.</p>
                                <h3>#Simeon</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Instagram Section End -->

    <!-- Start Blog Section -->
    <div class="aesthetic-blogs py-5" style="background: #faf7f5; margin-top: 100px;">
        <div class="container">
            <!-- Header -->
            <div class="row align-items-center mb-5">
                <div class="col-md-6" data-aos="fade-up">
                    <h2 class="fw-bold" style="font-family:'Poppins', sans-serif; color:#2e2e2e;">Blogs</h2>
                </div>
                <div class="col-md-6 text-start text-md-end" data-aos="fade-up">
                    <a href="#" class="view-all">Browse All →</a>
                </div>
            </div>

            <!-- Blog Cards -->
            <div class="row g-4 aesthetic-images" style="margin-bottom: 100px;">
                <div class="col-12 col-sm-6 col-lg-4" data-aos="fade-up">
                    <div class="skeleton-container">
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-large"></div>
                        <div class="skeleton skeleton-medium"></div>
                        <div class="real-content">
                            <a href="#" class="aesthetic-card text-decoration-none d-block">
                                <div class="aesthetic-img">
                                    <img src="{{ asset('images/assets/banner-bed.jpg') }}" alt="Image"
                                        class="img-fluid">
                                </div>
                                <div class="aesthetic-body">
                                    <p class="blog-date">Dec 19, 2021 · Kristin Watson</p>
                                    <h4>First Time Home Owner Ideas</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4" data-aos="fade-up">
                    <div class="skeleton-container">
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-large"></div>
                        <div class="skeleton skeleton-medium"></div>
                        <div class="real-content">
                            <a href="#" class="aesthetic-card text-decoration-none d-block">
                                <div class="aesthetic-img">
                                    <img src="{{ asset('images/assets/banner-bed.jpg') }}" alt="Image"
                                        class="img-fluid">
                                </div>
                                <div class="aesthetic-body">
                                    <p class="blog-date">Dec 19, 2021 · Kristin Watson</p>
                                    <h4>First Time Home Owner Ideas</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4" data-aos="fade-up">
                    <div class="skeleton-container">
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-large"></div>
                        <div class="skeleton skeleton-medium"></div>
                        <div class="real-content">
                            <a href="#" class="aesthetic-card text-decoration-none d-block">
                                <div class="aesthetic-img">
                                    <img src="{{ asset('images/assets/banner-bed.jpg') }}" alt="Image"
                                        class="img-fluid">
                                </div>
                                <div class="aesthetic-body">
                                    <p class="blog-date">Dec 19, 2021 · Kristin Watson</p>
                                    <h4>First Time Home Owner Ideas</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog Section -->
