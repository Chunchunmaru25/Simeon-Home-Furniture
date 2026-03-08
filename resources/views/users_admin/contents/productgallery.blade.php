<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Dropzone JS -->
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/products/product-gallery.css') }}">
<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
@php
    use App\Models\Product;
    use App\Models\Inventory;
    use Illuminate\Support\Facades\Storage;

    $products = Product::all();
@endphp
<h1 class="flex items-center gap-3 text-2xl font-bold">

    <button onclick="window.history.back()"
        class="p-2 flex items-center justify-center hover:bg-gray-100 transition rounded">
        <i class="bi bi-arrow-left"></i>
    </button>
</h1>

<div class="gallery-divider"></div>
<div class="gallery-section">
    @foreach ($products as $product)
        @php
            $decryptId = Crypt::decryptString($product->product_id);
        @endphp
        <div class="product-info">
            <div class="gallery-title" style="font-size:18px;">{{ $product->name }}</div>
            {{-- <div class="gallery-title">Id: {{ $decryptId }}</div> --}}
            <div class="gallery-title">Description: {{ $product->description }}</div>
        </div>
        <div class="gallery-outer">
            <button class="g-nav g-prev" aria-label="Scroll left">‹</button>

            <ul class="gallery-list" role="list">
                @php
                    $product_id = $product->product_id;
                    $folder = 'product_list/' . $decryptId;
                    // $images = Storage::disk('public')->files($folder);
                    $images = collect(Storage::disk('public')->files($folder))
                        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                        ->values()
                        ->all();

                    $thumnailpath = 'product_list/' . $decryptId . '/' . 'thumbnail';
                    $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                        ->values()
                        ->all();

                @endphp

                @if (!empty($images))
                    @foreach ($thumbnails as $thumbnail)
                        <li class="gallery-item" role="listitem">
                            <div class="item-action">
                                <svg id="danger" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                    <path
                                        d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                </svg>
                                <svg id="warning" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-archive" viewBox="0 0 16 16">
                                    <path
                                        d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                                </svg>
                                <svg id="success" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-zoom-in" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M13 6.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0" />
                                    <path
                                        d="M10.344 11.742q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1 6.5 6.5 0 0 1-1.398 1.4z" />
                                    <path fill-rule="evenodd"
                                        d="M6.5 3a.5.5 0 0 1 .5.5V6h2.5a.5.5 0 0 1 0 1H7v2.5a.5.5 0 0 1-1 0V7H3.5a.5.5 0 0 1 0-1H6V3.5a.5.5 0 0 1 .5-.5" />
                                </svg>
                            </div>

                            <img src="{{ asset('storage/' . $thumbnail) }}" alt="Product Image"
                                class="product-thumbnail">
                        </li>
                    @endforeach
                    @foreach ($images as $image)
                        <li class="gallery-item" role="listitem">
                            <div class="item-action">
                                <svg id="danger" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                    <path
                                        d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                </svg>
                                <svg id="warning" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-archive" viewBox="0 0 16 16">
                                    <path
                                        d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                                </svg>
                                <svg class="MakeAsThumbnail" data-id="{{ $decryptId }}" id="warning"
                                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-pin-angle" viewBox="0 0 16 16">
                                    <path
                                        d="M9.828.722a.5.5 0 0 1 .354.146l4.95 4.95a.5.5 0 0 1 0 .707c-.48.48-1.072.588-1.503.588-.177 0-.335-.018-.46-.039l-3.134 3.134a6 6 0 0 1 .16 1.013c.046.702-.032 1.687-.72 2.375a.5.5 0 0 1-.707 0l-2.829-2.828-3.182 3.182c-.195.195-1.219.902-1.414.707s.512-1.22.707-1.414l3.182-3.182-2.828-2.829a.5.5 0 0 1 0-.707c.688-.688 1.673-.767 2.375-.72a6 6 0 0 1 1.013.16l3.134-3.133a3 3 0 0 1-.04-.461c0-.43.108-1.022.589-1.503a.5.5 0 0 1 .353-.146m.122 2.112v-.002zm0-.002v.002a.5.5 0 0 1-.122.51L6.293 6.878a.5.5 0 0 1-.511.12H5.78l-.014-.004a5 5 0 0 0-.288-.076 5 5 0 0 0-.765-.116c-.422-.028-.836.008-1.175.15l5.51 5.509c.141-.34.177-.753.149-1.175a5 5 0 0 0-.192-1.054l-.004-.013v-.001a.5.5 0 0 1 .12-.512l3.536-3.535a.5.5 0 0 1 .532-.115l.096.022c.087.017.208.034.344.034q.172.002.343-.04L9.927 2.028q-.042.172-.04.343a1.8 1.8 0 0 0 .062.46z" />
                                </svg>
                                <svg id="success" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-zoom-in" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M13 6.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0" />
                                    <path
                                        d="M10.344 11.742q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1 6.5 6.5 0 0 1-1.398 1.4z" />
                                    <path fill-rule="evenodd"
                                        d="M6.5 3a.5.5 0 0 1 .5.5V6h2.5a.5.5 0 0 1 0 1H7v2.5a.5.5 0 0 1-1 0V7H3.5a.5.5 0 0 1 0-1H6V3.5a.5.5 0 0 1 .5-.5" />
                                </svg>
                            </div>

                            <img src="{{ asset('storage/' . $image) }}" alt="Product Image">
                        </li>
                    @endforeach
                    <li class="gallery-item" role="listitem">
                        <div class="item-action" id="AddProductImageBtn">
                            <svg class="OpenDropZoneModal" id="success" data-id="{{ $product->product_id }}"
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-folder-plus" viewBox="0 0 16 16">
                                <path
                                    d="m.5 3 .04.87a2 2 0 0 0-.342 1.311l.637 7A2 2 0 0 0 2.826 14H9v-1H2.826a1 1 0 0 1-.995-.91l-.637-7A1 1 0 0 1 2.19 4h11.62a1 1 0 0 1 .996 1.09L14.54 8h1.005l.256-2.819A2 2 0 0 0 13.81 3H9.828a2 2 0 0 1-1.414-.586l-.828-.828A2 2 0 0 0 6.172 1H2.5a2 2 0 0 0-2 2m5.672-1a1 1 0 0 1 .707.293L7.586 3H2.19q-.362.002-.683.12L1.5 2.98a1 1 0 0 1 1-.98z" />
                                <path
                                    d="M13.5 9a.5.5 0 0 1 .5.5V11h1.5a.5.5 0 1 1 0 1H14v1.5a.5.5 0 1 1-1 0V12h-1.5a.5.5 0 0 1 0-1H13V9.5a.5.5 0 0 1 .5-.5" />
                            </svg>
                        </div>
                        <img src="{{ asset('images/default/AddFoler.webp') }}" alt="No Image"
                            style="display: block; 
                            margin: 20px auto; 
                            width: 100px; 
                            height: 100px; 
                            object-fit: cover; 
                            border-radius: 12px;
                            box-shadow: 0 4px 6px rgba(0,0,0,0.2), 0 2px 4px rgba(0,0,0,0.1);
                            cursor: pointer; 
                            transition: transform 0.2s, box-shadow 0.2s;">
                    </li>
                @else
                    <li class="gallery-item" role="listitem">
                        <div class="item-action" id="AddProductImageBtn">
                            <svg class="OpenDropZoneModal" id="success" data-id="{{ $product->product_id }}"
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-folder-plus" viewBox="0 0 16 16">
                                <path
                                    d="m.5 3 .04.87a2 2 0 0 0-.342 1.311l.637 7A2 2 0 0 0 2.826 14H9v-1H2.826a1 1 0 0 1-.995-.91l-.637-7A1 1 0 0 1 2.19 4h11.62a1 1 0 0 1 .996 1.09L14.54 8h1.005l.256-2.819A2 2 0 0 0 13.81 3H9.828a2 2 0 0 1-1.414-.586l-.828-.828A2 2 0 0 0 6.172 1H2.5a2 2 0 0 0-2 2m5.672-1a1 1 0 0 1 .707.293L7.586 3H2.19q-.362.002-.683.12L1.5 2.98a1 1 0 0 1 1-.98z" />
                                <path
                                    d="M13.5 9a.5.5 0 0 1 .5.5V11h1.5a.5.5 0 1 1 0 1H14v1.5a.5.5 0 1 1-1 0V12h-1.5a.5.5 0 0 1 0-1H13V9.5a.5.5 0 0 1 .5-.5" />
                            </svg>
                        </div>
                        <img src="{{ asset('images/default/AddFoler.webp') }}" alt="No Image"
                            style="display: block; 
                            margin: 20px auto; 
                            width: 100px; 
                            height: 100px; 
                            object-fit: cover; 
                            border-radius: 12px;
                            box-shadow: 0 4px 6px rgba(0,0,0,0.2), 0 2px 4px rgba(0,0,0,0.1);
                            cursor: pointer; 
                            transition: transform 0.2s, box-shadow 0.2s;">
                    </li>
                @endif
            </ul>


            <button class="g-nav g-next" aria-label="Scroll right">›</button>
        </div>
        <div class="gallery-divider"></div>
    @endforeach
