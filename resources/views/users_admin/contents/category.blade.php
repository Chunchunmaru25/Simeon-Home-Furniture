@php
    use App\Models\Category\Section\Products_Color;
    use App\Models\Category\Section\Products_Material;
    use App\Models\Category\Section\Products_Slug;
    use App\Models\Category\Section\Products_Type;
    use App\Models\Category\Section\Products_Room;

    $product_colors = Products_Color::all();
    $products_materials = Products_Material::all();
    $products_slugs = Products_Slug::all();
    $products_types = Products_Type::all();
    $products_rooms = Products_Room::all();
@endphp
<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/category.css') }}">


<div class="product-meta-grid">
    <!-- COLORS -->
    <div class="meta-box">
        <div class="meta-header">
            <h3>Colors</h3>
            <button class="add-btn" id="addColor" data-type="color">+</button>
        </div>

        <div class="meta-list">
            @foreach ($product_colors as $color)
                <div class="meta-item">
                    <div class="meta-left">
                        @if (!empty($color->image))
                            <img src="data:image/jpeg;base64,{{ base64_encode($color->image) }}"
                                style="
                                        width: 25px;
                                        height: 25px;
                                        border-radius: 4px;
                                        border: 1px solid #ccc;
                                        background-image: url('{{ asset('images/default/noimage.png') }}');
                                        background-size: cover;
                                        background-position: center;
                                        background-repeat: no-repeat;
                                                                        ">
                        @elseif(!empty($color->hex_code))
                            <div
                                style="
                                        width: 25px;
                                        height: 25px;
                                        border-radius: 4px;
                                        border: 1px solid #ccc;
                                        background: {{ $color->hex_code }};
                                        background-size: cover;
                                        background-position: center;
                                        background-repeat: no-repeat;
                                                                        ">
                            </div>
                        @elseif(empty($color->image) && empty($color->hex_code))
                            <div
                                style="
                                        width: 25px;
                                        height: 25px;
                                        border-radius: 4px;
                                        border: 1px solid #ccc;
                                        background-image: url('{{ asset('images/default/noimage.avif') }}');
                                        background-size: cover;
                                        background-position: center;
                                        background-repeat: no-repeat;
                                    ">
                            </div>
                        @endif

                        <span>{{ $color->name }}</span>
                    </div>

                    <button class="trash-btn" title="Remove" data-id="{{ $color->id }}" data-type="color"
                        data-name="{{ $color->name }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-trash" viewBox="0 0 16 16">
                            <path
                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                            <path
                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                        </svg>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
    <!-- MATERIALS -->
    <div class="meta-box">
        <div class="meta-header">
            <h3>Materials</h3>
            <button class="add-btn" id="addMaterial" data-type="material">+</button>
        </div>

        <div class="meta-list">
            @foreach ($products_materials as $material)
                <div class="meta-item">
                    <span>{{ $material->name }}</span>
                    <button class="trash-btn" data-id="{{ $material->id }}" data-type="material"
                        data-name="{{ $material->name }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-trash" viewBox="0 0 16 16">
                            <path
                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                            <path
                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                        </svg></button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ROOMS -->
    <div class="meta-box">
        <div class="meta-header">
            <h3>Rooms</h3>
            <button class="add-btn" id="addRoom" data-type="room">+</button>
        </div>

        <div class="meta-list">
            @foreach ($products_rooms as $room)
                <div class="meta-item">
                    <span>{{ $room->name }}</span>
                    <button class="trash-btn" data-id="{{ $room->id }}" data-type="room"
                        data-name="{{ $room->name }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-trash" viewBox="0 0 16 16">
                            <path
                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                            <path
                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                        </svg></button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SLUGS -->
    <div class="meta-box">
        <div class="meta-header">
            <h3>Slugs</h3>
            <button class="add-btn" id="addSlug" data-type="slug">+</button>
        </div>

        <div class="meta-list">
            @foreach ($products_slugs as $slug)
                <div class="meta-item">
                    <span>{{ $slug->name }}</span>
                    <button class="trash-btn" data-id="{{ $slug->id }}" data-type="slug"
                        data-name="{{ $slug->name }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-trash" viewBox="0 0 16 16">
                            <path
                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                            <path
                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                        </svg></button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- TYPES -->
    <div class="meta-box">
        <div class="meta-header">
            <h3>Types</h3>
            <button class="add-btn" id="addType" data-type="type">+</button>
        </div>

        <div class="meta-list">
            @foreach ($products_types as $type)
                <div class="meta-item">
                    <span>{{ $type->name }}</span>
                    <button class="trash-btn" data-id="{{ $type->id }}" data-type="type"
                        data-name="{{ $type->name }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-trash" viewBox="0 0 16 16">
                            <path
                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                            <path
                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                        </svg>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- COLORS MODAL --}}
