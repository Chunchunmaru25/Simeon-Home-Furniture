let deleteId = null;
let deleteType = null;
let deleteName = null;

const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

document.addEventListener('click', e => {

    // Trash button clicked
    const trash = e.target.closest('.trash-btn');
    if (trash) {
        deleteId = trash.dataset.id;
        deleteType = trash.dataset.type;
        deleteName = trash.dataset.name;
        openDeleteModal();
    }

    // Cancel button
    if (e.target.id === 'cancelDelete') {
        closeDeleteModal();
    }

    // Confirm delete
    if (e.target.id === 'confirmDelete') {
        deleteItem();
    }
});

function openDeleteModal() {
    removeModal();

    const modal = document.createElement('div');
    modal.id = 'deleteModal';
    modal.className = 'delete-modal';

    modal.innerHTML = `
        <div class="delete-box">
            <h3>Confirm Delete</h3>
            <p>Are you sure you want to delete <strong>${deleteName}</strong>?</p>
            <div class="delete-actions">
                <button id="cancelDelete">Cancel</button>
                <button id="confirmDelete" class="danger">Delete</button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);
}

function deleteItem() {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/category/category/${deleteType}/${deleteId}`;

    const token = document.createElement('input');
    token.type = 'hidden';
    token.name = '_token';
    token.value = csrfToken;

    const method = document.createElement('input');
    method.type = 'hidden';
    method.name = '_method';
    method.value = 'DELETE';

    form.appendChild(token);
    form.appendChild(method);

    document.body.appendChild(form);
    form.submit();
}


function closeDeleteModal() {
    removeModal();
    deleteId = deleteType = deleteName = null;
}

function removeModal() {
    document.getElementById('deleteModal')?.remove();
}






// COLOR MODAL
document.getElementById('addColor').addEventListener('click', () => {
    document.getElementById('addColorModal').style.display = 'block';
})
document.getElementById('closeAddColorModal').addEventListener('click', () => {
    document.getElementById('addColorModal').style.display = 'none';
})

// MATERIAL MODAL
document.getElementById('addMaterial').addEventListener('click', () => {
    document.getElementById('addMaterialModal').style.display = 'block';
})
document.getElementById('closeAddMaterialModal').addEventListener('click', () => {
    document.getElementById('addMaterialModal').style.display = 'none';
})

// ROOM MODAL
document.getElementById('addRoom').addEventListener('click', () => {
    document.getElementById('addRoomModal').style.display = 'block';
})
document.getElementById('closeAddRoomModal').addEventListener('click', () => {
    document.getElementById('addRoomModal').style.display = 'none';
})

// SLUG MODAL
document.getElementById('addSlug').addEventListener('click', () => {
    document.getElementById('addSlugModal').style.display = 'block';
})
document.getElementById('closeAddSlugModal').addEventListener('click', () => {
    document.getElementById('addSlugModal').style.display = 'none';
})

// TYPE
document.getElementById('addType').addEventListener('click', () => {
    document.getElementById('addTypeModal').style.display = 'block';
})
document.getElementById('closeAddTypeModal').addEventListener('click', () => {
    document.getElementById('addTypeModal').style.display = 'none';
})
