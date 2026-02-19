<?php
$product_id = request('product_id');

$products = \App\Models\Product::where('product_id', $product_id)->first();
if (!$products) {
    dd('no products exist', $products);
}
try {
    $decryptId = Crypt::decryptString($product_id);
} catch (\Exception $e) {
    dd('Invalid product ID', $product_id);
}
$Modelfolder = 'product_list/' . $decryptId . '/Model/';

$existModelFolder = Storage::disk('public')->exists($Modelfolder);
$ModelFile = null;
$ModelFileUrl = null;
if ($existModelFolder) {
    $ModelFile = collect(Storage::disk('public')->files($Modelfolder))
        ->filter(fn($file) => preg_match('/\.(glb)$/i', $file))
        ->first();
    $ModelFileUrl = $ModelFile ? asset('storage/' . $ModelFile) : null;
}

$productDetails = \App\Models\Product::where('product_id', $product_id)->first();
$HasModel = false;
if ($productDetails && $productDetails->HasModel > 0 && $productDetails->HasModel !== null && $ModelFileUrl) {
    $HasModel = true;
}

$hotspotsData = [];
$hotspotsJsonPath = public_path('data/hotspot/hotspot.json');
if (file_exists($hotspotsJsonPath)) {
    $allHotspots = json_decode(file_get_contents($hotspotsJsonPath), true) ?? [];
    $hotspotsData = array_filter($allHotspots, fn($h) => $h['product_id'] === $product_id);
    $hotspotsData = array_values($hotspotsData);
}

