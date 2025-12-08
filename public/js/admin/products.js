const openModal = document.getElementById('open-modal');
const closeAddProductModal = document.getElementById('closeAddProductModal');
const AddProductModal = document.getElementById('AddProductModal');

openModal.addEventListener('click', () => {
    document.getElementById('AddNewColumn').submit();
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});

closeAddProductModal.addEventListener('click', () => {
    AddProductModal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});


// ADD COLOR MODAL
const AddColor = document.querySelectorAll('.AddColor');
const colorModal = document.getElementById('colorModal');
const closeColorModal = document.getElementById('closeColorModal');

AddColor.forEach(button => {
    button.addEventListener('click', () => {

        // Show modal
        colorModal.style.display = 'block';

        // Get product ID from the clicked row
        const productId = button.getAttribute('data-id');

        // Put product ID into the modal input
        document.getElementById('product_id_color').value = productId;

        // Update URL (REST API style)
        const url = new URL(window.location);
        url.searchParams.set('product_id', productId);
        window.history.replaceState({}, '', url);
    });
});

closeColorModal.addEventListener('click', () => {
    colorModal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});


document.getElementById('selectAllColorsBtn').addEventListener('click', () => {
    document.querySelectorAll('.colorCheckbox').forEach(cb => cb.checked = true);
});

document.getElementById('deselectAllColorsBtn').addEventListener('click', () => {
    document.querySelectorAll('.colorCheckbox').forEach(cb => cb.checked = false);
});


// ADD MATERIAL MODAL
const AddMaterial = document.querySelectorAll('.AddMaterial');

const materialModal = document.getElementById('materialModal');
const closeMaterialModal = document.getElementById('closeMaterialModal');

AddMaterial.forEach(button => {
    button.addEventListener('click', () => {
        // Show modal
        materialModal.style.display = 'block';
        // Get product ID from the clicked row
        const productId = button.getAttribute('data-id');
        // Put product ID into the modal input
        document.getElementById('product_id_material').value = productId;
        // Update URL (REST API style)
        const url = new URL(window.location);
        url.searchParams.set('product_id', productId);
        window.history.replaceState({}, '', url);
    });
});

closeMaterialModal.addEventListener('click', () => {
    materialModal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
}
);
document.getElementById('selectAllMaterialsBtn').addEventListener('click', () => {
    document.querySelectorAll('.materialCheckbox').forEach(cb => cb.checked = true);
});

document.getElementById('deselectAllMaterialsBtn').addEventListener('click', () => {
    document.querySelectorAll('.materialCheckbox').forEach(cb => cb.checked = false);
});


// ADD SLUG MODAL
const AddSlug = document.querySelectorAll('.AddSlug');
const slugModal = document.getElementById('slugModal');
const closeSlugModal = document.getElementById('closeslugModal');

AddSlug.forEach(button => {
    button.addEventListener('click', () => {
        // Show modal
        slugModal.style.display = 'block';
        // Get product ID from the clicked row
        const productId = button.getAttribute('data-id');
        // Put product ID into the modal input
        document.getElementById('product_id_slug').value = productId;
        // Update URL (REST API style)
        const url = new URL(window.location);
        url.searchParams.set('product_id', productId);
        window.history.replaceState({}, '', url);
    });
});

closeSlugModal.addEventListener('click', () => {
    slugModal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
}
);

document.getElementById('selectAllslugBtn').addEventListener('click', () => {
    document.querySelectorAll('.slugCheckbox').forEach(cb => cb.checked = true);
});
document.getElementById('deselectAllslugBtn').addEventListener('click', () => {
    document.querySelectorAll('.slugCheckbox').forEach(cb => cb.checked = false);
});

// ADD TYPE MODAL
const AddType = document.querySelectorAll('.AddType');
const typeModal = document.getElementById('typeModal');
const closeTypeModal = document.getElementById('closetypeModal');

AddType.forEach(button => {
    button.addEventListener('click', () => {
        // Show modal
        typeModal.style.display = 'block';
        // Get product ID from the clicked row
        const productId = button.getAttribute('data-id');
        // Put product ID into the modal input
        document.getElementById('product_id_type').value = productId;
        // Update URL (REST API style)
        const url = new URL(window.location);
        url.searchParams.set('product_id', productId);
        window.history.replaceState({}, '', url);
    });
});

closeTypeModal.addEventListener('click', () => {
    typeModal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});

document.getElementById('selectAlltypeBtn').addEventListener('click', () => {
    document.querySelectorAll('.typeCheckbox').forEach(cb => cb.checked = true);
});
document.getElementById('deselectAlltypeBtn').addEventListener('click', () => {
    document.querySelectorAll('.typeCheckbox').forEach(cb => cb.checked = false);
});

// ADD ROOM MODAL
const AddRoom = document.querySelectorAll('.AddRoom');
const roomModal = document.getElementById('roomModal');
const closeRoomModal = document.getElementById('closeroomModal');
AddRoom.forEach(button => {
    button.addEventListener('click', () => {
        // Show modal
        roomModal.style.display = 'block';
        // Get product ID from the clicked row
        const productId = button.getAttribute('data-id');
        // Put product ID into the modal input
        document.getElementById('product_id_room').value = productId;
        // Update URL (REST API style)
        const url = new URL(window.location);
        url.searchParams.set('product_id', productId);
        window.history.replaceState({}, '', url);
    });
});

closeRoomModal.addEventListener('click', () => {
    roomModal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});

document.getElementById('selectAllroomBtn').addEventListener('click', () => {
    document.querySelectorAll('.roomCheckbox').forEach(cb => cb.checked = true);
});

document.getElementById('deselectAllroomBtn').addEventListener('click', () => {
    document.querySelectorAll('.roomCheckbox').forEach(cb => cb.checked = false);
});
// END ADD ROOM MODAL


// INPUT PRODUCT DETAILS MODAL = NEXT BUTTON
document.getElementById('InputProductDetails').addEventListener('click', () => {
    document.getElementById('InputDetailsModal').style.display = 'block';
});

document.getElementById('closeInputDetailsModal').addEventListener('click', () => {
    document.getElementById('InputDetailsModal').style.display = 'none';
});
