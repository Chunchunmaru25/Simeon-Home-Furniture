<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/ARModel.css') }}">
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text breadcrumb-margin">
                    <h4>Shopping Cart</h4>
                    <div class="breadcrumb__links">
                        <a href="./index.html">Home</a>
                        <a href="./shop.html">Shop</a>
                        <span>Shopping Cart</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->
<div class="model-view-container">
    <div class="model-box">
        @include('users_customers.components.model-viewer.model-viewer')
    </div>
    @include('users_customers\components\model-viewer\controls')
</div>

<script type="module">
    // ===========================================
    // ELEMENT SELECTIONS
    // ===========================================
    const modelViewer = document.querySelector('#dimension-demo');
    const checkbox = document.querySelector('#show-dimensions');
    const widthInput = document.querySelector('#width');
    const heightInput = document.querySelector('#height');
    const lengthInput = document.querySelector('#length');
    const widthSlider = document.querySelector('#width-slider');
    const heightSlider = document.querySelector('#height-slider');
    const lengthSlider = document.querySelector('#length-slider');
    const frame = document.querySelector('#frame');
    const reset = document.querySelector('#reset');

    // Shadow controls
    const shadowIntensityInput = document.querySelector('#shadow-intensity-input');
    const shadowIntensityRange = document.querySelector('#shadow-intensity');
    const shadowSoftnessInput = document.querySelector('#shadow-softness-input');
    const shadowSoftnessRange = document.querySelector('#shadow-softness');

    // Other controls
    const cameraOrbitCheckbox = document.querySelector('#camera-orbit-toggle');
    const toggleSliderCheckbox = document.querySelector('#toggle-slider');
    const neutralLightingCheckbox = document.querySelector('#neutral-lighting');

    // Environment and exposure controls
    const envSelect = document.getElementById('environment-select');
    const envUpload = document.getElementById('env-upload');
    const skyboxToggle = document.getElementById('skybox-toggle');
    const groundSkyboxToggle = document.getElementById('ground-skybox-toggle');
    const exposureInput = document.getElementById('exposure-input');
    const exposureRange = document.getElementById('exposure-range');
    const exposureBtnUp = document.querySelector('#exposure-input').parentElement.querySelector('.btn-up');
    const exposureBtnDown = document.querySelector('#exposure-input').parentElement.querySelector('.btn-down');

    // Factor and Texture controls
    const baseColorFactorInput = document.querySelector('#baseColorFactor');
    const textureSlot = document.querySelector('#baseColorSlot');
    const texturePicker = document.querySelector('.texture-picker');

    // ===========================================
    // DIMENSION VISIBILITY AND RENDERING
    // ===========================================
    const dimElements = [
        ...modelViewer.querySelectorAll('button[slot^="hotspot-"]'),
        modelViewer.querySelector('#dimLines')
    ];

    function setVisibility(visible) {
        dimElements.forEach((element) => {
            if (visible) {
                element.classList.remove('hide');
            } else {
                element.classList.add('hide');
            }
        });
    }

    checkbox.addEventListener('change', () => {
        setVisibility(checkbox.checked);
    });

    modelViewer.addEventListener('ar-status', (event) => {
        setVisibility(checkbox.checked && event.detail.status !== 'session-started');
    });

    function drawLine(svgLine, dotHotspot1, dotHotspot2, dimensionHotspot) {
        if (dotHotspot1 && dotHotspot2) {
            svgLine.setAttribute('x1', dotHotspot1.canvasPosition.x);
            svgLine.setAttribute('y1', dotHotspot1.canvasPosition.y);
            svgLine.setAttribute('x2', dotHotspot2.canvasPosition.x);
            svgLine.setAttribute('y2', dotHotspot2.canvasPosition.y);

            if (dimensionHotspot && !dimensionHotspot.facingCamera) {
                svgLine.classList.add('hide');
            } else {
                svgLine.classList.remove('hide');
            }
        }
    }

    const dimLines = modelViewer.querySelectorAll('line');

    const renderSVG = () => {
        drawLine(dimLines[0], modelViewer.queryHotspot('hotspot-dot+X-Y+Z'), modelViewer.queryHotspot(
            'hotspot-dot+X-Y-Z'), modelViewer.queryHotspot('hotspot-dim+X-Y'));
        drawLine(dimLines[1], modelViewer.queryHotspot('hotspot-dot+X-Y-Z'), modelViewer.queryHotspot(
            'hotspot-dot+X+Y-Z'), modelViewer.queryHotspot('hotspot-dim+X-Z'));
        drawLine(dimLines[2], modelViewer.queryHotspot('hotspot-dot+X+Y-Z'), modelViewer.queryHotspot(
            'hotspot-dot-X+Y-Z'));
        drawLine(dimLines[3], modelViewer.queryHotspot('hotspot-dot-X+Y-Z'), modelViewer.queryHotspot(
            'hotspot-dot-X-Y-Z'), modelViewer.queryHotspot('hotspot-dim-X-Z'));
        drawLine(dimLines[4], modelViewer.queryHotspot('hotspot-dot-X-Y-Z'), modelViewer.queryHotspot(
            'hotspot-dot-X-Y+Z'), modelViewer.queryHotspot('hotspot-dim-X-Y'));
    };

    // ===========================================
    // DIMENSION SCALING AND HOTSPOTS
    // ===========================================
    let baseSize = null;
    let baseCenter = null;
    let initialWidth, initialHeight, initialLength;

    const updateScale = () => {
        const width = parseFloat(widthInput.value);
        const height = parseFloat(heightInput.value);
        const length = parseFloat(lengthInput.value);

        const width_m = width / 100;
        const height_m = height / 100;
        const length_m = length / 100;

        const scaleX = width_m / baseSize.x;
        const scaleY = height_m / baseSize.y;
        const scaleZ = length_m / baseSize.z;

        modelViewer.scale = `${scaleX} ${scaleY} ${scaleZ}`;
        updateHotspotsAndDimensions(width, height, length);
    };

    const updateHotspotsAndDimensions = (width, height, length) => {
        if (!baseSize || !baseCenter) return;

        const scaledX2 = (width / 100) / 2;
        const scaledY2 = (height / 100) / 2;
        const scaledZ2 = (length / 100) / 2;

        modelViewer.updateHotspot({
            name: 'hotspot-dot+X-Y+Z',
            position: `${baseCenter.x + scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z + scaledZ2}`
        });
        modelViewer.updateHotspot({
            name: 'hotspot-dim+X-Y',
            position: `${baseCenter.x + scaledX2 * 1.2} ${baseCenter.y - scaledY2 * 1.1} ${baseCenter.z}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim+X-Y"]').textContent = `${length} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot+X-Y-Z',
            position: `${baseCenter.x + scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z - scaledZ2}`
        });
        modelViewer.updateHotspot({
            name: 'hotspot-dim+X-Z',
            position: `${baseCenter.x + scaledX2 * 1.2} ${baseCenter.y} ${baseCenter.z - scaledZ2 * 1.2}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim+X-Z"]').textContent = `${height} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot+X+Y-Z',
            position: `${baseCenter.x + scaledX2} ${baseCenter.y + scaledY2} ${baseCenter.z - scaledZ2}`
        });
        modelViewer.updateHotspot({
            name: 'hotspot-dim+Y-Z',
            position: `${baseCenter.x} ${baseCenter.y + scaledY2 * 1.1} ${baseCenter.z - scaledZ2 * 1.1}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim+Y-Z"]').textContent = `${width} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot-X+Y-Z',
            position: `${baseCenter.x - scaledX2} ${baseCenter.y + scaledY2} ${baseCenter.z - scaledZ2}`
        });
        modelViewer.updateHotspot({
            name: 'hotspot-dim-X-Z',
            position: `${baseCenter.x - scaledX2 * 1.2} ${baseCenter.y} ${baseCenter.z - scaledZ2 * 1.2}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim-X-Z"]').textContent = `${height} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot-X-Y-Z',
            position: `${baseCenter.x - scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z - scaledZ2}`
        });
        modelViewer.updateHotspot({
            name: 'hotspot-dim-X-Y',
            position: `${baseCenter.x - scaledX2 * 1.2} ${baseCenter.y - scaledY2 * 1.1} ${baseCenter.z}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim-X-Y"]').textContent = `${length} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot-X-Y+Z',
            position: `${baseCenter.x - scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z + scaledZ2}`
        });

        requestAnimationFrame(() => renderSVG());
    };

    // ===========================================
    // FRAME AND SHADOW CONTROLS
    // ===========================================
    frame.addEventListener('click', () => {
        modelViewer.updateFraming();
    });

    // Shadow intensity controls
    shadowIntensityInput.addEventListener('input', () => {
        shadowIntensityRange.value = shadowIntensityInput.value;
        modelViewer.shadowIntensity = parseFloat(shadowIntensityInput.value);
    });

    shadowIntensityRange.addEventListener('input', () => {
        shadowIntensityInput.value = shadowIntensityRange.value;
        modelViewer.shadowIntensity = parseFloat(shadowIntensityRange.value);
    });

    // Shadow softness controls
    shadowSoftnessInput.addEventListener('input', () => {
        shadowSoftnessRange.value = shadowSoftnessInput.value;
        modelViewer.shadowSoftness = parseFloat(shadowSoftnessInput.value);
    });

    shadowSoftnessRange.addEventListener('input', () => {
        shadowSoftnessInput.value = shadowSoftnessRange.value;
        modelViewer.shadowSoftness = parseFloat(shadowSoftnessRange.value);
    });

    // ===========================================
    // DIMENSION CONTROLS
    // ===========================================
    widthInput.addEventListener('input', () => {
        widthSlider.value = widthInput.value;
        updateScale();
    });
    heightInput.addEventListener('input', () => {
        heightSlider.value = heightInput.value;
        updateScale();
    });
    lengthInput.addEventListener('input', () => {
        lengthSlider.value = lengthInput.value;
        updateScale();
    });

    widthSlider.addEventListener('input', () => {
        widthInput.value = widthSlider.value;
        updateScale();
    });
    heightSlider.addEventListener('input', () => {
        heightInput.value = heightSlider.value;
        updateScale();
    });
    lengthSlider.addEventListener('input', () => {
        lengthInput.value = lengthSlider.value;
        updateScale();
    });

    // ===========================================
    // RESET FUNCTIONALITY
    // ===========================================
    reset.addEventListener('click', () => {
        // Dimensions reset
        widthInput.value = initialWidth;
        heightInput.value = initialHeight;
        lengthInput.value = initialLength;
        widthSlider.value = initialWidth;
        heightSlider.value = initialHeight;
        lengthSlider.value = initialLength;
        updateScale();

        // Shadow reset
        shadowIntensityInput.value = 1;
        shadowIntensityRange.value = 1;
        modelViewer.shadowIntensity = 1;
        shadowSoftnessInput.value = 1;
        shadowSoftnessRange.value = 1;
        modelViewer.shadowSoftness = 1;

        // Checkboxes reset
        [checkbox, cameraOrbitCheckbox, toggleSliderCheckbox, neutralLightingCheckbox].forEach(cb => {
            cb.checked = true;
            cb.dispatchEvent(new Event('change'));
        });

        // Environment & Skybox reset
        clearUploadedEnvironment();
        envSelect.value = '';
        skyboxToggle.checked = false;
        modelViewer.environmentImage = null;
        modelViewer.skyboxImage = null;
        skyboxToggle.dispatchEvent(new Event('change'));
        envSelect.dispatchEvent(new Event('change'));

        // Exposure reset
        updateExposure(1);

        // Factor and Texture reset
        resetBaseColor();
        resetTexture();

        // Framing reset
        modelViewer.updateFraming();
    });

    // ===========================================
    // ENVIRONMENT AND EXPOSURE CONTROLS
    // ===========================================
    function clearUploadedEnvironment() {
        if (modelViewer._envObjectURL) {
            URL.revokeObjectURL(modelViewer._envObjectURL);
            modelViewer._envObjectURL = null;
        }
        envUpload.value = '';
    }

    // Upload HDR / Image
    envUpload.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        clearUploadedEnvironment();
        const objectURL = URL.createObjectURL(file);
        modelViewer._envObjectURL = objectURL;
        envSelect.value = '';
        modelViewer.environmentImage = objectURL;
        if (skyboxToggle.checked) {
            modelViewer.skyboxImage = objectURL;
            if (groundSkyboxToggle.checked) {
                modelViewer.setAttribute('skybox-height', '1.5');
            } else {
                modelViewer.removeAttribute('skybox-height');
            }
        } else {
            modelViewer.skyboxImage = null;
            modelViewer.removeAttribute('skybox-height');
        }
    });

    // Select Environment
    envSelect.addEventListener('change', () => {
        const selectedEnv = envSelect.value || null;
        clearUploadedEnvironment();
        modelViewer.environmentImage = selectedEnv;
        if (skyboxToggle.checked) {
            modelViewer.skyboxImage = selectedEnv;
            if (groundSkyboxToggle.checked) {
                modelViewer.setAttribute('skybox-height', '1.5');
            } else {
                modelViewer.removeAttribute('skybox-height');
            }
        } else {
            modelViewer.skyboxImage = null;
            modelViewer.removeAttribute('skybox-height');
        }
    });

    // Skybox toggle
    skyboxToggle.addEventListener('change', () => {
        if (skyboxToggle.checked) {
            modelViewer.skyboxImage = modelViewer.environmentImage;
            if (groundSkyboxToggle.checked) {
                modelViewer.setAttribute('skybox-height', '1.5');
            } else {
                modelViewer.removeAttribute('skybox-height');
            }
        } else {
            modelViewer.skyboxImage = null;
            modelViewer.removeAttribute('skybox-height');
        }
    });

    // Ground-projected skybox toggle
    groundSkyboxToggle.addEventListener('change', () => {
        if (groundSkyboxToggle.checked) {
            modelViewer.setAttribute('skybox-height', '1.5');
        } else {
            modelViewer.removeAttribute('skybox-height');
        }
        if (skyboxToggle.checked) {
            modelViewer.skyboxImage = modelViewer.environmentImage;
        }
    });

    // Exposure sync
    function updateExposure(value) {
        const clampedValue = Math.max(0, Math.min(5, parseFloat(value) || 0));
        modelViewer.exposure = clampedValue;
        exposureInput.value = clampedValue;
        exposureRange.value = clampedValue;
    }

    exposureInput.addEventListener('input', e => updateExposure(e.target.value));
    exposureRange.addEventListener('input', e => updateExposure(e.target.value));
    exposureBtnUp.addEventListener('click', () => {
        const currentValue = parseFloat(exposureInput.value) || 0;
        updateExposure(currentValue + 0.1);
    });
    exposureBtnDown.addEventListener('click', () => {
        const currentValue = parseFloat(exposureInput.value) || 0;
        updateExposure(currentValue - 0.1);
    });

    // ===========================================
    // INDIVIDUAL RESET BUTTONS FUNCTIONALITY
    // ===========================================
    document.addEventListener('click', (e) => {
        const resetBtn = e.target.closest('.reset-btn');
        if (!resetBtn) return;

        const controlItem = resetBtn.closest('.control-item');
        if (!controlItem) return;

        const numberInput = controlItem.querySelector('input.number');
        const rangeInput = controlItem.querySelector('input[type="range"]');

        if (rangeInput) {
            let resetValue;
            switch (rangeInput.id) {
                case 'width-slider':
                    resetValue = initialWidth;
                    break;
                case 'height-slider':
                    resetValue = initialHeight;
                    break;
                case 'length-slider':
                    resetValue = initialLength;
                    break;
                case 'shadow-intensity':
                    resetValue = 1;
                    modelViewer.shadowIntensity = 1;
                    break;
                case 'shadow-softness':
                    resetValue = 1;
                    modelViewer.shadowSoftness = 1;
                    break;
                case 'exposure-range':
                    updateExposure(1);
                    return;
                default:
                    return;
            }
            if (numberInput) numberInput.value = resetValue;
            rangeInput.value = resetValue;
            if (['width-slider', 'height-slider', 'length-slider'].includes(rangeInput.id)) {
                updateScale();
            }
            rangeInput.dispatchEvent(new Event('input', {
                bubbles: true
            }));
            rangeInput.dispatchEvent(new Event('change', {
                bubbles: true
            }));
        } else {
            // Handle Factor and Texture resets
            if (controlItem.querySelector('#baseColorFactor')) {
                resetBaseColor();
            } else if (controlItem.querySelector('#baseColorSlot')) {
                resetTexture();
            }
        }
    });

    // ===========================================
    // MODEL LOAD EVENT
    // ===========================================
    modelViewer.addEventListener('load', () => {
        baseCenter = modelViewer.getBoundingBoxCenter();
        baseSize = modelViewer.getDimensions();
        initialWidth = (baseSize.x * 100).toFixed(0);
        initialHeight = (baseSize.y * 100).toFixed(0);
        initialLength = (baseSize.z * 100).toFixed(0);
        widthInput.value = initialWidth;
        heightInput.value = initialHeight;
        lengthInput.value = initialLength;
        widthSlider.value = initialWidth;
        heightSlider.value = initialHeight;
        lengthSlider.value = initialLength;
        updateScale();
        modelViewer.addEventListener('camera-change', renderSVG);

        // Store originals for Factor and Texture
        originalBaseColors = modelViewer.model.materials.map(material =>
            material.pbrMetallicRoughness ? [...material.pbrMetallicRoughness.baseColorFactor] : null
        );
        originalTextures = modelViewer.model.materials.map(material =>
            material.pbrMetallicRoughness ? material.pbrMetallicRoughness.baseColorTexture : null
        );

        // Apply current selections
        applyBaseColor(selectedBaseColor);
        applyTexture(selectedTexture);
        updateTextureSlot();
    });