$hotspotsData = [];
$hotspotsJsonPath = public_path('data/hotspot/hotspot.json');
if (file_exists($hotspotsJsonPath)) {
    $allHotspots = json_decode(file_get_contents($hotspotsJsonPath), true) ?? [];
    $hotspotsData = array_filter($allHotspots, fn($h) => $h['product_id'] === $product_id);
    $hotspotsData = array_values($hotspotsData);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLB Upload with Hotspot Editor</title>
    <style>
        .model-container {
            display: flex;
            justify-content: center;
            padding: 40px;
        }

        .model-card {
            width: 500px;
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        .drop_box {
            border: 2px dashed #cbd5e1;
            padding: 24px;
            text-align: center;
            border-radius: 10px;
            cursor: pointer;
        }

        .drop_box.dragover {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, .05);
        }

        .btn {
            padding: 10px 16px;
            background: #3b82f6;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin: 5px;
        }

        .submit-btn {
            width: 100%;
            margin-top: 20px;
        }

        .add-hotspot-btn {
            width: 100%;
        }

        .file-name {
            margin-top: 10px;
            font-size: 14px;
        }

        .hotspot-list {
            margin-top: 20px;
        }

        .hotspot-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .hotspot-item input {
            margin-right: 10px;
            padding: 5px;
            flex: 1;
        }

        .hotspot-item .coords {
            display: flex;
        }

        .hotspot-item .coords input {
            width: 60px;
        }

        .hotspot {
            position: absolute;
            width: 20px;
            height: 20px;
            background: red;
            border-radius: 50%;
            color: white;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transform: translate(-50%, -50%);
        }

        .selecting {
            cursor: crosshair;
        }
    </style>
</head>

<body>
    <form method="POST" action="{{ route('a.UploadModel') }}" enctype="multipart/form-data" id="uploadForm">
        @csrf
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
        <div class="model-container">
            <div class="model-card">
                <h3>Upload/Update GLB Model</h3>
                <div class="drop_box" id="dropBox">
                    <h4>Drop or Select GLB File</h4>
                    <p>Only .glb | Max 1 file</p>
                    <input type="file" id="fileInput" name="model" accept=".glb" hidden>
                    <button type="button" class="btn" id="chooseFile">Choose File</button>
                    <div class="file-name" id="fileName"><?php echo $HasModel ? 'Existing model loaded' : ''; ?></div>
                </div>
                <model-viewer id="viewer" style="width:100%; height:400px; margin-top:20px; <?php echo $HasModel ? '' : 'display:none;'; ?>"
                    camera-controls auto-rotate exposure="1" src="<?php echo $HasModel ? $ModelFileUrl : ''; ?>"></model-viewer>
                <button type="button" class="btn add-hotspot-btn" id="addHotspotBtn">Add Hotspot</button>
                <div class="hotspot-list" id="hotspotList"></div>
                <input type="hidden" name="hotspots" id="hotspotsInput">
                <button type="submit" class="btn submit-btn">Submit Model</button>
            </div>
        </div>
    </form>
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <script>
        console.log('JS loaded'); // Debug

        const dropBox = document.getElementById('dropBox');
        const fileInput = document.getElementById('fileInput');
        const chooseFile = document.getElementById('chooseFile');
        const fileName = document.getElementById('fileName');
        const viewer = document.getElementById('viewer');
        const addHotspotBtn = document.getElementById('addHotspotBtn');
        const hotspotList = document.getElementById('hotspotList');
        const hotspotsInput = document.getElementById('hotspotsInput');
        const uploadForm = document.getElementById('uploadForm');

        let hotspots = <?php echo json_encode($hotspotsData); ?>;
        console.log('Hotspots loaded from PHP:', hotspots); // Debug

        let modelUrl = null;
        let selectingHotspot = false;
        let productId = '<?php echo $product_id; ?>';

        try {
            if (hotspots.length > 0) {
                console.log('Preloading hotspots...'); // Debug
                updateHotspots();
                hotspots.forEach((h, i) => addHotspotElement(h, i));
                console.log('Hotspots preloaded successfully'); // Debug
            }
        } catch (error) {
            console.error('Error preloading hotspots:', error); // Debug:
        }

        // Event listeners
        chooseFile.onclick = () => {
            console.log('Choose File clicked'); // Debug
            fileInput.click();
        };
        dropBox.addEventListener('dragover', e => {
            e.preventDefault();
            dropBox.classList.add('dragover');
        });
        dropBox.addEventListener('dragleave', () => dropBox.classList.remove('dragover'));
        dropBox.addEventListener('drop', e => {
            e.preventDefault();
            dropBox.classList.remove('dragover');
            validateAndLoad(e.dataTransfer.files[0]);
        });
        fileInput.addEventListener('change', () => validateAndLoad(fileInput.files[0]));

        function validateAndLoad(file) {
            console.log('Validating file:', file); // Debug
            if (!file || !file.name.toLowerCase().endsWith('.glb')) {
                alert('Error: Only .glb files are allowed.');
                return;
            }
            resetModelAndHotspots();
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
            fileName.textContent = file.name;
            if (modelUrl) URL.revokeObjectURL(modelUrl);
            modelUrl = URL.createObjectURL(file);
            viewer.src = modelUrl;
            viewer.style.display = 'block';
        }

        function resetModelAndHotspots() {
            console.log('Resetting model and hotspots'); // Debug
            viewer.src = '';
            viewer.style.display = 'none';
            hotspots = [];
            updateHotspots();
            Array.from(viewer.querySelectorAll('.hotspot')).forEach(el => el.remove());
            if (modelUrl) URL.revokeObjectURL(modelUrl);
            modelUrl = null;
        }

        addHotspotBtn.addEventListener('click', () => {
            console.log('Add Hotspot clicked'); // Debug
            if (!viewer.src) {
                alert('Please upload a GLB file first.');
                return;
            }
            selectingHotspot = true;
            document.body.classList.add('selecting');
            addHotspotBtn.textContent = 'Click on the model to add hotspot...';
            addHotspotBtn.disabled = true;
        });

        viewer.addEventListener('click', event => {
            if (!selectingHotspot) return;
            const hit = viewer.positionAndNormalFromPoint(event.clientX, event.clientY);
            if (!hit) {
                alert('No valid point selected. Try clicking on the model surface.');
                return;
            }
            const label = prompt('Enter a label for this hotspot:');
            if (!label || label.trim() === '') {
                alert('Label is required.');
                return;
            }
            const hotspot = {
                label: label.trim(),
                position: {
                    x: hit.position.x,
                    y: hit.position.y,
                    z: hit.position.z
                }
            };
            hotspots.push(hotspot);
            updateHotspots();
            addHotspotElement(hotspot, hotspots.length - 1);
            selectingHotspot = false;
            document.body.classList.remove('selecting');
            addHotspotBtn.textContent = 'Add Hotspot';
            addHotspotBtn.disabled = false;
        });

        function addHotspotElement(hotspot, index) {
            console.log('Adding hotspot element:', hotspot, index); // Debug
            try {
                const hs = document.createElement('div');
                hs.slot = `hotspot-${index}`;
                hs.className = 'hotspot';
                hs.dataset.position = `${hotspot.position.x} ${hotspot.position.y} ${hotspot.position.z}`;
                hs.textContent = `${index + 1}`;
                hs.title =
                    `${hotspot.label} (${hotspot.position.x.toFixed(2)}, ${hotspot.position.y.toFixed(2)}, ${hotspot.position.z.toFixed(2)})`;
                viewer.appendChild(hs);
            } catch (error) {
                console.error('Error adding hotspot element:', error); // Debug
            }
        }

        function updateHotspots() {
            console.log('Updating hotspots list'); // Debug
            try {
                hotspotList.innerHTML = '';
                hotspots.forEach((hotspot, index) => {
                    const item = document.createElement('div');
                    item.className = 'hotspot-item';
                    item.innerHTML = `
                        <input type="text" value="${hotspot.label}" onchange="updateHotspotLabel(${index}, this.value)">
                        <div class="coords">
                            <input type="number" step="0.01" value="${hotspot.position.x}" onchange="updateHotspotCoord(${index}, 'x', this.value)">
                            <input type="number" step="0.01" value="${hotspot.position.y}" onchange="updateHotspotCoord(${index}, 'y', this.value)">
                            <input type="number" step="0.01" value="${hotspot.position.z}" onchange="updateHotspotCoord(${index}, 'z', this.value)">
                        </div>
                        <button class="btn" onclick="removeHotspot(${index})">Remove</button>
                    `;
                    hotspotList.appendChild(item);
                });
                const jsonData = hotspots.map(h => ({
                    product_id: productId,
                    label: h.label,
                    position: h.position
                }));
                hotspotsInput.value = JSON.stringify(jsonData);
                console.log('Hotspots updated, JSON set:', hotspotsInput.value); // Debug
            } catch (error) {
                console.error('Error updating hotspots:', error); // Debug
            }
        }

        window.updateHotspotLabel = (index, value) => {
            if (value.trim() === '') {
                alert('Label cannot be empty.');
                updateHotspots();
                return;
            }
            hotspots[index].label = value.trim();
            updateHotspots();
        };
        window.updateHotspotCoord = (index, axis, value) => {
            const num = parseFloat(value);
            if (isNaN(num)) {
                alert('Coordinates must be numbers.');
                updateHotspots();
                return;
            }
            hotspots[index].position[axis] = num;
            updateHotspots();
        };
        window.removeHotspot = index => {
            hotspots.splice(index, 1);
            updateHotspots();
            Array.from(viewer.querySelectorAll('.hotspot')).forEach(el => el.remove());
            hotspots.forEach((h, i) => addHotspotElement(h, i));
        };

        uploadForm.addEventListener('submit', (e) => {
            console.log('Form submit triggered'); // Debug
            if (fileInput.files.length === 0) {
                e.preventDefault();
                alert('Please select a GLB file before submitting.');
                return;
            }
            if (modelUrl) URL.revokeObjectURL(modelUrl);
        });
    </script>
</body>

</html>
