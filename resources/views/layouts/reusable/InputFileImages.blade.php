<div class="upload-box" id="dropZone">
    <p>Drag & drop images or click to select</p>
    <input type="file" id="fileInput" name="InputFileImages[]" accept=".jpg,.jpeg,.png,.webp,.gif" multiple hidden />
</div>

<!-- Preview Area -->
<div class="preview-wrapper" id="previewWrapper"></div>

<script>
    const dropZone = document.getElementById("dropZone");
    const fileInput = document.getElementById("fileInput");
    const previewWrapper = document.getElementById("previewWrapper");

    const allowedTypes = [
        "image/jpeg",
        "image/png",
        "image/webp",
        "image/gif"
    ];

    const MAX_FILES = 5; // 🔒 LIMIT HERE
    let storedFiles = [];

    dropZone.addEventListener("click", () => fileInput.click());

    dropZone.addEventListener("dragover", e => {
        e.preventDefault();
        dropZone.classList.add("dragover");
    });

    dropZone.addEventListener("dragleave", () => {
        dropZone.classList.remove("dragover");
    });

    dropZone.addEventListener("drop", e => {
        e.preventDefault();
        dropZone.classList.remove("dragover");
        handleFiles(e.dataTransfer.files);
    });

    fileInput.addEventListener("change", () => {
        handleFiles(fileInput.files);
        // fileInput.value = "";
    });

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            if (storedFiles.length >= MAX_FILES) {
                // alert(`You can upload a maximum of ${MAX_FILES} images.`);
                return;
            }

            // Type validation
            if (!allowedTypes.includes(file.type)) {
                // alert("Only JPG, PNG, WEBP, and GIF images are allowed.");
                return;
            }
            const isDuplicate = storedFiles.some(
                f => f.name === file.name && f.size === file.size
            );
            if (isDuplicate) return;

            storedFiles.push(file);
            renderPreview(file);
            syncFiles();
        });
    }

    function renderPreview(file) {
        const reader = new FileReader();

        reader.onload = () => {
            const card = document.createElement("div");
            card.className = "preview-card";

            const img = document.createElement("img");
            img.src = reader.result;

            const btn = document.createElement("button");
            btn.className = "remove-btn";
            btn.textContent = "×";

            btn.addEventListener("click", () => {
                storedFiles = storedFiles.filter(f => f !== file);
                card.remove();
                syncFiles();
            });

            card.append(img, btn);
            previewWrapper.appendChild(card);
        };

        reader.readAsDataURL(file);
    }

    function syncFiles() {
        const dt = new DataTransfer();
        storedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }

    // DISABLE SUBMIT BUTTON
    document.addEventListener('DOMContentLoaded', () => {
        const fileInput = document.querySelector('input[type="file"][name="InputFileImages[]"]');
        const submitBtn = document.getElementById('submitBtn');
        const form = document.getElementById('imageForm');

        fileInput.addEventListener('change', () => {
            submitBtn.disabled = fileInput.files.length === 0;
        });

        form.addEventListener('submit', () => {
            submitBtn.disabled = true;
        });
    });
</script>