<form id="AddColorForm" action="{{ route('a.saveaddcolor') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div id="addColorModal" class="modal">
        <article class="modal-container">
            <div class="modal-right">
                <header class="modal-container-header">
                    <h1 class="modal-container-title">
                        <svg width="16px" height="16px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"
                            fill="#000000">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M10.5 10.5c.002 2.762-2.237 5-5 5s-5.002-2.238-5-5c-.002-2.76 2.237-5 5-5s5.002 2.24 5 5z"
                                    color="#000000" fill="#ff15a1" stroke="#373737"
                                    stroke-width=".49999682600000006"></path>
                                <path
                                    d="M8 1.401a4.998 4.998 0 0 0-2.488 9.334c-.004-.078-.012-.155-.012-.234a4.998 4.998 0 0 1 7.488-4.334A4.994 4.994 0 0 0 8 1.4z"
                                    fill="#1583ff"></path>
                                <path
                                    d="M10.5 5.5a4.998 4.998 0 0 0-5 5c0 .08.008.157.012.235A4.998 4.998 0 0 0 13 6.401c0-.079-.008-.156-.012-.234A4.975 4.975 0 0 0 10.5 5.5z"
                                    fill="#00cf2d"></path>
                                <path
                                    d="M12.988 6.167c.004.078.012.155.012.234a4.998 4.998 0 0 1-7.489 4.334 4.994 4.994 0 0 0 4.989 4.766 4.998 4.998 0 0 0 2.488-9.334z"
                                    fill="#f8ff15"></path>
                                <path
                                    d="M5.512 10.735a4.996 4.996 0 0 0 2.486 4.093 4.987 4.987 0 0 0 2.49-4.091A4.978 4.978 0 0 1 8 11.4a4.975 4.975 0 0 1-2.488-.666z"
                                    fill="#ef0000"></path>
                                <path
                                    d="M7.998 6.173A4.991 4.991 0 0 0 5.5 10.5c0 .079.008.156.012.234a4.978 4.978 0 0 0 4.977.002c.003-.079.011-.157.011-.236a4.99 4.99 0 0 0-2.502-4.328z"
                                    fill="#383027"></path>
                                <path
                                    d="M5.5 5.5c-.91 0-1.76.247-2.494.67a4.99 4.99 0 0 0 2.506 4.564c-.004-.077-.012-.154-.012-.233a4.991 4.991 0 0 1 2.498-4.328A4.975 4.975 0 0 0 5.5 5.5z"
                                    fill="#5100cc"></path>
                                <path
                                    d="M8 1.401a4.998 4.998 0 0 0-4.994 4.77 4.998 4.998 0 1 0 4.992 8.658 4.998 4.998 0 1 0 4.99-8.662A4.994 4.994 0 0 0 8 1.4z"
                                    fill="none" stroke="#373737" stroke-width=".9999936520000001"></path>
                            </g>
                        </svg>
                        ADD COLORS
                    </h1>
                    <div id="closeAddColorModal" class="icon-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                        </svg>
                    </div>
                </header>
                <section class="modal-container-body rtf">
                    {{-- CONTENT --}}
                    @include('layouts.dashboard.add-color')
                </section>
                <footer class="modal-container-footer">
                    <button class="button is-primary" type="submit">Submit</button>
                </footer>
            </div>
        </article>
    </div>
