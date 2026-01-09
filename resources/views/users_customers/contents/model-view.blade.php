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
        <model-viewer id="dimension-demo" loading="eager" ar ar-modes="webxr scene-viewer quick-look" ar-scale="fixed"
            camera-orbit="-30deg auto auto" max-camera-orbit="auto 100deg auto" shadow-intensity="1" shadow-softness="1"
            camera-controls touch-action="pan-y" interpolation-decay="200" interaction-prompt="none"
            src="{{ asset('images/3d/chair.glb') }}" ar-placement="floor" alt="A 3D model">
            <button slot="ar-button" id="ar-button" style="background-image: url('{{ asset('images/gif/eye.gif') }}');">
                View in your space
            </button>

            <script>
                //MODELS
                const models = {
                    chair: {
                        src: "{{ asset('images/3d/chair.glb') }}",
                        poster: "{{ asset('images/3d/thumbs/chair.jpg') }}"
                    },
                    office_chair: {
                        src: "{{ asset('images/3d/office_chair.glb') }}",
                        poster: "{{ asset('images/3d/thumbs/office_chair.jpg') }}"
                    },
                    FuturisticBuildings: {
                        src: "{{ asset('images/3d/FuturisticBuildings.glb') }}",
                        poster: "{{ asset('images/3d/thumbs/futuristic_buildings.jpg') }}"
                    },
                    Monoblock_chair: {
                        src: "{{ asset('images/3d/monoblock_chair.glb') }}",
                        poster: "{{ asset('images/assets/why-choose-us.png') }}"
                    }
                };

                window.switchSrc = (element, name) => {
                    modelViewer.src = models[name].src;
                    modelViewer.poster = models[name].poster;

                    const slides = document.querySelectorAll(".my-slide");
                    slides.forEach((el) => el.classList.remove("selected"));
                    element.classList.add("selected");
                };
                document.querySelector(".my-slider").addEventListener('beforexrselect', (ev) => {
                    ev.preventDefault();
                });
            </script>

            <div class="my-slider" id="my-slider">
                <div class="my-slides">
                    <button class="my-slide selected" onclick="switchSrc(this, 'chair')"
                        style="background-image: url('{{ asset('images/assets/deals-table.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                    </button>
                    <button class="my-slide" onclick="switchSrc(this, 'office_chair')"
                        style="background-image: url('{{ asset('images/assets/banner-bed.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                    </button>
                    <button class="my-slide" onclick="switchSrc(this, 'Monoblock_chair')"
                        style="background-image: url('{{ asset('images/assets/interior-bed.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                    </button>
                </div>
            </div>


            <button slot="hotspot-dot+X-Y+Z" class="dot" data-position="1 -1 1" data-normal="1 0 0"></button>
            <button slot="hotspot-dim+X-Y" class="dim" data-position="1 -1 0" data-normal="1 0 0"></button>
            <button slot="hotspot-dot+X-Y-Z" class="dot" data-position="1 -1 -1" data-normal="1 0 0"></button>
            <button slot="hotspot-dim+X-Z" class="dim" data-position="1 0 -1" data-normal="1 0 0"></button>
            <button slot="hotspot-dot+X+Y-Z" class="dot" data-position="1 1 -1" data-normal="0 1 0"></button>
            <button slot="hotspot-dim+Y-Z" class="dim" data-position="0 -1 -1" data-normal="0 1 0"></button>
            <button slot="hotspot-dot-X+Y-Z" class="dot" data-position="-1 1 -1" data-normal="0 1 0"></button>
            <button slot="hotspot-dim-X-Z" class="dim" data-position="-1 0 -1" data-normal="-1 0 0"></button>
            <button slot="hotspot-dot-X-Y-Z" class="dot" data-position="-1 -1 -1" data-normal="-1 0 0"></button>
            <button slot="hotspot-dim-X-Y" class="dim" data-position="-1 -1 0" data-normal="-1 0 0"></button>
            <button slot="hotspot-dot-X-Y+Z" class="dot" data-position="-1 -1 1" data-normal="-1 0 0"></button>
            <svg id="dimLines" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"
                class="dimensionLineContainer">
                <line class="dimensionLine"></line>
                <line class="dimensionLine"></line>
                <line class="dimensionLine"></line>
                <line class="dimensionLine"></line>
                <line class="dimensionLine"></line>
            </svg>
        </model-viewer>
    </div>
    <div id="controls" class="dim glass">
        {{-- SHOW DIMENSIONS --}}
        <div class="control-item">
            <span class="label">Show Dimensions:</span>
            <input id="show-dimensions" type="checkbox" checked="true">
            <img class="question-mark forDimension" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Show or hide the dimensions of the model.
            </div>
        </div>

        {{-- CAMERA ORBIT --}}
        <div class="control-item">
            <span class="label">Camera Orbit:</span>
            <input id="camera-orbit-toggle" type="checkbox" checked="true">
            <img class="question-mark forCameraOrbit" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Enable or disable automatic camera orbiting around the model.
            </div>
        </div>

        {{-- TOGGLE SLIDER --}}
        <div class="control-item">
            <span class="label">Show Buttons</span>
            <input type="checkbox" id="toggle-slider" checked="true">
            <img class="question-mark forHideSlider" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Toggle the visibility of the model selection slider and AR button.
            </div>
        </div>

        {{-- NEUTRAL LIGHTING --}}
        <div class="control-item">
            <span class="label">Neutral Lighting:</span>
            <input type="checkbox" id="neutral-lighting" checked>
            <img class="question-mark forNeutralLighting" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Enable neutral lighting without environment reflections.
            </div>
        </div>

        {{-- SHADOW CONTROLS --}}
        <div class="control-item">
            <span class="label">Shadow Intensity: <!--<span id="intensity-value">1</span>--></span>
            <input id="shadow-intensity-input" value="1" size="3" class="number">
            <input type="range" id="shadow-intensity" min="0" max="10" step="0.1"
                value="1">
            <img class="question-mark forShadowIntensity" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Adjust the intensity of the shadows cast by the model.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Shadow Softness: <!--<span id="softness-value">1</span>--></span>
            <input id="shadow-softness-input" value="1" size="3" class="number">
            <input type="range" id="shadow-softness" min="0" max="10" step="0.1"
                value="1">
            <img class="question-mark forShadowSoftness" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Adjust the softness of the shadows cast by the model.
            </div>
        </div>

        {{-- DIMENSION CONTROLS --}}
        <div class="control-item">
            <span class="label">Width (cm):</span>
            <input id="width" value="100" size="3" class="number">
            <input type="range" id="width-slider" min="10" max="500" step="1" value="100">
            <img class="question-mark forWidth" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the width of the model in centimeters.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Height (cm):</span>
            <input id="height" value="100" size="3" class="number">
            <input type="range" id="height-slider" min="10" max="500" step="1" value="100">
            <img class="question-mark forHeight" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the height of the model in centimeters.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Length (cm):</span>
            <input id="length" value="100" size="3" class="number">
            <input type="range" id="length-slider" min="10" max="500" step="1" value="100">
            <img class="question-mark forLength" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the length of the model in centimeters.
            </div>
        </div>

        <div class="control-item full-width" style="justify-content: space-around;">
            <button id="frame" class="frame btn-primary">Update Framing</button>
            <button id="reset" class="frame btn-warning">Reset Framing</button>
        </div>
    </div>