</script>
<script type="module">
    const modelViewer = document.querySelector('#dimension-demo');
    const materialSelect = document.getElementById('materialSelect');

    const baseColorInput = document.getElementById('baseColor');
    const metallicInput = document.getElementById('metallic');
    const roughnessInput = document.getElementById('roughness');
    const baseColorTextureSlot = document.getElementById('baseColorTexture');
    const textureSlot = document.getElementById('textureSlot');
    const textureUpload = document.getElementById('textureUpload');

    const metallicValueDisplay = document.getElementById('metallic-value');
    const roughnessValueDisplay = document.getElementById('roughness-value');

    const resetBtns = document.querySelectorAll('.reset-btn');
    const resetAll = document.querySelector('#reset');

    let materials = [];
    let activeMaterial = null;
    let originalValues = {}; // Store original values per material index

    function rgbToHex(r, g, b) {
        return '#' + [r, g, b]
            .map(v => Math.round(v * 255).toString(16).padStart(2, '0'))
            .join('');
    }

    async function setTextureForMaterial(url) {
        if (!activeMaterial) return;
        try {
            const texture = await modelViewer.createTexture(url);
            activeMaterial.pbrMetallicRoughness.baseColorTexture.setTexture(texture);
            textureSlot.style.backgroundImage = `url(${url})`;
            baseColorTextureSlot.style.backgroundImage = `url(${url})`;
        } catch (error) {
            console.error('Error loading texture:', error);
        }
    }

    modelViewer.addEventListener('load', () => {
        materials = modelViewer.model.materials;

        // Populate selector and store originals
        materials.forEach((mat, i) => {
            const opt = document.createElement('option');
            opt.value = i;
            opt.textContent = mat.name || `Material ${i}`;
            materialSelect.appendChild(opt);

            // Store original values
            const pbr = mat.pbrMetallicRoughness;
            originalValues[i] = {
                baseColor: [...pbr.baseColorFactor],
                metallic: pbr.metallicFactor,
                roughness: pbr.roughnessFactor,
                baseColorTexture: pbr.baseColorTexture?.texture || null
            };
        });

        selectMaterial(0);
    });

    function selectMaterial(index) {
        activeMaterial = materials[index];
        const pbr = activeMaterial.pbrMetallicRoughness;

        const color = pbr.baseColorFactor;
        baseColorInput.value = rgbToHex(color[0], color[1], color[2]);

        metallicInput.value = pbr.metallicFactor;
        roughnessInput.value = pbr.roughnessFactor;

        metallicValueDisplay.textContent = pbr.metallicFactor;
        roughnessValueDisplay.textContent = pbr.roughnessFactor;

        if (pbr.baseColorTexture?.texture?.source?.uri) {
            textureSlot.style.backgroundImage = `url(${pbr.baseColorTexture.texture.source.uri})`;
            baseColorTextureSlot.style.backgroundImage = `url(${pbr.baseColorTexture.texture.source.uri})`;
        } else {
            textureSlot.style.backgroundImage = '';
            baseColorTextureSlot.style.backgroundImage = '';
        }
    }

    materialSelect.addEventListener('change', e => {
        selectMaterial(e.target.value);
    });

    baseColorInput.addEventListener('input', e => {
        if (!activeMaterial) return;
        const hex = e.target.value;
        const r = parseInt(hex.substr(1, 2), 16) / 255;
        const g = parseInt(hex.substr(3, 2), 16) / 255;
        const b = parseInt(hex.substr(5, 2), 16) / 255;
        activeMaterial.pbrMetallicRoughness.setBaseColorFactor([r, g, b, 1]);
    });

    metallicInput.addEventListener('input', e => {
        if (!activeMaterial) return;
        activeMaterial.pbrMetallicRoughness.setMetallicFactor(e.target.value);
        metallicValueDisplay.textContent = e.target.value;
    });

    roughnessInput.addEventListener('input', e => {
        if (!activeMaterial) return;
        activeMaterial.pbrMetallicRoughness.setRoughnessFactor(e.target.value);
        roughnessValueDisplay.textContent = e.target.value;
    });

    // Texture picker events
    document.querySelectorAll('[data-texture]').forEach(el => {
        el.addEventListener('click', async () => {
            await setTextureForMaterial(el.dataset.texture);
        });
    });

    // Upload texture
    document.querySelector('.upload-texture').addEventListener('click', () => {
        textureUpload.click();
    });

    textureUpload.addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (file) {
            const url = URL.createObjectURL(file);
            await setTextureForMaterial(url);
        }
    });

    // Reset All handler
    resetAll.addEventListener('click', () => {
        // Reset all materials to their original values
        materials.forEach((mat, i) => {
            const orig = originalValues[i];
            if (orig) {
                mat.pbrMetallicRoughness.setBaseColorFactor(orig.baseColor);
                mat.pbrMetallicRoughness.setMetallicFactor(orig.metallic);
                mat.pbrMetallicRoughness.setRoughnessFactor(orig.roughness);
                mat.pbrMetallicRoughness.baseColorTexture.setTexture(orig.baseColorTexture);
            }
        });

        // Select the first material and update UI
        materialSelect.value = 0;
        selectMaterial(0);
    });

    // Reset handlers for individual buttons
    resetBtns[0].addEventListener('click', () => { // Reset Material
        materialSelect.value = 0;
        selectMaterial(0);
    });

    resetBtns[1].addEventListener('click', () => { // Reset Base Color
        if (!activeMaterial) return;
        const index = materialSelect.value;
        const orig = originalValues[index];
        activeMaterial.pbrMetallicRoughness.setBaseColorFactor(orig.baseColor);
        baseColorInput.value = rgbToHex(orig.baseColor[0], orig.baseColor[1], orig.baseColor[2]);
    });

    resetBtns[2].addEventListener('click', () => { // Reset Base Color Texture
        if (!activeMaterial) return;
        const index = materialSelect.value;
        const orig = originalValues[index];
        activeMaterial.pbrMetallicRoughness.baseColorTexture.setTexture(orig.baseColorTexture);
        if (orig.baseColorTexture?.source?.uri) {
            textureSlot.style.backgroundImage = `url(${orig.baseColorTexture.source.uri})`;
            baseColorTextureSlot.style.backgroundImage = `url(${orig.baseColorTexture.source.uri})`;
        } else {
            textureSlot.style.backgroundImage = '';
            baseColorTextureSlot.style.backgroundImage = '';
        }
    });

    resetBtns[3].addEventListener('click', () => { // Reset Metallic
        if (!activeMaterial) return;
        const index = materialSelect.value;
        const orig = originalValues[index];
        activeMaterial.pbrMetallicRoughness.setMetallicFactor(orig.metallic);
        metallicInput.value = orig.metallic;
        metallicValueDisplay.textContent = orig.metallic;
    });

    resetBtns[4].addEventListener('click', () => { // Reset Roughness
        if (!activeMaterial) return;
        const index = materialSelect.value;
        const orig = originalValues[index];
        activeMaterial.pbrMetallicRoughness.setRoughnessFactor(orig.roughness);
        roughnessInput.value = orig.roughness;
        roughnessValueDisplay.textContent = orig.roughness;
    });
</script>
<script src="{{ asset('js/ArModel.js') }}"></script>
