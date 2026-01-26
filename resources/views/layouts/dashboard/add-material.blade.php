<link rel="stylesheet" href="{{ asset('css/admin/categoryModal.css') }}">
<div class="modal-content">
    <div id="materialList" class="material-list">
        <div class="material-row">
            <input type="text" name="material_name[]" class="material-input" placeholder="e.g. oak-wood" required>
        </div>
    </div>

    <button type="button" class="add-row-btn" id="addMaterialRowBtn">
        Add Row
    </button>
</div>


<script>
    const maxMaterialRows = 20;
    const materialList = document.getElementById("materialList");
    const addMaterialRowBtn = document.getElementById("addMaterialRowBtn");

    addMaterialRowBtn.addEventListener("click", () => {
        const rowCount = materialList.querySelectorAll(".material-row").length;

        if (rowCount >= maxMaterialRows) {
            alert("You can only add up to 20 materials.");
            return;
        }

        const row = document.createElement("div");
        row.className = "material-row";

        row.innerHTML = `
        <input
            type="text"
            name="material_name[]"
            class="material-input"
            placeholder="e.g. oak-wood"
        >
    `;

        materialList.appendChild(row);
        applyMaterialFormatting();
    });

    function applyMaterialFormatting() {
        document.querySelectorAll(".material-input").forEach(input => {
            input.addEventListener("input", function() {
                let value = this.value.toLowerCase();
                value = value.replace(/[^a-z0-9\s-]/g, "");
                value = value.replace(/\s+/g, "-");
                value = value.replace(/-+/g, "-");
                this.value = value;
            });
        });
    }

    applyMaterialFormatting();
</script>