</form>
{{-- MATERIALS --}}
<form id="AddMaterialForm" action="{{ route('a.saveaddmaterial') }}" method="POST">
    @csrf
    <div id="addMaterialModal" class="modal">
        <article class="modal-container">
            <div class="modal-right">
                <header class="modal-container-header">
                    <h1 class="modal-container-title">
                        <svg width="16px" height="16px" viewBox="0 0 24 24" id="Layer_1" data-name="Layer 1"
                            xmlns="http://www.w3.org/2000/svg" fill="#e380ff" stroke="#e380ff">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <defs>
                                    <style>
                                        .cls-1 {
                                            fill: none;
                                            stroke: #ab6ab4;
                                            stroke-miterlimit: 10;
                                            stroke-width: 1.91px;
                                        }
                                    </style>
                                </defs>
                                <rect class="cls-1" x="6.6" y="9.98" width="10.8" height="4.05"
                                    transform="translate(-4.97 12) rotate(-45)"></rect>
                                <circle class="cls-1" cx="18.68" cy="5.32" r="3.82"></circle>
                                <circle class="cls-1" cx="5.32" cy="18.68" r="3.82"></circle>
                                <path class="cls-1"
                                    d="M12,9.14,9.14,12,6.27,9.14H4.36A2.87,2.87,0,0,1,1.5,6.27V4.36l.4.4A2.1,2.1,0,0,0,4.69,5a2,2,0,0,0,.15-3L4.36,1.5H6.27A2.87,2.87,0,0,1,9.14,4.36V6.27Z">
                                </path>
                                <path class="cls-1"
                                    d="M19.64,14.86a2.87,2.87,0,0,1,2.86,2.87v1.91l-.4-.4A2.1,2.1,0,0,0,19.31,19a2,2,0,0,0-.15,3l.48.48H17.73a2.87,2.87,0,0,1-2.87-2.86V17.73L12,14.86,14.86,12l2.87,2.86Z">
                                </path>
                            </g>
                        </svg>
                        ADD MATERIALS
                    </h1>
                    <div id="closeAddMaterialModal" class="icon-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                        </svg>
                    </div>
                </header>
                <section class="modal-container-body rtf">
                    {{-- CONTENT --}}
                    @include('layouts.dashboard.add-material')
                </section>
                <footer class="modal-container-footer">
                    <button class="button is-primary" type="submit">Submit</button>
                </footer>
            </div>
        </article>
    </div>
