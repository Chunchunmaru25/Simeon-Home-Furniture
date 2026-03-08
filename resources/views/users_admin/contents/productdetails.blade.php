<link rel="stylesheet" href="{{ asset('css/admin/product/productdetails.css') }}">
<link rel="stylesheet" href="{{ asset('css/products/productColor.css') }}">
<link rel="stylesheet" href="{{ asset('css/products/productColor/Gallery.css') }}">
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
    use Illuminate\Support\Facades\Crypt;

    $Request_productId = request('product_id');

    $product_id = $Request_productId;
    try {
        $decryptId = Crypt::decryptString($Request_productId);
    } catch (\Exception $e) {
        dd('Invalid product ID', $Request_productId);
    }
    $product_colors = Products_Color::whereIn(
        'id',
        Pivot_Color::where('product_id', $Request_productId)->pluck('colors_code'),
    )->get(['id', 'hex_code', 'image', 'name']);

    $product = Product::where('product_id', $product_id)->first();
    if (!$product) {
        dd('Product Id not exist');
    }
    // ===================PRICE, DISCOUNT, INVENTORY=================== //
    $discount = discount::where('product_id', $product_id)->first();
    $inventory = inventory::where('product_id', $product_id)->first();

    $DecryptSKU = Crypt::decryptString($inventory->sku);

    $originalPrice = $inventory ? $inventory->price : $product->price;
    $discountedPrice =
        $discount && !is_null($discount->discount_value)
            ? $originalPrice - $originalPrice * ($discount->discount_value / 100)
            : null;
    // ===================PRICE, DISCOUNT, INVENTORY=================== //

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

    $ImagesPath = 'product_list/' . $decryptId;
    $existFolder = Storage::disk('public')->exists($ImagesPath);
    if (!$existFolder) {
        dd('Folder does not exist', $folder);
    }

    $Images = collect(Storage::disk('public')->files($ImagesPath))
        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
        ->all();
    $firstImage = collect(Storage::disk('public')->files($ImagesPath))
        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
        ->first();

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
<div class="main-wrapper">
    <div class="productColor-container">
        <h1 class="flex items-center gap-3 text-2xl font-bold -mt-4">
            <button onclick="window.history.back()"
                class="flex items-center justify-center hover:bg-gray-100 transition">
                <i class="bi bi-arrow-left"></i>
            </button>
        </h1>
        <div class="productColor-header">
            {{-- HEADER --}}
        </div>

        @if ($existFolder)
            @if (!empty($Images))
                <div class="productColor-body">
                    <div class="gallery">
                        <div class="gallery-thumbs">
                            @foreach ($Images as $image)
                                <img src="{{ asset('storage/' . $image) }}" alt="Product Image"
                                    class="thumb {{ $image === $firstImage ? 'active' : '' }}">
                            @endforeach
                        </div>
                        <div class="gallery-preview">
                            <img id="previewImage" src="{{ asset('storage/' . $firstImage) }}" alt="Product Image">
                            <div class="OpenImage">
                                <img src="{{ asset('images/svg/zoom-in-1-svgrepo-com.svg') }}">
                            </div>
                        </div>
                    </div>
                </div>
            @elseif(empty($Images))
                <div class="productColor-body">
                    <div class="gallery">
                        <div class="gallery-preview">
                            <img class="previewImage" id="previewImage" src="{{ asset('images/default/noimage.avif') }}"
                                alt="Product Image">
                            <a href="" target="_blank" class="previewImgAdd">
                                <img src="{{ asset('images/svg/upload-folder-svgrepo-com.svg') }}" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endif

    </div>
</div>

<section class="shop-details">
    <h1>{{ $product->name }}</h1>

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

    <div class="product-price">
        @if ($discountedPrice)
            <span class="current">&#8369;{{ number_format($discountedPrice, 2) }}</span>
            <span class="old">&#8369;{{ number_format($originalPrice, 2) }}</span>
        @else
            <span class="current">&#8369;{{ number_format($originalPrice, 2) }}</span>
        @endif
    </div>

    <p class="product-desc">
        {{ $product->description }}
    </p>

    <div class="product-options">
        {{-- <div class="size-options">
            <span>Size:</span>
            <button>XXL</button>
            <button class="active">XL</button>
            <button>L</button>
            <button>S</button>
        </div> --}}

        <div class="color-options">
            <span>Color:</span>
            @foreach ($product_colors as $color)
                @php
                    $ImageValue = $color->image;
                    $HexValue = $color->hex_code;
                    $colorName = $color->name;
                @endphp

                @if (!empty($ImageValue))
                    <a href="{{ route('products.ColorProductDetails', ['product_id' => $Request_productId, 'colorName' => $colorName]) }}"
                        target="_blank"
                        style="background-image: url('data:image/jpeg;base64,{{ base64_encode($ImageValue) }}'); background-size: cover; background-repeat: no-repeat; background-position: center;"></a>
                @elseif (!empty($HexValue))
                    <a href="{{ route('products.ColorProductDetails', ['product_id' => $Request_productId, 'colorName' => $colorName]) }}"
                        target="_blank"
                        style=" background: {{ $HexValue }}; background-size: cover; background-repeat: no-repeat; background-position: center;"></a>
                @else
                    <a href="{{ route('products.ColorProductDetails', ['product_id' => $Request_productId, 'colorName' => $colorName]) }}"
                        target="_blank"
                        style=" background: url('{{ asset('images/default/noimage.avif') }}'); background-size: cover; background-repeat: no-repeat; background-position: center;"></a>
                @endif
            @endforeach
        </div>
    </div>

    <div class="cart-actions">
        <input type="number" value="{{ $inventory->quantity }}" disabled>
        <a class="cart-actionsBtn"
            href="{{ route('products.product-details-edit', ['product_id' => $Request_productId]) }}">Edit</a>
    </div>

    <div class="product-links">
        <a href="#">♥ ADD TO WISHLIST</a>
        <a href="#">⇄ ADD TO COMPARE</a>
    </div>

    <div class="safe-checkout">Guaranteed Safe Checkout</div>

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

<div class="container">
    <!-- Tabs -->
    <div class="tabs">
        <button class="tab active" data-tab="description">Description</button>
        <button class="tab" data-tab="reviews">Customer Previews(5)</button>
        <button class="tab" data-tab="additional">Additional information</button>
    </div>

    <!-- Tab Content -->
    <div class="tab-content active" id="description">
        <p> {{ $product->description }}</p>
    </div>

    <div class="tab-content" id="reviews">
        @include('layouts\feedback\adminFeedback')
    </div>

    <div class="tab-content" id="additional">
        <p> {{ $product->additional_information }}</p>
    </div>

</div>

<div id="imageModal" class="image-modal">
    <span class="image-modal-close">&times;</span>
    <img id="modalImage" alt="">
</div>
<script src="{{ asset('js/admin/product/productColor-gallery.js') }}"></script>
<script src="{{ asset('js/admin/product/productdetails.js') }}"></script>

<script>
    const tabs = document.querySelectorAll('.tab');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));

            tab.classList.add('active');
            document.getElementById(tab.dataset.tab).classList.add('active');
        });
    });
</script>
