<link rel="stylesheet" href="{{ asset('css/products/productlist.css') }}">
<link rel="stylesheet" href="{{ asset('css/products/productFolder.css') }}">
<link rel="stylesheet" href="{{ asset('css/products/filter-allproducts.css') }}">
@php
    use App\Models\Product;
    use App\Models\Inventory;
    use App\Models\discount;
    use App\Models\Category\Section\Products_Color;
    use App\Models\Category\Section\Products_Material;
    use App\Models\Category\Section\Products_Slug;
    use App\Models\Category\Section\Products_Type;
    use App\Models\Category\Section\Products_Room;

    use App\Models\Category\Pivot\Pivot_Color;
    use App\Models\Category\Pivot\Pivot_Material;
    use App\Models\Category\Pivot\Pivot_Type;
    use App\Models\Category\Pivot\Pivot_Slug;
    use App\Models\Category\Pivot\Pivot_Room;
    use Illuminate\Support\Facades\Storage;

    $products = Product::all();
    $discounts = discount::all(); // Fixed: Was incorrectly set to Product::all()
    $colors = Products_Color::all();
    $materials = Products_Material::all();
    $types = Products_Type::all();
    $slugs = Products_Slug::all();
    $rooms = Products_Room::all();
@endphp
<div class="header-buttons">
    <div class="left__">
        <button id="open-modal" aria-label="Add Product">
            <img src="{{ asset('images/svg/add-category-svgrepo-com.svg') }}" alt="Add Category Icon">
        </button>
    </div>

    <div class="right__">
        <div class="filter-bar">

            <!-- Search -->
            <div class="filter-search">
                <span class="icon">
                    <img src="{{ asset('images/svg/search-alt-svgrepo-com.svg') }}" alt="Search Icon">
                </span>
                <input type="text" placeholder="Search products">
            </div>

            <!-- MAIN FILTER BUTTON -->
            <button class="filter-btn main-filter-btn" id="toggleFilter">
                Filters <span class="arrow">▾</span>
            </button>
        </div>

        <!-- FILTER DROPDOWN (INLINE, BELOW BUTTONS) -->
        <div class="filter-dropdown" id="filterDropdown">

            <!-- Display -->
            <div class="filter-section">
                <div class="filter-title">Display</div>
                <div class="filter-options SelectOnce">
                    <button class="display-btn active" data-price="all">All</button>
                    <button class="display-btn" data-category="1">Display</button>
                    <button class="display-btn" data-category="0">Non-Display</button>
                </div>
            </div>

            <!-- Price -->
            <div class="filter-section">
                <div class="filter-title">Price</div>
                <div class="filter-options SelectOnce">
                    <div style="width: 100%; margin-bottom: 8px;">
                        <input id="min-price" style="border-radius: 10px; text-align: center; width: 80px;"
                            type="number" placeholder="MIN" min="0">
                        -
                        <input id="max-price" style="border-radius: 10px; text-align: center; width: 80px;"
                            type="number" placeholder="MAX" min="0">
                    </div>
                    <button class="price-btn active" data-price="all">All</button>
                    <button class="price-btn" data-price="0-99">0-99</button>
                    <button class="price-btn" data-price="100-199">100-199</button>
                    <button class="price-btn" data-price="200-299">200-299</button>
                </div>
            </div>

            <!-- Category -->
            <div class="filter-section">
                <div class="filter-title">Category</div>
                <div class="filter-options MultipleSelect">
                    <button class="cat-btn active" data-category="all">All</button>
                    <button class="cat-btn" data-category="sofa">Sofa</button>
                    <button class="cat-btn" data-category="bed">Bed</button>
                    <button class="cat-btn" data-category="table">Table</button>
                    <button class="cat-btn" data-category="chair">Chair</button>
                    <button class="cat-btn" data-category="cabinet">Cabinet</button>
                </div>
            </div>

            <!-- Availability -->
            <div class="filter-section">
                <div class="filter-title">Availability</div>
                <div class="filter-options SelectOnce">
                    <button class="avail-btn active" data-availability="all">All</button>
                    <button class="avail-btn" data-availability="in-stock">In Stock</button>
                    <button class="avail-btn" data-availability="pre-order">Pre Order</button>
                    <button class="avail-btn" data-availability="discounted">Discounted</button>
                </div>
            </div>

            <!-- Rating -->
            <div class="filter-section">
                <div class="filter-title">Rating</div>
                <div class="filter-options SelectOnce">
                    <button class="rate-btn active" data-rate="all">All</button>
                    <button class="rate-btn" data-rate="5">5<span
                            style="color: rgb(252, 196, 28)">&#9733;</span></button>
                    <button class="rate-btn" data-rate="4">4<span
                            style="color: rgb(252, 196, 28)">&#9733;</span></button>
                    <button class="rate-btn" data-rate="3">3<span
                            style="color: rgb(252, 196, 28)">&#9733;</span></button>
                    <button class="rate-btn" data-rate="2">2<span
                            style="color: rgb(252, 196, 28)">&#9733;</span></button>
                    <button class="rate-btn" data-rate="1">1<span
                            style="color: rgb(252, 196, 28)">&#9733;</span></button>
                </div>
            </div>

            <!-- Apply -->
            <div class="filter-actions">
                <button class="reset-filter-btn">Reset</button>
                <button class="apply-filter-btn">Apply Filters</button>
            </div>

        </div>
    </div>
