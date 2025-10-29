<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-option">
    <div class="container breadcrumb-margin">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
                    <h4>Shopping Cart</h4>
                    <div class="breadcrumb__links">
                        <a href="./index.html">Home</a>
                        <a href="./shop.html">Shop</a>
                        <span>Shopping Cart</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Shop Section Begin -->

<div class="shop-container">

    <div class="filter-container">
        <div class="shop-filter custom-buttons">
            <div class="filter-btn js-show-filter">
                <i class="icon-filter zmdi zmdi-filter-list"></i>
                <i class="icon-close-filter zmdi zmdi-close dis-none"></i>
                Filter
            </div>

            <div class="search-btn js-show-search">
                <i class="icon-search zmdi zmdi-search"></i>
                <i class="icon-close-search zmdi zmdi-close dis-none"></i>
                Search
            </div>
        </div>
    </div>

    <div>
        <div class="shop-header">
            <p>Showing 1–12 of 126 results</p>
        </div>
    </div>

    <style>
        .shop-header {
            font-size: 18px;
            font-weight: bold;
            text-align: left;
            color: #333;
            margin: 20px
        }

        .filter-container {
            margin: 20px;
        }
    </style>

    @include('users_customers.components.shop-filter')

    <div class="products-container">
        <div class="product-card-wrapper">
            <div class="product__item">
                <div class="product__item__pic set-bg" data-setbg="{{ asset('3D/images/AR-table.png') }}">
                    <span class="label">Sale</span>
                    <ul class="product__hover">
                        <li><a href="#"><img src="{{ asset('malefashion/img/icon/heart.png') }}"
                                    alt=""><span>Details</span></a>
                        </li>
                        <li><a href="#"><img src="malefashion/img/icon/compare.png"
                                    alt=""><span>Compare</span></a>
                        </li>
                        <li><a href="{{ url('/ar-view') }}"><img src="malefashion/img/icon/compare.png"
                                    alt=""><span>View</span></a>
                        </li>
                    </ul>
                </div>
                <div class="product__item__text">
                    <h6>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla, aliquam.</h6>
                    <a href="#" class="add-cart">+ Add To Cart</a>
                    <div class="rating">
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <h5>67.24</h5>
                    <div class="product__color__select">
                        <label for="pc-4"><input type="radio" id="pc-4"></label>
                        <label class="active black" for="pc-5"><input type="radio" id="pc-5"></label>
                        <label class="grey" for="pc-6"><input type="radio" id="pc-6"></label>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-card-wrapper">
            <div class="product__item">
                <div class="product__item__pic set-bg" data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                    <span class="label">Sale</span>
                    <ul class="product__hover">
                        <li><a href="#"><img src="malefashion/img/icon/heart.png" alt=""></a>
                        </li>
                        <li><a href="#"><img src="malefashion/img/icon/compare.png"
                                    alt=""><span>Compare</span></a></li>
                        <li><a href="#"><img src="malefashion/img/icon/search.png" alt=""></a>
                        </li>
                    </ul>
                </div>
                <div class="product__item__text">
                    <h6>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla, aliquam.</h6>
                    <a href="#" class="add-cart">+ Add To Cart</a>
                    <div class="rating">
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <h5>67.24</h5>
                    <div class="product__color__select">
                        <label for="pc-4"><input type="radio" id="pc-4"></label>
                        <label class="active black" for="pc-5"><input type="radio" id="pc-5"></label>
                        <label class="grey" for="pc-6"><input type="radio" id="pc-6"></label>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-card-wrapper">
            <div class="product__item">
                <div class="product__item__pic set-bg" data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                    <span class="label">Sale</span>
                    <ul class="product__hover">
                        <li><a href="#"><img src="malefashion/img/icon/heart.png" alt=""></a>
                        </li>
                        <li><a href="#"><img src="malefashion/img/icon/compare.png"
                                    alt=""><span>Compare</span></a></li>
                        <li><a href="#"><img src="malefashion/img/icon/search.png" alt=""></a>
                        </li>
                    </ul>
                </div>
                <div class="product__item__text">
                    <h6>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla, aliquam.</h6>
                    <a href="#" class="add-cart">+ Add To Cart</a>
                    <div class="rating">
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <h5>67.24</h5>
                    <div class="product__color__select">
                        <label for="pc-4"><input type="radio" id="pc-4"></label>
                        <label class="active black" for="pc-5"><input type="radio" id="pc-5"></label>
                        <label class="grey" for="pc-6"><input type="radio" id="pc-6"></label>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-card-wrapper">
            <div class="product__item">
                <div class="product__item__pic set-bg" data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                    <span class="label">Sale</span>
                    <ul class="product__hover">
                        <li><a href="#"><img src="malefashion/img/icon/heart.png" alt=""></a>
                        </li>
                        <li><a href="#"><img src="malefashion/img/icon/compare.png"
                                    alt=""><span>Compare</span></a></li>
                        <li><a href="#"><img src="malefashion/img/icon/search.png" alt=""></a>
                        </li>
                    </ul>
                </div>
                <div class="product__item__text">
                    <h6>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla, aliquam.</h6>
                    <a href="#" class="add-cart">+ Add To Cart</a>
                    <div class="rating">
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <h5>67.24</h5>
                    <div class="product__color__select">
                        <label for="pc-4"><input type="radio" id="pc-4"></label>
                        <label class="active black" for="pc-5"><input type="radio" id="pc-5"></label>
                        <label class="grey" for="pc-6"><input type="radio" id="pc-6"></label>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-card-wrapper">
            <div class="product__item">
                <div class="product__item__pic set-bg" data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                    <span class="label">Sale</span>
                    <ul class="product__hover">
                        <li><a href="#"><img src="malefashion/img/icon/heart.png" alt=""></a>
                        </li>
                        <li><a href="#"><img src="malefashion/img/icon/compare.png"
                                    alt=""><span>Compare</span></a></li>
                        <li><a href="#"><img src="malefashion/img/icon/search.png" alt=""></a>
                        </li>
                    </ul>
                </div>
                <div class="product__item__text">
                    <h6>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla, aliquam.</h6>
                    <a href="#" class="add-cart">+ Add To Cart</a>
                    <div class="rating">
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <h5>67.24</h5>
                    <div class="product__color__select">
                        <label for="pc-4"><input type="radio" id="pc-4"></label>
                        <label class="active black" for="pc-5"><input type="radio" id="pc-5"></label>
                        <label class="grey" for="pc-6"><input type="radio" id="pc-6"></label>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-card-wrapper">
            <div class="product__item">
                <div class="product__item__pic set-bg" data-setbg="{{ asset('images/assets/banner-sofa.jpg') }}">
                    <span class="label">Sale</span>
                    <ul class="product__hover">
                        <li><a href="#"><img src="malefashion/img/icon/heart.png" alt=""></a>
                        </li>
                        <li><a href="#"><img src="malefashion/img/icon/compare.png"
                                    alt=""><span>Compare</span></a></li>
                        <li><a href="#"><img src="malefashion/img/icon/search.png" alt=""></a>
                        </li>
                    </ul>
                </div>
                <div class="product__item__text">
                    <h6>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla, aliquam.</h6>
                    <a href="#" class="add-cart">+ Add To Cart</a>
                    <div class="rating">
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <h5>67.24</h5>
                    <div class="product__color__select">
                        <label for="pc-4"><input type="radio" id="pc-4"></label>
                        <label class="active black" for="pc-5"><input type="radio" id="pc-5"></label>
                        <label class="grey" for="pc-6"><input type="radio" id="pc-6"></label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="pagination">
        <div class="product-pagination">
            <a class="active" href="#">1</a>
            <a href="#">2</a>
            <a href="#">3</a>
            <span>...</span>
            <a href="#">21</a>
        </div>
    </div> --}}

</div>
