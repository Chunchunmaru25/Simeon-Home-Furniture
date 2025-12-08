<link rel="stylesheet" href="{{ asset('css/products/productlist.scss') }}">
@php
    use App\Models\Product;
    use App\Models\Inventory;
    use Illuminate\Support\Facades\Storage;

    $products = Product::all();
@endphp

<div class="products-grid">
    @foreach ($products as $product)
        @php
            $decryptId = Crypt::decryptString($product->product_id);
            $product_id = $product->product_id;
            $folder = 'product_list/' . $decryptId . '/' . 'thumbnail';
            // $images = Storage::disk('public')->files($folder);
            $thumnailpath = 'product_list/' . $decryptId . '/' . 'thumbnail';
            $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                ->values()
                ->all();
        @endphp

        <div class="product-card">

            <div class="menu-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="popup-menu">
                <button class="menu-button" data-card="{{ $product->id }}">Edit</button>
                <button class="menu-button" data-card="{{ $product->id }}">Delete</button>
                <button class="menu-button" data-card="{{ $product->id }}">Add to Cart</button>
            </div>

            <div class="image-wrapper">
                @if (count($thumbnails) > 0)
                    @foreach ($thumbnails as $thumbnail)
                        <img src="{{ asset('storage/' . $thumbnail) }}" alt="{{ $product->name }}">
                    @endforeach
                @else
                    <img src="{{ asset('images/default/noimage.avif') }}" alt="{{ $product->name }}">
                @endif
            </div>


            <div class="card-content">
                <h3>{{ $product->name }}</h3>
                <p>{{ $product->description }}</p>

                <div class="price-row">
                    <span class="price">&#8369;{{ number_format($product->price, 2) }}</span>
                </div>
            </div>
        </div>
    @endforeach
</div>

<script src="{{ asset('js/admin/product/productList.js') }}"></script>
