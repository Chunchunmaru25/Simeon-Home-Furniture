<link rel="stylesheet" href="{{ asset('css/admin/categoryModal.css') }}">
<div class="modal-content p-6">
    <form id="AddMaterialForm" action="{{ route('a.saveaddmaterial') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex gap-3 mb-4">
            <button type="button" class="px-4 py-2 bg-blue-400 text-white rounded hover:bg-blue-600"
                onclick="showMaterialInput()">Input</button>

            <button type="button" class="px-4 py-2 bg-green-400 text-white rounded hover:bg-green-600"
                onclick="showMaterialImport()">Import</button>
        </div>

        <textarea id="materialInput" rows="4" wrap="soft" placeholder="Example: oak wood, walnut, pine."
            class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>

        <div id="materialUploadArea"
            class="hidden mt-4 border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-blue-400">
            <p class="text-gray-500">Drag & drop files here</p>
            <p class="text-sm text-gray-400 mt-1">or click to upload (.csv, .txt)</p>
            <input type="file" id="materialFile" name="materialFile[]" accept=".csv,.txt" multiple class="hidden">
        </div>

        <div id="materialFileList" class="mt-4 space-y-2"></div>

        <div id="materialList" class="mt-6 space-y-2"></div>
    </form>
</div>

<script>
    const materialInput = document.getElementById("materialInput");
    const materialUploadArea = document.getElementById("materialUploadArea");
    const materialFileInput = document.getElementById("materialFile");
    const materialFileListEl = document.getElementById("materialFileList");
    const materialList = document.getElementById("materialList");

    let materialStore = new Set();
    let materialFilesArray = [];
    let materialFileItems = {};

    function showMaterialInput() {
        materialInput.style.display = "block";
        materialUploadArea.classList.add("hidden");
        materialFileListEl.classList.add("hidden");
    }

    function showMaterialImport() {
        materialInput.style.display = "none";
        materialUploadArea.classList.remove("hidden");
        materialFileListEl.classList.remove("hidden");
    }

    materialUploadArea.addEventListener("click", () => materialFileInput.click());
    materialUploadArea.addEventListener("dragover", e => {
        e.preventDefault();
        materialUploadArea.classList.add("border-blue-500", "bg-blue-50");
    });
    materialUploadArea.addEventListener("dragleave", () => materialUploadArea.classList.remove("border-blue-500",
        "bg-blue-50"));
    materialUploadArea.addEventListener("drop", e => {
        e.preventDefault();
        materialUploadArea.classList.remove("border-blue-500", "bg-blue-50");
        if (e.dataTransfer?.files?.length) addMaterialFiles(e.dataTransfer.files);
    });

    materialFileInput.addEventListener("change", e => {
        if (e.target.files?.length) addMaterialFiles(e.target.files);
    });

    function addMaterialFiles(newFiles) {
        for (const file of newFiles) {
            if (materialFilesArray.some(f => f.name === file.name)) continue;
            materialFilesArray.push(file);
            readMaterialFile(file);
        }
        renderMaterialFileList();
        syncMaterialFilesToInput();
    }

    function readMaterialFile(file) {
        const reader = new FileReader();
        reader.onload = e => {
            const text = e.target.result;
            const items = text.split(/[\n,]+/).map(s => s.trim()).filter(Boolean);
            materialFileItems[file.name] = items;
            addMaterials(items);
        };
        reader.readAsText(file);
    }

    function renderMaterialFileList() {
        materialFileListEl.innerHTML = "";
        materialFilesArray.forEach((file, idx) => {
            const div = document.createElement("div");
            div.className = "flex items-center justify-between bg-gray-100 px-4 py-2.5 rounded-lg";
            div.innerHTML = `
            <div class="text-sm text-gray-700 font-medium">${file.name}</div>
            <button type="button" class="text-red-600 hover:text-red-800 text-sm font-medium"
                onclick="removeMaterialFile(${idx})">Remove</button>
        `;
            materialFileListEl.appendChild(div);
        });
    }

    window.removeMaterialFile = function(index) {
        const file = materialFilesArray[index];
        if (!file) return;
        if (materialFileItems[file.name]) {
            materialFileItems[file.name].forEach(raw => {
                const formatted = formatMaterial(raw);
                if (formatted) materialStore.delete(formatted);
            });
            delete materialFileItems[file.name];
        }
        materialFilesArray.splice(index, 1);
        renderMaterialFileList();
        renderMaterials();
        syncMaterialFilesToInput();
    };

    function syncMaterialFilesToInput() {
        const dt = new DataTransfer();
        materialFilesArray.forEach(f => dt.items.add(f));
        materialFileInput.files = dt.files;
    }

    function formatMaterial(value) {
        value = value.toLowerCase();
        value = value.replace(/[^a-z0-9\s-_]/g, "");
        value = value.replace(/\s+/g, "-");
        value = value.replace(/-+/g, "-");
        value = value.replace(/^[-_]+|[-_]+$/g, "");
        return value.trim();
    }

    function renderMaterials() {
        materialList.innerHTML = "";
        materialStore.forEach(mat => {
            const row = document.createElement("div");
            row.className = "flex items-center gap-2";
            row.innerHTML = `
            <input type="text" name="material_name[]" value="${mat}" class="flex-1 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button type="button" class="removeMaterial text-red-500 hover:text-red-700 text-xl font-bold">×</button>
        `;
            row.querySelector(".removeMaterial").onclick = () => {
                materialStore.delete(mat);
                renderMaterials();
            };
            materialList.appendChild(row);
        });
    }

    function addMaterials(parts) {
        parts.forEach(p => {
            const val = formatMaterial(p);
            if (val) materialStore.add(val);
        });
        renderMaterials();
    }

    materialInput.addEventListener("input", function() {
        const cursor = this.selectionStart;
        this.value = this.value.replace(/\s+/g, "-");
        this.setSelectionRange(cursor, cursor);
    });

    materialInput.addEventListener("keydown", function(e) {
        if (e.key === "Enter" || e.key === ".") {
            e.preventDefault();
            const val = this.value.trim();
            if (val) {
                const parts = val.split(",");
                addMaterials(parts);
                this.value = "";
            }
        }
    });
</script>
