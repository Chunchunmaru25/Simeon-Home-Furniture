<link rel="stylesheet" href="{{ asset('css/products/productlist.css') }}">
<link rel="stylesheet" href="{{ asset('css/products/productFolder.css') }}">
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
    $discounts = Product::all();
@endphp

<div class="products-grid">
    @foreach ($products as $product)
        @php
            $decryptId = Crypt::decryptString($product->product_id);
            $product_id = $product->product_id;

            $discount = discount::where('product_id', $product_id)->first();
            $inventory = inventory::where('product_id', $product_id)->first();

            $originalPrice = $inventory ? $inventory->price : $product->price;

            $discountedPrice =
                $discount && !is_null($discount->discount_value)
                    ? $originalPrice - $originalPrice * ($discount->discount_value / 100)
                    : null;

            /* ---------- INVENTORY ---------- */
            $inventoryStatus = Inventory::where('product_id', $product_id)->value('status');
            $inventoryStatus = $inventoryStatus ?? 'out_of_stock';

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

            if (!Storage::disk('public')->exists($basePath)) {
                return;
            }

            $colorFolders = Storage::disk('public')->directories($basePath);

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
        @endphp
        <div class="product-card">
            <!-- Main Product Image -->
            <div class="image-wrapper">
                @if (!$hasThumbnail || $inventoryStatus !== 'in_stock' || $colorsWOimages > 0)
                    <div class="tool-tip">
                        <img src="{{ asset('images/svg/exclamation-circle-fill.svg') }}" alt="warning"
                            class="warning-icon">
                        <span class="tooltiptext">
                            @if ($colorsWOimages > 0)
                                <p>
                                    @if (!empty($colorsWithoutImages))
                                        @foreach ($colorsWithoutImages as $index => $colorName)
                                            {{ $colorName }} has no images yet <a
                                                href="{{ route('products.productcolorAddImage', ['product_id' => $product_id, 'colorName' => $colorName]) }}"
                                                target="_blank">Upload</a>
                                        @endforeach
                                    @endif

                                </p>
                            @endif
                            @if (!$hasThumbnail)
                                <p>Thumbnail missing <a
                                        href="{{ route('products.productgallery', ['product_id' => $product_id]) }}">Upload</a>
                                </p>
                            @endif
                            @if ($inventoryStatus !== 'in_stock')
                                <p>No stock <a href="#">Manage</a></p>
                            @endif
                        </span>
                    </div>
                @endif

                <!-- Menu Dots -->
                <div class="menu-dots">
                    <svg width="25px" height="30px" viewBox="0 0 21.00 21.00" version="1.1"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000"
                        transform="rotate(0)">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#e00000"
                            stroke-width="0.126"></g>
                        <g id="SVGRepo_iconCarrier">
                            <title>menu_list [#1527]</title>
                            <desc>Created with Sketch.</desc>
                            <defs> </defs>
                            <g id="Page-1" stroke-width="0.00021000000000000004" fill="none" fill-rule="evenodd">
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
                    <a href="{{ route('products.productdetails', ['product_id' => $product_id]) }}" class="menu-button"
                        style="text-decoration: none">View</a>
                    <button class="menu-button" data-card="{{ $product->id }}">Edit</button>
                    <button class="menu-button" data-card="{{ $product->id }}">Delete</button>
                    <button class="menu-button" data-card="{{ $product->id }}">Add to Cart</button>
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

{{-- <img src="{{ asset('storage/' . $files[0]) }}" alt="{{ $colorName }} Variant"
                                class="color-img" data-color="{{ $colorName }}"
                                onclick="deleteColor(this, '{{ $product_id }}', '{{ $colorName }}')"> --}}

<script src="{{ asset('js/admin/product/productList.js') }}"></script>
