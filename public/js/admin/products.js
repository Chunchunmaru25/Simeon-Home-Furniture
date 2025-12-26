// ==================================================OPEN MODAL======================================================= //
const openModal = document.getElementById('open-modal');
const closeAddProductModal = document.getElementById('closeAddProductModal');
const AddProductModal = document.getElementById('AddProductModal');

openModal.addEventListener('click', () => {
    AddProductModal.style.display = 'block';
});

closeAddProductModal.addEventListener('click', () => {
    AddProductModal.style.display = 'none';

});
// ==================================================OPEN MODAL======================================================= //


// ==================================================GENERATE SKU======================================================= //
function generateSKU() {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    let sku = '';
    for (let i = 0; i < 10; i++) {
        sku += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return sku;
}

const skuInput = document.getElementById('skuInput');
const generateBtn = document.getElementById('generateSKUBtn');

skuInput.value = generateSKU();

generateBtn.addEventListener('click', () => {
    skuInput.value = generateSKU();
});
// ==================================================GENERATE SKU======================================================= //


// ==================================================CALCULATE DISCOUNT======================================================= //
document.addEventListener('DOMContentLoaded', function () {

    const priceInput = document.getElementById('priceInput');
    const discountInput = document.getElementById('discountInput');
    const totalInput = document.getElementById('totalInput');

    function allowNumbers(input) {
        input.value = input.value
            .replace(/[^0-9.]/g, '')
            .replace(/(\..*?)\..*/g, '$1');
    }

    function compute() {
        const price = parseFloat(priceInput.value) || 0;
        const discountPercent = parseFloat(discountInput.value) || 0;

        const discountAmount = price * (discountPercent / 100);
        const total = price - discountAmount;

        totalInput.value = total.toFixed(2);
    }

    priceInput.addEventListener('input', function () {
        allowNumbers(this);
        compute();
    });

    discountInput.addEventListener('input', function () {
        allowNumbers(this);
        compute();
    });

});
// ==================================================CALCULATE DISCOUNT======================================================= //

// ==================================================COLOR======================================================= //
document.addEventListener('DOMContentLoaded', function () {
    const tagInput = document.getElementById('color-tag-input');
    const dropdownBtn = document.getElementById('colorDropdownBtn');
    const dropdown = document.getElementById('color-dropdown');
    const ifHasColor = document.getElementById('color-ifHasColor');
    const pricesContainer = document.getElementById('color-prices-container');

    function updatePrices() {
        const tags = tagInput.querySelectorAll('.tag');
        if (tags.length > 0) {
            ifHasColor.style.display = 'block';
            pricesContainer.innerHTML = '';
            tags.forEach(tag => {
                const colorId = tag.getAttribute('data-id');
                const colorName = tag.getAttribute('data-name');
                const tagPriceDiv = document.createElement('div');
                tagPriceDiv.className = 'tag-price';
                tagPriceDiv.innerHTML = `
                    <input type="number" name="price[${colorId}]" placeholder="Enter price for ${colorName}">
                `;
                pricesContainer.appendChild(tagPriceDiv);
            });
        } else {
            ifHasColor.style.display = 'none';
            pricesContainer.innerHTML = '';
        }
    }

    updatePrices();

    dropdownBtn.addEventListener('click', function () {
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    dropdown.addEventListener('click', function (e) {
        if (e.target.closest('li')) {
            const li = e.target.closest('li');
            const colorChoices = li.querySelector('.color-choices');
            if (colorChoices) {
                const newColorId = colorChoices.getAttribute('data-id');
                const newColorName = colorChoices.getAttribute('data-name');
                const existingTags = tagInput.querySelectorAll('.tag');
                let exists = false;
                existingTags.forEach(tag => {
                    if (tag.getAttribute('data-id') === newColorId) {
                        exists = true;
                    }
                });
                if (!exists) {
                    const newTag = document.createElement('span');
                    newTag.className = 'color-tag tag';
                    newTag.setAttribute('data-id', newColorId);
                    newTag.setAttribute('data-name', newColorName);
                    newTag.innerHTML = `
                        <span class="tagInput-value">${newColorName}</span>
                        <input type="hidden" name="color-code[]" value="${newColorId}">
                        <input type="hidden" name="color-name[]" value="${newColorName}">
                        <span class="remove">&times;</span>
                    `;
                    tagInput.insertBefore(newTag, dropdownBtn);
                    dropdown.style.display = 'none'; // Hide dropdown after adding
                    updatePrices();
                } else {
                    alert('Color already added.');
                }
            }
        }
    });

    tagInput.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove')) {
            e.target.parentElement.remove();
            updatePrices();
        }
    });

    document.addEventListener('click', function (e) {
        if (!dropdownBtn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});
// ==================================================COLOR======================================================= //

// ==================================================MATERIAL======================================================= //
document.addEventListener('DOMContentLoaded', function () {
    const tagInput = document.getElementById('material-tag-input');
    const dropdownBtn = document.getElementById('materialDropdownBtn');
    const dropdown = document.getElementById('material-dropdown');
    const ifHasMaterial = document.getElementById('ifHasMaterial');
    const pricesContainer = document.getElementById('Material-prices-container');

    function updatePrices() {
        const tags = tagInput.querySelectorAll('.tag');
        if (tags.length > 0) {
            ifHasMaterial.style.display = 'block';
            pricesContainer.innerHTML = '';
            tags.forEach(tag => {
                const materialId = tag.getAttribute('data-material');
                const materialName = tag.getAttribute('data-name');
                const tagPriceDiv = document.createElement('div');
                tagPriceDiv.className = 'tag-price';
                tagPriceDiv.innerHTML = `
                    <input type="number" name="Materialprice[${materialId}]" placeholder="Enter price for ${materialName}">
                `;
                pricesContainer.appendChild(tagPriceDiv);
            });
        } else {
            ifHasMaterial.style.display = 'none';
            pricesContainer.innerHTML = '';
        }
    }

    updatePrices();

    dropdownBtn.addEventListener('click', function () {
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    dropdown.addEventListener('click', function (e) {
        if (e.target.tagName === 'LI') {
            const newMaterialId = e.target.getAttribute('data-material');
            const newMaterialName = e.target.textContent.trim();
            const existingTags = tagInput.querySelectorAll('.tag');
            let exists = false;
            existingTags.forEach(tag => {
                if (tag.getAttribute('data-material') === newMaterialId) {
                    exists = true;
                }
            });
            if (!exists) {
                const newTag = document.createElement('span');
                newTag.className = 'material-tag tag';
                newTag.setAttribute('data-material', newMaterialId);
                newTag.setAttribute('data-name', newMaterialName);
                newTag.innerHTML = `
                    <span class="tagInput-value">${newMaterialName}</span>
                    <input type="hidden" name="material-code[]" value="${newMaterialId}">
                    <input type="hidden" name="material-name[]" value="${newMaterialName}">
                    <span class="remove">&times;</span>
                `;
                tagInput.insertBefore(newTag, dropdownBtn);
                dropdown.style.display = 'none';
                updatePrices();
            } else {
                alert('Material already added.');
            }
        }
    });

    tagInput.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove')) {
            e.target.parentElement.remove();
            updatePrices();
        }
    });

    document.addEventListener('click', function (e) {
        if (!dropdownBtn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});
// ==================================================MATERIAL======================================================= //

// ==================================================SLUG======================================================= //
document.addEventListener('DOMContentLoaded', function () {
    const tagInput = document.getElementById('slug-tag-input');
    const dropdownBtn = document.getElementById('slugDropdownBtn');
    const dropdown = document.getElementById('slug-dropdown');

    dropdownBtn.addEventListener('click', function () {
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    dropdown.addEventListener('click', function (e) {
        if (e.target.tagName === 'LI') {
            const newSlugId = e.target.getAttribute('data-slug');
            const newSlugName = e.target.textContent.trim();
            const existingTags = tagInput.querySelectorAll('.tag');
            let exists = false;
            existingTags.forEach(tag => {
                if (tag.getAttribute('data-slug') === newSlugId) {
                    exists = true;
                }
            });
            if (!exists) {
                const newTag = document.createElement('span');
                newTag.className = 'slug-tag tag';
                newTag.setAttribute('data-slug', newSlugId);
                newTag.setAttribute('data-name', newSlugName);
                newTag.innerHTML = `
                    <span class="tagInput-value">${newSlugName}</span>
                    <input type="hidden" name="slug-code[]" value="${newSlugId}">
                    <input type="hidden" name="slug-name[]" value="${newSlugName}">
                    <span class="remove">&times;</span>
                `;
                tagInput.insertBefore(newTag, dropdownBtn);
                dropdown.style.display = 'none';
            } else {
                alert('Slug already added.');
            }
        }
    });

    tagInput.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove')) {
            e.target.parentElement.remove();
        }
    });

    document.addEventListener('click', function (e) {
        if (!dropdownBtn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});
// ==================================================SLUG======================================================= //

// ==================================================TYPE======================================================= //
document.addEventListener('DOMContentLoaded', function () {
    const tagInput = document.getElementById('type-tag-input');
    const dropdownBtn = document.getElementById('typeDropdownBtn');
    const dropdown = document.getElementById('type-dropdown');

    dropdownBtn.addEventListener('click', function () {
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    dropdown.addEventListener('click', function (e) {
        if (e.target.tagName === 'LI') {
            const newTypeId = e.target.getAttribute('data-type');
            const newTypeName = e.target.textContent.trim();
            const existingTags = tagInput.querySelectorAll('.tag');
            let exists = false;
            existingTags.forEach(tag => {
                if (tag.getAttribute('data-type') === newTypeId) {
                    exists = true;
                }
            });
            if (!exists) {
                const newTag = document.createElement('span');
                newTag.className = 'type-tag tag';
                newTag.setAttribute('data-type', newTypeId);
                newTag.setAttribute('data-name', newTypeName);
                newTag.innerHTML = `
                    <span class="tagInput-value">${newTypeName}</span>
                    <input type="hidden" name="type-code[]" value="${newTypeId}">
                    <input type="hidden" name="type-name[]" value="${newTypeName}">
                    <span class="remove">&times;</span>
                `;
                tagInput.insertBefore(newTag, dropdownBtn);
                dropdown.style.display = 'none';
            } else {
                alert('Type already added.');
            }
        }
    });

    tagInput.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove')) {
            e.target.parentElement.remove();
        }
    });

    document.addEventListener('click', function (e) {
        if (!dropdownBtn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});
// ==================================================TYPE======================================================= //

// ==================================================ROOM======================================================= //
document.addEventListener('DOMContentLoaded', function () {
    const tagInput = document.getElementById('room-tag-input');
    const dropdownBtn = document.getElementById('roomDropdownBtn');
    const dropdown = document.getElementById('room-dropdown');

    dropdownBtn.addEventListener('click', function () {
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    dropdown.addEventListener('click', function (e) {
        if (e.target.tagName === 'LI') {
            const newRoomId = e.target.getAttribute('data-room');
            const newRoomName = e.target.textContent.trim();
            const existingTags = tagInput.querySelectorAll('.tag');
            let exists = false;
            existingTags.forEach(tag => {
                if (tag.getAttribute('data-room') === newRoomId) {
                    exists = true;
                }
            });
            if (!exists) {
                const newTag = document.createElement('span');
                newTag.className = 'room-tag tag';
                newTag.setAttribute('data-room', newRoomId);
                newTag.setAttribute('data-name', newRoomName);
                newTag.innerHTML = `
                    <span class="tagInput-value">${newRoomName}</span>
                    <input type="hidden" name="room-code[]" value="${newRoomId}">
                    <input type="hidden" name="room-name[]" value="${newRoomName}">
                    <span class="remove">&times;</span>
                `;
                tagInput.insertBefore(newTag, dropdownBtn);
                dropdown.style.display = 'none';
            } else {
                alert('Room already added.');
            }
        }
    });

    tagInput.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove')) {
            e.target.parentElement.remove();
        }
    });

    document.addEventListener('click', function (e) {
        if (!dropdownBtn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});
// ==================================================ROOM======================================================= //

// ==================================================TEXT FORMAT======================================================= //
function formatText(value) {
    value = value.replace(/([.!?])(?=[^\s])/g, '$1 ');

    value = value.replace(/(^\s*[a-z])|([.!?]\s+[a-z])/g, match =>
        match.toUpperCase()
    );

    return value;
}

document.querySelectorAll(
    'input[name="product_name"], textarea[name="product_description"]'
).forEach(field => {
    field.addEventListener('input', function () {
        const pos = this.selectionStart;
        this.value = formatText(this.value);
        this.setSelectionRange(pos, pos);
    });
});
// ==================================================TEXT FORMAT======================================================= //
