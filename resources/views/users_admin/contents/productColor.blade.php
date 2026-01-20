<link rel="stylesheet" href="{{ asset('css/products/productColor.css') }}">
<link rel="stylesheet" href="{{ asset('css/products/productColor/Gallery.css') }}">
@php
    use Illuminate\Support\Facades\Crypt;

    $Request_productId = request('product_id');
    $ColorName = request('colorName');
    if (empty($ColorName)) {
        dd('colorName request is missing or empty');
    }
    try {
        $decryptId = Crypt::decryptString($Request_productId);
    } catch (\Exception $e) {
        dd('Invalid product ID', $Request_productId);
    }

    $folder = 'product_list/' . $decryptId . '/Color/' . $ColorName;
    $existFolder = Storage::disk('public')->exists($folder);
    if (!$existFolder) {
        dd('Folder does not exist', $folder);
    }

    $files = collect(Storage::disk('public')->files($folder))
        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
        ->all();
    $firstImage = collect(Storage::disk('public')->files($folder))
        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
        ->first();

@endphp
<div class="main-wrapper">
    <div class="product-list-wrapper">
        @include('users_admin/components/all-products/product-list')
    </div>

    <div class="productColor-container">
        <div class="productColor-header">
            <h3>Product Details</h3>
            {{ $Request_productId }}
            {{ $ColorName }}
            {{ $decryptId }}
        </div>


        @if ($existFolder)
            @if (!empty($files))
                <div class="productColor-body">
                    <div class="gallery">
                        <div class="gallery-thumbs">
                            <a href="{{ route('products.productcolorAddImage', ['product_id' => $Request_productId, 'colorName' => $ColorName]) }}"
                                target="_blank">
                                <img src="{{ asset('images/default/add-image.png') }}" alt="Product Image"
                                    style="object-fit:contain; opacity: 1;">
                            </a>
                            @foreach ($files as $image)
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
            @elseif(empty($files))
                <div class="productColor-body">
                    <div class="gallery">
                        <div class="gallery-preview">
                            <img class="previewImage" id="previewImage"
                                src="{{ asset('images/default/noimage.avif') }}" alt="Product Image">
                            <a href="{{ route('products.productcolorAddImage', ['product_id' => $Request_productId, 'colorName' => $ColorName]) }}"
                                target="_blank" class="previewImgAdd">
                                <img src="{{ asset('images/svg/upload-folder-svgrepo-com.svg') }}" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endif

    </div>
</div>

<div id="imageModal" class="image-modal">
    <span class="image-modal-close">&times;</span>
    <img id="modalImage" alt="">
</div>
<script src="{{ asset('js/admin/product/productColor-gallery.js') }}"></script>
