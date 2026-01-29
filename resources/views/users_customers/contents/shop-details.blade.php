@php
    $MAX_RECOMMENDATIONS = 100;
    $collected = []; // holds all products in Step 11 order
@endphp
<!-- Shop Details Section Begin -->
<section class="shop-details">
    <div class="product__details__pic">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 breadcrumb-margin">
                    <div class="product__details__breadcrumb">
                        <a href="./index.html">Home</a>
                        <a href="./shop.html">Shop</a>
                        <span>Product Details</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-3">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" href="#"
                                data-img="{{ asset('images/assets/inst-bed.jpg') }}">
                                <div class="product__thumb__pic set-bg"
                                    data-setbg="{{ asset('images/assets/inst-bed.jpg') }}"></div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-img="{{ asset('images/assets/inst-table.jpg') }}">
                                <div class="product__thumb__pic set-bg"
                                    data-setbg="{{ asset('images/assets/inst-table.jpg') }}"></div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"
                                data-img="{{ asset('images/assets/product-table.jpg') }}">
                                <div class="product__thumb__pic set-bg"
                                    data-setbg="{{ asset('images/assets/product-table.jpg') }}"></div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link View-Model" id="ViewModel" href="#">
                                <div class="product__thumb__pic set-bg">
                                    <svg width="64px" height="64px" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                        </g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path opacity="0.5"
                                                d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                                                stroke="#808789" stroke-width="1.5"></path>
                                            <path
                                                d="M14 8V7.25C13.5858 7.25 13.25 7.58579 13.25 8H14ZM13.25 16C13.25 16.4142 13.5858 16.75 14 16.75C14.4142 16.75 14.75 16.4142 14.75 16H13.25ZM8.5 8L9.21586 7.77629C9.11801 7.46319 8.82804 7.25 8.5 7.25C8.17196 7.25 7.88199 7.46319 7.78414 7.77629L8.5 8ZM6.875 13.2L6.15914 12.9763L6.875 13.2ZM5.28414 15.7763C5.16059 16.1717 5.38094 16.5923 5.77629 16.7159C6.17165 16.8394 6.59231 16.6191 6.71586 16.2237L5.28414 15.7763ZM10.2841 16.2237C10.4077 16.6191 10.8283 16.8394 11.2237 16.7159C11.6191 16.5923 11.8394 16.1717 11.7159 15.7763L10.2841 16.2237ZM14 12H13.25V12.75H14V12ZM17.364 16.3975C17.5835 16.7488 18.0462 16.8555 18.3975 16.636C18.7488 16.4165 18.8555 15.9538 18.636 15.6025L17.364 16.3975ZM7.78414 7.77629L6.15914 12.9763L7.59086 13.4237L9.21586 8.22371L7.78414 7.77629ZM6.15914 12.9763L5.28414 15.7763L6.71586 16.2237L7.59086 13.4237L6.15914 12.9763ZM7.78414 8.22371L9.40914 13.4237L10.8409 12.9763L9.21586 7.77629L7.78414 8.22371ZM9.40914 13.4237L10.2841 16.2237L11.7159 15.7763L10.8409 12.9763L9.40914 13.4237ZM6.875 13.95H10.125V12.45H6.875V13.95ZM14 8.75H16V7.25H14V8.75ZM14.75 12V8H13.25V12H14.75ZM17.25 10C17.25 10.6904 16.6904 11.25 16 11.25V12.75C17.5188 12.75 18.75 11.5188 18.75 10H17.25ZM16 8.75C16.6904 8.75 17.25 9.30964 17.25 10H18.75C18.75 8.48122 17.5188 7.25 16 7.25V8.75ZM13.25 8V16H14.75V8H13.25ZM16 11.25H15.5V12.75H16V11.25ZM15.5 11.25H14V12.75H15.5V11.25ZM14.864 12.3975L17.364 16.3975L18.636 15.6025L16.136 11.6025L14.864 12.3975Z"
                                                fill="#808789"></path>
                                        </g>
                                    </svg>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-6 col-md-9">
                    <div class="product__details__pic__item" style="position: relative;">
                        <img id="mainImage" src="{{ asset('images/assets/inst-bed.jpg') }}" alt="">
                        <!-- Hidden model view, included server-side -->
                        <div id="modelView" style="display: none;">
                            @include('users_customers.contents.model-view')
                        </div>
                        <!-- Zoom SVG -->
                        <div class="OpenImage"
                            style="width: 30px; height: 30px; position: absolute; right: 10px; bottom: 10px; cursor: pointer; background-color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <img src="{{ asset('images/svg/zoom-in-1-svgrepo-com.svg') }}"
                                style="width: 16px; height: 16px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="product__details__content">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-8">
                    <div class="product__details__text">
                        <h4>Sofa</h4>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-o"></i>
                            <span> - 5 Reviews</span>
                        </div>
                        <h3>&#8369;2000.00 <span>4000.00</span></h3>
                        <p>Coat with quilted lining and an adjustable hood. Featuring long sleeves with adjustable
                            cuff tabs, adjustable asymmetric hem with elastic side tabs and a front zip fastening
                            with placket.</p>
                        <div class="product__details__option">
                            <div class="product__details__option__size">
                                <span>Size:</span>
                                <label for="xxl">xxl
                                    <input type="radio" id="xxl">
                                </label>
                                <label class="active" for="xl">xl
                                    <input type="radio" id="xl">
                                </label>
                                <label for="l">l
                                    <input type="radio" id="l">
                                </label>
                                <label for="sm">s
                                    <input type="radio" id="sm">
                                </label>
                            </div>
                            {{-- <div class="product__details__option__color">
                                <span>Color:</span>
                                <div id="colorOptions"></div>
                            </div>
                            <script>
                                const colors = ["c-1", "c-2", "c-3", "c-4", "c-9"];

                                // this can come from database

                                const container = document.getElementById("colorOptions");

                                colors.forEach((color, index) => {
                                    const id = `color-${index + 1}`;

                                    container.innerHTML += `
                                        <label class="${color}" for="${id}">
                                            <input type="radio" name="color" id="${id}" value="${color}">
                                        </label>
                                    `;
                                });
                            </script> --}}

                            <div class="product__details__option__color">
                                <span>Color:</span>
                                <label class="c-1" for="sp-1">
                                    <input type="radio" id="sp-1">
                                </label>
                                <label class="wood" for="sp-2">
                                    <input type="radio" id="sp-2">
                                </label>
                                <label class="c-3" for="sp-3">
                                    <input type="radio" id="sp-3">
                                </label>
                                <label class="c-4" for="sp-4">
                                    <input type="radio" id="sp-4">
                                </label>
                                <label class="c-9" for="sp-9">
                                    <input type="radio" id="sp-9">
                                </label>
                            </div>
                            <style>
                                .product__details__option__color .wood {
                                    background: url('{{ asset('images/assets/banner-bed.jpg') }}');
                                    background-size: cover;
                                }
                            </style>
                        </div>
                        <div class="product__details__cart__option">
                            <div class="quantity">
                                <div class="pro-qty">
                                    <input type="text" value="1">
                                </div>
                            </div>
                            <a href="#" class="primary-btn">add to cart</a>
                        </div>
                        <div class="product__details__btns__option">
                            <a href="#"><i class="fa fa-heart"></i> add to wishlist</a>
                            <a href="#"><i class="fa fa-exchange"></i> Add To Compare</a>
                        </div>
                        <div class="product__details__last__option">
                            <h5><span>Guaranteed Safe Checkout</span></h5>
                            <img src="img/shop-details/details-payment.png" alt="">
                            <ul>
                                <li><span>SKU:</span> 3812912</li>
                                <li><span>Categories:</span> Clothes</li>
                                <li><span>Tag:</span> Clothes, Skin, Body</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="product__details__tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tabs-5"
                                    role="tab">Description</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-6" role="tab">Customer
                                    Previews(5)</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-7" role="tab">Additional
                                    information</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-5" role="tabpanel">
                                <div class="product__details__tab__content">
                                    <p class="note">dud
                                    </p>
                                    <div class="product__details__tab__content__item">
                                        <h5>Products Infomation</h5>
                                        <p>A Pocket PC is a handheld computer, which features many of the same
                                            capabilit</p>
                                        <p>As is the</p>
                                    </div>
                                    <div class="product__details__tab__content__item">
                                        <h5>Material used</h5>
                                        <p>Polyester is</p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-6" role="tabpanel">
                                <div class="product__details__tab__content">
                                    <div class="product__details__tab__content__item">
                                        <h5>Products Infomation</h5>
                                        <p>Lorem ipsum
                                        </p>
                                        <p>As is the</p>
                                    </div>
                                    <div class="product__details__tab__content__item">
                                        <h5>Material used</h5>
                                        <p>Polyest</p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-7" role="tabpanel">
                                <div class="product__details__tab__content">
                                    <p class="note">Nam tempus turpis at metus scelerisque placerat nulla
                                    </p>
                                    <div class="product__details__tab__content__item">
                                        <h5>Products Infomation</h5>
                                        <p>A Pocket</p>
                                        <p>As </p>
                                    </div>
                                    <div class="product__details__tab__content__item">
                                        <h5>Material used</h5>
                                        <p>Polyester</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shop Details Section End -->


<!-- Related Section Begin -->
<section class="related spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="related-title">Related Product</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-1.jpg">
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
                        <h5>$67.24</h5>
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
            <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-2.jpg">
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
                        <h5>$67.24</h5>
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
            <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                <div class="product__item sale">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-3.jpg">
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
                        <h5>$43.48</h5>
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
            <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                <div class="product__item">
                    <div class="product__item__pic set-bg" data-setbg="img/product/product-4.jpg">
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
                        <h5>$60.9</h5>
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
        </div>
    </div>
</section>
<!-- Related Section End -->
<script src="{{ asset('js/user/shop-details.js') }}"></script>