</div>

{{-- DROPZONE MODAL --}}
<form class="form" id="DropZoneForm" method="POST" action="{{ route('a.SaveProductImage') }}"
    enctype="multipart/form-data">
    @csrf
    <div id="DropZoneModal" class="modal">
        <article class="modal-container">
            <div class="modal-right">
                <header class="modal-container-header">
                    <h1 class="modal-container-title">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                            aria-hidden="true">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                        </svg>
                        ADD IMAGEs
                    </h1>
                    <div id="closeDropZoneModal" class="icon-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                        </svg>
                    </div>
                </header>
                <section class="modal-container-body rtf">
                    {{-- CONTENT --}}
                    <input type="hidden" id="product_id" name="product_id">
                    <div class="inner-content">
                        @include('layouts.reusable.dropzone')
                    </div>
                </section>
                <footer class="modal-container-footer">
                    <button class="button is-primary" type="submit">Accept</button>
                </footer>
            </div>
        </article>
    </div>
</form>

{{-- THUMBNAIL MODAL --}}
<form class="form" method="POST" action="{{ route('a.SaveThumbnail') }}" enctype="multipart/form-data">
    @csrf
    <div id="ThumbnailModal" class="modal">
        <article class="modal-container">
            <div class="modal-right">
                <header class="modal-container-header">
                    <h1 class="modal-container-title">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                            aria-hidden="true">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                        </svg>
                        Set as Thumbnail
                    </h1>
                    <div id="closeThumbnailModal" class="icon-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                        </svg>
                    </div>
                </header>
                <section class="modal-container-body rtf">
                    {{-- CONTENT --}}
                    <input type="hidden" id="product_id" name="product_id">
                    <div class="inner-content">
                        <div id="ThumbnailContent">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            {{-- CONTENT JS --}}
                        </div>
                    </div>
                </section>
                <footer class="modal-container-footer">
                    <button class="button is-primary" type="submit">Accept</button>
                </footer>
            </div>
        </article>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('DropZoneModal');
        const productInput = document.getElementById('product_id');

        const params = new URLSearchParams(window.location.search);
        const shouldOpen = params.get('openModal');
        const encryptedProductID = params.get('product_id');

        if (shouldOpen === '1' && encryptedProductID) {
            modal.style.display = 'block';
            productInput.value = encryptedProductID;
            console.log("Encrypted product ID:", productInput.value);
        }
    });
</script>

<script src="{{ asset('js/admin/product/product-gallery.js') }}"></script>
