@php
    use App\Models\t_addproduct;
    use App\Models\Category\Section\Products_Color;
    use App\Models\Category\Section\Products_Material;
    use Illuminate\Support\Facades\Storage;

    // Fetch all products
    $products = t_addproduct::all();
    $colors = Products_Color::all();
    $materials = Products_Material::all();
@endphp

@if (session('openColorModal'))
    <script>
        window.addEventListener("load", function() {
            modal.style.display = 'block';
        });
    </script>
@endif
@if (session('removeProductId'))
    <script>
        window.addEventListener("load", function() {
            const url = new URL(window.location);
            url.searchParams.delete('product_id');
            window.history.replaceState({}, '', url);
        });
    </script>
@endif

<!-- Dropzone CSS -->
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

<!-- Dropzone JS -->
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<style>
    /* Modal overlay */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        /* semi-transparent overlay */
        overflow-x: auto;
    }

    /* Modal box */
    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        /* Center vertically and horizontally */
        padding: 20px;
        border-radius: 5px;
        width: 80%;
        max-width: 100%;
        position: relative;
        overflow-x: auto;
    }

    /* Close button */
    .close {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
    }

    /* .table-container {
        max-height: 400px;
        overflow-y: auto;
    } */

    table textarea {
        width: 100%;
        min-height: 40px;
        resize: vertical;
        /* allow user to expand the field */
        white-space: normal;
        /* allow text wrapping */
        word-wrap: break-word;
        /* break long words */
        overflow-wrap: break-word;
    }

    /* COLOR MODAL */
    /* COLOR MODAL styles */
    #colorModal .modal-content {
        max-width: 500px;
        width: 90%;
    }

    .color-wrapper {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    #saveColorBtn {
        padding: 8px 15px;
        background: #4CAF50;
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 4px;
        cursor: pointer;
    }

    #colorModal {
        overflow-x: auto;
    }

    .modal-content-color-picker {
        background-color: #fff;
        margin: 10% auto;
        /* Center vertically and horizontally */
        padding: 20px;
        border-radius: 5px;
        width: 500px;
        height: 700px;
        position: relative;
        overflow-x: auto;
    }

    #saveColorBtn:hover {
        background: #449d48;
    }
</style>
<style>
    /* Container style */
    .upload-image-show {
        width: 100%;
    }

    /* Dropzone styling */
    #myDropzone {
        border: 2px dashed #4A90E2;
        border-radius: 10px;
        background: #f9f9f9;
        padding: 20px;
        text-align: center;
        font-family: Arial, sans-serif;
        cursor: pointer;
        transition: border-color 0.3s, background-color 0.3s;
    }

    #myDropzone:hover {
        border-color: #357ABD;
        background-color: #f0f8ff;
    }

    /* Preview styling */
    .dropzone .dz-preview {
        margin: 10px auto;
        max-width: 80%;
    }

    .dropzone .dz-image img {
        max-width: 100%;
        border-radius: 5px;
    }

    /* Remove link styling */
    .dropzone .dz-remove {
        color: #FF4D4F;
        cursor: pointer;
        text-decoration: underline;
        font-size: 12px;
    }

    .dropzone .dz-remove:hover {
        color: #d9363e;
    }
</style>
<style>
    .custom-dropdown {
        position: relative;
        width: 250px;
        font-family: sans-serif;
        cursor: pointer;
    }

    .custom-dropdown .selected {
        display: flex;
        align-items: center;
        padding: 10px;
        border: 1px solid #ccc;
        background-color: #fff;
        border-radius: 4px;
    }

    .custom-dropdown .selected .swatch-selected {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 1px solid #ccc;
        margin-right: 10px;
        background-color: transparent;
        /* default empty */
    }

    .custom-dropdown .delete-selected {
        position: absolute;
        right: 10px;
        top: 10px;
        cursor: pointer;
        font-weight: bold;
        color: #999;
    }

    .custom-dropdown .delete-selected:hover {
        color: #f00;
    }

    .custom-dropdown .options {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        border: 1px solid #ccc;
        border-top: none;
        background-color: #fff;
        max-height: 200px;
        overflow-y: auto;
        z-index: 100;
    }

    .custom-dropdown .option {
        display: flex;
        align-items: center;
        padding: 8px 10px;
        border-bottom: 1px solid #eee;
    }

    .custom-dropdown .option:hover {
        background-color: #f0f0f0;
    }

    .custom-dropdown .option .swatch {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        margin-right: 10px;
        border: 1px solid #ccc;
    }

    .custom-dropdown .hidden {
        display: none;
    }