</form>
{{-- ROOMS --}}
<form id="AddRoomForm" action="{{ route('a.saveaddroom') }}" method="POST">
    @csrf
    <div id="addRoomModal" class="modal">
        <article class="modal-container">
            <div class="modal-right">
                <header class="modal-container-header">
                    <h1 class="modal-container-title">
                        <svg fill="#ab6ab4" width="16px" height="16px" viewBox="0 -6.75 122.88 122.88"
                            version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" style="enable-background:new 0 0 122.88 109.37"
                            xml:space="preserve">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <style type="text/css">
                                    .st0 {
                                        fill-rule: evenodd;
                                        clip-rule: evenodd;
                                    }
                                </style>
                                <g>
                                    <path class="st0"
                                        d="M112.28,107.53c0,1.01-0.82,1.84-1.84,1.84H11.93c-1.01,0-1.84-0.82-1.84-1.84V51.67 c-2.06,0.79-3.97,0.8-5.57,0.27c-1.25-0.42-2.3-1.17-3.07-2.15c-0.77-0.97-1.26-2.16-1.41-3.46C-0.18,44.3,0.43,42,2.15,39.85l0,0 c0.09-0.11,0.19-0.21,0.3-0.3l57.6-39.07c0.65-0.6,1.65-0.66,2.37-0.1l57.7,38.99l0,0c0.08,0.06,0.15,0.13,0.22,0.2 c2.32,2.5,2.9,5.27,2.34,7.62c-0.28,1.15-0.83,2.2-1.59,3.05c-0.76,0.86-1.73,1.52-2.84,1.92c-1.76,0.64-3.84,0.61-5.96-0.39 C112.28,67.37,112.28,91.94,112.28,107.53L112.28,107.53L112.28,107.53z M45.33,36.35h32.21v21.69H45.33V36.35L45.33,36.35 L45.33,36.35z M56.28,42.24c0.93,0,1.69,0.76,1.69,1.69s-0.76,1.69-1.69,1.69c-0.93,0-1.69-0.76-1.69-1.69 C54.59,42.99,55.34,42.24,56.28,42.24L56.28,42.24L56.28,42.24z M63.39,49.49l3.8-5.84l3.59,9.08h-17.6V51.6l1.41-0.07L56,48.08 l1.12,2.47h2.11l1.83-4.72L63.39,49.49L63.39,49.49L63.39,49.49z M47.27,38.58h28.35v17.23H47.27V38.58L47.27,38.58z M60.93,74.68 c0.04,0.01,0.09,0,0.13-0.04c2.16-1.69,5.33-0.98,6.78,2.56h-0.03c-2.86,2.43-4.91,5.07-5.65,8.02h-4.14L60.93,74.68L60.93,74.68 L60.93,74.68z M75.35,81.43c0.35,3-2.73,5.59-5.44,4.77c-0.38,0.66-0.67,1.49-0.9,2.49c-0.51,2.33-0.36,1.62-0.14,3.88 c0.3,3.01-0.02,5.06-1.96,5.94v1.16H27.73v-1.16c-1.51-0.54-2.16-2.02-1.93-4.45c0.5-4.58,0.19-6.01-0.96-7.74 c-2.02,0.07-3.48-0.41-4.39-1.43c-1.86-2.07-1.29-5.1,1.03-6.55c0.48-0.3,1.04-0.53,1.69-0.67c4.98-1.05,7.73,4.05,9.05,8.07 l13.07,0.35c0.89,0.12,1.46,0.52,1.84,1.06c0.35-0.53,0.86-0.93,1.64-1.11c4.07-0.18,6.98,0.36,9.95,0.36h3.46 c0.71,0,1.08-0.31,1.2-0.88c0.88-2.68,4-8.06,7.27-7.96C72.66,77.63,74.85,79.01,75.35,81.43L75.35,81.43L75.35,81.43z M27.14,76.88L27.14,76.88c1.32-2.94,3.38-3.67,6.19-2.69l3.01,10.35h-3.25C31.58,81.46,30.58,78.33,27.14,76.88L27.14,76.88 L27.14,76.88z M34.6,74.27c0.04-0.02,0.07-0.05,0.09-0.1c1.11-2.56,4.17-3.28,6.67-2.18c0-0.01,0.01-0.01,0.01-0.01l0.68,13.18 h-4.33L34.6,74.27L34.6,74.27L34.6,74.27z M42.7,71.71c0.81-3.37,8.49-2.68,9.2-0.36c0.1-0.01-0.8,12.44-0.86,13.82H49.9 c-1.8,0-3.39,0-5.17,0h-1.44l-0.56-13.46L42.7,71.71L42.7,71.71L42.7,71.71z M52.9,72.28c0.02,0,0.05-0.01,0.08-0.02 c2.78-1.48,6.65-0.4,7.02,1.53l-0.19,0.07l-3.05,11.3h-4.51L52.9,72.28L52.9,72.28L52.9,72.28z M92.83,77.9v18.35h3.7 c0.57,0,1.03,0.67,1.03,1.24c0,0.57-0.46,1.24-1.03,1.24H86.28c-0.57,0-1.03-0.67-1.03-1.24c0-0.57,0.46-1.24,1.03-1.24h3.7V77.9 H92.83L92.83,77.9z M86.09,64h10.6l3.11,12.27h-16.8L86.09,64L86.09,64L86.09,64z M107.66,104.74V49.62c0-0.12,0.01-0.24,0.03-0.35 L61.62,18.58l-46.96,30.7c0.04,0.15,0.06,0.31,0.06,0.47v54.99C45.7,104.74,76.68,104.74,107.66,104.74L107.66,104.74 L107.66,104.74z">
                                    </path>
                                </g>
                            </g>
                        </svg>
                        ADD ROOMS
                    </h1>
                    <div id="closeAddRoomModal" class="icon-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                        </svg>
                    </div>
                </header>
                <section class="modal-container-body rtf">
                    {{-- CONTENT --}}
                    @include('layouts.dashboard.add-room')
                </section>
                <footer class="modal-container-footer">
                    <button class="button is-primary" type="submit">Submit</button>
                </footer>
            </div>
        </article>
    </div>
