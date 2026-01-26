<div class="modal-content">
    <form id="AddTypeForm" action="{{ route('a.saveaddtype') }}" method="POST">
        @csrf

        <!-- Container for rows -->
        <div class="type-list-container" id="type-list-container">
            <div class="type-row">
                <input type="text" name="type_name[]" class="type-input" placeholder="e.g. office-chair" required>
            </div>
        </div>

        <!-- Add Row Button -->
        <button type="button" class="add-row-btn" id="add-type-btn">
            Add Row
        </button>
    </form>
</div>
<script>
    document.addEventListener("DOMContentLoaded", () => {

        const maxRows = 20;

        // Get container and button
        const typeListContainer = document.getElementById("type-list-container");
        const addTypeBtn = document.getElementById("add-type-btn");

        // Add Row Button Click
        addTypeBtn.addEventListener("click", () => {

            const currentRows = typeListContainer.querySelectorAll(".type-row").length;

            if (currentRows >= maxRows) {
                alert("You can only add up to 20 types.");
                return;
            }

            // Create new row
            const newRow = document.createElement("div");
            newRow.className = "type-row";

            newRow.innerHTML = `
            <input
                type="text"
                name="type_name[]"
                class="type-input"
                placeholder="e.g. office-chair"
            >
        `;

            // Append row
            typeListContainer.appendChild(newRow);

            // Apply formatting to all inputs
            applyTypeFormatting();
        });

        // Function to format type inputs like slugs
        function applyTypeFormatting() {
            typeListContainer.querySelectorAll(".type-input").forEach(input => {
                // Remove previous listener to prevent stacking
                if (input._listener) input.removeEventListener("input", input._listener);

                const listener = () => {
                    let value = input.value.toLowerCase();
                    value = value.replace(/[^a-z0-9\s-]/g, "");
                    value = value.replace(/\s+/g, "-");
                    value = value.replace(/-+/g, "-");
                    input.value = value;
                };

                input.addEventListener("input", listener);
                input._listener = listener;
            });
        }

        // Initialize first row
        applyTypeFormatting();

    });
</script>
