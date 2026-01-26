<div class="modal-content">
    <form id="AddTypeForm" action="{{ route('a.saveaddtype') }}" method="POST">
        @csrf

        <div id="typeList" class="type-list">
            <div class="type-row">
                <input type="text" name="room_name[]" class="room-input" placeholder="e.g. office-chair" required>
            </div>
        </div>

        <button type="button" class="add-row-btn" id="addTypeRowBtn">
            Add Row
        </button>
    </form>
</div>

<script>
    const maxTypeRows = 20;
    const typeList = document.getElementById("typeList");
    const addTypeRowBtn = document.getElementById("addTypeRowBtn");

    addTypeRowBtn.addEventListener("click", () => {
        const rowCount = typeList.querySelectorAll(".type-row").length;

        if (rowCount >= maxTypeRows) {
            alert("You can only add up to 20 types.");
            return;
        }

        const row = document.createElement("div");
        row.className = "type-row";

        row.innerHTML = `
    <input type="text" name="room_name[]" class="room-input" placeholder="e.g. office-chair">
`;


        typeList.appendChild(row);
        applyTypeFormatting();
    });

    function applyTypeFormatting() {
        document.querySelectorAll(".room-input").forEach(input => {
            input.addEventListener("input", function() {
                let value = this.value.toLowerCase();
                value = value.replace(/[^a-z0-9\s-]/g, "");
                value = value.replace(/\s+/g, "-");
                value = value.replace(/-+/g, "-");
                this.value = value;
            });
        });
    }

    applyTypeFormatting();
</script>
