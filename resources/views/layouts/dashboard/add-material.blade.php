<div class="modal-content">
    <span class="close">&times;</span>
    <h2>Add New Material</h2>
    <form id="AddMaterialForm" action="{{ route('a.saveaddmaterial') }}" method="POST">
        @csrf
        <div class="wrapper">
            <label>Material Name</label>
            <input type="text" id="materialName" name="material_name" placeholder="e.g. Oak Wood">
            <button class="SaveMaterialBtn" type="submit">Save Color</button>
        </div>
    </form>
</div>
