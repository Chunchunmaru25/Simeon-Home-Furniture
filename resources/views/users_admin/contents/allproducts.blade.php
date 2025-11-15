@php
    use App\Models\t_addproduct;
    use App\Models\Category\Section\Products_Color;
    use App\Models\Category\Section\Products_Material;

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

    .table-container {
        max-height: 400px;
        overflow-y: auto;
    }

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

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span id="closeModal" class="close">&times;</span>
        <h2>Products</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Based Price</th>
                        <th>Color</th>
                        <th>Material</th>
                        <th>DELETE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->code }}</td>
                            <td>
                                <textarea class="name" placeholder="name"></textarea>
                            </td>
                            <td>
                                <textarea class="description" placeholder="description"></textarea>
                            </td>
                            <td><input type="number" placeholder="0.00"></td>
                            <td></td>
                            <td></td>
                            <td><button class="Add-color" data-id="{{ $product->code }}">Add Color</button>
                                / <button class="Add-material" id="add-material">Add
                                    Material</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


        <form action="{{ route('a.allproducts') }}" method="POST">
            @csrf
            <button name="submit" id="addRowBtn" class="Add-Row">Add Row</button>
        </form>
    </div>
</div>

<!-- COLOR MODAL -->
<div id="colorModal" class="modal">
    <div class="modal-content-color-picker">
        <span id="closeColorModal" class="close">&times;</span>
        <h2>Add Color</h2>
        <div class="color-wrapper">
            <label>Id:</label>
            <input type="text" id="product_id" name="product_id">
            <label>Color Name</label>
            <input type="text" id="colorName" name="color_name" placeholder="e.g. Red">
            <label>Additional Price For Color</label>
            <input type="number" name="add_price" id="color-add-price" placeholder="00.00" style="width: 100%;">

            <button class="hex-color-picker" id="hex-color-picker" type="button">COLOR PICKER</button>
            <button class="upload-image" id="upload-image" type="button">UPLOAD IMAGE</button>

            {{-- COLOR PICKER --}}
            <div class="color-picker-show" style="display: none">
                <div class="custom-dropdown">
                    <div class="selected">
                        <span class="swatch-selected"></span>
                        <span class="selected-text">Select Color</span>
                    </div>
                    <div class="delete-selected">X</div>
                    <div class="options hidden">
                        @foreach ($colors as $color)
                            <div class="option" data-value="{{ $color->id }}" data-color="{{ $color->hex_code }}">
                                <span class="swatch" style="background-color: {{ $color->hex_code }};"></span>
                                <span class="name">{{ $color->name }}</span>
                            </div>
                        @endforeach
                    </div>

                    <input type="hidden" name="final_color" id="final-color" value="">
                </div>

            </div>

            {{-- DROPZONE JS --}}
            <div class="upload-image-show" style="display: none;">
                <div class="dropzone" id="myDropzone"></div>
            </div>
            <form id="colorForm" action="{{ route('a.savecolor') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="product_id" id="product_id_hidden">
                <input type="hidden" name="color_name" id="colorName_hidden">
                <input type="hidden" name="add_price" id="addPrice_hidden">
                <input type="hidden" name="final_color" id="finalColor_hidden">
                <input type="hidden" name="color_image" id="colorImage_hidden">
                <button class="SaveColorBtn" type="submit">Save Color</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelector("#colorModal form").addEventListener("submit", function(e) {
        e.preventDefault();
        collectColorModalData();
    });

    function collectColorModalData() {
        let product_id = document.getElementById("product_id").value.trim();
        let colorName = document.getElementById("colorName").value.trim();
        let addPrice = document.getElementById("color-add-price").value.trim() || null;
        let finalColor = document.getElementById("final-color").value.trim() || null;

        let imageFile = null;
        if (window.myDropzone && myDropzone.files.length > 0) {
            imageFile = myDropzone.files[0].name;
        }

        // REQUIRED FIELDS
        if (!product_id) {
            alert("Product ID is required!");
            return;
        }
        if (!colorName) {
            alert("Color Name is required!");
            return;
        }
        if (!imageFile && !finalColor) {
            alert("Color is required! Either image or pick a color");
            return;
        }

        const data = {
            product_id,
            colorName,
            addPrice,
            finalColor,
            imageFile
        };

        // Populate hidden inputs
        document.getElementById("product_id_hidden").value = data.product_id;
        document.getElementById("colorName_hidden").value = data.colorName;
        document.getElementById("addPrice_hidden").value = data.addPrice ?? "";
        document.getElementById("finalColor_hidden").value = data.finalColor ?? "";
        document.getElementById("colorImage_hidden").value = data.imageFile ?? "";

        // Submit form to controller
        document.getElementById("colorForm").submit();
    }
</script>


<script src="{{ asset('js/admin/products.js') }}"></script>
