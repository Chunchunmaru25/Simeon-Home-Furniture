<div class="modal-content">
    <span class="close">&times;</span>
    <h2>Add Room</h2>

    <form id="AddRoomForm" action="{{ route('a.saveaddroom') }}" method="POST">
        @csrf

        <table id="roomTable">
            <thead>
                <tr>
                    <th>Room</th>
                </tr>
            </thead>
            <tbody id="roomBody">
            </tbody>
        </table>

        <button type="button" class="add-row-btn" id="addRoomRowBtn">Add Row</button>
        <button type="submit" class="SaveRoomBtn">Save Room</button>
    </form>
</div>

<script>
    const maxRoomRows = 5;
    const roomBody = document.getElementById("roomBody");
    const addRoomRowBtn = document.getElementById("addRoomRowBtn");

    addRoomRowBtn.addEventListener("click", () => {
        const rowCount = roomBody.querySelectorAll("tr").length;

        if (rowCount >= maxRoomRows) {
            alert("You can only add up to 5 rooms.");
            return;
        }

        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>
                <input type="text" name="room_name[]" class="room-input" placeholder="e.g. master-bedroom">
            </td>
        `;
        roomBody.appendChild(tr);

        applyRoomFormatting();
    });

    function applyRoomFormatting() {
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

    applyRoomFormatting();
</script>
