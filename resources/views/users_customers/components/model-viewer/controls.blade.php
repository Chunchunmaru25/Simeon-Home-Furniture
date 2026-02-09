<link rel="stylesheet" href="{{ asset('css\ArModel\mobile-model-view.css') }}">
<div id="controls" class="dim glass">
    <div class="control-item">
        <span class="label">Selected Material:</span>
        <select id="materialSelect"></select>
        <button type="button" class="reset-btn" aria-label="Reset">
            <svg viewBox="0 0 15 15" width="14" height="14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                    fill="currentColor" />
            </svg>
        </button>
        <img class="question-mark forLength" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
            alt="question mark">
        <div class="info hidden">
            Select Material to customize.
        </div>
    </div>

    <div class="control-item">
        <span class="label">Base Color:</span>
        <input type="color" id="baseColor">
        <button type="button" class="reset-btn" aria-label="Reset">
            <svg viewBox="0 0 15 15" width="14" height="14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                    fill="currentColor" />
            </svg>
        </button>
        <img class="question-mark forBaseColor" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
            alt="question mark">
        <div class="info hidden">
            Select Base Color to customize.
        </div>
    </div>

    <div class="control-item">
        <span class="label">Base Color Texture</span>
        <div class="texture-picker">
            <label style="display: none" class="badge environment-upload-badge">
                Upload <span><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                <button class="upload-texture" title="Upload Custom Texture"></button>
                <input type="file" id="textureUpload" accept="image/*" style="display: none;">
            </label>
        </div>
        <button type="button" class="reset-btn" aria-label="Reset">
            <svg viewBox="0 0 15 15" width="14" height="14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                    fill="currentColor" />
            </svg>
        </button>
        <img class="question-mark forTexture" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
            alt="question mark">
        <div class="info hidden">
            Select Base Color to customize.
        </div>
    </div>

    <div class="control-item">
        <span class="label">Metallic:</span>
        <div class="number-wrapper">
            <input id="metallic-input" value="1" size="3" class="number">
            <div class="number-buttons">
                <button class="btn-up" type="button">▲</button>
                <button class="btn-down" type="button">▼</button>
            </div>
        </div>
        <input type="range" id="metallic" min="0" max="1" step="0.01">
        <button type="button" class="reset-btn" aria-label="Reset">
            <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                    fill="currentColor" />
            </svg>
        </button>
        <img class="question-mark forMetallic" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
            alt="question mark">
        <div class="info hidden">
            Set the metallic property of the material.
        </div>
    </div>

    <div class="control-item">
        <span class="label">Roughness:</span>
        <div class="number-wrapper">
            <input id="roughness-input" value="1" size="3" class="number">
            <div class="number-buttons">
                <button class="btn-up" type="button">▲</button>
                <button class="btn-down" type="button">▼</button>
            </div>
        </div>
        <input type="range" id="roughness" min="0" max="1" step="0.01">
        <button type="button" class="reset-btn" aria-label="Reset">
            <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                    fill="currentColor" />
            </svg>
        </button>
        <img class="question-mark forRoughness" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
            alt="question mark">
        <div class="info hidden">
            Set the roughness property of the material.
        </div>
    </div>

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

    {{-- HOTSPOT --}}
    <div class="control-item">
        <span class="label">Hotspot:</span>
        <input type="checkbox" id="hotspotCheckbox" checked>
        <img class="question-mark forNeutralLighting" src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}"
            alt="question mark">
        <div class="info hidden">
            Enable Hotspot.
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
        <input type="range" id="shadow-intensity" min="0" max="10" step="0.1" value="1">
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
        <input type="range" id="shadow-softness" min="0" max="10" step="0.1" value="1">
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
            <input id="width" size="3" class="number">
            <div class="number-buttons">
                <button class="btn-up" type="button">▲</button>
                <button class="btn-down" type="button">▼</button>
            </div>
        </div>
        <input type="range" id="width-slider" min="10" max="500" step="1">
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
            <input id="height" size="3" class="number">
            <div class="number-buttons">
                <button class="btn-up" type="button">▲</button>
                <button class="btn-down" type="button">▼</button>
            </div>
        </div>
        <input type="range" id="height-slider" min="10" max="500" step="1">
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
            <input id="length" size="3" class="number">
            <div class="number-buttons">
                <button class="btn-up" type="button">▲</button>
                <button class="btn-down" type="button">▼</button>
            </div>
        </div>
        <input type="range" id="length-slider" min="10" max="500" step="1">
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

</div>