</div>
<!-- ALL PRODUCTS -->
<div class="products-grid">
    @foreach ($products as $product)
        @php

            $decryptId = Crypt::decryptString($product->product_id);
            $product_id = $product->product_id;

            /* ---------- PRICING & DISCOUNT ---------- */

            $discount = discount::where('product_id', $product_id)->first();
            $inventory = inventory::where('product_id', $product_id)->first();

            $originalPrice = $inventory ? $inventory->price : $product->price;

            $discountedPrice =
                $discount && !is_null($discount->discount_value)
                    ? $originalPrice - $originalPrice * ($discount->discount_value / 100)
                    : null;

            /* ---------- PRODUCTS ---------- */
            $productDetails = Product::where('product_id', $product_id)->first();
            $productDisplay = $productDetails->display;

            /* ---------- INVENTORY ---------- */
            $SKU = Inventory::where('product_id', $product_id)->value('sku');
            $decryptSKU = $SKU ? Crypt::decryptString($SKU) : 'N/A';

            $InventoryQuantity = Inventory::where('product_id', $product_id)->value('quantity');
            $InventoryQuantity = $InventoryQuantity ?? 0;

            $InventoryPrice = Inventory::where('product_id', $product_id)->value('price');
            $InventoryPrice = $InventoryPrice ?? 0;

            /* ---------- THUMBNAILS ---------- */
            $thumbnailPath = "product_list/{$decryptId}/thumbnail";

            $thumbnails = collect(Storage::disk('public')->files($thumbnailPath))
                ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                ->values()
                ->all();

            $hasThumbnail = !empty($thumbnails);

            /* ---------- COLORS ---------- */
            $product_color_ids = Pivot_Color::where('product_id', $product_id)->pluck('colors_code');
            $colorNames = Products_Color::whereIn('id', $product_color_ids)->pluck('name');

            $colors = Products_Color::whereIn('id', $product_color_ids)->get(['id', 'name']);

            $validColors = [];

            $basePath = "product_list/{$decryptId}/Color";

            // Removed the problematic return; - it was causing the script to exit prematurely if the color folder didn't exist, preventing products from rendering.
