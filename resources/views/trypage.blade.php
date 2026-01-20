<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Model Viewer with Base Color Controls</title>
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <style>
        .panel {
            width: 260px;
            background: #2b2f33;
            color: #fff;
            padding: 12px;
            font-family: sans-serif;
            border-radius: 6px;
        }

        .row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .label {
            width: 70px;
            font-size: 13px;
            opacity: 0.9;
        }

        .texture-slot {
            width: 40px;
            height: 40px;
            background: #111;
            border-radius: 4px;
            margin-right: 6px;
            background-size: cover;
            background-position: center;
        }

        .texture-picker img,
        .empty-texture,
        .default-texture {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 6px;
            border: 2px solid transparent;
            position: relative;
        }

        .texture-picker img:hover,
        .empty-texture:hover,
        .default-texture:hover {
            border-color: #00bcd4;
        }

        .empty-texture {
            background: linear-gradient(45deg, #444 25%, transparent 25%, transparent 50%, #444 50%, #444 75%, transparent 75%);
            background-size: 10px 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #ccc;
        }

        .default-texture {
            background: #555;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #ccc;
        }

        model-viewer {
            width: 400px;
            height: 400px;
            background: #eee;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <model-viewer id="viewer" src="{{ asset('images/3d/Lshape-sofa.glb') }}" camera-controls exposure="1.2"
        shadow-intensity="1">
    </model-viewer>

    <div class="panel">
        <strong>Base Color</strong>

        <div class="row">
            <span class="label">Factor</span>
            <input type="color" id="colorFactor" value="#ffffff">
        </div>

        <div class="row">
            <span class="label">Texture</span>
            <div class="texture-slot" id="textureSlot"></div>
            <div class="texture-picker">
                <img src="{{ asset('images/texture/leather.jpg') }}"
                    data-texture="{{ asset('images/texture/leather.jpg') }}">
                <img src="{{ asset('images/texture/silk_ref.jpg') }}"
                    data-texture="{{ asset('images/texture/silk_ref.jpg') }}">
                <div class="default-texture" data-texture="default-texture"
                    title="Reset Texture to Original (Keep Color)">Default</div>
                <div class="empty-texture" data-texture="none" title="Reset to Original">Reset</div>
            </div>
        </div>
    </div>

    <script type="module">
        const viewer = document.getElementById('viewer');
        const colorInput = document.getElementById('colorFactor');
        const textureSlot = document.getElementById('textureSlot');
        const textureItems = document.querySelectorAll('[data-texture]');

        let originalMaterials = [];

        /* -------------------------
           COLOR FACTOR
        ------------------------- */
        function setColor(hex) {
            if (!viewer.model) return;

            const r = parseInt(hex.substr(1, 2), 16) / 255;
            const g = parseInt(hex.substr(3, 2), 16) / 255;
            const b = parseInt(hex.substr(5, 2), 16) / 255;

            viewer.model.materials.forEach(mat => {
                mat.pbrMetallicRoughness.setBaseColorFactor([r, g, b, 1]);
            });
        }

        /* -------------------------
           BASE COLOR TEXTURE
        ------------------------- */
        async function setTexture(url) {
            if (!viewer.model) return;

            if (url === 'none') {
                // Reset to original (both color and texture)
                viewer.model.materials.forEach((mat, index) => {
                    const orig = originalMaterials[index];
                    if (orig) {
                        mat.pbrMetallicRoughness.setBaseColorFactor(orig.baseColorFactor);
                        mat.pbrMetallicRoughness.baseColorTexture.setTexture(orig.baseColorTexture);
                    }
                });
                textureSlot.style.backgroundImage = '';
                return;
            }

            if (url === 'default-texture') {
                // Reset texture to original, keep current color
                viewer.model.materials.forEach((mat, index) => {
                    const orig = originalMaterials[index];
                    if (orig) {
                        mat.pbrMetallicRoughness.baseColorTexture.setTexture(orig.baseColorTexture);
                    }
                });
                textureSlot.style.backgroundImage = '';
                return;
            }

            try {
                const texture = await viewer.createTexture(url);
                viewer.model.materials.forEach(mat => {
                    mat.pbrMetallicRoughness.baseColorTexture.setTexture(texture);
                });
                textureSlot.style.backgroundImage = `url(${url})`;
            } catch (error) {
                console.error('Error loading texture:', error);
            }
        }

        /* -------------------------
           EVENTS
        ------------------------- */
        colorInput.addEventListener('input', e => {
            setColor(e.target.value);
        });

        textureItems.forEach(el => {
            el.addEventListener('click', async () => {
                await setTexture(el.dataset.texture);
            });
        });

        viewer.addEventListener('load', () => {
            // Store original material properties
            originalMaterials = viewer.model.materials.map(mat => ({
                baseColorFactor: [...mat.pbrMetallicRoughness.baseColorFactor],
                baseColorTexture: mat.pbrMetallicRoughness.baseColorTexture.texture
            }));
            setColor(colorInput.value);
        });
    </script>
</body>

</html>
