@extends('users_admin.dashboard_main')

@section('breadcrumb')
    {{-- EDITABLE --}}
    <a href="#">Dashboard->allproducts</a>
@endsection

@section('header-search')
    {{-- AS IS --}}
    @include('users_admin/components/header-search')
@endsection

@section('sidebar-links')
    {{-- AS IS --}}
    @include('users_admin/components/sidebar-link')
@endsection

@section('profile-dropdown')
    {{-- AS IS --}}
    @include('users_admin/components/profiledropdown')
@endsection

@section('card-container')
    {{-- EDITABLE --}}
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
    if (!$existModelFolder) {
        dd('Model Folder does not exist', $Modelfolder);
    }
    $ModelFile = collect(Storage::disk('public')->files($Modelfolder))
        ->filter(fn($file) => preg_match('/\.(glb)$/i', $file))
        ->first();
    
    $ModelFileUrl = asset('storage/' . $ModelFile);
    
    $productDetails = \App\Models\Product::where('product_id', $product_id)->first();
    $HasModel = true;
    if ($productDetails->HasModel <= 0 || $productDetails->HasModel === null) {
        $HasModel = false;
    } else {
        $HasModel = true;
    }
    
    $hotspotsJsonPath = public_path('data/hotspot/hotspot.json');
    $hotspots = [];
    if (File::exists($hotspotsJsonPath)) {
        $allHotspots = json_decode(File::get($hotspotsJsonPath), true) ?? [];
        $hotspots = array_filter($allHotspots, fn($h) => $h['product_id'] === $product_id);
    }
    
    // Get all request parameters
    $allParams = request()->all();
    
    // Extract product_id and cart_number
    $productId = $allParams['product_id'] ?? null;
    $cartNumber = $allParams['cart_number'] ?? null;
    
    // Extract dimensions
    $width = $allParams['width'] ?? null;
    $length = $allParams['length'] ?? null;
    $height = $allParams['height'] ?? null;
    
    // Extract materials array
    $materials = $allParams['materials'] ?? [];
    
    // Ensure materials is an array and reindex if needed
    if (is_array($materials)) {
        $materials = array_values($materials); // Reindex starting from 0
    } else {
        $materials = [];
    }
    
    // // Optional: Print for debugging (remove in production)
    // echo '<pre>';
    // print_r(['width' => $width, 'length' => $length, 'height' => $height, 'materials' => $materials]);
    // echo '</pre>';
    
    ?>
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/ARModel.css') }}">
    <div class="model-view-container">
        <div class="model-box">
            <style>
                .hotspot {
                    display: block;
                    width: 20px;
                    height: 20px;
                    border-radius: 10px;
                    border: none;
                    background-color: blue;
                    box-sizing: border-box;
                    pointer-events: none;
                }

                .hotspot[slot="hotspot-hand"] {
                    --min-hotspot-opacity: 0;
                    background-color: red;
                }

                .hotspot[slot="hotspot-foot"]:not([data-visible]) {
                    background-color: transparent;
                    border: 3px solid blue;
                }

                .annotation {
                    background-color: #888888;
                    position: absolute;
                    transform: translate(10px, 10px);
                    border-radius: 10px;
                    padding: 10px;
                }
            </style>
            <model-viewer id="dimension-demo" loading="eager" ar ar-modes="webxr scene-viewer quick-look" ar-scale="fixed"
                camera-orbit="-30deg auto auto" max-camera-orbit="auto 100deg 20m" shadow-intensity="1" shadow-softness="1"
                camera-controls touch-action="pan-y" interpolation-decay="200" interaction-prompt="none"
                src="{{ asset($ModelFileUrl) }}" ar-placement="floor" alt="A 3D model">
                <button slot="ar-button" id="ar-button" style="background-image: url('{{ asset('images/gif/eye.gif') }}');">
                    View in your space
                </button>

                @foreach ($hotspots as $hotspot)
                    <button id="hostspotDisplay" class="hotspot" slot="hotspot-{{ $hotspot['label'] }}"
                        data-position="{{ $hotspot['x'] }} {{ $hotspot['y'] }} {{ $hotspot['z'] }}" data-normal="0 0 1">
                        <div class="annotation">{{ $hotspot['label'] }}</div>
                    </button>
                @endforeach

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
        <div class="controlsToggle"
            style="width: 40px; height: 40px; position: absolute; top: 15px; right: 15px; cursor: pointer;">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M9 12C9 12.5523 8.55228 13 8 13C7.44772 13 7 12.5523 7 12C7 11.4477 7.44772 11 8 11C8.55228 11 9 11.4477 9 12Z"
                        fill="#1C274C"></path>
                    <path
                        d="M13 12C13 12.5523 12.5523 13 12 13C11.4477 13 11 12.5523 11 12C11 11.4477 11.4477 11 12 11C12.5523 11 13 11.4477 13 12Z"
                        fill="#1C274C"></path>
                    <path
                        d="M16 13C16.5523 13 17 12.5523 17 12C17 11.4477 16.5523 11 16 11C15.4477 11 15 11.4477 15 12C15 12.5523 15.4477 13 16 13Z"
                        fill="#1C274C"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M12 1.25C6.06294 1.25 1.25 6.06294 1.25 12C1.25 17.9371 6.06294 22.75 12 22.75C17.9371 22.75 22.75 17.9371 22.75 12C22.75 6.06294 17.9371 1.25 12 1.25ZM2.75 12C2.75 6.89137 6.89137 2.75 12 2.75C17.1086 2.75 21.25 6.89137 21.25 12C21.25 17.1086 17.1086 21.25 12 21.25C6.89137 21.25 2.75 17.1086 2.75 12Z"
                        fill="#1C274C"></path>
                </g>
            </svg>
        </div>

        <div class="controlsViewer">
            <div class="controlsHeader">
                THIS IS HEADER
                <div class="controlsHeaderClose">
                    <span>&#10007;</span>
                </div>
            </div>

            <div class="controlsContent">
                <link rel="stylesheet" href="{{ asset('css\ArModel\mobile-model-view.css') }}">
                <div id="controls" class="dim glass">
                    <div class="control-item">
                        <span class="label">Selected Material:</span>
                        <select id="materialSelect"></select>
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
                            Select Material to customize.
                        </div>
                    </div>

                    <div class="control-item">
                        <span class="label">Base Color:</span>
                        <input type="color" id="baseColor">
                        <button type="button" class="reset-btn" aria-label="Reset">
                            <svg viewBox="0 0 15 15" width="14" height="14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M4.85355 2.14645C5.04882 2.34171 5.04882 2.65829 4.85355 2.85355L3.70711 4H9C11.4853 4 13.5 6.01472 13.5 8.5C13.5 10.9853 11.4853 13 9 13H5C4.72386 13 4.5 12.7761 4.5 12.5C4.5 12.2239 4.72386 12 5 12H9C10.933 12 12.5 10.433 12.5 8.5C12.5 6.567 10.933 5 9 5H3.70711L4.85355 6.14645C5.04882 6.34171 5.04882 6.65829 4.85355 6.85355C4.65829 7.04882 4.34171 7.04882 4.14645 6.85355L2.14645 4.85355C1.95118 4.65829 1.95118 4.34171 2.14645 4.14645L4.14645 2.14645C4.34171 1.95118 4.65829 1.95118 4.85355 2.14645Z"
                                    fill="currentColor" />
                            </svg>
                        </button>
                        <img class="question-mark forBaseColor"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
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
                                            <path d="M12 15L12 2M12 2L15 5.5M12 2L9 5.5" stroke="#1C274C"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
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
                        <img class="question-mark forMetallic"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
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
                        <img class="question-mark forRoughness"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
                        <div class="info hidden">
                            Set the roughness property of the material.
                        </div>
                    </div>

                    {{-- SHOW DIMENSIONS --}}
                    <div class="control-item">
                        <span class="label">Show Dimensions:</span>
                        <input id="show-dimensions" type="checkbox" checked="true">
                        <img class="question-mark forDimension"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
                        <div class="info hidden">
                            Show or hide the dimensions of the model.
                        </div>
                    </div>

                    {{-- CAMERA ORBIT --}}
                    <div class="control-item">
                        <span class="label">Camera Orbit:</span>
                        <input id="camera-orbit-toggle" type="checkbox" checked="true">
                        <img class="question-mark forCameraOrbit"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
                        <div class="info hidden">
                            Enable or disable automatic camera orbiting around the model.
                        </div>
                    </div>

                    {{-- TOGGLE SLIDER --}}
                    <div class="control-item">
                        <span class="label">Show Buttons</span>
                        <input type="checkbox" id="toggle-slider" checked="true">
                        <img class="question-mark forHideSlider"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
                        <div class="info hidden">
                            Toggle the visibility of the model selection slider and AR button.
                        </div>
                    </div>

                    {{-- NEUTRAL LIGHTING --}}
                    <div class="control-item">
                        <span class="label">Neutral Lighting:</span>
                        <input type="checkbox" id="neutral-lighting" checked>
                        <img class="question-mark forNeutralLighting"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
                        <div class="info hidden">
                            Enable neutral lighting without environment reflections.
                        </div>
                    </div>

                    {{-- HOTSPOT --}}
                    <div class="control-item">
                        <span class="label">Hotspot:</span>
                        <input type="checkbox" id="hotspotCheckbox">
                        <img class="question-mark forNeutralLighting"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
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
                        <img class="question-mark forShadowIntensity"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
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
                        <img class="question-mark forShadowSoftness"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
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
                            <option value="{{ asset('images/hdr/warm_reception_dinner_1k.hdr') }}">Warm Reception Dinner
                            </option>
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
                        <input type="range" id="exposure-range" min="0" max="5" step="0.1"
                            value="2">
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
                        <img class="question-mark forground-skybox"
                            src="{{ asset('images/svg/questionMarkblack.svg') ?? '' }}" alt="question mark">
                        <div class="info hidden">
                            Set the environment to Ground-projected Skybox.
                        </div>
                    </div>

                </div>

            </div>

            <div class="controlsFooter">
                <div class="control-item full-width" style="justify-content: space-around;">
                    <button id="frame" class="frame btn-primary">Update</button>
                    <button id="reset" class="frame btn-warning">Reset</button>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/ArModel.js') }}"></script>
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

            // Apply dimensions from request data (override defaults if present)
            if (dimensionsData.width) {
                widthInput.value = dimensionsData.width;
                widthSlider.value = dimensionsData.width;
            }
            if (dimensionsData.length) {
                lengthInput.value = dimensionsData.length;
                lengthSlider.value = dimensionsData.length;
            }
            if (dimensionsData.height) {
                heightInput.value = dimensionsData.height;
                heightSlider.value = dimensionsData.height;
            }

            // Update scale with applied dimensions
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
    <script>
        const materialsData = @json($materials);
        const dimensionsData = {
            width: @json($width),
            length: @json($length),
            height: @json($height),
        };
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

        const metallicNumberInput = document.getElementById('metallic-input');
        const roughnessNumberInput = document.getElementById('roughness-input');

        const resetBtns = document.querySelectorAll('.reset-btn');
        const resetAll = document.querySelector('#reset');

        let materials = [];
        let activeMaterial = null;
        let originalValues = {}; // Store original values per material index

        const textureLibrary = {
            frame: [{
                    thumb: "{{ asset('images/texture/oak.png') }}",
                    texture: "{{ asset('images/texture/oak.png') }}",
                    title: "oak"
                },
                {
                    thumb: "{{ asset('images/texture/mahogany_lumber.png') }}",
                    texture: "{{ asset('images/texture/mahogany_lumber.png') }}",
                    title: "mahogany_lumber"
                },
                {
                    thumb: "{{ asset('images/texture/walnut.png') }}",
                    texture: "{{ asset('images/texture/walnut.png') }}",
                    title: "walnut"
                },
                {
                    thumb: "{{ asset('images/texture/steel.png') }}",
                    texture: "{{ asset('images/texture/steel.png') }}",
                    title: "steel"
                },
                {
                    thumb: "{{ asset('images/texture/plywood.png') }}",
                    texture: "{{ asset('images/texture/plywood.png') }}",
                    title: "plywood"
                },
            ],
            legs: [{
                    thumb: "{{ asset('images/texture/oak.png') }}",
                    texture: "{{ asset('images/texture/oak.png') }}",
                    title: "oak"
                },
                {
                    thumb: "{{ asset('images/texture/walnut.png') }}",
                    texture: "{{ asset('images/texture/walnut.png') }}",
                    title: "walnut"
                },
                {
                    thumb: "{{ asset('images/texture/steel.png') }}",
                    texture: "{{ asset('images/texture/steel.png') }}",
                    title: "steel"
                },
                {
                    thumb: "{{ asset('images/texture/mahogany_lumber.png') }}",
                    texture: "{{ asset('images/texture/mahogany_lumber.png') }}",
                    title: "mahogany_lumber"
                },
                {
                    thumb: "{{ asset('images/texture/wood.png') }}",
                    texture: "{{ asset('images/texture/wood.png') }}",
                    title: "wood"
                }
            ],
            seat_cushion: [{
                    thumb: "{{ asset('images/texture/velvet.png') }}",
                    texture: "{{ asset('images/texture/velvet.png') }}",
                    title: "velvet"
                },
                {
                    thumb: "{{ asset('images/texture/leather.jpg') }}",
                    texture: "{{ asset('images/texture/leather.jpg') }}",
                    title: "leather"
                },
                {
                    thumb: "{{ asset('images/texture/faux_leather.jpg') }}",
                    texture: "{{ asset('images/texture/faux_leather.jpg') }}",
                    title: "faux_leather"
                },
                {
                    thumb: "{{ asset('images/texture/bonded_leather.png') }}",
                    texture: "{{ asset('images/texture/bonded_leather.png') }}",
                    title: "bonded_leather"
                },
                {
                    thumb: "{{ asset('images/texture/linen.png') }}",
                    texture: "{{ asset('images/texture/linen.png') }}",
                    title: "linen"
                },
                {
                    thumb: "{{ asset('images/texture/polyester.png') }}",
                    texture: "{{ asset('images/texture/polyester.png') }}",
                    title: "polyester"
                }
            ],
            back_cushion: [{
                    thumb: "{{ asset('images/texture/velvet.png') }}",
                    texture: "{{ asset('images/texture/velvet.png') }}",
                    title: "velvet"
                },
                {
                    thumb: "{{ asset('images/texture/leather.jpg') }}",
                    texture: "{{ asset('images/texture/leather.jpg') }}",
                    title: "leather"
                },
                {
                    thumb: "{{ asset('images/texture/linen.png') }}",
                    texture: "{{ asset('images/texture/linen.png') }}",
                    title: "linen"
                },
                {
                    thumb: "{{ asset('images/texture/bonded_leather.png') }}",
                    texture: "{{ asset('images/texture/bonded_leather.png') }}",
                    title: "bonded_leather"
                },
                {
                    thumb: "{{ asset('images/texture/faux_leather.jpg') }}",
                    texture: "{{ asset('images/texture/faux_leather.jpg') }}",
                    title: "faux_leather"
                },
            ],
            arm_rest: [{
                    thumb: "{{ asset('images/texture/velvet.png') }}",
                    texture: "{{ asset('images/texture/velvet.png') }}",
                    title: "velvet"
                },
                {
                    thumb: "{{ asset('images/texture/leather.jpg') }}",
                    texture: "{{ asset('images/texture/leather.jpg') }}",
                    title: "leather"
                },
                {
                    thumb: "{{ asset('images/texture/wood.png') }}",
                    texture: "{{ asset('images/texture/wood.png') }}",
                    title: "wood"
                },
                {
                    thumb: "{{ asset('images/texture/bonded_leather.png') }}",
                    texture: "{{ asset('images/texture/bonded_leather.png') }}",
                    title: "bonded_leather"
                },
                {
                    thumb: "{{ asset('images/texture/faux_leather.jpg') }}",
                    texture: "{{ asset('images/texture/faux_leather.jpg') }}",
                    title: "faux_leather"
                },
            ],
            support: [{
                    thumb: "{{ asset('images/texture/pine.png') }}",
                    texture: "{{ asset('images/texture/pine.png') }}",
                    title: "pine"
                },
                {
                    thumb: "{{ asset('images/texture/plywood.png') }}",
                    texture: "{{ asset('images/texture/plywood.png') }}",
                    title: "plywood"
                },
                {
                    thumb: "{{ asset('images/texture/steel.png') }}",
                    texture: "{{ asset('images/texture/steel.png') }}",
                    title: "steel"
                },
                {
                    thumb: "{{ asset('images/texture/metal.png') }}",
                    texture: "{{ asset('images/texture/metal.png') }}",
                    title: "metal"
                }
            ],
            panel: [{
                    thumb: "{{ asset('images/texture/oak.png') }}",
                    texture: "{{ asset('images/texture/oak.png') }}",
                    title: "oak"
                },
                {
                    thumb: "{{ asset('images/texture/mahogany_lumber.png') }}",
                    texture: "{{ asset('images/texture/mahogany_lumber.png') }}",
                    title: "mahogany_lumber"
                },
                {
                    thumb: "{{ asset('images/texture/walnut.png') }}",
                    texture: "{{ asset('images/texture/walnut.png') }}",
                    title: "walnut"
                },
                {
                    thumb: "{{ asset('images/texture/plywood.png') }}",
                    texture: "{{ asset('images/texture/plywood.png') }}",
                    title: "plywood"
                },
                {
                    thumb: "{{ asset('images/texture/laminate.png') }}",
                    texture: "{{ asset('images/texture/laminate.png') }}",
                    title: "laminated"
                },
                {
                    thumb: "{{ asset('images/texture/veneer.png') }}",
                    texture: "{{ asset('images/texture/veneer.png') }}",
                    title: "veneer"
                },
            ]
        };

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

            materialsData.forEach((data, index) => {
                if (materials[index]) {
                    const mat = materials[index];
                    const pbr = mat.pbrMetallicRoughness;

                    // Apply base_color if present
                    if (data.base_color) {
                        const hex = data.base_color;
                        const r = parseInt(hex.substr(1, 2), 16) / 255;
                        const g = parseInt(hex.substr(3, 2), 16) / 255;
                        const b = parseInt(hex.substr(5, 2), 16) / 255;
                        pbr.setBaseColorFactor([r, g, b, 1]);
                    }

                    // Apply metallic if present
                    if (data.metallic !== undefined) {
                        pbr.setMetallicFactor(parseFloat(data.metallic));
                    }

                    // Apply roughness if present
                    if (data.roughness !== undefined) {
                        pbr.setRoughnessFactor(parseFloat(data.roughness));
                    }

                    // Apply texture_path if present and not 'None'
                    if (data.texture_path && data.texture_path !== 'None') {
                        const matName = materials[index].name.toLowerCase();
                        const matchingTex = textureLibrary[matName]?.find(tex => tex.title === data
                            .texture_path);
                        if (matchingTex) {
                            // Use the static texture from the library (e.g., for "oak")
                            modelViewer.createTexture(matchingTex.texture).then(texture => {
                                pbr.baseColorTexture.setTexture(texture);
                            }).catch(error => {
                                console.error('Error loading static texture:', error);
                            });
                        } else {
                            // Use the custom URL
                            modelViewer.createTexture(data.texture_path).then(texture => {
                                pbr.baseColorTexture.setTexture(texture);
                            }).catch(error => {
                                console.error('Error loading texture from request:', error);
                            });
                        }
                    }
                }
            });

            // Select the first material and update UI to reflect applied values
            selectMaterial(0);
        });

        function selectMaterial(index) {
            activeMaterial = materials[index];
            const pbr = activeMaterial.pbrMetallicRoughness;

            const color = pbr.baseColorFactor;
            baseColorInput.value = rgbToHex(color[0], color[1], color[2]);

            metallicInput.value = pbr.metallicFactor;
            roughnessInput.value = pbr.roughnessFactor;

            metallicNumberInput.value = pbr.metallicFactor;
            roughnessNumberInput.value = pbr.roughnessFactor;

            // Update texture picker based on material name (lowercased for matching)
            updateTexturePicker(activeMaterial.name);

            if (pbr.baseColorTexture?.texture?.source?.uri) {
                textureSlot.style.backgroundImage = `url(${pbr.baseColorTexture.texture.source.uri})`;
                baseColorTextureSlot.style.backgroundImage = `url(${pbr.baseColorTexture.texture.source.uri})`;
            } else {
                textureSlot.style.backgroundImage = '';
                baseColorTextureSlot.style.backgroundImage = '';
            }
        }

        function updateTexturePicker(materialName) {
            const texturePicker = document.querySelector('.texture-picker');
            const uploadLabel = texturePicker.querySelector('.environment-upload-badge');

            // Clear existing dynamic textures
            const existingTextures = texturePicker.querySelectorAll('img[data-texture]');
            existingTextures.forEach(img => img.remove());

            const lowerName = (materialName || '').toLowerCase();
            // console.log('Updating textures for material:', lowerName);

            if (textureLibrary[lowerName]) {
                textureLibrary[lowerName].forEach(tex => {
                    const img = document.createElement('img');
                    img.style.width = '30px';
                    img.style.height = '30px';
                    img.src = tex.thumb;
                    img.dataset.texture = tex.texture;
                    img.dataset.title = tex.title; // Add title as data attribute
                    img.title = tex.title;
                    img.addEventListener('click', async () => {
                        await setTextureForMaterial(tex.texture);
                        // Track the selected texture title globally
                        window.selectedTextureTitles = window.selectedTextureTitles || {};
                        window.selectedTextureTitles[materialSelect.value] = tex.title;
                    });
                    texturePicker.appendChild(img);
                });
                // console.log('Injected textures for', lowerName);
            } else {
                // console.log('No textures found for', lowerName);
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
            metallicNumberInput.value = e.target.value;
        });

        roughnessInput.addEventListener('input', e => {
            if (!activeMaterial) return;
            activeMaterial.pbrMetallicRoughness.setRoughnessFactor(e.target.value);
            roughnessNumberInput.value = e.target.value;
        });

        metallicNumberInput.addEventListener('input', e => {
            if (!activeMaterial) return;
            let val = parseFloat(e.target.value);
            if (isNaN(val)) val = 0;
            val = Math.max(0, Math.min(1, val));
            e.target.value = val;
            metallicInput.value = val;
            activeMaterial.pbrMetallicRoughness.setMetallicFactor(val);
        });

        roughnessNumberInput.addEventListener('input', e => {
            if (!activeMaterial) return;
            let val = parseFloat(e.target.value);
            if (isNaN(val)) val = 0;
            val = Math.max(0, Math.min(1, val));
            e.target.value = val;
            roughnessInput.value = val;
            activeMaterial.pbrMetallicRoughness.setRoughnessFactor(val);
        });

        // Button handlers for metallic
        const metallicBtnUp = metallicNumberInput.nextElementSibling.querySelector('.btn-up');
        const metallicBtnDown = metallicNumberInput.nextElementSibling.querySelector('.btn-down');

        metallicBtnUp.addEventListener('click', () => {
            let val = parseFloat(metallicNumberInput.value);
            val = Math.min(1, val + 0.01);
            metallicNumberInput.value = val.toFixed(2);
            metallicInput.value = val;
            activeMaterial.pbrMetallicRoughness.setMetallicFactor(val);
        });

        metallicBtnDown.addEventListener('click', () => {
            let val = parseFloat(metallicNumberInput.value);
            val = Math.max(0, val - 0.01);
            metallicNumberInput.value = val.toFixed(2);
            metallicInput.value = val;
            activeMaterial.pbrMetallicRoughness.setMetallicFactor(val);
        });

        // Button handlers for roughness
        const roughnessBtnUp = roughnessNumberInput.nextElementSibling.querySelector('.btn-up');
        const roughnessBtnDown = roughnessNumberInput.nextElementSibling.querySelector('.btn-down');

        roughnessBtnUp.addEventListener('click', () => {
            let val = parseFloat(roughnessNumberInput.value);
            val = Math.min(1, val + 0.01);
            roughnessNumberInput.value = val.toFixed(2);
            roughnessInput.value = val;
            activeMaterial.pbrMetallicRoughness.setRoughnessFactor(val);
        });

        roughnessBtnDown.addEventListener('click', () => {
            let val = parseFloat(roughnessNumberInput.value);
            val = Math.max(0, val - 0.01);
            roughnessNumberInput.value = val.toFixed(2);
            roughnessInput.value = val;
            activeMaterial.pbrMetallicRoughness.setRoughnessFactor(val);
        });

        // Texture picker events
        // Texture picker events
        document.querySelectorAll('[data-texture]').forEach(el => {
            el.addEventListener('click', async () => {
                await setTextureForMaterial(el.dataset.texture);
                // Track the selected texture title globally
                window.selectedTextureTitles = window.selectedTextureTitles || {};
                window.selectedTextureTitles[materialSelect.value] = el.dataset.title;
            });
        });

        // Upload texture
        document.querySelector('.upload-texture').addEventListener('click', () => {
            textureUpload.click();
        });

        textureUpload.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            if (!allowedTypes.includes(file.type)) {
                alert('Invalid file type. Please upload a PNG, JPG, or JPEG image.');
                e.target.value = '';
                return;
            }


            const maxSize = 5 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('File size too large. Please upload an image smaller than 5MB.');
                e.target.value = '';
                return;
            }

            // Proceed if valid
            const url = URL.createObjectURL(file);
            await setTextureForMaterial(url);
        });

        // Reset All handler
        resetAll.addEventListener('click', () => {
            // Reset all materials to their originals
            materials.forEach((mat, i) => {
                const orig = originalValues[i];
                if (orig) {
                    mat.pbrMetallicRoughness.setBaseColorFactor(orig.baseColor);
                    mat.pbrMetallicRoughness.setMetallicFactor(orig.metallic);
                    mat.pbrMetallicRoughness.setRoughnessFactor(orig.roughness);
                    mat.pbrMetallicRoughness.baseColorTexture.setTexture(orig.baseColorTexture);
                }
            });

            // Select first material and refresh picker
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

        resetBtns[2].addEventListener('click', () => {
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
            // Refresh picker to reflect reset
            updateTexturePicker(activeMaterial.name);
        });

        resetBtns[3].addEventListener('click', () => { // Reset Metallic
            if (!activeMaterial) return;
            const index = materialSelect.value;
            const orig = originalValues[index];
            activeMaterial.pbrMetallicRoughness.setMetallicFactor(orig.metallic);
            metallicInput.value = orig.metallic;
            metallicNumberInput.value = orig.metallic;
        });

        resetBtns[4].addEventListener('click', () => { // Reset Roughness
            if (!activeMaterial) return;
            const index = materialSelect.value;
            const orig = originalValues[index];
            activeMaterial.pbrMetallicRoughness.setRoughnessFactor(orig.roughness);
            roughnessInput.value = orig.roughness;
            roughnessNumberInput.value = orig.roughness;
        });
    </script>
    {{-- FOR HOTSPOT VISIBILITY --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hotspotCheckbox = document.getElementById('hotspotCheckbox');
            const hotspotElements = document.querySelectorAll('.hotspot');

            function toggleHotspotVisibility() {
                const isChecked = hotspotCheckbox.checked;
                hotspotElements.forEach(el => {
                    el.style.display = isChecked ? 'block' : 'none';
                });
            }

            toggleHotspotVisibility();

            hotspotCheckbox.addEventListener('change', toggleHotspotVisibility);

            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('question-mark')) {
                    const info = e.target.nextElementSibling;
                    if (info && info.classList.contains('info')) {
                        info.classList.toggle('hidden');
                    }
                }
            });
        });
    </script>
@endsection
<script src="{{ asset('js/main.js') }}"></script>
