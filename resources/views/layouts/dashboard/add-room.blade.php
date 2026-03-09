<link rel="stylesheet" href="{{ asset('css/admin/categoryModal.css') }}">

<div class="modal-content p-6">
    <form id="AddRoomForm" action="{{ route('a.saveaddroom') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex gap-3 mb-4">
            <button type="button" class="px-4 py-2 bg-blue-400 text-white rounded hover:bg-blue-600"
                onclick="showRoomInput()">Input</button>

            <button type="button" class="px-4 py-2 bg-green-400 text-white rounded hover:bg-green-600"
                onclick="showRoomImport()">Import</button>
        </div>

        <textarea id="roomInput" rows="4" wrap="soft"
            placeholder="Example: living room, bedroom, kitchen, dining room, home office, guest room."
            class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>

        <div id="roomUploadArea"
            class="hidden mt-4 border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-blue-400">
            <p class="text-gray-500">Drag & drop files here</p>
            <p class="text-sm text-gray-400 mt-1">or click to upload (.csv, .txt)</p>
            <input type="file" id="roomFile" name="roomFile[]" accept=".csv,.txt" multiple class="hidden">
        </div>

        <div id="roomFileList" class="mt-4 space-y-2"></div>

        <div id="roomList" class="mt-6 space-y-2"></div>
    </form>
</div>

<script>
    const roomInput = document.getElementById("roomInput");
    const roomUploadArea = document.getElementById("roomUploadArea");
    const roomFileInput = document.getElementById("roomFile");
    const roomFileListEl = document.getElementById("roomFileList");
    const roomList = document.getElementById("roomList");

    let roomStore = new Set();
    let roomFilesArray = [];
    let roomFileItems = {};

    function showRoomInput() {
        roomInput.style.display = "block";
        roomUploadArea.classList.add("hidden");
        roomFileListEl.classList.add("hidden");
    }

    function showRoomImport() {
        roomInput.style.display = "none";
        roomUploadArea.classList.remove("hidden");
        roomFileListEl.classList.remove("hidden");
    }

    roomUploadArea.addEventListener("click", () => roomFileInput.click());

    roomUploadArea.addEventListener("dragover", e => {
        e.preventDefault();
        roomUploadArea.classList.add("border-blue-500", "bg-blue-50");
    });

    roomUploadArea.addEventListener("dragleave", () => {
        roomUploadArea.classList.remove("border-blue-500", "bg-blue-50");
    });

    roomUploadArea.addEventListener("drop", e => {
        e.preventDefault();
        roomUploadArea.classList.remove("border-blue-500", "bg-blue-50");
        if (e.dataTransfer?.files?.length) addRoomFiles(e.dataTransfer.files);
    });

    roomFileInput.addEventListener("change", e => {
        if (e.target.files?.length) addRoomFiles(e.target.files);
    });

    function addRoomFiles(newFiles) {
        for (const file of newFiles) {
            if (roomFilesArray.some(f => f.name === file.name)) continue;
            roomFilesArray.push(file);
            readRoomFile(file);
        }
        renderRoomFileList();
        syncRoomFilesToInput();
    }

    function readRoomFile(file) {
        const reader = new FileReader();
        reader.onload = e => {
            const text = e.target.result;
            const items = text.split(/[\n,]+/)
                .map(s => s.trim())
                .filter(Boolean);
            roomFileItems[file.name] = items;
            addRooms(items);
        };
        reader.readAsText(file);
    }

    function renderRoomFileList() {
        roomFileListEl.innerHTML = "";
        roomFilesArray.forEach((file, idx) => {
            const div = document.createElement("div");
            div.className = "flex items-center justify-between bg-gray-100 px-4 py-2.5 rounded-lg";
            div.innerHTML = `
                <div class="text-sm text-gray-700 font-medium">${file.name}</div>
                <button type="button" class="text-red-600 hover:text-red-800 text-sm font-medium"
                    onclick="removeRoomFile(${idx})">Remove</button>
            `;
            roomFileListEl.appendChild(div);
        });
    }

    window.removeRoomFile = function(index) {
        const file = roomFilesArray[index];
        if (!file) return;

        if (roomFileItems[file.name]) {
            roomFileItems[file.name].forEach(raw => {
                const formatted = formatRoom(raw);
                if (formatted) roomStore.delete(formatted);
            });
            delete roomFileItems[file.name];
        }

        roomFilesArray.splice(index, 1);
        renderRoomFileList();
        renderRooms();
        syncRoomFilesToInput();
    };

    function syncRoomFilesToInput() {
        const dt = new DataTransfer();
        roomFilesArray.forEach(f => dt.items.add(f));
        roomFileInput.files = dt.files;
    }

    function formatRoom(value) {
        if (!value) return "";
        value = value.toLowerCase();
        value = value.replace(/[^a-z0-9\s-_]/g, "");
        value = value.replace(/\s+/g, "-");
        value = value.replace(/-+/g, "-");
        value = value.replace(/^[-_]+|[-_]+$/g, "");
        return value.trim();
    }

    function renderRooms() {
        roomList.innerHTML = "";
        roomStore.forEach(room => {
            const row = document.createElement("div");
            row.className = "flex items-center gap-2";
            row.innerHTML = `
                <input type="text" name="room_name[]" value="${room}"
                    class="flex-1 border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button type="button" class="removeRoom text-red-500 hover:text-red-700 text-xl font-bold">×</button>
            `;
            row.querySelector(".removeRoom").onclick = () => {
                roomStore.delete(room);
                renderRooms();
            };
            roomList.appendChild(row);
        });
    }

    function addRooms(parts) {
        parts.forEach(p => {
            const formatted = formatRoom(p);
            if (formatted) roomStore.add(formatted);
        });
        renderRooms();
    }

    roomInput.addEventListener("input", function() {
        const cursor = this.selectionStart;
        this.value = this.value.replace(/\s+/g, "-");
        this.setSelectionRange(cursor, cursor);
    });

    roomInput.addEventListener("keydown", function(e) {
        if (e.key === "Enter" || e.key === ".") {
            e.preventDefault();
            const val = this.value.trim();
            if (val) {
                const parts = val.split(",");
                addRooms(parts);
                this.value = "";
            }
        }
    });
    showRoomInput();
</script>
