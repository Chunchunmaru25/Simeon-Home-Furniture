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

document.addEventListener('DOMContentLoaded', () => {
    const openSummaryBtn = document.getElementById('openSummary');
    const modal = document.getElementById('purchase-modal');
    const modalClose = document.querySelector('.purchase-modalclose');
    const submitSummaryBtn = document.getElementById('submitSummary');
    const modalData = document.getElementById('modal-data');
    const modalHiddenInputs = document.getElementById('modal-hidden-inputs');
    const purchaseForm = document.getElementById('purchase-form');
    const quantityInput = document.querySelector('input[name="purchase-quantity"]');
    const modelViewer = document.querySelector('#dimension-demo');
    const productId = document.getElementById('product_id');

    if (!openSummaryBtn || !modal || !modalData || !modelViewer) {
        return;
    }

    let materials = [];

    modelViewer.addEventListener('load', () => {
        materials = modelViewer.model.materials;
    });

    const rgbToHex = (r, g, b) => {
        return '#' + [r, g, b].map(v => Math.round(v * 255).toString(16).padStart(2, '0')).join('');
    };
    const getCurrentData = () => {
        const widthInput = document.querySelector('#width');
        const heightInput = document.querySelector('#height');
        const lengthInput = document.querySelector('#length');

        const materialsData = materials.map((mat, index) => {
            const pbr = mat.pbrMetallicRoughness;
            const color = pbr.baseColorFactor;
            const textureUri = pbr.baseColorTexture?.texture?.source?.uri || 'None';
            const texturePreview = textureUri !== 'None' ? `<img src="${textureUri}" style="width:50px;height:50px;" alt="Texture Preview" />` : 'No Preview';

            const materialName = mat.name || `Material ${index}`;
            const textureTitle = (window.selectedTextureTitles && window.selectedTextureTitles[index]) || 'None';

            return {
                index,
                name: materialName,
                baseColor: rgbToHex(color[0], color[1], color[2]),
                texture: textureUri,
                texturePreview,
                textureTitle,
                metallic: pbr.metallicFactor,
                roughness: pbr.roughnessFactor
            };
        });

        return {
            materials: materialsData,
            dimensions: {
                width: widthInput?.value || null,
                height: heightInput?.value || null,
                length: lengthInput?.value || null,
            },
            quantity: quantityInput ? quantityInput.value : '1'
        };
    };

    const generateSummaryHTML = (data) => {
        let html = '<h3>Configuration Summary</h3>';

        html += '<p><strong>Materials:</strong></p>';
        data.materials.forEach(mat => {
            html += `
            <div style="margin-bottom: 10px; border: 1px solid #ccc; padding: 10px;">
                <p>Selected Material Index: ${mat.index}</p>
                <p>Selected Material Name: ${mat.name}</p>
                <p>Base Color: ${mat.baseColor}</p>
                <p>Texture (File/URL): ${mat.texture}</p>
                <p>Texture Preview: ${mat.texturePreview}</p>
                <p>Texture Title: ${mat.textureTitle}</p>
                <p>Metallic: ${mat.metallic}</p>
                <p>Roughness: ${mat.roughness}</p>
            </div>
        `;
        });

        html += '<p><strong>Dimensions:</strong></p>';
        html += `
        <ul>
            <li>Width (cm): ${data.dimensions.width}</li>
            <li>Height (cm): ${data.dimensions.height}</li>
            <li>Length (cm): ${data.dimensions.length}</li>
        </ul>
    `;

        html += '<p><strong>Purchase Details:</strong></p>';
        html += `<p>Quantity: ${data.quantity}</p>`;

        html += '<p><label for="addinfo">Additional Information:</label></p>'
        html += '<p><textarea name="addinfo" id="addinfo" rows="3" placeholder="Enter any additional info"></textarea></p>'

        return html;
    };

    openSummaryBtn.addEventListener('click', () => {
        if (!isLoggedIn) {
            const authmodal = document.getElementById("authModal");
            authmodal.style.display = "flex";
            return;
        }
        const data = getCurrentData();
        const summaryHTML = generateSummaryHTML(data);
        modalData.innerHTML = summaryHTML;
        modal.style.display = 'block';
    });

    if (modalClose) {
        modalClose.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    }

    if (!submitSummaryBtn) {
        return;
    }

    submitSummaryBtn.addEventListener('click', async (e) => {
        submitSummaryBtn.disabled = true;
        if (!isLoggedIn) {
            const authmodal = document.getElementById("authModal");
            authmodal.style.display = "flex";
            return;
        }
        e.preventDefault();

        if (typeof getCurrentData !== 'function') {
            alert('getCurrentData function is not defined. Please check your code.');
            return;
        }

        const data = getCurrentData();
        data.addinfo = document.querySelector('textarea[name="addinfo"]')?.value || '';

        if (!data.materials || data.materials.length === 0) {
            alert('No materials data available. Please ensure the model is loaded.');
            return;
        }

        const form = document.getElementById('purchase-form');
        if (!form) {
            alert('Form not found. Please check your code.');
            return;
        }

        const formData = new FormData();
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            formData.append('_token', csrfToken.getAttribute('content'));
        } else {
            alert('CSRF token not found. Please ensure <meta name="csrf-token"> is in your HTML.');
            return;
        }

        const productIdValue = document.getElementById('product_id')?.value;
        if (productIdValue) {
            formData.append('productId', productIdValue);
        }

        formData.append('width', data.dimensions?.width || '');
        formData.append('height', data.dimensions?.height || '');
        formData.append('length', data.dimensions?.length || '');

        formData.append('quantity', data.quantity || 1);
        formData.append('addinfo', data.addinfo);

        data.materials.forEach((mat, index) => {
            formData.append(`materials[${index}][index]`, mat.index || 0);
            formData.append(`materials[${index}][baseColor]`, mat.baseColor || '');
            formData.append(`materials[${index}][metallic]`, mat.metallic || 0);
            formData.append(`materials[${index}][roughness]`, mat.roughness || 0);
            formData.append(`materials[${index}][textureTitle]`, mat.textureTitle || '');
            if (mat.textureFile && mat.textureFile instanceof File) {
                formData.append(`materials[${index}][texture]`, mat.textureFile);
            }
        });

        // console.log('FormData populated. Sending via fetch...');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.success) {
                document.getElementById('submitSummary').classList.add('clicked');
                setTimeout(() => {
                    modal.style.display = 'none';
                }, 3000);
                setTimeout(() => {
                    location.reload();
                }, 3200);
                setTimeout(() => {
                    document.getElementById('submitSummary').classList.remove('clicked');
                }, 3200);
            } else {
                alert('Error: ' + (result.message || 'Something went wrong'));
            }
        } catch (error) {
            alert('An error occurred while adding to cart.', error);
        }
    });
});