<style>
    /* ---------------- MODAL STYLES ---------------- */
    .table-container {
        width: 100%;
        overflow-x: auto;
        /* enable horizontal scrolling */
        -webkit-overflow-scrolling: touch;
        /* smooth scrolling on mobile */
    }

    /* Optional: keep table layout fixed */
    .modal-table {
        min-width: 600px;
        /* or whatever minimum width you need */
        border-collapse: collapse;
    }

    .modal-overlay {
        display: none;
        /* hidden by default */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .modal-overlay.active {
        display: flex;
        /* show when active */
    }

    .modal-box {
        background-color: #fff;
        border-radius: 12px;
        width: 90%;
        max-width: 600px;
        padding: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        display: flex;
        flex-direction: column;
        gap: 15px;
        animation: fadeIn 0.3s ease-out;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.2rem;
        font-weight: bold;
        border-bottom: 1px solid #ddd;
        padding-bottom: 8px;
    }

    .close-modal {
        cursor: pointer;
        font-size: 1.5rem;
        font-weight: bold;
        color: #555;
        transition: color 0.2s;
    }

    .close-modal:hover {
        color: #f44336;
    }

    .modal-table {
        width: 100%;
        border-collapse: collapse;
    }



    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
<button class="open-modal">open modal</button>
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Product</th>
            <th>Based Price</th>
            <th>Color</th>
            <th>Material</th>
            <th>DELETE</th>
        </tr>
    </thead>
    <tbody id="product-tbody">
        <!-- Initial row will be added dynamically -->
    </tbody>
</table>
<button id="addRowBtn">ADD ROW</button>

<!-- COLOR MODAL -->
<div class="modal-overlay" id="colorModal">
    <div class="modal-box">
        <div class="modal-header">
            <span>Add Colors</span>
            <span class="close-modal" data-close="#colorModal">×</span>
        </div>
        <div class="table-container">
            <table class="modal-table" id="colorRows">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Hex/Image</th>
                        <th>Additional Price</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
        <hr>
        <button class="add-btn" id="addColorRow">ADD ROW</button>
        <button class="save-color" id="save-color">Save</button>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const tbody = document.getElementById("product-tbody");
        const addRowBtn = document.getElementById("addRowBtn");
        const colorModal = document.getElementById("colorModal");
        const colorRows = document.querySelector("#colorRows tbody");

        // Add initial row
        addRow();

        function getNextId() {
            return tbody.querySelectorAll("tr").length + 1;
        }

        function addRow() {
            const id = getNextId();
            const row = document.createElement("tr");
            row.innerHTML = `
      <td class="tbody_id">${id}</td>
      <td>
        <div class="product-info">
          <div>
            <input type="text" placeholder="Title"><br>
            <input type="text" placeholder="Description">
          </div>
        </div>
      </td>
      <td>
        <div class="product-price">
          <div>
            <input type="number" placeholder="0.00"><br>
          </div>
        </div>
      </td>
      <td><button class="add-btn openColorModal">Add Color</button></td>
      <td><button class="add-btn openMaterialModal">Add Material</button></td>
      <td class="remove-cell">×</td>
    `;
            tbody.appendChild(row);
        }

        // Add new row
        addRowBtn.addEventListener("click", addRow);

        // Event delegation for color modal
        tbody.addEventListener("click", e => {
            const row = e.target.closest("tr");
            if (!row) return;

            // Remove row
            if (e.target.classList.contains("remove-cell")) {
                row.remove();
                // Re-sequence IDs
                tbody.querySelectorAll("tr").forEach((tr, index) => {
                    tr.querySelector(".tbody_id").innerText = index + 1;
                });
            }

            // Open color modal
            if (e.target.classList.contains("openColorModal")) {
                const productId = row.querySelector(".tbody_id").innerText;

                // Update URL with ?id=
                const currentUrl = window.location.origin + window.location.pathname;
                const newUrl = `${currentUrl}?id=${productId}`;
                window.history.pushState({
                    id: productId
                }, "", newUrl);

                // Show modal
                colorModal.classList.add("active");

                // Clear previous rows
                colorRows.innerHTML = "";

            }
        });

        // Close modal
        document.querySelectorAll(".close-modal").forEach(btn => {
            btn.addEventListener("click", () => {
                colorModal.classList.remove("active");
                const currentUrl = window.location.origin + window.location.pathname;
                window.history.pushState({}, "", currentUrl);
            });
        });

        // Click outside modal to close
        colorModal.addEventListener("click", e => {
            if (e.target === colorModal) {
                colorModal.classList.remove("active");
                const currentUrl = window.location.origin + window.location.pathname;
                window.history.pushState({}, "", currentUrl);
            }
        });

        function getProductIdFromUrl() {
            const params = new URLSearchParams(window.location.search);
            return params.get("id"); // returns the value of ?id=
        }

        // Add row inside modal
        document.getElementById("addColorRow").addEventListener("click", () => {
            const productId = getProductIdFromUrl(); // get ID from URL
            const tr = document.createElement("tr");
            tr.innerHTML = `
            <td>${productId || ''}</td>
            <td><input type="text" placeholder="Color Name"></td>
            <td><input type="text" placeholder="Hex / Image"></td>
            <td><input type="number" placeholder="0.00"></td>
            <td><button class="remove-btn">×</button></td>
            `;
            colorRows.appendChild(tr);
        });

        // Remove row inside modal
        colorRows.addEventListener("click", e => {
            if (e.target.classList.contains("remove-btn")) {
                e.target.closest("tr").remove();
            }
        });
    });
</script>






<!-- ---------------- MATERIAL MODAL ---------------- -->
{{-- <div class="modal-overlay" id="materialModal">
    <div class="modal-box">
        <div class="modal-header">
            <span>Add Materials</span>
            <span class="close-modal" data-close="#materialModal">×</span>
        </div>

        <table class="modal-table" id="materialRows">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Hex/Image</th>
                    <th>Additional Price</th>
                    <th></th>
                </tr>
            </thead>

            <tbody></tbody>
        </table>

        <button class="add-btn" id="addMaterialRow">ADD ROW</button>
    </div>
</div> --}}


<!-- ---------------- HEX PICKER MODAL ---------------- -->
{{-- <div class="modal-overlay" id="hexPickerModal">
    <div class="modal-box">
        <div class="modal-header">
            <span>Select HEX Color</span>
            <span class="close-modal" data-close="#hexPickerModal">×</span>
        </div>

        <div id="hexPickerUI">Your color picker here…</div>

        <button class="add-btn" id="applyHex">Apply</button>
    </div>
</div> --}}


<!-- ---------------- UPLOAD IMAGE MODAL ---------------- -->
{{-- <div class="modal-overlay" id="uploadModal">
    <div class="modal-box">
        <div class="modal-header">
            <span>Upload Color Image</span>
            <span class="close-modal" data-close="#uploadModal">×</span>
        </div>

        <input type="file" id="imageUpload">

        <button class="add-btn" id="applyImage">Apply</button>
    </div>
</div> --}}
