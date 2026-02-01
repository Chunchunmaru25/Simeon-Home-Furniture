@php
    $MAX_RECOMMENDATIONS = 100;
    $collected = [];

    // ===================REQUEST=================== //
    $product_id = request('product_id');
    $ColorName = request('ColorName');

    $products = \App\Models\Product::where('product_id', $product_id)->first();
    if (!$products) {
        dd('no products exist', $products);
    }
    try {
        $decryptId = Crypt::decryptString($product_id);
    } catch (\Exception $e) {
        dd('Invalid product ID', $product_id);
    }
    // ===================REQUEST=================== //

    // ===========================HAS MODEL=========================== //
    $HasModel = true;
    if ($products->HasModel <= 0 || $products->HasModel === null) {
        $HasModel = false;
    } else {
        $HasModel = true;
    }
    // ===========================HAS MODEL=========================== //

    // ===================PRICE, DISCOUNT, INVENTORY=================== //
    $discount = \App\Models\discount::where('product_id', $product_id)->first();
    $inventory = \App\Models\inventory::where('product_id', $product_id)->first();

    $DecryptSKU = Crypt::decryptString($inventory->sku);

    $originalPrice = $inventory ? $inventory->price : $product->price;
    $discountedPrice =
        $discount && !is_null($discount->discount_value)
            ? $originalPrice - $originalPrice * ($discount->discount_value / 100)
            : null;
    // ===================PRICE, DISCOUNT, INVENTORY=================== //

    // ===========================COLORS=========================== //
    $product_colors = App\Models\Category\Section\Products_Color::whereIn(
        'id',
        App\Models\Category\Pivot\Pivot_Color::where('product_id', $product_id)->pluck('colors_code'),
    )->get(['id', 'hex_code', 'image', 'name']);
    // ===========================COLORS=========================== //

    // ===================TYPE, ROOM, MATERIAL=================== //
    $types = App\Models\Category\Pivot\Pivot_Type::where('product_id', $product_id)->pluck('types_code');
    foreach ($types as $type) {
        $Type_Name = App\Models\Category\Section\Products_Type::where('id', $type)->pluck('name');
    }
    $rooms = App\Models\Category\Pivot\Pivot_Room::where('product_id', $product_id)->pluck('rooms_code');
    foreach ($rooms as $room) {
        $Room_Name = App\Models\Category\Section\Products_Room::where('id', $room)->pluck('name');
    }
    $materials = App\Models\Category\Pivot\Pivot_Material::where('product_id', $product_id)->pluck('materials_code');
    foreach ($materials as $material) {
        $Material_Name = App\Models\Category\Section\Products_Material::where('id', $room)->pluck('name');
    }
    // ===================TYPE, ROOM, MATERIAL=================== //

    // ===========================IMAGES STORAGE=========================== //
    if (!$ColorName) {
        $Imagefolder = 'product_list/' . $decryptId;
    } else {
        $Imagefolder = 'product_list/' . $decryptId . '/Color/' . $ColorName;
    }
    $ExistImagelFolder = Storage::disk('public')->exists($Imagefolder);
    if (!$ExistImagelFolder) {
        dd('Folder does not exist', $Imagefolder);
    }

    $AllimageFiles = collect(Storage::disk('public')->files($Imagefolder))
        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
        ->all();
    $FirstImageFiles = collect(Storage::disk('public')->files($Imagefolder))
        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
        ->first();
    $Modelfolder = 'product_list/' . $decryptId . '/Model/';
    $existModelFolder = Storage::disk('public')->exists($Modelfolder);
    if (!$existModelFolder) {
        dd('Model Folder does not exist', $Modelfolder);
    }
    $ModelFile = collect(Storage::disk('public')->files($Modelfolder))
        ->filter(fn($file) => preg_match('/\.(glb)$/i', $file))
        ->first();

    $ModelFileUrl = asset('storage/' . $ModelFile);
    // ===========================IMAGES STORAGE=========================== //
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
                        @if ($AllimageFiles)
                            @foreach ($AllimageFiles as $AllimageFile)
                                <li class="nav-item">
                                    <a class="nav-linked active" href="#"
                                        data-img="{{ asset('storage/' . $AllimageFile) }}">
                                        <img class="product-thumb-img" src="{{ asset('storage/' . $AllimageFile) }}"
                                            alt="Product Thumbnail">
                                    </a>
                                </li>
                            @endforeach
                        @else
                            <li class="nav-item">
                                <a class="nav-linked active" href="#"
                                    data-img="{{ asset('images/default/noimage.avif') }}">
                                    <img class="product-thumb-img" src="{{ asset('images/default/noimage.avif') }}"
                                        alt="Product Thumbnail">
                                </a>
                            </li>
                        @endif
                        @if ($HasModel)
                            <li class="nav-item">
                                <a class="nav-linked View-Model" id="ViewModel" href="#">
                                    <div class="product-thumb-img model-thumb">
                                        <svg width="64px" height="64px" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                stroke-linejoin="round">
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
                        @endif
                    </ul>

                </div>

                <div class="col-lg-6 col-md-9">
                    <div class="product__details__pic__item" style="position: relative;">
                        @if ($FirstImageFiles)
                            <img id="mainImage" class="main-product-img" src="{{ asset('images/assets/inst-bed.jpg') }}"
                                alt="">
                        @else
                            <img id="mainImage" class="main-product-img"
                                src="{{ asset('images/default/noimage.avif') }}" alt="">
                        @endif
                        <div id="modelView" style="display: none;">
                            @include('users_customers.contents.model-view')
                        </div>
                        <div class="OpenImage">
                            <img src="{{ asset('images/svg/zoom-in-1-svgrepo-com.svg') }}" alt="Zoom Icon">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="item-showcase">
        <h1>{{ $products->name }}</h1>

        <div class="review-stars">
            <span class="star-icons">★★★★★</span> 5 Reviews
        </div>

        <div class="pricing-info">
            @if ($discountedPrice)
                <span class="price-now">&#8369;{{ number_format($discountedPrice, 2) }}</span>
                <span class="price-before">&#8369;{{ number_format($originalPrice, 2) }}</span>
            @else
                <span class="price-now">&#8369;{{ number_format($originalPrice, 2) }}</span>
            @endif
        </div>

        <p class="item-description">
            {{ $products->description }}
        </p>

        <div class="selection-panel">
            {{-- <div class="size-picker">
                <span>Size:</span>
                <button>XXL</button>
                <button class="active">XL</button>
                <button>L</button>
                <button>S</button>
            </div> --}}

            <div class="color-picker">
                <span>Color:</span>
                @foreach ($product_colors as $color)
                    @php
                        $ImageValue = $color->image;
                        $HexValue = $color->hex_code;
                        $colorName = $color->name;
                    @endphp

                    @if (!empty($ImageValue))
                        <a href="{{ route('shop.details', ['product_id' => $product_id, 'colorName' => $colorName]) }}"
                            target="_blank"
                            style="background-image: url('data:image/jpeg;base64,{{ base64_encode($ImageValue) }}'); background-size: cover; background-repeat: no-repeat; background-position: center;"></a>
                    @elseif (!empty($HexValue))
                        <a href="{{ route('shop.details', ['product_id' => $product_id, 'colorName' => $colorName]) }}"
                            target="_blank"
                            style=" background: {{ $HexValue }}; background-size: cover; background-repeat: no-repeat; background-position: center;"></a>
                    @else
                        <a href="{{ route('shop.details', ['product_id' => $product_id, 'colorName' => $colorName]) }}"
                            target="_blank"
                            style=" background: url('{{ asset('images/default/noimage.avif') }}'); background-size: cover; background-repeat: no-repeat; background-position: center;"></a>
                    @endif
                @endforeach
            </div>
        </div>
        <!-- Visible display inputs for testing (per selected material) -->
        <div id="realtime-display" style="display:none;">
            <h3>Real-Time Display Values (Per Selected Material)</h3>
            <label>Selected Material Index: <input type="text" id="display-selectedMaterial" readonly></label><br>
            <label>Base Color: <input type="text" id="display-baseColor" readonly></label><br>
            <label>Base Color Texture: <img id="display-baseTextureImg"
                    style="width: 50px; height: 50px; border: 1px solid #ccc;" alt="No texture"> <input type="text"
                    id="display-baseTexture" readonly></label><br>
            <label>Metallic: <input type="text" id="display-metallic" readonly></label><br>
            <label>Roughness: <input type="text" id="display-roughness" readonly></label><br>
            <label>Width (cm - Global): <input type="text" id="display-width" readonly></label><br>
            <label>Height (cm - Global): <input type="text" id="display-height" readonly></label><br>
            <label>Length (cm - Global): <input type="text" id="display-length" readonly></label><br>
        </div>

        <!-- Hidden inputs for form submission -->
        <div id="hidden-inputs-container">
            <!-- Dynamically generated per material -->
        </div>
        <input type="hidden" name="product_id" id="hidden-productId" value="{{ $product_id }}">
        <input type="hidden" name="selectedMaterial" id="hidden-selectedMaterial" value="0">
        <input type="hidden" name="width" id="hidden-width" value="100">
        <input type="hidden" name="height" id="hidden-height" value="100">
        <input type="hidden" name="length" id="hidden-length" value="100">
        @if ($HasModel)
            <div class="purchase-controls buttons">
                <input type="number" value="1" name="purchase-quantity">
                <button class="purchase-button cart-button" id="cartBtn1" type="button">
                    <span class="add-to-cart"><img style="width: 30px"
                            src="{{ asset('images/svg/add-cart-ecommerce-svgrepo-white.svg') }}"
                            alt=""></span>
                    <span class="added">added
                    </span>
                    <i class="fa fa-circle-thin"></i>
                    <i class="fa fa-check"></i>
                </button>
            </div>
        @else
            <div class="purchase-controls buttons">
                <input type="number" value="1" name="purchase-quantity">
                <button class="purchase-button-noAR cart-button" id="cartBtn1" type="submit">
                    <span class="add-to-cart"><img style="width: 30px"
                            src="{{ asset('images/svg/add-cart-ecommerce-svgrepo-white.svg') }}"
                            alt=""></span>
                    <span class="added">added
                    </span>
                    <i class="fa fa-circle-thin"></i>
                    <i class="fa fa-check"></i>
                </button>
            </div>
        @endif


        <!-- Modal HTML -->
        <div id="purchase-modal" class="modal">
            <div class="modal-container">
                <form id="purchase-form" action="{{ route('cart.addToCart') }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="content-header">
                        <span class="purchase-modalclose">&times;</span>
                        <h2>Purchase Summary</h2>
                    </div>
                    <div class="modal-content">
                        <div id="modal-data"></div>
                        <canvas id="temp-canvas" style="display: none;"></canvas>
                        <div id="modal-hidden-inputs" style="display: none;"></div>
                    </div>
                    <div class="moda-footer">
                        <button class="cart-button" id="cartBtn2" type="submit" modal="modalyarn">
                            <span class="add-to-cart"><img style="width: 30px"
                                    src="{{ asset('images/svg/add-cart-ecommerce-svgrepo-white.svg') }}"
                                    alt=""></span> <span class="added">added
                            </span>
                            <i class="fa fa-circle-thin"></i>
                            <i class="fa fa-check"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <div class="additional-actions">
            <a href="">♥ ADD TO WISHLIST</a>
            <a href="">⇄ ADD TO COMPARE</a>
        </div>

        <div class="security-notice">Guaranteed Safe Checkout</div>

        <div class="item-details">
            Sku: <span>{{ $DecryptSKU }}</span><br>
            Type:
            <span>
                @foreach ($Type_Name as $Type_Names)
                    {{ $Type_Names }}@if (!$loop->last)
                        ,
                    @endif
                @endforeach
            </span><br>
            Room: <span>
                @foreach ($Room_Name as $Room_Names)
                    {{ $Room_Names }}@if (!$loop->last)
                        ,
                    @endif
                @endforeach
            </span><br>
            Material: <span>
                @foreach ($Material_Name as $Material_Names)
                    {{ $Material_Names }}@if (!$loop->last)
                        ,
                    @endif
                @endforeach
            </span>
        </div>
    </section>
