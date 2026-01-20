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
