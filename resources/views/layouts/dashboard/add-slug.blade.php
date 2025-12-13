<div class="modal-content">
    <span class="close">&times;</span>
    <h2>Add Slug</h2>

    <form id="AddSlugForm" action="{{ route('a.saveaddslug') }}" method="POST">
        @csrf

        <table id="slugTable">
            <thead>
                <tr>
                    <th>Slug</th>
                </tr>
            </thead>
            <tbody id="slugBody">
            </tbody>
        </table>

        <button type="button" class="add-row-btn" id="addRowBtn">Add Row</button>
        <button type="submit" class="save-btn">Save Slugs</button>
    </form>
</div>

<script>
    const maxRows = 5;
    const slugBody = document.getElementById("slugBody");
    const addRowBtn = document.getElementById("addRowBtn");

    addRowBtn.addEventListener("click", () => {
        const rowCount = slugBody.querySelectorAll("tr").length;

        if (rowCount >= maxRows) {
            alert("You can only add up to 5 slugs.");
            return;
        }

        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>
                <input type="text" name="slug_name[]" class="slug-input" placeholder="e.g. modern-sofa">
            </td>
        `;
        slugBody.appendChild(tr);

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
