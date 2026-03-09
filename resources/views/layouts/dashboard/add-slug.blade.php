<div class="modal-content p-6">
    <form id="AddSlugForm" action="{{ route('a.saveaddslug') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="flex gap-3 mb-4">
            <button type="button" class="px-4 py-2 bg-blue-400 text-white rounded hover:bg-blue-600"
                onclick="showInput()">Input</button>

            <button type="button" class="px-4 py-2 bg-green-400 text-white rounded hover:bg-green-600"
                onclick="showImport()">Import</button>
        </div>
        <textarea id="slugInput" rows="4" wrap="soft" placeholder="Example: modern sofa, modern table, modern chair."
            class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
        <div id="uploadArea"
            class="hidden mt-4 border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-blue-400">
            <p class="text-gray-500">Drag & drop files here</p>
            <p class="text-sm text-gray-400 mt-1">or click to upload (.csv, .txt)</p>
            <input type="file" id="slugFile" name="slugFile[]" accept=".csv,.txt" multiple class="hidden">
        </div>
        <div id="fileList" class="mt-4 space-y-2"></div>
        <div id="slugList" class="mt-6 space-y-2"></div>
    </form>
</div>

<script>
    const uploadArea = document.getElementById("uploadArea");
    const fileInput = document.getElementById("slugFile");
    const fileListEl = document.getElementById("fileList");

    let filesArray = [];
    let fileSlugs = {};

    function showInput() {
        document.getElementById("slugInput").style.display = "block";
        uploadArea.classList.add("hidden");
        fileListEl.classList.add("hidden");
    }

    function showImport() {
        document.getElementById("slugInput").style.display = "none";
        uploadArea.classList.remove("hidden");
        fileListEl.classList.remove("hidden");
    }

    uploadArea.addEventListener("click", () => fileInput.click());

    fileInput.addEventListener("change", (e) => {
        if (e.target.files?.length) addFiles(e.target.files);
    });

    uploadArea.addEventListener("dragover", (e) => {
        e.preventDefault();
        uploadArea.classList.add("border-blue-500", "bg-blue-50");
    });

    uploadArea.addEventListener("dragleave", () => {
        uploadArea.classList.remove("border-blue-500", "bg-blue-50");
    });

    uploadArea.addEventListener("drop", (e) => {
        e.preventDefault();
        uploadArea.classList.remove("border-blue-500", "bg-blue-50");
        if (e.dataTransfer?.files?.length) addFiles(e.dataTransfer.files);
    });

    function addFiles(newFiles) {
        for (const file of newFiles) {
            if (filesArray.some(f => f.name === file.name)) continue;
            filesArray.push(file);
            readFileContent(file);
        }
        renderFileList();
        syncFilesToInput();
    }

    function readFileContent(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            const text = e.target.result;
            const slugs = text.split(/[\n,]+/)
                .map(s => s.trim())
                .filter(Boolean);

            fileSlugs[file.name] = slugs;
            addSlugs(slugs);
        };
        reader.readAsText(file);
    }

    function renderFileList() {
        fileListEl.innerHTML = "";

        filesArray.forEach((file, idx) => {
            const div = document.createElement("div");
            div.className = "flex items-center justify-between bg-gray-100 px-4 py-2.5 rounded-lg";

            div.innerHTML = `
            <div class="text-sm text-gray-700 font-medium">${file.name}</div>
            <button type="button" class="text-red-600 hover:text-red-800 text-sm font-medium"
                onclick="removeUploadedFile(${idx})">Remove</button>
        `;

            fileListEl.appendChild(div);
        });
    }

    window.removeUploadedFile = function(index) {
        const file = filesArray[index];
        if (file) {
            if (fileSlugs[file.name]) {
                fileSlugs[file.name].forEach(raw => {
                    const formatted = formatSlug(raw);
                    if (formatted) slugStore.delete(formatted);
                });
                delete fileSlugs[file.name];
            }

            filesArray.splice(index, 1);
            renderFileList();
            renderSlugs();
            syncFilesToInput();
        }
    };

    function syncFilesToInput() {
        const dt = new DataTransfer();
        filesArray.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;
    }

    const slugInput = document.getElementById("slugInput");
    const slugList = document.getElementById("slugList");

    let slugStore = new Set();

    function formatSlug(value) {
        value = value.toLowerCase();
        value = value.replace(/[^a-z0-9\s-_]/g, "");
        value = value.replace(/\s+/g, "-");
        value = value.replace(/-+/g, "-");
        value = value.replace(/^[-_]+|[-_]+$/g, "");
        return value.trim();
    }

    function renderSlugs() {
        slugList.innerHTML = "";

        slugStore.forEach(slug => {
            const row = document.createElement("div");
            row.className = "flex items-center gap-2";

            row.innerHTML = `
            <input type="text" name="slug_name[]" value="${slug}"
                class="flex-1 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button type="button" class="removeSlug text-red-500 hover:text-red-700 text-xl font-bold">×</button>
        `;

            row.querySelector(".removeSlug").onclick = () => {
                slugStore.delete(slug);
                renderSlugs();
            };

            slugList.appendChild(row);
        });
    }

    function addSlugs(parts) {
        parts.forEach(p => {
            const slug = formatSlug(p);
            if (slug) slugStore.add(slug);
        });
        renderSlugs();
    }
    slugInput.addEventListener("input", function() {
        const cursor = this.selectionStart;
        this.value = this.value.replace(/\s+/g, "-");
        this.setSelectionRange(cursor, cursor);
    });
    slugInput.addEventListener("keydown", function(e) {
        if (e.key === "Enter" || e.key === ".") {
            e.preventDefault();
            const value = this.value.trim();
            if (value) {
                const parts = value.split(",");
                addSlugs(parts);
                this.value = "";
            }
        }
    });
</script>
