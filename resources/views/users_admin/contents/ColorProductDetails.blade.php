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

    $product_id = request('product_id');
    $decryptId = Crypt::decryptString($product_id);

@endphp
<link rel="stylesheet" href="{{ asset('css/admin/product/productdetails.css') }}">
<div class="gallery">
    <div class="gallery-thumbs">
        <img src="{{ asset('images/assets/deals-table.jpg') }}" class="thumb active">
        <img src="{{ asset('images/assets/interior-table.jpg') }}" class="thumb">

    </div>

    <div class="gallery-preview">
        <img id="previewImage" src="{{ asset('images/assets/deals-table.jpg') }}">
        <div class="OpenImage">
            <img src="{{ asset('images/svg/zoom-in-1-svgrepo-com.svg') }}">
        </div>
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
            <a href="" target="_blank"
                style=" background: url('{{ asset('images/assets/banner-bed.jpg') }}'); background-size: cover;"></a>
            <a href="" target="_blank" style="background: #999"></a>
            <a href="" target="_blank" style="background: #d4a373"></a>
            <a href="" target="_blank" style="background: #e80000"></a>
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
