<div class="modal-content">
    <span class="close">&times;</span>
    <h2>Add Type</h2>

    <form id="AddTypeForm" action="{{ route('a.saveaddtype') }}" method="POST">
        @csrf

        <table id="typeTable">
            <thead>
                <tr>
                    <th>Type</th>
                </tr>
            </thead>
            <tbody id="typeBody">
            </tbody>
        </table>

        <button type="button" class="add-row-btn" id="addTypeRowBtn">Add Row</button>
        <button type="submit" class="SaveTypeBtn">Save Type</button>
    </form>
</div>

<script>
    const maxTypeRows = 5;
    const typeBody = document.getElementById("typeBody");
    const addTypeRowBtn = document.getElementById("addTypeRowBtn");

    addTypeRowBtn.addEventListener("click", () => {
        const rowCount = typeBody.querySelectorAll("tr").length;

        if (rowCount >= maxTypeRows) {
            alert("You can only add up to 5 types.");
            return;
        }

        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>
                <input type="text" name="type_name[]" class="type-input" placeholder="e.g. office-chair">
            </td>
        `;
        typeBody.appendChild(tr);

        applyTypeFormatting();
    });

    function applyTypeFormatting() {
        document.querySelectorAll(".type-input").forEach(input => {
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
