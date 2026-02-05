// ============================
// Thumbnail click (already done)
// ============================
const thumbLinks = document.querySelectorAll('.nav-linked');
const mainImage = document.getElementById('mainImage');
const modelView = document.getElementById('modelView');
const zoomBtn = document.querySelector('.OpenImage');

thumbLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();
        thumbLinks.forEach(l => l.classList.remove('active'));
        this.classList.add('active');

        if (this.id === 'ViewModel') {
            // Show the included model view and hide the image/zoom
            mainImage.style.display = 'none';
            zoomBtn.style.display = 'none';
            modelView.style.display = 'block';
        } else {
            // Default: Show the image and hide the model view
            mainImage.style.display = 'block';
            zoomBtn.style.display = 'flex';  // Restore zoom button visibility
            modelView.style.display = 'none';
            mainImage.src = this.dataset.img;
        }
    });
});

// ============================
// Lightbox / Zoom Click
// ============================
zoomBtn.addEventListener('click', function () {
    if (mainImage.style.display !== 'none') {
        const overlay = document.createElement('div');
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100vw';
        overlay.style.height = '100vh';
        overlay.style.backgroundColor = 'rgba(0,0,0,0.8)';
        overlay.style.display = 'flex';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';
        overlay.style.zIndex = '9999';
        overlay.style.cursor = 'zoom-out';

        const zoomedImg = document.createElement('img');
        zoomedImg.src = mainImage.src;
        zoomedImg.style.maxWidth = '90%';
        zoomedImg.style.maxHeight = '90%';
        zoomedImg.style.boxShadow = '0 0 20px rgba(0,0,0,0.5)';
        zoomedImg.style.borderRadius = '10px';

        overlay.appendChild(zoomedImg);
        document.body.appendChild(overlay);

        overlay.addEventListener('click', function () {
            document.body.removeChild(overlay);
        });
    }
});


document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.content-panel').forEach(panel => panel.classList.remove(
            'active'));

        button.classList.add('active');
        document.getElementById(button.dataset.tab).classList.add('active');
    });
});



// ==============================HIDDEN============================================= //
let materialData = {};
let selectedMaterialIndex = 0;

