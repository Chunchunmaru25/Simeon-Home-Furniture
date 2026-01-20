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
@endphp
<div class="main-wrapper">
    <div class="productColor-container">
        <div class="productColor-header">
            {{-- HEADER --}}
        </div>


        @if ($existFolder)
            @if (!empty($Images))
                <div class="productColor-body">
                    <div class="gallery">
                        <div class="gallery-thumbs">
                            <a href="{{ route('products.productgallery') }}?product_id={{ $product_id }}&openModal=1"
                                target="_blank">
                                <img src="{{ asset('images/default/add-image.png') }}" alt="Product Image"
                                    style="object-fit:contain; opacity: 1;">
                            </a>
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
                            <img class="previewImage" id="previewImage"
                                src="{{ asset('images/default/noimage.avif') }}" alt="Product Image">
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
    <h1>Sofa</h1>

    <div class="product-rating">
        <span class="stars">★★★★★</span> 5 Reviews
    </div>

    <div class="product-price">
        <span class="current">₱2000.00</span>
        <span class="old">4000.00</span>
    </div>

    <p class="product-desc">
        Coat with quilted lining and an adjustable hood...
    </p>

    <div class="product-options">
        <div class="size-options">
            <span>Size:</span>
            <button>XXL</button>
            <button class="active">XL</button>
            <button>L</button>
            <button>S</button>
        </div>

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

            {{-- <a href="{{ route('products.ColorProductDetails', ['product_id' => $Request_productId]) }}" target="_blank"
                style=" background: url('{{ asset('images/default/noimage.avif') }}'); background-size: cover;"></a>
            <a href="" target="_blank" style="background: #999"></a>
            <a href="" target="_blank" style="background: #d4a373"></a>
            <a href="" target="_blank" style="background: #e80000"></a> --}}
        </div>
    </div>

    <div class="cart-actions">
        <input type="number" value="1">
        <button>ADD TO CART</button>
    </div>

    <div class="product-links">
        <a href="#"><img src="{{ asset('images/svg/edit-svgrepo-com.svg') }}" alt=""
                style="width: 20px; height: 20px; position: relative; bottom: 3px;">
            EDIT PRODUCT
        </a>
        {{-- <a href="#">♥ ADD TO WISHLIST</a>
        <a href="#">⇄ ADD TO COMPARE</a> --}}
    </div>

    <div class="safe-checkout">Guaranteed Safe Checkout</div>

    <div class="product-meta">
        SKU: <span>3812912</span><br>
        Categories: <span>Clothes</span><br>
        Tag: <span>Clothes, Skin, Body</span>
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
        <p>Description will appear here.</p>
    </div>

    <div class="tab-content" id="reviews">
        <p>Customer reviews will appear here.</p>
    </div>

    <div class="tab-content" id="additional">
        <p>Additional product information goes here.</p>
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
