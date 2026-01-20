<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
<link rel="stylesheet" href="{{ asset('css/products/allproduct.css') }}">
@php
    use App\Models\t_addproduct;
    use App\Models\Category\Section\Products_Color;
    use App\Models\Category\Section\Products_Material;
    use App\Models\Category\Section\Products_Slug;
    use App\Models\Category\Section\Products_Type;
    use App\Models\Category\Section\Products_Room;
    use Illuminate\Support\Facades\Storage;
    use App\Models\Inventory;

    // Fetch all products
    $products = t_addproduct::all();
    $colors = Products_Color::all();
    $materials = Products_Material::all();
    $slugs = Products_Slug::all();
    $types = Products_Type::all();
    $rooms = Products_Room::all();
@endphp


{{-- <img src="data:image/jpeg;base64,{{ base64_encode($product->color_image) }}" alt="Color Image"> --}}
{{-- <a href="{{ route('a.hexpicker') }}">HEX PICKER</a>
<a href="{{ route('a.dropzone') }}">DROP ZONE</a> --}}
{{-- <a href="{{ route('a.addcolor') }}">ADD COLOR</a>
<a href="{{ route('a.addmaterial') }}">ADD MATERIAL</a>
<a href="{{ route('a.addSlug') }}">ADD SLUGS</a>
<a href="{{ route('a.addType') }}">ADD TYPE</a>
<a href="{{ route('a.addRoom') }}">ADD ROOM</a> --}}
{{-- <a href="{{ route('a.ProductList') }}">PROD</a> --}}
{{-- <a href="{{ route('a.TryPage') }}">TRY PAGE</a> --}}

<!-- Trigger Button -->
<button id="open-modal">Add Product</button>
<!-- AddModal -->
<form id="DropZoneForm" method="POST" action="{{ route('a.SaveNewProduct') }}" enctype="multipart/form-data">
    @csrf
    <div id="AddProductModal" class="modal">
        <article class="modal-container">
            <div class="modal-left">
                <header class="modal-container-header-left">
                    <h1 class="modal-container-title-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-images" viewBox="0 0 16 16">
                            <path d="M4.502 9a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3" />
                            <path
                                d="M14.002 13a2 2 0 0 1-2 2h-10a2 2 0 0 1-2-2V5A2 2 0 0 1 2 3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v8a2 2 0 0 1-1.998 2M14 2H4a1 1 0 0 0-1 1h9.002a2 2 0 0 1 2 2v7A1 1 0 0 0 15 11V3a1 1 0 0 0-1-1M2.002 4a1 1 0 0 0-1 1v8l2.646-2.354a.5.5 0 0 1 .63-.062l2.66 1.773 3.71-3.71a.5.5 0 0 1 .577-.094l1.777 1.947V5a1 1 0 0 0-1-1z" />
                        </svg>
                        PRODUCT DETAILS
                    </h1>
                    <div id="closeAddProductModal" class="icon-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                        </svg>
                    </div>
                </header>
                <section class="modal-container-body-left rtf">
                    <h6 class="title">PRODUCT IMAGE <span class="required-inputs" style="color: red">*</span></h6>
                    @include('layouts.reusable.dropzone')
                    {{-- <hr>
                    <h1 class="modal-container-title-left">
                        PRODUCT DETAILS
                    </h1> --}}
                    <hr>
                    {{-- PRODUCT DETAILS --}}
                    @include('users_admin\components\all-products\productdetails')
                    <h1 class="modal-container-title-left">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-box-seam-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15.528 2.973a.75.75 0 0 1 .472.696v8.662a.75.75 0 0 1-.472.696l-7.25 2.9a.75.75 0 0 1-.557 0l-7.25-2.9A.75.75 0 0 1 0 12.331V3.669a.75.75 0 0 1 .471-.696L7.443.184l.01-.003.268-.108a.75.75 0 0 1 .558 0l.269.108.01.003zM10.404 2 4.25 4.461 1.846 3.5 1 3.839v.4l6.5 2.6v7.922l.5.2.5-.2V6.84l6.5-2.6v-.4l-.846-.339L8 5.961 5.596 5l6.154-2.461z" />
                        </svg>
                        MANAGE STOCK
                    </h1>
                    <hr>
                    @include('users_admin\components\all-products\managestocks')
                </section>
            </div>
            <div class="modal-right">
                <header class="modal-container-header">
                    <h1 class="modal-container-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-grid-fill" viewBox="0 0 16 16">
                            <path
                                d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zm8 0A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5v-3zm-8 8A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm8 0A1.5 1.5 0 0 1 10.5 9h3A1.5 1.5 0 0 1 15 10.5v3A1.5 1.5 0 0 1 13.5 15h-3A1.5 1.5 0 0 1 9 13.5v-3z" />
                        </svg>
                        CATEGORIES
                    </h1>
                </header>
                <section class="modal-container-body rtf">
                    {{-- CONTENT --}}
                    @include('users_admin\components\all-products\categories')
                </section>
                <footer class="modal-container-footer">
                    <button class="button is-ghost">Cancel</button>
                    <button class="button is-primary" type="submit">Submit</button>
                </footer>
            </div>
        </article>
    </div>
</form>

@include('users_admin\components\all-products\product-list')

<script src="{{ asset('js/admin/products.js') }}"></script>