</style>



<!-- Trigger Button -->
<button class="open-modal">Open Modal</button>
{{-- <img src="data:image/jpeg;base64,{{ base64_encode($product->color_image) }}" alt="Color Image"> --}}

<!-- AddModal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span id="closeModal" class="close">&times;</span>
        <h2>Products</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Color</th>
                        <th>DELETE</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $grouped = $products->groupBy('code');
                    @endphp

                    @foreach ($grouped as $code => $items)
                        <tr>
                            <td>{{ $code }}</td>
                            {{-- Colors list — display unique colors from all grouped products --}}
                            <td>
                                @foreach ($items as $item)
                                    @if ($item->color_name)
                                        <div class="flex items-center gap-2">
                                            {{ $item->color_name }}:

                                            @php
                                                $hasDbImage = !empty($item->color_image);
                                                $hasStorageImage =
                                                    !empty($item->color_image_path) &&
                                                    Storage::disk('public')->exists($item->color_image_path);
                                            @endphp

                                            @if ($hasDbImage)
                                                <img src="data:image/jpeg;base64,{{ base64_encode($item->color_image) }}"
                                                    style="width: 25px; height: 25px; border-radius: 4px;">
                                            @elseif ($hasStorageImage)
                                                <img src="{{ asset('storage/' . $item->color_image_path) }}"
                                                    alt="COLOR" style="width:25px; height:25px; border-radius:4px;">
                                            @elseif (!empty($item->color_hex))
                                                @php
                                                    $color = Products_Color::find($item->color_hex);
                                                    if ($color) {
                                                        $hexCode = $color->hex_code;
                                                    }
                                                @endphp
                                                @if (!empty($hexCode))
                                                    <div
                                                        style="
                                                                width: 25px;
                                                                height: 25px;
                                                                border-radius: 4px;
                                                                border: 1px solid #ccc;
                                                                background: {{ $hexCode }};
                                                            ">
                                                    </div>
                                                @endif
                                            @endif


                                        </div>
                                    @endif
                                @endforeach
                            </td>

                            <td>
                                <button class="Add-color" data-id="{{ $code }}">Add Color</button>
                                /
                                <button class="Add-material" data-id="{{ $code }}">Add Material</button>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
        <form action="">
            @csrf
            <button type="submit" id="save_product" class="Save_product">Save Product</button>
        </form>
    </div>
</div>



<!-- COLOR MODAL -->
<div id="colorModal" class="modal">
    <div class="modal-content-color-picker">
        <span id="closeColorModal" class="close">&times;</span>
        <h2>Add Color</h2>
        <div class="color-wrapper">
            <label>Color Name</label>
            <input type="text" id="colorName" name="color_name" placeholder="e.g. Red">

            <button class="hex-color-picker" id="hex-color-picker" type="button">COLOR PICKER</button>
            <button class="upload-image" id="upload-image" type="button">UPLOAD IMAGE</button>

            {{-- COLOR PICKER --}}
            <div class="color-picker-show" style="display: none">
                <div>@include('layouts/hex-color-picker')</div>
            </div>

            {{-- DROPZONE JS --}}
            <div class="upload-image-show" style="display: none;">
                <div class="dropzone" id="myDropzone"></div>
            </div>

            {{-- SAVE COLOR FORM --}}
            <form id="colorForm" action="{{ route('a.savecolor') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="product_id" id="product_id_hidden">
                <input type="hidden" name="color_name" id="colorName_hidden">
                <input type="hidden" name="add_price" id="addPrice_hidden">
                <input type="hidden" name="final_color" id="finalColor_hidden">
                <button class="SaveColorBtn" type="submit">Save Color</button>
            </form>
        </div>
    </div>
</div>


<script src="{{ asset('js/admin/products.js') }}"></script>
