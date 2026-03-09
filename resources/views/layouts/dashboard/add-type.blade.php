<link rel="stylesheet" href="{{ asset('css/admin/categoryModal.css') }}">

<div class="modal-content p-6">
    <form id="AddTypeForm" action="{{ route('a.saveaddtype') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex gap-3 mb-4">
            <button type="button" class="px-4 py-2 bg-blue-400 text-white rounded hover:bg-blue-600"
                onclick="showTypeInput()">Input</button>

            <button type="button" class="px-4 py-2 bg-green-400 text-white rounded hover:bg-green-600"
                onclick="showTypeImport()">Import</button>
        </div>

        <textarea id="typeInput" rows="4" wrap="soft"
            placeholder="Example: office chair, dining chair, lounge chair, bar stool."
            class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>

        <div id="typeUploadArea"
            class="hidden mt-4 border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-blue-400">
            <p class="text-gray-500">Drag & drop files here</p>
            <p class="text-sm text-gray-400 mt-1">or click to upload (.csv, .txt)</p>
            <input type="file" id="typeFile" name="typeFile[]" accept=".csv,.txt" multiple class="hidden">
        </div>

        <div id="typeFileList" class="mt-4 space-y-2"></div>

        <div id="typeList" class="mt-6 space-y-2"></div>
    </form>
</div>

<script>
    const typeInput = document.getElementById("typeInput");
    const typeUploadArea = document.getElementById("typeUploadArea");
    const typeFileInput = document.getElementById("typeFile");
    const typeFileListEl = document.getElementById("typeFileList");
    const typeList = document.getElementById("typeList");

    let typeStore = new Set();
    let typeFilesArray = [];
    let typeFileItems = {};

    function showTypeInput() {
        typeInput.style.display = "block";
        typeUploadArea.classList.add("hidden");
        typeFileListEl.classList.add("hidden");
    }

    function showTypeImport() {
        typeInput.style.display = "none";
        typeUploadArea.classList.remove("hidden");
        typeFileListEl.classList.remove("hidden");
    }

    typeUploadArea.addEventListener("click", () => typeFileInput.click());

    typeUploadArea.addEventListener("dragover", e => {
        e.preventDefault();
        typeUploadArea.classList.add("border-blue-500", "bg-blue-50");
    });

    typeUploadArea.addEventListener("dragleave", () => {
        typeUploadArea.classList.remove("border-blue-500", "bg-blue-50");
    });

    typeUploadArea.addEventListener("drop", e => {
        e.preventDefault();
        typeUploadArea.classList.remove("border-blue-500", "bg-blue-50");
        if (e.dataTransfer?.files?.length) addTypeFiles(e.dataTransfer.files);
    });

    typeFileInput.addEventListener("change", e => {
        if (e.target.files?.length) addTypeFiles(e.target.files);
    });

    function addTypeFiles(newFiles) {
        for (const file of newFiles) {
            if (typeFilesArray.some(f => f.name === file.name)) continue;
            typeFilesArray.push(file);
            readTypeFile(file);
        }
        renderTypeFileList();
        syncTypeFilesToInput();
    }

    function readTypeFile(file) {
        const reader = new FileReader();
        reader.onload = e => {
            const text = e.target.result;
            const items = text.split(/[\n,]+/)
                .map(s => s.trim())
                .filter(Boolean);
            typeFileItems[file.name] = items;
            addTypes(items);
        };
        reader.readAsText(file);
    }

    function renderTypeFileList() {
        typeFileListEl.innerHTML = "";
        typeFilesArray.forEach((file, idx) => {
            const div = document.createElement("div");
            div.className = "flex items-center justify-between bg-gray-100 px-4 py-2.5 rounded-lg";
            div.innerHTML = `
                <div class="text-sm text-gray-700 font-medium">${file.name}</div>
                <button type="button" class="text-red-600 hover:text-red-800 text-sm font-medium"
                    onclick="removeTypeFile(${idx})">Remove</button>
            `;
            typeFileListEl.appendChild(div);
        });
    }

    window.removeTypeFile = function(index) {
        const file = typeFilesArray[index];
        if (!file) return;

        if (typeFileItems[file.name]) {
            typeFileItems[file.name].forEach(raw => {
                const formatted = formatType(raw);
                if (formatted) typeStore.delete(formatted);
            });
            delete typeFileItems[file.name];
        }

        typeFilesArray.splice(index, 1);
        renderTypeFileList();
        renderTypes();
        syncTypeFilesToInput();
    };

    function syncTypeFilesToInput() {
        const dt = new DataTransfer();
        typeFilesArray.forEach(f => dt.items.add(f));
        typeFileInput.files = dt.files;
    }

    function formatType(value) {
        if (!value) return "";
        value = value.toLowerCase();
        value = value.replace(/[^a-z0-9\s-_]/g, "");
        value = value.replace(/\s+/g, "-");
        value = value.replace(/-+/g, "-");
        value = value.replace(/^[-_]+|[-_]+$/g, "");
        return value.trim();
    }

    function renderTypes() {
        typeList.innerHTML = "";
        typeStore.forEach(type => {
            const row = document.createElement("div");
            row.className = "flex items-center gap-2";
            row.innerHTML = `
                <input type="text" name="type_name[]" value="${type}"
                    class="flex-1 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button type="button" class="removeType text-red-500 hover:text-red-700 text-xl font-bold">×</button>
            `;
            row.querySelector(".removeType").onclick = () => {
                typeStore.delete(type);
                renderTypes();
            };
            typeList.appendChild(row);
        });
    }

    function addTypes(parts) {
        parts.forEach(p => {
            const formatted = formatType(p);
            if (formatted) typeStore.add(formatted);
        });
        renderTypes();
    }

    typeInput.addEventListener("input", function() {
        const cursor = this.selectionStart;
        this.value = this.value.replace(/\s+/g, "-");
        this.setSelectionRange(cursor, cursor);
    });

    typeInput.addEventListener("keydown", function(e) {
        if (e.key === "Enter" || e.key === ".") {
            e.preventDefault();
            const val = this.value.trim();
            if (val) {
                const parts = val.split(",");
                addTypes(parts);
                this.value = "";
            }
        }
    });

    showTypeInput();
</script>
