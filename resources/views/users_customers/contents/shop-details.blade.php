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

    // ===================TYPE, ROOM, MATERIAL, COLORS, SLUGS=================== //
    $colors = App\Models\Category\Pivot\Pivot_Color::where('product_id', $product_id)->pluck('colors_code');
    $Color_Names = App\Models\Category\Section\Products_Color::whereIn('id', $colors)->pluck('name');
    $slugs = App\Models\Category\Pivot\Pivot_Slug::where('product_id', $product_id)->pluck('slugs_code');
    $Slug_Names = App\Models\Category\Section\Products_Slug::whereIn('id', $slugs)->pluck('name');
    $types = App\Models\Category\Pivot\Pivot_Type::where('product_id', $product_id)->pluck('types_code');
    $Type_Names = App\Models\Category\Section\Products_Type::whereIn('id', $types)->pluck('name');
    $rooms = App\Models\Category\Pivot\Pivot_Room::where('product_id', $product_id)->pluck('rooms_code');
    $Room_Names = App\Models\Category\Section\Products_Room::whereIn('id', $rooms)->pluck('name');
    $materials = App\Models\Category\Pivot\Pivot_Material::where('product_id', $product_id)->pluck('materials_code');
    $Material_Names = App\Models\Category\Section\Products_Material::whereIn('id', $materials)->pluck('name');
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
    $feedbacks = \App\Models\Feedback::where('product_id', $product_id)->get();
    $feedbackCount = $feedbacks->count();

    $feedbackSum = $feedbacks->sum('rating');
    $average = $feedbackCount > 0 ? round($feedbackSum / $feedbackCount, 1) : 0;

    $breakdown = [
        5 => 0,
        4 => 0,
        3 => 0,
        2 => 0,
        1 => 0,
    ];

    foreach ($feedbacks as $feedback) {
        if (isset($breakdown[$feedback->rating])) {
            $breakdown[$feedback->rating]++;
        }
    }

    $breakdownPercent = [];
    foreach ($breakdown as $rating => $count) {
        $breakdownPercent[$rating] = $feedbackCount > 0 ? round(($count / $feedbackCount) * 100) : 0;
    }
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
                            <img id="mainImage" class="main-product-img"
                                src="{{ asset('storage/' . $FirstImageFiles) }}" alt="">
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
            <span class="star-icons">
                @php
                    $fullStars = floor($average);
                    $halfStar = $average - $fullStars >= 0.5;
                @endphp
                @for ($i = 0; $i < 5; $i++)
                    @if ($i < $fullStars)
                        <i class="fas fa-star"></i>
                    @elseif ($i == $fullStars && $halfStar)
                        <i class="fas fa-star-half-alt"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
            </span> {{ $feedbackCount }} Reviews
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
                        <div class="color-swatch"
                            style="width: 30px; height: 30px; border: 1px solid #ccc; border-radius: 50%;
               background-image: url('data:image/jpeg;base64,{{ base64_encode($ImageValue) }}');
               background-size: cover; background-repeat: no-repeat; background-position: center;">
                        </div>
                    @elseif (!empty($HexValue))
                        <div class="color-swatch"
                            style="width: 30px; height: 30px; border: 1px solid #ccc; border-radius: 50%;
               background: {{ $HexValue }};
               background-size: cover; background-repeat: no-repeat; background-position: center;">
                        </div>
                    @else
                        <div class="color-swatch"
                            style="width: 30px; height: 30px; border: 1px solid #ccc; border-radius: 50%;
               background: url('{{ asset('images/default/noimage.avif') }}');
               background-size: cover; background-repeat: no-repeat; background-position: center;">
                        </div>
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
                <button class="purchase-button cart-button" id="openSummary" type="button">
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
                        <a style="background-color:black; color:white; padding:10px 20px; border-radius:5px; text-decoration:none;"
                            href="{{ route('shop.detailsAR', ['product_id' => $product_id]) }}">CUSTOMIZE PRODUCT</a>
                        <button class="cart-button track-behavior" data-product="{{ $product_id }}"
                            data-action="add-to-cart" id="submitSummary" type="button" modal="modalyarn">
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
            <style>
                .btn {
                    width: 180px;
                    height: 45px;
                    position: relative;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 10px;
                    letter-spacing: 2px;
                    border-radius: 20px;
                    background-color: transparent;
                    cursor: pointer;
                    transition: 0.3s ease;
                    filter: drop-shadow(1px 1px 3px rgba(122, 122, 122, 0.4));
                }

                .socials {
                    position: absolute;
                    width: 100%;
                    height: 100%;
                    display: flex;
                    align-items: center;
                    justify-content: space-around;
                    list-style: none;
                    bottom: 0;
                    left: 0;
                    transition: .3s ease;
                    opacity: 0;
                    visibility: hidden;
                }

                .share-btn:hover>.socials {
                    opacity: 1;
                    visibility: visible;
                    bottom: -120%;
                }

                .socials a,
                .socials button {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: 0.2s ease;
                }

                .socials a:hover,
                .socials button:hover {
                    transform: scale(1.2);
                }

                .copy {
                    --button-bg: #ffffff;
                    --button-hover-bg: #464646;
                    --button-text-color: #474747;
                    --button-hover-text-color: #8bb9fe;
                    --button-border-radius: 10px;
                    --button-diameter: 36px;
                    --button-outline-width: 1px;
                    --button-outline-color: rgb(141, 141, 141);
                    --tooltip-bg: #f4f3f3;
                    --toolptip-border-radius: 4px;
                    --tooltip-font-family: Menlo, Roboto Mono, monospace;
                    --tooltip-font-size: 12px;
                    --tootip-text-color: rgb(50, 50, 50);
                    --tooltip-padding-x: 7px;
                    --tooltip-padding-y: 7px;
                    --tooltip-offset: 8px;
                }

                .copy {
                    box-sizing: border-box;
                    width: var(--button-diameter);
                    height: var(--button-diameter);
                    color: var(--button-text-color);
                    border: none;
                    cursor: pointer;
                    position: relative;
                    outline: none;
                }

                .tooltip {
                    position: absolute;
                    opacity: 0;
                    visibility: 0;
                    top: 0;
                    left: 50%;
                    transform: translateX(-50%);
                    white-space: nowrap;
                    font: var(--tooltip-font-size) var(--tooltip-font-family);
                    color: var(--tootip-text-color);
                    background: var(--tooltip-bg);
                    padding: var(--tooltip-padding-y) var(--tooltip-padding-x);
                    border-radius: var(--toolptip-border-radius);
                    pointer-events: none;
                    transition: all var(--tooltip-transition-duration) cubic-bezier(0.68, -0.55, 0.265, 1.55);
                }

                .tooltip::before {
                    content: attr(data-text-initial);
                }

                .tooltip::after {
                    content: "";
                    position: absolute;
                    bottom: calc(var(--tooltip-padding-y) / 2 * -1);
                    width: var(--tooltip-padding-y);
                    height: var(--tooltip-padding-y);
                    background: inherit;
                    left: 50%;
                    transform: translateX(-50%) rotate(45deg);
                    z-index: -999;
                    pointer-events: none;
                }

                .checkmark {
                    display: none;
                }

                /* actions */

                .copy:hover .tooltip,
                .copy:focus:not(:focus-visible) .tooltip {
                    opacity: 1;
                    visibility: visible;
                    top: calc((100% + var(--tooltip-offset)) * -1);
                }

                .copy:focus:not(:focus-visible) .tooltip::before {
                    content: attr(data-text-end);
                }

                .copy:focus:not(:focus-visible) .clipboard {
                    display: none;
                }

                .copy:focus:not(:focus-visible) .checkmark {
                    display: block;
                }

                .copy:active {
                    outline: var(--button-outline-width) solid var(--button-outline-color);
                }
            </style>
            @if ($ModelFile)
                <a href="{{ route('shop.detailsAR', ['product_id' => $product_id]) }}" class="btn">&#128247;
                    Customize</a>
            @endif

            <form action="{{ route('shop.wishlistAdd', ['product_id' => $product_id]) }}">
                <button type="submit" class="btn track-behavior" data-action="add-to-wishlist"
                    data-product="{{ $product_id }}">
                    ♥ Add To Wishlist
                </button>
            </form>

            <!-- Share Button -->
            <div class="btn share-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" height="20px"
                    width="20px">
                    <path stroke-linecap="round" stroke-width="2" stroke="#000000"
                        d="M15.2141 7.39294L8.68387 10.6581M8.68387 10.6581C8.19134 9.67492 7.17449 9 6 9C4.34315 9 3 10.3431 3 12C3 13.6569 4.34315 15 6 15C7.17449 15 8.19134 14.3251 8.68387 13.3419M15.2141 16.6071L8.68387 13.3419M21 6C21 7.65685 19.6569 9 18 9C16.3431 9 15 7.65685 15 6C15 4.34315 16.3431 3 18 3C19.6569 3 21 4.34315 21 6ZM21 18C21 19.6569 19.6569 21 18 21C16.3431 21 15 19.6569 15 18C15 16.3431 16.3431 15 18 15C19.6569 15 21 16.3431 21 18Z">
                    </path>
                </svg>

                Share
                <ul class="socials">
                    <li id="copyClipboard" class="track-behavior" data-action="share"
                        data-product="{{ $product_id }}">
                        <button onclick="myFunction()">
                            <!-- From Uiverse.io by Juanes200122 -->
                            <button class="copy">
                                <span class="tooltip" data-text-initial="Copy to clipboard"
                                    data-text-end="Copied!"></span>
                                <span>
                                    <svg class="clipboard" xmlns="http://www.w3.org/2000/svg" version="1.1"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20"
                                        x="0" y="0" viewBox="0 0 6.35 6.35" style="enable-background:new 0 0 512 512"
                                        xml:space="preserve">
                                        <g>
                                            <path
                                                d="M2.43.265c-.3 0-.548.236-.573.53h-.328a.74.74 0 0 0-.735.734v3.822a.74.74 0 0 0 .735.734H4.82a.74.74 0 0 0 .735-.734V1.529a.74.74 0 0 0-.735-.735h-.328a.58.58 0 0 0-.573-.53zm0 .529h1.49c.032 0 .049.017.049.049v.431c0 .032-.017.049-.049.049H2.43c-.032 0-.05-.017-.05-.049V.843c0-.032.018-.05.05-.05zm-.901.53h.328c.026.292.274.528.573.528h1.49a.58.58 0 0 0 .573-.529h.328a.2.2 0 0 1 .206.206v3.822a.2.2 0 0 1-.206.205H1.53a.2.2 0 0 1-.206-.205V1.529a.2.2 0 0 1 .206-.206z"
                                                fill="currentColor"></path>
                                        </g>
                                    </svg>
                                    <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" version="1.1"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" width="18" height="18"
                                        x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512"
                                        xml:space="preserve">
                                        <g>
                                            <path
                                                d="M9.707 19.121a.997.997 0 0 1-1.414 0l-5.646-5.647a1.5 1.5 0 0 1 0-2.121l.707-.707a1.5 1.5 0 0 1 2.121 0L9 14.171l9.525-9.525a1.5 1.5 0 0 1 2.121 0l.707.707a1.5 1.5 0 0 1 0 2.121z"
                                                fill="currentColor" data-original="#000000"></path>
                                        </g>
                                    </svg>
                                </span>
                            </button>

                        </button>

                        <script>
                            document.getElementById('copyClipboard').addEventListener('click', myFunction);

                            function myFunction() {
                                console.log('Copying URL to clipboard...');
                                const currentUrl = window.location.href;

                                navigator.clipboard.writeText(currentUrl)
                                    .then(() => console.log('Copied!'))
                                    .catch(err => console.error('Failed to copy: ', err));
                            }
                        </script>
                    </li>

                    <li class="track-behavior" data-action="share" data-product="{{ $product_id }}">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ request()->fullUrl() }}"
                            target="_blank" rel="noopener">
                            <i class="fa-brands fa-facebook"></i>
                        </a>
                    </li>

                    <li class="track-behavior" data-action="share" data-product="{{ $product_id }}">
                        <a href="fb-messenger://share/?link={{ request()->fullUrl() }}" target="_blank">
                            <i class="fa-brands fa-facebook-messenger"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="security-notice">Guaranteed Safe Checkout</div>

        <div class="product-meta">
            SKU: <span>{{ Crypt::decryptString($inventory->sku) }}</span>
        </div>

        <div class="product-meta">
            Materials: <span>
                @foreach ($Material_Names as $Material_Name)
                    {{ $Material_Name }}
                    @if (!$loop->last)
                        ,
                    @endif
                @endforeach
            </span>
        </div>

        <div class="product-meta">
            Types: <span>
                @foreach ($Type_Names as $Type_Name)
                    {{ $Type_Name }}
                    @if (!$loop->last)
                        ,
                    @endif
                @endforeach
            </span>
        </div>

        <div class="product-meta">
            Rooms: <span>
                @foreach ($Room_Names as $Room_Name)
                    {{ $Room_Name }}
                    @if (!$loop->last)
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
        @include('layouts\feedback\feedback')
    </div>

    <div class="content-panel" id="additional">
        @php
            $text = $products->additional_information;

            $text = str_replace('<next>', '<br><br>•', $text);
        @endphp

        {!! $text !!}
    </div>

</div>
<!-- Related Section Begin -->
{{-- <section class="related spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="related-title">Related Product</h3>
            </div>
        </div>
        <div class="row"> --}}
@include('users_customers\components\product-details\relatedProducts')
{{-- </div>
    </div>
</section> --}}
<!-- Related Section End -->
<script src="{{ asset('js/user/shop-details.js') }}"></script>
