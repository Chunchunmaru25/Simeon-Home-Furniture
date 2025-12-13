<!-- Dropzone CSS -->
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

<!-- Dropzone JS -->
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
<style>
    .upload-image-show {
        width: 100%;
    }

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
<div class="modal-content">
    <span class="close">&times;</span>
    <h2>Add New Color</h2>
    <div class="wrapper">
        <label>Color Name</label>
        <input type="text" id="colorName" name="color_name" placeholder="e.g. Red">

        <button class="hex-color-picker" id="hex-color-picker" type="button">COLOR PICKER</button>
        <button class="upload-image" id="upload-image" type="button">UPLOAD IMAGE</button>

        {{-- COLOR PICKER --}}
        <div class="color-picker-show" style="display:none;">
            <div>@include('layouts/hex-color-picker')</div>
            <input type="text" id="final_color" name="final_color" value="#ff0000">
        </div>

        {{-- DROPZONE JS --}}
        <div class="upload-image-show" style="display: none;">
            <div class="dropzone" id="myDropzone"></div>
        </div>

        {{-- SAVE COLOR FORM --}}
        <form id="AddColorForm" action="{{ route('a.saveaddcolor') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="color_name" id="colorName_hidden">
            <input type="hidden" name="hex_code" id="hexCode_hidden">
            <button class="SaveColorBtn" type="submit">Save Color</button>
        </form>
    </div>
</div>

<script>
    const hex_color_picker = document.getElementById('hex-color-picker');
    const upload_image_btn = document.getElementById('upload-image');
    const color_picker_show = document.querySelector('.color-picker-show');
    const upload_image_show = document.querySelector('.upload-image-show');

    const hex_color = document.getElementById('final_color');

    const color_name_hidden = document.getElementById('colorName_hidden');
    const hexCode_hidden = document.getElementById('hexCode_hidden');

    hex_color_picker.addEventListener('click', () => {
        color_picker_show.style.display = 'block';
        upload_image_show.style.display = 'none';

        if (myDropzone) {
            myDropzone.removeAllFiles(true);
            uploadedFile = null;
        }
    });
    upload_image_btn.addEventListener('click', () => {
        upload_image_show.style.display = 'block';
        color_picker_show.style.display = 'none';

        isImageMode = true;
        hex_color.value = "";
        document.getElementById('hexCode_hidden').value = "";
    });
</script>

<script>
    // -----------------------------DROP ZONE JS------------------------------- //
    Dropzone.autoDiscover = false;

    let uploadedFile = null;

    var myDropzone = new Dropzone("#myDropzone", {
        url: "/save-color",
        maxFiles: 1,
        acceptedFiles: "image/*",
        addRemoveLinks: true,
        dictDefaultMessage: "Drag & drop an image here or click to upload",
        dictRemoveFile: "Remove",
        dictInvalidFileType: "Only image files are allowed!"
    });

    myDropzone.on("addedfile", function(file) {
        uploadedFile = file;

        if (myDropzone.files.length > 1) {
            myDropzone.removeFile(myDropzone.files[0]);
        }
    });

    myDropzone.on("removedfile", function(file) {
        uploadedFile = null;
    });

    document.getElementById("AddColorForm").addEventListener("submit", function(e) {

        let colorName = document.getElementById("colorName").value.trim();
        let finalColorValue = document.getElementById("final_color")?.value || "";

        if (!colorName || (!uploadedFile && !finalColorValue)) {
            alert("Please enter a color name and choose either hex color or upload an image.");
            e.preventDefault();
            return;
        }

        document.getElementById("colorName_hidden").value = colorName;
        document.getElementById("hexCode_hidden").value = finalColorValue;

        if (uploadedFile) {
            let fileInput = document.createElement("input");
            fileInput.type = "file";
            fileInput.name = "image";

            let dataTransfer = new DataTransfer();
            dataTransfer.items.add(uploadedFile);
            fileInput.files = dataTransfer.files;

            fileInput.style.display = "none";
            this.appendChild(fileInput);
        }
    });
</script>
