<link rel="stylesheet" href="{{ asset('css/products/productColor.css') }}">
<link rel="stylesheet" href="{{ asset('css/products/productColor/Gallery.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/reusable/InputFileImages.css') }}">
@php
    use Illuminate\Support\Facades\Crypt;

    $Request_productId = request('product_id');
    $ColorName = request('colorName');
    try {
        $decryptId = Crypt::decryptString($Request_productId);
    } catch (\Exception $e) {
        dd('Invalid product ID', $Request_productId);
    }
    if (empty($ColorName)) {
        dd('colorName request is missing or empty');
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
            <div class="productColor-body">
                <div class="gallery">
                    <form method="POST"
                        action="{{ route('a.SaveproductcolorAddImage', [$Request_productId, $ColorName]) }}"
                        enctype="multipart/form-data" id="imageForm"
                        style="height: 100%; width: 100%; display: flex; flex-direction: column; ">
                        @csrf
                        <div class="dropLimit">
                            <!-- Drop / Select Area -->
                            @include('layouts\reusable\InputFileImages')
                        </div>
                        <button type="submit" id="submitBtn" disabled>SUBMIT</button>
                    </form>
                </div>
            </div>
        @endif

    </div>
</div>

<div id="imageModal" class="image-modal">
    <span class="image-modal-close">&times;</span>
    <img id="modalImage" alt="">
</div>
<script src="{{ asset('js/admin/product/productColor-gallery.js') }}"></script>
