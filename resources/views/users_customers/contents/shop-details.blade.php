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
            @include('users_customers\components\product-details\addtocart')
            {{-- <div class="purchase-controls buttons">
                <input type="number" value="1" name="purchase-quantity">
                <button class="purchase-button cart-button" id="openSummary" type="button">
                    <span class="add-to-cart"><img style="width: 30px"
                            src="{{ asset('images/svg/add-cart-ecommerce-svgrepo-white.svg') }}"
                            alt=""></span>
                    <span class="added">added
                    </span>
                    <i class="fa fa-circle-thin"></i>
                    <i class="fa fa-check"></i>
                </button>
            </div> --}}
        @else
            @include('users_customers\components\product-details\addtocart')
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
                        <input id="product_id" type="hidden" name="productId" value="{{ $product_id }}">
                        <div id="modal-data"></div>
                        <canvas id="temp-canvas" style="display: none;"></canvas>
                        <div id="modal-hidden-inputs" style="display: none;"></div>
                    </div>
                    <div class="modal-footer">
                        <button class="cart-button" id="submitSummary" type="button" modal="modalyarn">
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
            <a href=""><i class="fa fa-share-alt"></i>
                Share</a>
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
