<div class="modal-content">
    <form id="AddSlugForm" action="{{ route('a.saveaddslug') }}" method="POST">
        @csrf

        <div id="slugList" class="slug-list">
            <div class="slug-row">
                <input type="text" name="slug_name[]" class="slug-input" placeholder="e.g. modern-sofa" required>
            </div>
        </div>

        <button type="button" class="add-row-btn" id="addSlugRowBtn">
            Add Row
        </button>
    </form>
</div>
<script>
    const maxSlugRows = 20;
    const slugList = document.getElementById("slugList");
    const addSlugRowBtn = document.getElementById("addSlugRowBtn");

    addSlugRowBtn.addEventListener("click", () => {
        const rowCount = slugList.querySelectorAll(".slug-row").length;

        if (rowCount >= maxSlugRows) {
            alert("You can only add up to 20 slugs.");
            return;
        }

        const row = document.createElement("div");
        row.className = "slug-row";

        row.innerHTML = `
            <input
                type="text"
                name="slug_name[]"
                class="slug-input"
                placeholder="e.g. modern-sofa"
            >
        `;

        slugList.appendChild(row);
        applySlugFormatting();
    });

    function applySlugFormatting() {
        document.querySelectorAll(".slug-input").forEach(input => {
            input.addEventListener("input", function() {
                let value = this.value.toLowerCase();
                value = value.replace(/[^a-z0-9\s-]/g, "");
                value = value.replace(/\s+/g, "-");
                value = value.replace(/-+/g, "-");
                this.value = value;
            });
        });
    }

    applySlugFormatting();
</script>