</div>
<script type="module">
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

    const dimElements = [
        ...modelViewer.querySelectorAll(
            'button[slot^="hotspot-"]'),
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
        modelViewer.querySelector('button[slot="hotspot-dim+X-Y"]').textContent =
            `${length} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot+X-Y-Z',
            position: `${baseCenter.x + scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z - scaledZ2}`
        });

        modelViewer.updateHotspot({
            name: 'hotspot-dim+X-Z',
            position: `${baseCenter.x + scaledX2 * 1.2} ${baseCenter.y} ${baseCenter.z - scaledZ2 * 1.2}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim+X-Z"]').textContent =
            `${height} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot+X+Y-Z',
            position: `${baseCenter.x + scaledX2} ${baseCenter.y + scaledY2} ${baseCenter.z - scaledZ2}`
        });

        modelViewer.updateHotspot({
            name: 'hotspot-dim+Y-Z',
            position: `${baseCenter.x} ${baseCenter.y + scaledY2 * 1.1} ${baseCenter.z - scaledZ2 * 1.1}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim+Y-Z"]').textContent =
            `${width} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot-X+Y-Z',
            position: `${baseCenter.x - scaledX2} ${baseCenter.y + scaledY2} ${baseCenter.z - scaledZ2}`
        });

        modelViewer.updateHotspot({
            name: 'hotspot-dim-X-Z',
            position: `${baseCenter.x - scaledX2 * 1.2} ${baseCenter.y} ${baseCenter.z - scaledZ2 * 1.2}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim-X-Z"]').textContent =
            `${height} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot-X-Y-Z',
            position: `${baseCenter.x - scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z - scaledZ2}`
        });

        modelViewer.updateHotspot({
            name: 'hotspot-dim-X-Y',
            position: `${baseCenter.x - scaledX2 * 1.2} ${baseCenter.y - scaledY2 * 1.1} ${baseCenter.z}`
        });
        modelViewer.querySelector('button[slot="hotspot-dim-X-Y"]').textContent =
            `${length} cm`;

        modelViewer.updateHotspot({
            name: 'hotspot-dot-X-Y+Z',
            position: `${baseCenter.x - scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z + scaledZ2}`
        });

        renderSVG();
    };

    frame.addEventListener('click', () => {
        modelViewer.updateFraming();
    });

    // Shadow intensity controls
    shadowIntensityInput.addEventListener('input', () => {
        shadowIntensityRange.value = shadowIntensityInput.value;
        modelViewer.shadowIntensity = parseFloat(shadowIntensityInput.value);
        document.querySelector('#intensity-value').textContent = shadowIntensityInput.value;
    });

    shadowIntensityRange.addEventListener('input', () => {
        shadowIntensityInput.value = shadowIntensityRange.value;
        modelViewer.shadowIntensity = parseFloat(shadowIntensityRange.value);
        document.querySelector('#intensity-value').textContent = shadowIntensityRange.value;
    });

    // Shadow softness controls
    shadowSoftnessInput.addEventListener('input', () => {
        shadowSoftnessRange.value = shadowSoftnessInput.value;
        modelViewer.shadowSoftness = parseFloat(shadowSoftnessInput.value);
        document.querySelector('#softness-value').textContent = shadowSoftnessInput.value;
    });

    shadowSoftnessRange.addEventListener('input', () => {
        shadowSoftnessInput.value = shadowSoftnessRange.value;
        modelViewer.shadowSoftness = parseFloat(shadowSoftnessRange.value);
        document.querySelector('#softness-value').textContent = shadowSoftnessRange.value;
    });

    // Dimension controls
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

    // Reset button functionality
    reset.addEventListener('click', () => {
        // Reset dimensions to initial values
        widthInput.value = initialWidth;
        heightInput.value = initialHeight;
        lengthInput.value = initialLength;
        widthSlider.value = initialWidth;
        heightSlider.value = initialHeight;
        lengthSlider.value = initialLength;
        updateScale();

        // Reset shadow controls
        shadowIntensityInput.value = '1';
        shadowIntensityRange.value = '1';
        modelViewer.shadowIntensity = 1;
        document.querySelector('#intensity-value').textContent = '1';

        shadowSoftnessInput.value = '1';
        shadowSoftnessRange.value = '1';
        modelViewer.shadowSoftness = 1;
        document.querySelector('#softness-value').textContent = '1';

        // Reset checkboxes to default (checked)
        checkbox.checked = true;
        setVisibility(true);
        cameraOrbitCheckbox.checked = true;
        toggleSliderCheckbox.checked = true;
        neutralLightingCheckbox.checked = true;

        // Update framing
        modelViewer.updateFraming();
    });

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
    });
</script>
<script>
    // MODEL VIEWER ORBIT CYCLE
    (() => {
        const modelViewer = document.querySelector('#dimension-demo');
        const toggle = document.querySelector('#camera-orbit-toggle');
        if (!modelViewer || !toggle) return;

        let orbitInterval = null;
        let orbitIndex = 0;

        const orbitCycle = [
            '0deg 90deg 4m',
            '90deg 90deg 4m',
            '-90deg 90deg 4m',
            '0deg 0deg 4m',
            '0deg 75deg 4m',
            '180deg 90deg 3m',
            '45deg 55deg 4m',
            '-60deg 110deg 2m',
            modelViewer.getAttribute('camera-orbit')
        ];

        function startOrbitCycle() {
            if (orbitInterval) return;

            orbitInterval = setInterval(() => {
                orbitIndex = (orbitIndex + 1) % orbitCycle.length;
                modelViewer.cameraOrbit = orbitCycle[orbitIndex];
            }, 3000);
        }

        function stopOrbitCycle() {
            if (orbitInterval) {
                clearInterval(orbitInterval);
                orbitInterval = null;
            }
        }

        toggle.addEventListener('change', () => {
            if (toggle.checked) {
                startOrbitCycle();
            } else {
                stopOrbitCycle();
            }
        });

        if (toggle.checked) {
            startOrbitCycle();
        }
    })();


    // MODEL VIEWER MODEL SELECT
    const options = document.querySelectorAll('.model-option');

    options.forEach(option => {
        option.addEventListener('click', () => {
            options.forEach(o => o.classList.remove('active'));
            option.classList.add('active');

            const modelSrc = option.dataset.src;

            const viewer = document.querySelector('model-viewer');
            if (viewer) {
                viewer.src = modelSrc;
            }
        });
    });

    // TOGGLE SLIDER VISIBILITY HIDE
    const toggleSlider = document.getElementById('toggle-slider');
    const mySlider = document.getElementById('my-slider');
    const arBtn = document.getElementById('ar-button');

    toggleSlider.addEventListener('change', () => {
        if (toggleSlider.checked) {
            mySlider.style.display = 'block';
            arBtn.style.display = 'block';
        } else {
            mySlider.style.display = 'none';
            arBtn.style.display = 'none';
        }
    });


    // Shadow Controls
    const modelViewer = document.getElementById('dimension-demo');
    const intensitySlider = document.getElementById('shadow-intensity');
    const softnessSlider = document.getElementById('shadow-softness');
    const intensityValue = document.getElementById('intensity-value');
    const softnessValue = document.getElementById('softness-value');

    // Update shadow intensity in real-time
    intensitySlider.addEventListener('input', () => {
        const value = parseFloat(intensitySlider.value);
        modelViewer.shadowIntensity = value;
        intensityValue.textContent = value.toFixed(1);
    });

    // Update shadow softness in real-time
    softnessSlider.addEventListener('input', () => {
        const value = parseFloat(softnessSlider.value);
        modelViewer.shadowSoftness = value;
        softnessValue.textContent = value.toFixed(1);
    });

    //NEUTRAL LIGHTING
    (() => {
        const modelViewer = document.getElementById('dimension-demo');
        const checkbox = document.getElementById('neutral-lighting');

        checkbox.addEventListener('change', () => {
            modelViewer.environmentImage = checkbox.checked ? '' : 'legacy';
        });
    })();


    // INFO TOOLTIPS
    document.addEventListener('DOMContentLoaded', () => {
        const questionMarks = document.querySelectorAll('.question-mark');

        questionMarks.forEach(mark => {
            const info = mark.nextElementSibling;

            mark.addEventListener('mouseenter', () => {
                info.classList.remove('hidden');
            });

            mark.addEventListener('mouseleave', () => {
                info.classList.add('hidden');
            });
        });
    });
</script>