document.addEventListener('DOMContentLoaded', function () {
    const modelViewer = document.querySelector('#dimension-demo');
    const tempCanvas = document.getElementById('temp-canvas'); // Hidden canvas for generated images
    const tempCtx = tempCanvas.getContext('2d'); // Context for drawing

    modelViewer.addEventListener('load', function () {
        const materials = modelViewer.model.materials;
        const materialSelect = document.getElementById('materialSelect');

        materials.forEach((mat, index) => {
            const pbr = mat.pbrMetallicRoughness;
            const color = pbr.baseColorFactor;
            const hexColor = '#' + [color[0], color[1], color[2]].map(v => Math.round(v * 255).toString(16).padStart(2, '0')).join('');
            materialData[index] = {
                baseColor: hexColor,
                texture: null, // Now holds Blob/File or null (not a string)
                textureUrl: pbr.baseColorTexture?.texture?.source?.uri || null, // For preview only
                metallic: pbr.metallicFactor,
                roughness: pbr.roughnessFactor
            };
        });

        const container = document.getElementById('hidden-inputs-container');
        Object.keys(materialData).forEach(index => {
            const data = materialData[index];
            container.innerHTML += `
                <input type="hidden" name="materials[${index}][baseColor]" id="hidden-${index}-baseColor" value="${data.baseColor}">
                <input type="hidden" name="materials[${index}][metallic]" id="hidden-${index}-metallic" value="${data.metallic}">
                <input type="hidden" name="materials[${index}][roughness]" id="hidden-${index}-roughness" value="${data.roughness}">
            `;
            // Removed texture hidden input since we'll append files separately
        });

        materialSelect.value = '0';
        selectedMaterialIndex = 0;
        document.getElementById('hidden-selectedMaterial').value = selectedMaterialIndex;
        document.getElementById('display-selectedMaterial').value = selectedMaterialIndex;
        loadMaterialValues(0);
        updateDisplays(0);

        materialSelect.addEventListener('change', function () {
            selectedMaterialIndex = parseInt(this.value);
            document.getElementById('hidden-selectedMaterial').value = selectedMaterialIndex;
            document.getElementById('display-selectedMaterial').value = selectedMaterialIndex;
            loadMaterialValues(selectedMaterialIndex);
        });
    });

    function loadMaterialValues(index) {
        const data = materialData[index];
        document.getElementById('baseColor').value = data.baseColor;
        document.getElementById('metallic').value = data.metallic;
        document.getElementById('roughness').value = data.roughness;
        document.getElementById('metallic-input').value = data.metallic;
        document.getElementById('roughness-input').value = data.roughness;
        updateDisplays(index);
    }

    function updateDisplays(index) {
        const data = materialData[index];
        document.getElementById('display-baseColor').value = data.baseColor;
        document.getElementById('display-metallic').value = data.metallic;
        document.getElementById('display-roughness').value = data.roughness;
        document.getElementById('display-width').value = document.getElementById('width').value;
        document.getElementById('display-height').value = document.getElementById('height').value;
        document.getElementById('display-length').value = document.getElementById('length').value;

        const imgElement = document.getElementById('display-baseTextureImg');
        const textElement = document.getElementById('display-baseTexture');
        if (data.textureUrl) {
            imgElement.src = data.textureUrl;
            imgElement.style.display = 'inline';
            textElement.value = data.texture ? data.texture.name : 'Generated/Uploaded Image';
        } else {
            imgElement.style.display = 'none';
            textElement.value = 'null';
        }

        document.getElementById(`hidden-${index}-baseColor`).value = data.baseColor;
        document.getElementById(`hidden-${index}-metallic`).value = data.metallic;
        document.getElementById(`hidden-${index}-roughness`).value = data.roughness;
        document.getElementById('hidden-width').value = document.getElementById('width').value;
        document.getElementById('hidden-height').value = document.getElementById('height').value;
        document.getElementById('hidden-length').value = document.getElementById('length').value;
    }

    // Utility: Convert canvas to Blob
    function canvasToBlob(canvas, mimeType = 'image/png', quality = 0.9) {
        return new Promise((resolve) => {
            canvas.toBlob(resolve, mimeType, quality);
        });
    }

    // Utility: Convert base64 to Blob (if needed)
    function base64ToBlob(base64, mimeType = 'image/png') {
        const byteString = atob(base64.split(',')[1]);
        const arrayBuffer = new ArrayBuffer(byteString.length);
        const uintArray = new Uint8Array(arrayBuffer);
        for (let i = 0; i < byteString.length; i++) {
            uintArray[i] = byteString.charCodeAt(i);
        }
        return new Blob([uintArray], { type: mimeType });
    }

    // Function to generate image from canvas/WebGL (call this after rendering)
    function generateImageFromCanvas() {
        // Example: Assume your WebGL renders to tempCanvas (replace with your actual render logic)
        // For WebGL: Render to tempCanvas using WebGL context
        // For canvas: Draw your image here
        // tempCtx.drawImage(yourImage, 0, 0); // Example

        canvasToBlob(tempCanvas).then(blob => {
            if (blob) {
                const file = new File([blob], `generated_${Date.now()}_material_${selectedMaterialIndex}.png`, { type: 'image/png' });
                materialData[selectedMaterialIndex].texture = file;
                materialData[selectedMaterialIndex].textureUrl = URL.createObjectURL(blob);
                updateDisplays(selectedMaterialIndex);
            }
        });
    }
    // Call generateImageFromCanvas() wherever you generate the image (e.g., after WebGL render or on a button click)

    document.getElementById('baseColor').addEventListener('input', function () {
        materialData[selectedMaterialIndex].baseColor = this.value;
        updateDisplays(selectedMaterialIndex);
    });

    document.getElementById('metallic').addEventListener('input', function () {
        materialData[selectedMaterialIndex].metallic = this.value;
        document.getElementById('metallic-input').value = this.value;
        updateDisplays(selectedMaterialIndex);
    });
    document.getElementById('metallic-input').addEventListener('input', function () {
        materialData[selectedMaterialIndex].metallic = this.value;
        document.getElementById('metallic').value = this.value;
        updateDisplays(selectedMaterialIndex);
    });

    document.getElementById('roughness').addEventListener('input', function () {
        materialData[selectedMaterialIndex].roughness = this.value;
        document.getElementById('roughness-input').value = this.value;
        updateDisplays(selectedMaterialIndex);
    });
    document.getElementById('roughness-input').addEventListener('input', function () {
        materialData[selectedMaterialIndex].roughness = this.value;
        document.getElementById('roughness').value = this.value;
        updateDisplays(selectedMaterialIndex);
    });

    // Texture picker (for preloaded textures - no file, just URL for preview)
    // Texture picker (for default/preloaded textures - now fetch and convert to file)
    document.querySelectorAll('.texture-picker img[data-texture]').forEach(img => {
        img.addEventListener('click', async function () {  // Make it async to handle fetch
            const textureUrl = this.dataset.texture;

            try {
                // Fetch the image as a Blob
                const response = await fetch(textureUrl);
                if (!response.ok) throw new Error('Failed to fetch default image');
                const blob = await response.blob();

                // Create a File from the Blob (with a filename based on the URL or default)
                const filename = textureUrl.split('/').pop() || `default_${Date.now()}.png`;
                const file = new File([blob], filename, { type: blob.type });

                // Store in materialData (now it's a file like uploads)
                materialData[selectedMaterialIndex].texture = file;
                materialData[selectedMaterialIndex].textureUrl = URL.createObjectURL(blob);  // For preview
                updateDisplays(selectedMaterialIndex);
            } catch (error) {
                console.error('Error fetching default texture:', error);
                alert('Failed to load default texture. Please try again.');
            }
        });
    });

    // Texture upload (user-uploaded file)
    document.getElementById('textureUpload').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            materialData[selectedMaterialIndex].texture = file;
            materialData[selectedMaterialIndex].textureUrl = URL.createObjectURL(file);
            updateDisplays(selectedMaterialIndex);
        }
    });

    const textureControlItem = document.querySelector('.control-item .texture-picker').closest('.control-item');
    const textureResetBtn = textureControlItem.querySelector('.reset-btn');
    if (textureResetBtn) {
        textureResetBtn.addEventListener('click', function () {
            materialData[selectedMaterialIndex].texture = null;
            materialData[selectedMaterialIndex].textureUrl = null;
            updateDisplays(selectedMaterialIndex);
        });
    }

    ['width', 'height', 'length'].forEach(id => {
        const inputEl = document.getElementById(id);
        const sliderEl = document.getElementById(`${id}-slider`);

        inputEl.addEventListener('input', function () {
            updateDisplays(selectedMaterialIndex);
        });
        inputEl.addEventListener('change', function () {
            updateDisplays(selectedMaterialIndex);
        });

        sliderEl.addEventListener('input', function () {
            inputEl.value = this.value;
            updateDisplays(selectedMaterialIndex);
        });
        sliderEl.addEventListener('change', function () {
            inputEl.value = this.value;
            updateDisplays(selectedMaterialIndex);
        });
    });

    const purchaseBtn = document.querySelector('.purchase-button');
    const purchaseQty = document.querySelector('input[name="purchase-quantity"]');
    const productId = document.getElementById('hidden-productId').value;
    const modal = document.getElementById('purchase-modal');
    const modalData = document.getElementById('modal-data');
    const closeBtn = document.querySelector('.purchase-modalclose');
    const purchaseForm = document.getElementById('purchase-form');

    purchaseBtn.addEventListener('click', () => {
        if (!isLoggedIn) {
            const authmodal = document.getElementById("authModal");
            authmodal.style.display = "flex";
            return;
        }
        const qty = purchaseQty.value;

        let content = '<h3>Materials:</h3>';
        Object.keys(materialData).forEach(index => {
            const data = materialData[index];
            content += `<p><strong>Selected Material Index: ${index}</strong><br>`;
            content += `Base Color: ${data.baseColor}<br>`;
            content += `Texture (File/URL): ${data.texture ? data.texture.name : (data.textureUrl || 'null')}<br>`;
            if (data.textureUrl) {
                content += `<img src="${data.textureUrl}" alt="Texture Preview" style="max-width: 100px; max-height: 100px; border: 1px solid #ccc;"><br>`;
            }
            content += `Metallic: ${data.metallic}<br>`;
            content += `Roughness: ${data.roughness}</p>`;
        });
        content += '<h3>Dimensions:</h3>';
        content += `<p>
            Width (cm): ${document.getElementById('width').value || ''}<br>
            Height (cm): ${document.getElementById('height').value || ''}<br>
            Length (cm): ${document.getElementById('length').value || ''}
        </p>`;

        content += '<h3>Purchase Details:</h3>';
        content += `<p>Quantity: ${qty}</p>`;

        content += `
            <div class="form-group">
                <label for="addinfo">Additional Information</label>
                <textarea
                name="addinfo"
                id="addinfo"
                placeholder="Please Provide Additional Information"
                rows="4"
                ></textarea>
            </div>
            `;



        modalData.innerHTML = content;
        modal.style.display = 'block';

        const hiddenInputs = document.getElementById('modal-hidden-inputs');
        hiddenInputs.innerHTML = '';

        Object.keys(materialData).forEach(index => {
            const data = materialData[index];
            hiddenInputs.innerHTML += `
                <input type="hidden" name="materials[${index}][index]" value="${index}">
                <input type="hidden" name="materials[${index}][baseColor]" value="${data.baseColor}">
                <input type="hidden" name="materials[${index}][metallic]" value="${data.metallic}">
                <input type="hidden" name="materials[${index}][roughness]" value="${data.roughness}">
            `;
        });

        hiddenInputs.innerHTML += `
            <input type="hidden" name="width" value="${document.getElementById('width').value}">
            <input type="hidden" name="height" value="${document.getElementById('height').value}">
            <input type="hidden" name="length" value="${document.getElementById('length').value}">
            <input type="hidden" name="productId" value="${productId}">
            <input type="hidden" name="quantity" value="${qty}">
        `;
    });

    const cartBtn2 = document.getElementById('cartBtn2');

    purchaseForm.addEventListener('submit', function (event) {
        cartBtn2.disabled = true;
        event.preventDefault();

        const formData = new FormData();

        const csrfToken = document.querySelector('input[name="_token"]').value;
        formData.append('_token', csrfToken);

        Object.keys(materialData).forEach(index => {
            const data = materialData[index];
            formData.append(`materials[${index}][index]`, index);
            formData.append(`materials[${index}][baseColor]`, data.baseColor);
            formData.append(`materials[${index}][metallic]`, data.metallic);
            formData.append(`materials[${index}][roughness]`, data.roughness);
            if (data.texture) {
                formData.append(`materials[${index}][texture]`, data.texture);
            }
        });

        formData.append('width', document.getElementById('width').value);
        formData.append('height', document.getElementById('height').value);
        formData.append('length', document.getElementById('length').value);
        formData.append('productId', document.getElementById('hidden-productId').value);
        formData.append('quantity', document.querySelector('input[name="purchase-quantity"]').value);
        const addInfoEl = document.getElementById('addinfo');
        if (addInfoEl) {
            formData.append('addinfo', addInfoEl.value);
        }

        fetch(purchaseForm.action, {
            method: 'POST',
            body: formData
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('cartBtn2').classList.add('clicked');
                    setTimeout(() => {
                        modal.style.display = 'none';
                    }, 3000);
                    setTimeout(() => {
                        location.reload();
                    }, 3200);
                    setTimeout(() => {
                        document.getElementById('cartBtn2').classList.remove('clicked');
                    }, 3200);
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred.', error);
            });
    });

    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });
});