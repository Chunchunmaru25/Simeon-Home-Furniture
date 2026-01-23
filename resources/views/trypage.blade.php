<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Model Viewer – Material Editor</title>

    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>

    <style>
        /* ===== TOGGLE BUTTON ===== */
        .panel-toggle {
            position: fixed;
            top: 50%;
            right: 0;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            background: #2b2f33;
            border-radius: 8px 0 0 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1001;
            box-shadow: -2px 0 8px rgba(0, 0, 0, 0.3);
            transition: right 0.3s ease;
        }

        .panel-toggle svg {
            width: 22px;
            height: 22px;
        }

        .panel-toggle path {
            stroke: #fff;
        }

        /* ===== PANEL ===== */
        .panel {
            position: fixed;
            top: 0;
            right: 0;
            width: 280px;
            height: 100vh;
            background: #2b2f33;
            color: #fff;
            padding: 14px;
            overflow-y: auto;
            z-index: 1000;

            /* fully hidden */
            transform: translateX(100%);
            transition: transform 0.3s ease;
            box-shadow: -4px 0 16px rgba(0, 0, 0, 0.4);
        }

        /* ===== OPEN STATE ===== */
        .panel.open {
            transform: translateX(0);
        }

        /* Toggle moves WITH the panel */
        .panel.open~.panel-toggle {
            right: 280px;
        }

        /* ===== UI STYLES ===== */
        .section {
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .section-title {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
            color: #cfd3d7;
        }

        .row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        select,
        input[type="range"],
        input[type="color"] {
            flex: 1;
        }

        select {
            background: #1f2226;
            color: #fff;
            border: 1px solid #3a3f44;
            padding: 6px;
            border-radius: 4px;
        }

        input[type="range"] {
            accent-color: #5da9ff;
        }

        .reset-btn,
        .upload-texture {
            background: #3a3f44;
            border: none;
            color: #fff;
            padding: 6px 8px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .reset-btn:hover,
        .upload-texture:hover {
            background: #4a5056;
        }

        .texture-slot {
            width: 48px;
            height: 48px;
            border-radius: 6px;
            background: #1f2226;
            border: 1px dashed #444;
        }

        .texture-picker {
            display: flex;
            gap: 6px;
        }

        .texture-picker img {
            width: 36px;
            height: 36px;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <model-viewer id="viewer" src="{{ asset('images/3d/lazy_sofa_chair.glb') }}" camera-controls exposure="1.2"
        shadow-intensity="1">
    </model-viewer>

    <div class="panel-toggle"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path d="M4 6H20M7 12H17M9 18H15" stroke="#000000" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round"></path>
            </g>
        </svg></div>
    <div class="panel">

        <!-- Selected Material -->
        <div class="section">
            <div class="section-title">Selected Material</div>
            <div class="row">
                <select id="materialSelect"></select>
                <button class="reset-btn" id="resetMaterial">Reset</button>
            </div>
        </div>

        <!-- Base Color -->
        <div class="section">
            <div class="section-title">Base Color</div>
            <div class="row">
                <input type="color" id="baseColor">
                <button class="reset-btn" id="resetBaseColor">Reset</button>
            </div>
            <div class="row">
                <div class="texture-slot" id="baseColorTexture"></div>
            </div>
        </div>

        <!-- Texture -->
        <div class="section">
            <div class="section-title">Base Color Texture</div>
            <div class="row">
                <div class="texture-slot" id="textureSlot"></div>
                <div class="texture-picker">
                    <img src="{{ asset('images/texture/leather.png') }}"
                        data-texture="{{ asset('images/texture/leather.png') }}" title="Leather">
                    <img src="{{ asset('images/texture/silk_ref.jpg') }}"
                        data-texture="{{ asset('images/texture/silk_ref.jpg') }}" title="Silk">
                    <button class="upload-texture" title="Upload Custom Texture">Upload</button>
                    <input type="file" id="textureUpload" accept="image/*" style="display: none;">
                </div>
            </div>
        </div>

        <!-- Metallic Roughness -->
        <div class="section">
            <div class="section-title">Metallic Roughness</div>
            <div class="row">
                <label>Metallic: <span class="value-display" id="metallic-value"></span></label>
                <input type="range" id="metallic" min="0" max="1" step="0.01">
                <button class="reset-btn" id="resetMetallic">Reset</button>
            </div>
            <div class="row">
                <label>Roughness: <span class="value-display" id="roughness-value"></span></label>
                <input type="range" id="roughness" min="0" max="1" step="0.01">
                <button class="reset-btn" id="resetRoughness">Reset</button>
            </div>
        </div>

    </div>

    <script type="module">
        const viewer = document.getElementById('viewer');
        const materialSelect = document.getElementById('materialSelect');

        const baseColorInput = document.getElementById('baseColor');
        const metallicInput = document.getElementById('metallic');
        const roughnessInput = document.getElementById('roughness');
        const baseColorTextureSlot = document.getElementById('baseColorTexture');
        const textureSlot = document.getElementById('textureSlot');
        const textureUpload = document.getElementById('textureUpload');

        const metallicValueDisplay = document.getElementById('metallic-value');
        const roughnessValueDisplay = document.getElementById('roughness-value');

        const resetMaterialBtn = document.getElementById('resetMaterial');
        const resetBaseColorBtn = document.getElementById('resetBaseColor');
        const resetMetallicBtn = document.getElementById('resetMetallic');
        const resetRoughnessBtn = document.getElementById('resetRoughness');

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
                const texture = await viewer.createTexture(url);
                activeMaterial.pbrMetallicRoughness.baseColorTexture.setTexture(texture);
                textureSlot.style.backgroundImage = `url(${url})`;
                baseColorTextureSlot.style.backgroundImage = `url(${url})`;
            } catch (error) {
                console.error('Error loading texture:', error);
            }
        }

        viewer.addEventListener('load', () => {
            materials = viewer.model.materials;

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

        // Reset handlers
        resetMaterialBtn.addEventListener('click', () => {
            materialSelect.value = 0;
            selectMaterial(0);
        });

        resetBaseColorBtn.addEventListener('click', () => {
            if (!activeMaterial) return;
            const index = materialSelect.value;
            const orig = originalValues[index];
            activeMaterial.pbrMetallicRoughness.setBaseColorFactor(orig.baseColor);
            baseColorInput.value = rgbToHex(orig.baseColor[0], orig.baseColor[1], orig.baseColor[2]);
        });

        resetMetallicBtn.addEventListener('click', () => {
            if (!activeMaterial) return;
            const index = materialSelect.value;
            const orig = originalValues[index];
            activeMaterial.pbrMetallicRoughness.setMetallicFactor(orig.metallic);
            metallicInput.value = orig.metallic;
            metallicValueDisplay.textContent = orig.metallic;
        });

        resetRoughnessBtn.addEventListener('click', () => {
            if (!activeMaterial) return;
            const index = materialSelect.value;
            const orig = originalValues[index];
            activeMaterial.pbrMetallicRoughness.setRoughnessFactor(orig.roughness);
            roughnessInput.value = orig.roughness;
            roughnessValueDisplay.textContent = orig.roughness;
        });
    </script>
    <script>
        const panel = document.querySelector('.panel');
        const toggle = document.querySelector('.panel-toggle');

        toggle.addEventListener('click', () => {
            panel.classList.toggle('open');
        });
    </script>

</body>

</html>