</form>
{{-- SLUGS --}}
<form id="AddSlugForm" action="{{ route('a.saveaddslug') }}" method="POST">
    @csrf
    <div id="addSlugModal" class="modal">
        <article class="modal-container">
            <div class="modal-right">
                <header class="modal-container-header">
                    <h1 class="modal-container-title">
                        <svg width="16px" height="16px" viewBox="-0.5 0 25 25" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M22 11.8201C22 9.84228 21.4135 7.90885 20.3147 6.26436C19.2159 4.61987 17.6542 3.33813 15.8269 2.58126C13.9996 1.82438 11.9889 1.62637 10.0491 2.01223C8.10927 2.39808 6.32748 3.35052 4.92896 4.74904C3.53043 6.14757 2.578 7.92935 2.19214 9.86916C1.80629 11.809 2.00436 13.8197 2.76123 15.6469C3.51811 17.4742 4.79985 19.036 6.44434 20.1348C8.08883 21.2336 10.0222 21.8201 12 21.8201"
                                    stroke="#ab6ab4" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M2 11.8201H22" stroke="#ab6ab4" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M12 21.8201C10.07 21.8201 8.5 17.3401 8.5 11.8201C8.5 6.30007 10.07 1.82007 12 1.82007C13.93 1.82007 15.5 6.30007 15.5 11.8201"
                                    stroke="#ab6ab4" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M18.3691 21.6901C20.3021 21.6901 21.8691 20.1231 21.8691 18.1901C21.8691 16.2571 20.3021 14.6901 18.3691 14.6901C16.4361 14.6901 14.8691 16.2571 14.8691 18.1901C14.8691 20.1231 16.4361 21.6901 18.3691 21.6901Z"
                                    stroke="#ab6ab4" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M22.9998 22.8202L20.8398 20.6702" stroke="#ab6ab4" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        ADD SLUGS
                    </h1>
                    <div id="closeAddSlugModal" class="icon-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                        </svg>
                    </div>
                </header>
                <section class="modal-container-body rtf">
                    {{-- CONTENT --}}
                    @include('layouts.dashboard.add-slug')
                </section>
                <footer class="modal-container-footer">
                    <button class="button is-primary" type="submit">Submit</button>
                </footer>
            </div>
        </article>
    </div>
</form>
{{-- TYPE --}}
<form id="AddTypeForm" action="{{ route('a.saveaddtype') }}" method="POST">
    @csrf
    <div id="addTypeModal" class="modal">
        <article class="modal-container">
            <div class="modal-right">
                <header class="modal-container-header">
                    <h1 class="modal-container-title">
                        <svg width="16px" height="16px" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"
                            fill="#000000">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <g id="a"></g>
                                <g id="b">
                                    <path d="M4,16H28c1.1038,0,2,.8962,2,2v6H2v-6c0-1.1038,.8962-2,2-2Z"
                                        style="fill:#cfb1fc;"></path>
                                    <path
                                        d="M29,15.1843v-7.1843c0-.5527-.4473-1-1-1s-1,.4473-1,1v.4091c-1.4614-.0583-4.3062-.3795-6.25-1.9071-2.0146-1.583-4.668-1.5166-4.7158-1.5039-.1064-.0107-2.7695-.0791-4.7842,1.5039-1.9436,1.5275-4.7886,1.8492-6.25,1.9075v-.4095c0-.5527-.4473-1-1-1s-1,.4473-1,1v7.1843c-1.1615,.4141-2,1.5138-2,2.8157v6c0,.5527,.4473,1,1,1h1v1c0,.5527,.4473,1,1,1s1-.4473,1-1v-1H27v1c0,.5527,.4473,1,1,1s1-.4473,1-1v-1h1c.5527,0,1-.4473,1-1v-6c0-1.3019-.8385-2.4016-2-2.8157ZM12.4863,8.0742c1.4248-1.1191,3.457-1.0898,3.5449-1.0771,.0137-.0098,2.0527-.0449,3.4824,1.0771,2.4327,1.9109,5.7963,2.2833,7.4863,2.3403v4.5855h-4v-1c0-1.1025-.8975-2-2-2H11c-1.1025,0-2,.8975-2,2v1H5v-4.5875c1.6912-.0582,5.0558-.4282,7.4863-2.3383Zm8.5137,6.9258H11v-1h10v1Zm8,8H3v-5c0-.5518,.4482-1,1-1H28c.5518,0,1,.4482,1,1v5Z"
                                        style="fill:#96c;"></path>
                                </g>
                            </g>
                        </svg>
                        ADD TYPES
                    </h1>
                    <div id="closeAddTypeModal" class="icon-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <path fill="none" d="M0 0h24v24H0z" />
                            <path fill="currentColor"
                                d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                        </svg>
                    </div>
                </header>
                <section class="modal-container-body rtf">
                    {{-- CONTENT --}}
                    @include('layouts.dashboard.add-type')
                </section>
                <footer class="modal-container-footer">
                    <button class="button is-primary" type="submit">Submit</button>
                </footer>
            </div>
        </article>
    </div>
</form>
<script src="{{ asset('js/admin/category/category.js') }}"></script>