// Instead, proceed and let $colorFolders be empty if the path doesn't exist.

            $colorFolders = Storage::disk('public')->exists($basePath)
                ? Storage::disk('public')->directories($basePath)
                : [];

            foreach ($colorFolders as $folderPath) {
                $colorName = basename($folderPath);

                $validColors[$colorName] = $folderPath;
            }

            $colorsWithImages = [];
            $colorsWithoutImages = [];

            foreach ($colorFolders as $folderPath) {
                $colorName = basename($folderPath);

                $files = collect(Storage::disk('public')->files($folderPath))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $file))
                    ->all();

                if (!empty($files)) {
                    $colorsWithImages[] = $colorName;
                } else {
                    $colorsWithoutImages[] = $colorName;
                }
            }
            $colorsWOimages = count($colorsWithoutImages);

            /* ---------- ISSUES ---------- */
            $issues = [];

            if ($InventoryPrice <= 0) {
                $issues[] = [
                    'text' => 'Price not set',
                    'link' => route('admin.inventory', ['sku' => $decryptSKU]),
                    'linkText' => 'Set Price',
                ];
            }

            if ($InventoryQuantity <= 0) {
                $issues[] = [
                    'text' => 'No stock',
                    'link' => route('admin.inventory', ['sku' => $decryptSKU]),
                    'linkText' => 'Manage',
                ];
            }

            // if ($colorsWOimages > 0 && !empty($colorsWithoutImages)) {
            //     foreach ($colorsWithoutImages as $colorName) {
            //         $issues[] = [
            //             'text' => "$colorName has no images yet",
            //             'link' => route('products.productcolorAddImage', [
            //                 'product_id' => $product_id,
            //                 'colorName' => $colorName,
            //             ]),
            //             'linkText' => 'Upload',
            //         ];
            //     }
            // }

            if (!$hasThumbnail) {
                $issues[] = [
                    'text' => 'Thumbnail missing',
                    'link' => route('products.productgallery', ['product_id' => $product_id]),
                    'linkText' => 'Upload',
                ];
            }

            // Removed the unnecessary check for 0 in $issues array, as it doesn't make sense and could be a placeholder.

        @endphp

        <div class="product-card">
            <!-- Main Product Image -->
            <div class="image-wrapper">

                @if ($issues)
                    <div class="tool-tip">
                        <img src="{{ asset('images/svg/exclamation-circle-fill.svg') }}" alt="warning"
                            class="warning-icon">
                        <span class="tooltiptext">
                            @foreach ($issues as $issue)
                                <p>{{ $issue['text'] }} <a href="{{ $issue['link'] }}"
                                        target="_blank">{{ $issue['linkText'] }}</a></p>
                            @endforeach
                        </span>
                    </div>
                @elseif(!$issues && !$product->display)
                    <div class="tool-tip">
                        <svg class="warning-icon" width="16px" height="16px" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M3.63383 12.746L4.06509 11.6007L3.05817 8.92604C2.98587 8.73312 2.98082 8.52099 3.04384 8.32476C3.10686 8.12853 3.23418 7.95999 3.40472 7.84703L5.77089 6.2826L6.50924 3.52023C6.56258 3.32102 6.68161 3.14627 6.84656 3.025C7.01151 2.90372 7.21246 2.84322 7.41605 2.85352L10.2385 2.99876L12.4391 1.20039C12.5979 1.07072 12.7958 1 12.9999 1C13.2039 1 13.4018 1.07072 13.5606 1.20039L15.7612 2.99876L18.5837 2.85645C18.7873 2.84614 18.9882 2.90665 19.1531 3.02792C19.3181 3.1492 19.4371 3.32394 19.4905 3.52316L20.2288 6.28552L22.595 7.84995C22.7657 7.96279 22.8931 8.13133 22.9561 8.3276C23.0192 8.52387 23.014 8.73607 22.9415 8.92897L21.9356 11.6036L22.9415 14.2773C23.0141 14.4703 23.0193 14.6827 22.9562 14.8791C22.8932 15.0755 22.7657 15.2443 22.595 15.3573L20.2288 16.9168L19.4866 19.6802C19.4336 19.8796 19.3147 20.0547 19.1497 20.1762C18.9847 20.2977 18.7836 20.3583 18.5798 20.3478L15.7573 20.2055L13.5825 21.979"
                                    stroke="#16ff05" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M1.24805 18.3714L3.74324 22.1142" stroke="#16ff05" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M16.79 16.872L3 21L2 19.5L11.158 8L16.79 16.872Z" stroke="#16ff05"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M10.5 7L17.5 18" stroke="#16ff05" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M6 20.316L6.876 21.662C7.02084 21.8995 7.21269 22.1048 7.43977 22.2655C7.66685 22.4261 7.92437 22.5386 8.19651 22.5961C8.46865 22.6536 8.74967 22.6549 9.02231 22.5998C9.29496 22.5448 9.55348 22.4346 9.782 22.276C10.2492 21.9398 10.5702 21.4378 10.6793 20.8726C10.7884 20.3075 10.6774 19.722 10.369 19.236"
                                    stroke="#16ff05" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <span class="tooltiptext">
                            <form method="post"
                                action="{{ route('a.displayProduct', ['product_id' => $product->product_id]) }}">
                                @csrf
                                <button type="submit">Push Publicly </button>
                            </form>
                        </span>
                    </div>
                @endif

                <!-- Menu Dots -->
                <div class="menu-dots">
                    <svg width="25px" height="30px" viewBox="0 0 21.00 21.00" version="1.1"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000"
                        transform="rotate(0)">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"
                            stroke="#e00000" stroke-width="0.126"></g>
                        <g id="SVGRepo_iconCarrier">
                            <title>menu_list [#1527]</title>
                            <desc>Created with Sketch.</desc>
                            <defs> </defs>
                            <g id="Page-1" stroke-width="0.00021000000000000004" fill="none"
                                fill-rule="evenodd">
                                <g id="Dribbble-Light-Preview" transform="translate(-179.000000, -205.000000)"
                                    fill="#000000">
                                    <g id="icons" transform="translate(56.000000, 160.000000)">
                                        <path
                                            d="M123,55 L144,55 L144,53 L123,53 L123,55 Z M123,47 L144,47 L144,45 L123,45 L123,47 Z M123,51 L144,51 L144,49 L123,49 L123,51 Z"
                                            id="menu_list-[#1527]"> </path>
                                    </g>
                                </g>
                            </g>
                        </g>
                    </svg>
                </div>
                <!-- Popup Menu -->
                <div class="popup-menu">
                    <a href="{{ route('products.productdetails', ['product_id' => $product_id]) }}"
                        class="menu-button" style="text-decoration: none">Details</a>
                    <a href="{{ route('products.product-details-edit', ['product_id' => $product_id]) }}"
                        class="menu-button" style="text-decoration: none">Edit</a>
                    <a href="{{ route('products.ArModel', ['product_id' => $product_id]) }}" class="menu-button"
                        style="text-decoration: none">View AR</a>
                    <a href="{{ route('products.productgallery', ['product_id' => $product_id]) }}"
                        class="menu-button" style="text-decoration: none">Gallery</a>
                </div>

                @if (count($thumbnails) > 0)
                    <img src="{{ asset('storage/' . $thumbnails[0]) }}" alt="{{ $product->name }}"
                        class="product-image">
                @else
                    <img src="{{ asset('images/default/noimage.avif') }}" alt="{{ $product->name }}"
                        class="product-image">
                @endif
                @if ($discountedPrice)
                    <span class="discount-badge">{{ $discount->discount_value }}% OFF</span>
                @endif
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <h3>{{ $product->name }}</h3>
                <p>{{ $product->description }}</p>
                <div class="price-row">
                    @if ($discountedPrice)
                        <span class="price">&#8369;{{ number_format($discountedPrice, 2) }}</span>
                        <span class="discount">&#8369;{{ number_format($originalPrice, 2) }}</span>
                    @else
                        <span class="price">&#8369;{{ number_format($originalPrice, 2) }}</span>
                    @endif
                </div>
            </div>

            <!-- Color Variants Section (Child) -->
            <div class="color-section">
                <h4>Available Colors</h4>
                <div class="color-list-wrapper">
                    <div class="color-list">
                        @foreach ($validColors as $colorName => $files)
                            <a href="{{ route('products.productcolor', [
                                'product_id' => $product_id,
                                'colorName' => $colorName,
                            ]) }}"
                                id="folderBtn" class="share__btn ">
                                <div class="folder-stack">
                                    <span class="folder-label">{{ $colorName }}</span>
                                </div>
                            </a>
                        @endforeach
                        <button class="add-color-btn" onclick="addColor('{{ $product_id }}')">+</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
<script src="{{ asset('js/admin/product/productList.js') }}"></script>
<script src="{{ asset('js/admin/product/filter-allproducts.js') }}"></script>
