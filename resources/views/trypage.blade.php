<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive 3D AR Viewer</title>
    <style>
        .container {
            position: relative;
            width: 100vw;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px;
            box-sizing: border-box;
        }

        .model-box {
            width: 100%;
            max-width: 800px;
            height: 70vh;
            border: 2px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 16px;
            position: relative;
            /* For absolute positioning of AR button */
        }

        #dimension-demo {
            width: 100%;
            height: 100%;
        }

        #controls {
            position: static;
            max-width: 400px;
            width: 100%;
            transform: unset;
            pointer-events: auto;
            z-index: 100;
            font-size: 0.8em;
            padding: 0.3rem;
        }

        .dot {
            display: none;
        }

        .glass {
            background: rgba(255, 255, 255, 0.37);
            backdrop-filter: blur(8px) contrast(0.89) saturate(1.27);
            -webkit-backdrop-filter: blur(8px) contrast(0.89) saturate(1.27);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 0.3rem;
            border-radius: 0.5rem;
        }

        .dim {
            border-radius: 4px;
            border: none;
            box-sizing: border-box;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.25);
            color: rgba(0, 0, 0, 0.8);
            display: block;
            font-family: Futura, Helvetica Neue, sans-serif;
            font-size: 0.8em;
            font-weight: 700;
            max-width: 128px;
            overflow-wrap: break-word;
            padding: 0.3em 0.5em;
            position: absolute;
            width: max-content;
            height: max-content;
            transform: translate3d(-50%, -50%, 0);
            pointer-events: none;
            --min-hotspot-opacity: 0;
        }

        @media only screen and (max-width: 800px) {
            .container {
                height: auto;
                min-height: 100vh;
                padding: 8px;
            }

            .model-box {
                height: 50vh;
                margin-bottom: 8px;
            }

            .dim {
                font-size: 2.4vw;
            }

            #controls {
                font-size: 1em;
            }

            /* Adjust AR button for smaller screens */
            button[slot="ar-button"] {
                top: 8px;
                right: 8px;
                font-size: 0.8em;
                padding: 0.5em;
            }
        }

        .dimensionLineContainer {
            pointer-events: none;
            display: block;
        }

        .dimensionLine {
            stroke: #16a5e6;
            stroke-width: 1;
            stroke-dasharray: 1;
        }

        .hide {
            display: none;
        }

        /* This keeps child nodes hidden while the element loads */
        :not(:defined)>* {
            display: none;
        }

        .number {
            width: 40px;
        }

        /* AR Button Styling - using the Google style from the second example */
        #ar-button {
            background-image: url('{{ asset('images/svg/view.svg') }}');
            background-repeat: no-repeat;
            background-size: 20px 20px;
            background-position: 12px 50%;
            background-color: #fff;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            white-space: nowrap;
            bottom: 132px;
            padding: 0px 16px 0px 40px;
            font-family: Roboto Regular, Helvetica Neue, sans-serif;
            font-size: 14px;
            color: #4285f4;
            height: 36px;
            line-height: 36px;
            border-radius: 18px;
            border: 1px solid #DADCE0;
        }

        #ar-button:active {
            background-color: #E8EAED;
        }

        #ar-button:focus {
            outline: none;
        }

        #ar-button:focus-visible {
            outline: 1px solid #4285f4;
        }

        @keyframes circle {
            from {
                transform: translateX(-50%) rotate(0deg) translateX(50px) rotate(0deg);
            }

            to {
                transform: translateX(-50%) rotate(360deg) translateX(50px) rotate(-360deg);
            }
        }

        @keyframes elongate {
            from {
                transform: translateX(100px);
            }

            to {
                transform: translateX(-100px);
            }
        }

        model-viewer>#ar-prompt {
            position: absolute;
            left: 50%;
            bottom: 175px;
            animation: elongate 2s infinite ease-in-out alternate;
            display: none;
        }

        model-viewer[ar-status="session-started"]>#ar-prompt {
            display: block;
        }

        model-viewer>#ar-prompt>img {
            animation: circle 4s linear infinite;
        }

        model-viewer>#ar-failure {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: 175px;
            display: none;
        }

        model-viewer[ar-tracking="not-tracking"]>#ar-failure {
            display: block;
        }

        .slider {
            position: absolute;
            /* absolute positioning relative to nearest positioned ancestor */
            left: 50%;
            /* move left edge to 50% of container */
            bottom: 16px;
            /* distance from bottom */
            transform: translateX(-50%);
            /* shift back by 50% of its own width to center */
            width: auto;
            /* width based on content, adjust if needed */
            text-align: center;
            overflow: hidden;
            z-index: 10;
            /* optional: make sure it sits above other elements */
        }

        .slides {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }

        .slide {
            scroll-snap-align: start;
            flex-shrink: 0;
            width: 100px;
            height: 100px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            background-color: #fff;
            margin-right: 10px;
            border-radius: 10px;
            border: none;
            display: flex;
        }

        .slide.selected {
            border: 2px solid #4285f4;
        }

        .slide:focus {
            outline: none;
        }

        .slide:focus-visible {
            outline: 1px solid #4285f4;
        }

        model-viewer {
            background-color: #eee;
            overflow-x: hidden;
        }
    </style>
