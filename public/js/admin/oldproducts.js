const openBtn = document.querySelector('.open-modal');

// FIRST MODAL
const modal = document.getElementById('modal');
const closeBtn = document.getElementById('closeModal');


// FIRST MODAL ELEMENTS
const addColorButtons = document.querySelectorAll('.Add-color');
const AddMaterialClass = document.querySelector('.Add-material');


// COLOR MODAL
const colorModal = document.getElementById('colorModal'); // ADD COLOR MODAL
const closeColorModal = document.getElementById('closeColorModal'); //ADD COLOR MODAL CLOSE

// COLOR MODAL ELEMENTS
const HexColorPicker = document.getElementById('hex-color-picker'); // ADD COLOR HIDDEN - BUTTON TRIGGER
const UploadImage = document.getElementById('upload-image'); // ADD COLOR HIDDEN - BUTTON TRIGGER

// COLOR MODAL SHOW/HIDE ELEMENTS
const ShowHexColorPicker = document.querySelector('.color-picker-show'); // ADD COLOR - COLOR PICKER SHOW HIDDEN
const ShowUploadImage = document.querySelector('.upload-image-show'); // ADD COLOR - UPLOAD IMAGE SHOW HIDDEN

// COLOR PICKER ELEMENTS
const dropdown = document.querySelector('.custom-dropdown');
const selected = dropdown.querySelector('.selected');
var selectedText = selected.querySelector('.selected-text');
var swatchSelected = selected.querySelector('.swatch-selected');
const deleteBtn = dropdown.querySelector('.delete-selected');
const optionsContainer = dropdown.querySelector('.options');

var finalColor = dropdown.querySelector('#final-color');
var ColorAddPrice = document.getElementById('AdditionalPriceColor');


// -----------------------------MODALS------------------------------- //

// -----------------------------FIRST MODAL------------------------------- //
// Open modal
openBtn.addEventListener('click', () => {
    modal.style.display = 'block';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});

// Close modal
closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
});

// -----------------------------COLOR MODAL OPEN - PICK AND UPLOAD------------------------------- //
//Open color modal
addColorButtons.forEach(button => {
    button.addEventListener('click', () => {

        // Show modal
        colorModal.style.display = 'block';

        // Get product ID from the clicked row
        const productId = button.getAttribute('data-id');

        // Put product ID into the modal input
        document.getElementById('product_id').value = productId;

        // Update URL (REST API style)
        const url = new URL(window.location);
        url.searchParams.set('product_id', productId);
        window.history.replaceState({}, '', url);
    });
});

// -----------------------------COLOR MODAL CLOSE - PICK AND UPLOAD------------------------------- //
closeColorModal.addEventListener('click', () => {
    colorModal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});

addRowBtn.addEventListener('click', () => {
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});

closeBtn.addEventListener('click', () => {
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});


// -----------------------------Add Color Content------------------------------- //
// Toggle dropdown
selected.addEventListener('click', () => {
    optionsContainer.classList.toggle('hidden');
});

// Select an option
dropdown.querySelectorAll('.option').forEach(option => {
    option.addEventListener('click', () => {
        const value = option.getAttribute('data-value');
        const name = option.querySelector('.name').innerText;
        const color = option.getAttribute('data-color');

        // update selected display
        selectedText.innerText = name;
        swatchSelected.style.backgroundColor = color;

        // save value for database
        finalColor.value = value;

        optionsContainer.classList.add('hidden');
    });
});

// Delete selection / reset
deleteBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    selectedText.innerText = 'Select Color';
    swatchSelected.style.backgroundColor = 'transparent';
    finalColor.value = null; // value null when nothing selected
});

// Close dropdown if clicked outside
document.addEventListener('click', (e) => {
    if (!dropdown.contains(e.target)) {
        optionsContainer.classList.add('hidden');
    }
});


// Event listeners
HexColorPicker.addEventListener('click', () => {
    ShowUploadImage.style.display = 'none';
    ShowHexColorPicker.style.display = 'block';
    if (myDropzone) {
        myDropzone.removeAllFiles(true);
        myDropzone.files = [];
    }
});

UploadImage.addEventListener('click', (e) => {
    ShowHexColorPicker.style.display = 'none';
    ShowUploadImage.style.display = 'block';
    e.stopPropagation();
    selectedText.innerText = 'Select Color';
    swatchSelected.style.backgroundColor = 'transparent';
    finalColor.value = null; // value null when nothing selected
});

// -----------------------------DROP ZONE JS------------------------------- //
Dropzone.autoDiscover = false;

let uploadedFile = null; // variable to store the file

// Initialize Dropzone
var myDropzone = new Dropzone("#myDropzone", {
    url: "/save-color",
    maxFiles: 1,
    acceptedFiles: "image/*",
    addRemoveLinks: true,
    dictDefaultMessage: "Drag & drop an image here or click to upload",
    dictRemoveFile: "Remove",
    dictInvalidFileType: "Only image files are allowed!"
});

// Save the file object when added
myDropzone.on("addedfile", function (file) {
    uploadedFile = file;

    // Remove previous file if more than 1
    if (myDropzone.files.length > 1) {
        myDropzone.removeFile(myDropzone.files[0]);
    }
});

// Reset variable if file removed
myDropzone.on("removedfile", function (file) {
    uploadedFile = null;
});

document.getElementById("colorForm").addEventListener("submit", function (e) {
    // Validate required fields
    let product_id = document.getElementById("product_id").value.trim();
    let colorName = document.getElementById("colorName").value.trim();
    let addPrice = document.getElementById("color-add-price")?.value || null;
    let finalColor = document.getElementById("final-color")?.value || null;

    if (!product_id || !colorName || (!uploadedFile && !finalColor)) {
        alert("Please fill required fields or upload an image.");
        e.preventDefault();
        return;
    }

    // Populate hidden inputs
    document.getElementById("product_id_hidden").value = product_id;
    document.getElementById("colorName_hidden").value = colorName;
    document.getElementById("addPrice_hidden").value = addPrice;
    document.getElementById("finalColor_hidden").value = finalColor;

    // Append Dropzone file to the form as a file input
    if (uploadedFile) {
        let fileInput = document.createElement("input");
        fileInput.type = "file";
        fileInput.name = "color_image";

        // Trick: use DataTransfer to assign Dropzone file to input
        let dataTransfer = new DataTransfer();
        dataTransfer.items.add(uploadedFile);
        fileInput.files = dataTransfer.files;

        fileInput.style.display = "none";
        this.appendChild(fileInput);
    }
});
// -----------------------------SAVE CHANGES COLOR------------------------------- //

