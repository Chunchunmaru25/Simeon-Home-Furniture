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
            src="{{ asset('images/3d/Lshape-sofa.glb') }}" ar-placement="floor" alt="A 3D model">
            <button slot="ar-button" id="ar-button" style="background-image: url('{{ asset('images/gif/eye.gif') }}');">
                View in your space
            </button>

            <script>
                //MODELS
                const models = {
                    chair: {
                        src: "{{ asset('images/3d/Lshape-sofa.glb') }}",
                        poster: "{{ asset('images/3d/thumbs/chair.jpg') }}"
                    },
                    office_chair: {
                        src: "{{ asset('images/3d/rectangle-sofa.glb') }}",
                        poster: "{{ asset('images/3d/thumbs/office_chair.jpg') }}"
                    },
                    FuturisticBuildings: {
                        src: "{{ asset('images/3d/modern_table.glb') }}",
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
            <div class="number-wrapper">
                <input id="shadow-intensity-input" value="1" size="3" class="number">
                <div class="number-buttons">
                    <button class="btn-up" type="button">▲</button>
                    <button class="btn-down" type="button">▼</button>
                </div>
            </div>
            <input type="range" id="shadow-intensity" min="0" max="10" step="0.1"
                value="1">
            <button type="button" class="reset-btn" aria-label="Reset">
                <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                        fill="currentColor" />
                </svg>
            </button>
            <img class="question-mark forShadowIntensity" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Adjust the intensity of the shadows cast by the model.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Shadow Softness: <!--<span id="softness-value">1</span>--></span>
            <div class="number-wrapper">
                <input id="shadow-softness-input" value="1" size="3" class="number">
                <div class="number-buttons">
                    <button class="btn-up" type="button">▲</button>
                    <button class="btn-down" type="button">▼</button>
                </div>
            </div>
            <input type="range" id="shadow-softness" min="0" max="10" step="0.1"
                value="1">
            <button type="button" class="reset-btn" aria-label="Reset">
                <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                        fill="currentColor" />
                </svg>
            </button>
            <img class="question-mark forShadowSoftness" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Adjust the softness of the shadows cast by the model.
            </div>
        </div>

        {{-- DIMENSION CONTROLS --}}
        <div class="control-item">
            <span class="label">Width (cm):</span>
            <div class="number-wrapper">
                <input id="width" value="100" size="3" class="number">
                <div class="number-buttons">
                    <button class="btn-up" type="button">▲</button>
                    <button class="btn-down" type="button">▼</button>
                </div>
            </div>
            <input type="range" id="width-slider" min="10" max="500" step="1" value="100">
            <button type="button" class="reset-btn" aria-label="Reset">
                <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                        fill="currentColor" />
                </svg>
            </button>
            <img class="question-mark forWidth" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the width of the model in centimeters.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Height (cm):</span>
            <div class="number-wrapper">
                <input id="height" value="100" size="3" class="number">
                <div class="number-buttons">
                    <button class="btn-up" type="button">▲</button>
                    <button class="btn-down" type="button">▼</button>
                </div>
            </div>
            <input type="range" id="height-slider" min="10" max="500" step="1" value="100">
            <button type="button" class="reset-btn" aria-label="Reset">
                <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                        fill="currentColor" />
                </svg>
            </button>
            <img class="question-mark forHeight" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the height of the model in centimeters.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Length (cm):</span>
            <div class="number-wrapper">
                <input id="length" value="100" size="3" class="number">
                <div class="number-buttons">
                    <button class="btn-up" type="button">▲</button>
                    <button class="btn-down" type="button">▼</button>
                </div>
            </div>
            <input type="range" id="length-slider" min="10" max="500" step="1" value="100">
            <button type="button" class="reset-btn" aria-label="Reset">
                <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                        fill="currentColor" />
                </svg>
            </button>
            <img class="question-mark forLength" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the length of the model in centimeters.
            </div>
        </div>

        {{-- ENVIRONMENT CONTROLS --}}
        <div class="control-item">
            <span class="label">Environment Image:</span>
            <select id="environment-select">
                <option value="">None</option>
                <option value="{{ asset('images/hdr/empty_play_room_2k.hdr') }}">Play Room</option>
                <option value="{{ asset('images/hdr/small_empty_room_3_2k.hdr') }}">Small Room</option>
                <option value="{{ asset('images/hdr/warm_reception_dinner_1k.hdr') }}">Warm Reception Dinner</option>
            </select>
            <label class="badge environment-upload-badge">
                HDR <span><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M12 15L12 2M12 2L15 5.5M12 2L9 5.5" stroke="#1C274C" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                            <path
                                d="M8 22.0002H16C18.8284 22.0002 20.2426 22.0002 21.1213 21.1215C22 20.2429 22 18.8286 22 16.0002V15.0002C22 12.1718 22 10.7576 21.1213 9.8789C20.3529 9.11051 19.175 9.01406 17 9.00195M7 9.00195C4.82497 9.01406 3.64706 9.11051 2.87868 9.87889C2 10.7576 2 12.1718 2 15.0002L2 16.0002C2 18.8286 2 20.2429 2.87868 21.1215C3.17848 21.4213 3.54062 21.6188 4 21.749"
                                stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"></path>
                        </g>
                    </svg></span>
                <input type="file" id="env-upload" accept=".hdr,.exr,image/*" hidden>
            </label>
            <img class="question-mark forLength" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Select or upload an environment image to light the model.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Exposure:</span>
            <div class="number-wrapper">
                <input id="exposure-input" value="2" size="3" step="0.1" class="number">
                <div class="number-buttons">
                    <button class="btn-up" type="button">▲</button>
                    <button class="btn-down" type="button">▼</button>
                </div>
            </div>
            <input type="range" id="exposure-range" min="0" max="5" step="0.1" value="2">
            <button type="button" class="reset-btn" aria-label="Reset">
                <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                        fill="currentColor" />
                </svg>
            </button>
            <img class="question-mark forLength" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the exposure of the model.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Use Environment as Skybox:</span>
            <input type="checkbox" id="skybox-toggle">
            <img class="question-mark forLength" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the environment as the skybox.
            </div>
        </div>

        <div class="control-item hidden" id="ground-skybox-control">
            <span class="label">Ground-projected Skybox:</span>
            <input type="checkbox" id="ground-skybox-toggle">
            <img class="question-mark forground-skybox" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the environment to Ground-projected Skybox.
            </div>
        </div>

        <div class="control-item">
            <span class="label">Factor</span>
            <input type="color" id="baseColorFactor" value="#ffffff">
            <button type="button" class="reset-btn" aria-label="Reset">
                <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                        fill="currentColor" />
                </svg>
            </button>
            <img class="question-mark forFactor" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the Color
            </div>
        </div>

        <div class="control-item">
            <span class="label">Texture:</span>
            <div class="texture-slot" id="baseColorSlot"></div>
            <div class="texture-picker">
                <img style="width: 40px; height: 40px;" src="{{ asset('images/texture/leather-blue.jpg!w700wp') }}"
                    data-texture="{{ asset('images/texture/leather-blue.jpg!w700wp') }}">
                <img style="width: 40px; height: 40px;" src="{{ asset('images/texture/silk_ref.webp') }}"
                    data-texture="{{ asset('images/texture/silk_ref.webp') }}">
                <div class="empty-texture" data-texture="none"></div>
            </div>
            <button type="button" class="reset-btn" aria-label="Reset">
                <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                        fill="currentColor" />
                </svg>
            </button>
            <img class="question-mark forTexture" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
                alt="question mark">
            <div class="info hidden">
                Set the Texture
            </div>
        </div>

        <div class="control-item full-width" style="justify-content: space-around;">
            <button id="frame" class="frame btn-primary">Update</button>
            <button id="reset" class="frame btn-warning">Reset</button>
        </div>
    </div>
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

        renderSVG();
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
    // FACTOR AND TEXTURE CONTROLS
    // ===========================================
    let selectedBaseColor = '#ffffff'; // Default to white
    let selectedTexture = 'none'; // Default to no texture
    let originalBaseColors = [];
    let originalTextures = [];

    // Helper: Convert hex to RGBA
    function hexToRgba(hex) {
        const r = parseInt(hex.slice(1, 3), 16) / 255;
        const g = parseInt(hex.slice(3, 5), 16) / 255;
        const b = parseInt(hex.slice(5, 7), 16) / 255;
        return [r, g, b, 1.0];
    }

    // Apply base color (live)
    function applyBaseColor(colorHex) {
        if (!modelViewer.model) return;
        const rgba = hexToRgba(colorHex);
        modelViewer.model.materials.forEach((material) => {
            if (material.pbrMetallicRoughness) {
                material.pbrMetallicRoughness.baseColorFactor = rgba;
            } else {
                console.warn('Material lacks PBR properties for base color.');
            }
        });
    }

    // Apply texture (on click)
    function applyTexture(textureUrl) {
        if (!modelViewer.model) return;
        modelViewer.model.materials.forEach((material) => {
            if (material.pbrMetallicRoughness) {
                material.pbrMetallicRoughness.baseColorTexture = textureUrl === 'none' ? null : modelViewer
                    .createTexture(textureUrl);
            } else {
                console.warn('Material lacks PBR properties for texture.');
            }
        });
    }

    // Reset base color
    function resetBaseColor() {
        if (!modelViewer.model) return;
        modelViewer.model.materials.forEach((material, index) => {
            if (originalBaseColors[index] && material.pbrMetallicRoughness) {
                material.pbrMetallicRoughness.baseColorFactor = originalBaseColors[index];
            }
        });
        selectedBaseColor = '#ffffff';
        baseColorFactorInput.value = selectedBaseColor;
    }

    // Reset texture
    // Reset texture
    function resetTexture() {
        if (!modelViewer.model) return;
        modelViewer.model.materials.forEach((material, index) => {
            if (originalTextures[index] !== undefined && material.pbrMetallicRoughness) {
                material.pbrMetallicRoughness.baseColorTexture = originalTextures[index];
            }
        });
        selectedTexture = 'none';
        updateTextureSlot();
    }

    // Update texture slot preview
    function updateTextureSlot() {
        if (selectedTexture === 'none') {
            textureSlot.style.backgroundImage = 'none';
            textureSlot.textContent = 'None';
        } else {
            textureSlot.style.backgroundImage = `url(${selectedTexture})`;
            textureSlot.textContent = '';
        }
    }

    // Factor: Apply color immediately on input
    baseColorFactorInput.addEventListener('input', (event) => {
        selectedBaseColor = event.target.value;
        applyBaseColor(selectedBaseColor);
    });

    // Texture: Apply texture immediately on click
    texturePicker.addEventListener('click', (event) => {
        const target = event.target;
        if (target.tagName === 'IMG' || target.classList.contains('empty-texture')) {
            selectedTexture = target.dataset.texture || 'none';
            applyTexture(selectedTexture);
            updateTextureSlot();
        }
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

<script src="{{ asset('js/ArModel.js') }}"></script>