</section>
<!-- Shop Details Section End -->
<div class="section-wrapper">
    <!-- Tabs -->
    <div class="nav-tabs">
        <button class="tab-button active" data-tab="description">Description</button>
        <button class="tab-button" data-tab="reviews">Customer Previews(5)</button>
        <button class="tab-button" data-tab="additional">Additional information</button>
    </div>

    <!-- Tab Content -->
    <div class="content-panel active" id="description">
        <p>{{ $products->description }}.</p>
    </div>

    <div class="content-panel" id="reviews">
        <p>Customer reviews will appear here.</p>
    </div>

    <div class="content-panel" id="additional">
        <p>Additional product information goes here.</p>
    </div>

</div>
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
                    <div class="product__item__pic set-bg" data-setbg="{{ asset('images/assets/banner-bed.jpg') }}">
                        <span class="label">New</span>
                        <ul class="product__hover">
                            <li><a href="#"><img src="img/icon/compare.png" alt="">
                                    <span>Compare</span></a></li>
                            <li><a href="#"><img src="{{ asset('images/svg/add-category-svgrepo-com.svg') }}"
                                        alt="">
                                    <span>Compare</span></a></li>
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
                            <li><a href="#"><img src="{{ asset('images/svg/add-category-svgrepo-com.svg') }}"
                                        alt="">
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
