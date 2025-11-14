@php
    use App\Models\t_addproduct;

    // Fetch all products
    $products = t_addproduct::all();
@endphp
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
                        <th>Id</th>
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
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->code }}</td>
                            <td>
                                <textarea class="name" placeholder="name"></textarea>
                            </td>
                            <td>
                                <textarea class="description" placeholder="description"></textarea>
                            </td>
                            <td><input type="number" placeholder="0.00"></td>
                            <td><button class="Add-color" id="add-color">Add Color</button></td>
                            <td><button class="Add-material" id="add-material">Add Material</button></td>
                            <td>{{ $product->materials }}</td>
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
            <label>Color Name</label>
            <input type="text" id="colorName" placeholder="e.g. Red">

            <button class="hex-color-picker" id="hex-color-picker">HEX COLOR PICKER</button>
            <button class="upload-image" id="upload-image">UPLOAD IMAGE</button>

            <div class="color-picker-show" style="display: none">
                @include('layouts.hex-color-picker')
            </div>

            <!-- Dropzone CSS -->
            <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

            <div class="upload-image-show" style="display: none;">
                <form action="/upload" class="dropzone" id="myDropzone"></form>
            </div>

            <!-- Dropzone CSS -->
            <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

            <!-- Dropzone JS -->
            <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

            <script>
                // Disable automatic discovery
                Dropzone.autoDiscover = false;

                // Initialize Dropzone
                const myDropzone = new Dropzone("#myDropzone", {
                    url: "/upload",
                    maxFiles: 1, // Only 1 file allowed
                    acceptedFiles: "image/*", // Only images
                    addRemoveLinks: true, // Show remove link
                    dictDefaultMessage: "Drag & drop an image here or click to upload",
                    dictRemoveFile: "Remove",
                    dictInvalidFileType: "Only image files are allowed!"
                });

                // Optional: handle success
                myDropzone.on("success", function(file, response) {
                    console.log("File uploaded successfully:", response);
                });

                // Optional: remove previous file if a new one is added
                myDropzone.on("addedfile", function(file) {
                    if (myDropzone.files.length > 1) {
                        myDropzone.removeFile(myDropzone.files[0]);
                    }
                });
            </script>
            <style>
                /* Container style */
                .upload-image-show {
                    width: 300px;
                    margin: 20px auto;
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

            <!-- Dropzone JS -->
            <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

            <button id="saveColorBtn">Save Color</button>
        </div>
    </div>
</div>


<script>
    const openBtn = document.querySelector('.open-modal');
    const modal = document.getElementById('modal');
    const closeBtn = document.getElementById('closeModal');
    const addRowBtn = document.getElementById('addRowBtn');
    const tbody = document.getElementById('product-tbody');

    const AddColor = document.getElementById('add-color');
    const AddMaterial = document.getElementById('add-material');

    const AddColorClass = document.querySelector('.Add-color');
    const AddMaterialClass = document.querySelector('.Add-material');

    const HexColorPicker = document.querySelector('.hex-color-picker');
    const UploadImage = document.querySelector('.upload-image');

    const ShowHexColorPicker = document.querySelector('.color-picker-show');
    const ShowUploadImage = document.querySelector('.upload-image-show');


    // Define the HTML content for each option

    // Event listeners
    HexColorPicker.addEventListener('click', () => {
        ShowUploadImage.style.display = 'none';
        ShowHexColorPicker.style.display = 'block';
    });

    UploadImage.addEventListener('click', () => {
        ShowHexColorPicker.style.display = 'none';
        ShowUploadImage.style.display = 'block';
    });

    // Open modal
    openBtn.addEventListener('click', () => {
        modal.style.display = 'block';
    });

    // Close modal
    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    //Open color modal
    AddColor.addEventListener('click', () => {
        // Code to open color modal
        AddColorClass.classList.add('active');
    });

    const colorModal = document.getElementById('colorModal');
    const closeColorModal = document.getElementById('closeColorModal');

    // Open color modal for ANY Add Color button
    document.querySelectorAll('.Add-color').forEach(button => {
        button.addEventListener('click', function() {
            colorModal.style.display = 'block';
        });
    });

    // Close color modal
    closeColorModal.addEventListener('click', () => {
        colorModal.style.display = 'none';
    });
</script>