</head>

<body>
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <div class="container">
        <div class="model-box">
            <model-viewer id="dimension-demo" ar ar-modes="webxr scene-viewer quick-look" ar-scale="fixed"
                camera-orbit="-30deg auto auto" max-camera-orbit="auto 100deg auto" shadow-intensity="1"
                shadow-softness="1" camera-controls touch-action="pan-y" interpolation-decay="200"
                interaction-prompt="none" src="{{ asset('images/3d/chair.glb') }}"
                poster="{{ asset('images/3d/thumbs/chair.jpg') }}" ar-placement="floor" alt="A 3D model">
                <button slot="ar-button" id="ar-button">
                    View in your space
                </button>

                <div id="ar-prompt">
                    <img src="{{ asset('images/assets/banner-bed.jpg') }}">
                </div>

                <button id="ar-failure">
                    AR is not tracking!
                </button>

                <div class="slider" id="slider">
                    <div class="slides">
                        <button class="slide selected" onclick="switchSrc(this, 'chair')"
                            style="background-image: url('{{ asset('images/assets/deals-table.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                        </button>
                        <button class="slide" onclick="switchSrc(this, 'office_chair')"
                            style="background-image: url('{{ asset('images/assets/banner-bed.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                        </button>
                        <button class="slide" onclick="switchSrc(this, 'FuturisticBuildings')"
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
            <br>
            <label for="show-dimensions">Show Dimensions:</label>
            <input id="show-dimensions" type="checkbox" checked="true"><br>
            <label for='camera-orbit-toggle'>Camera Orbit:</label>
            <input id="camera-orbit-toggle" type="checkbox"><br>
            <label for="toggle-slider">Hide Slider</label>
            <input type="checkbox" id="toggle-slider"><br>
            <label for="neutral-lighting">Neutral Lighting:</label>
            <input type="checkbox" id="neutral-lighting" checked>


            <div id="shadow-controls">
                <label for="shadow-intensity">Shadow Intensity: <span id="intensity-value">1</span></label>
                <input type="range" id="shadow-intensity" min="0" max="10" step="0.1"
                    value="1">
                <br>
                <label for="shadow-softness">Shadow Softness: <span id="softness-value">1</span></label>
                <input type="range" id="shadow-softness" min="0" max="10" step="0.1"
                    value="1">
            </div>

            <div>Width (cm): <input id="width" value="100" size="3" class="number"></div>
            <div>Height (cm): <input id="height" value="100" size="3" class="number"></div>
            <div>Length (cm): <input id="length" value="100" size="3" class="number"></div>
            <button id="frame">Update Framing</button>
        </div>
    </div>
    <script type="module">
        const modelViewer = document.querySelector('#dimension-demo');
        const checkbox = document.querySelector('#show-dimensions');
        const widthInput = document.querySelector('#width');
        const heightInput = document.querySelector('#height');
        const lengthInput = document.querySelector('#length');
        const frame = document.querySelector('#frame');

        const dimElements = [...modelViewer.querySelectorAll('button'), modelViewer.querySelector('#dimLines')];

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

        // update svg
        function drawLine(svgLine, dotHotspot1, dotHotspot2, dimensionHotspot) {
            if (dotHotspot1 && dotHotspot2) {
                svgLine.setAttribute('x1', dotHotspot1.canvasPosition.x);
                svgLine.setAttribute('y1', dotHotspot1.canvasPosition.y);
                svgLine.setAttribute('x2', dotHotspot2.canvasPosition.x);
                svgLine.setAttribute('y2', dotHotspot2.canvasPosition.y);

                // use provided optional hotspot to tie visibility of this svg line to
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
                'hotspot-dot-X+Y-Z')); // always visible
            drawLine(dimLines[3], modelViewer.queryHotspot('hotspot-dot-X+Y-Z'), modelViewer.queryHotspot(
                'hotspot-dot-X-Y-Z'), modelViewer.queryHotspot('hotspot-dim-X-Z'));
            drawLine(dimLines[4], modelViewer.queryHotspot('hotspot-dot-X-Y-Z'), modelViewer.queryHotspot(
                'hotspot-dot-X-Y+Z'), modelViewer.queryHotspot('hotspot-dim-X-Y'));
        };

        let baseSize = null;
        let baseCenter = null;

        const updateScale = () => {
            const width = parseFloat(widthInput.value);
            const height = parseFloat(heightInput.value);
            const length = parseFloat(lengthInput.value);

            // Convert cm to meters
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

            // Convert cm to meters for positions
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

        widthInput.addEventListener('input', updateScale);
        heightInput.addEventListener('input', updateScale);
        lengthInput.addEventListener('input', updateScale);

        modelViewer.addEventListener('load', () => {
            baseCenter = modelViewer.getBoundingBoxCenter();
            baseSize = modelViewer.getDimensions();
            // Set inputs to baseSize in cm (accurate to model's real-world scale)
            widthInput.value = (baseSize.x * 100).toFixed(0);
            heightInput.value = (baseSize.y * 100).toFixed(0);
            lengthInput.value = (baseSize.z * 100).toFixed(0);
            updateScale();
            modelViewer.addEventListener('camera-change', renderSVG);
        });
    </script>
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
            }
        };

        window.switchSrc = (element, name) => {
            modelViewer.src = models[name].src;
            modelViewer.poster = models[name].poster;
            const slides = document.querySelectorAll(".slide");
            slides.forEach((el) => {
                el.classList.remove("selected");
            });
            element.classList.add("selected");
        };

        document.querySelector(".slider").addEventListener('beforexrselect', (ev) => {
            // Keep slider interactions from affecting the XR scene.
            ev.preventDefault();
        });


        // MODEL VIEWER ORBIT CYCLE
        (() => {
            const modelViewer = document.querySelector('#dimension-demo');
            const toggle = document.querySelector('#camera-orbit-toggle');
            if (!modelViewer || !toggle) return;

            let orbitInterval = null;
            let orbitIndex = 0; // track current orbit step

            const orbitCycle = [
                '45deg 55deg 4m',
                '-60deg 110deg 2m',
                modelViewer.getAttribute('camera-orbit')
            ];

            function startOrbitCycle() {
                if (orbitInterval) return; // already running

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

            // Checkbox listener
            toggle.addEventListener('change', () => {
                if (toggle.checked) {
                    startOrbitCycle();
                } else {
                    stopOrbitCycle();
                }
            });

            // Optional: start automatically if checkbox is pre-checked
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
        const slider = document.getElementById('slider');
        const arBtn = document.getElementById('ar-button');

        toggleSlider.addEventListener('change', () => {
            if (toggleSlider.checked) {
                slider.style.display = 'none'; // hide slider
                arBtn.style.display = 'none'; // hide AR button
            } else {
                slider.style.display = 'block'; // show slider
                arBtn.style.display = 'block'; // show AR button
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
                // If checked → neutral (no environment), else → default/legacy environment
                modelViewer.environmentImage = checkbox.checked ? '' : 'legacy';
            });
        })();
    </script>
</body>

</html>
