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
<style>
    .delete-modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .delete-modal.hidden {
        display: none;
    }

    .delete-box {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        width: 300px;
        text-align: center;
    }

    .delete-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
    }

    .delete-actions .danger {
        background: #e53935;
        color: white;
    }
</style>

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
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-box-seam-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15.528 2.973a.75.75 0 0 1 .472.696v8.662a.75.75 0 0 1-.472.696l-7.25 2.9a.75.75 0 0 1-.557 0l-7.25-2.9A.75.75 0 0 1 0 12.331V3.669a.75.75 0 0 1 .471-.696L7.443.184l.01-.003.268-.108a.75.75 0 0 1 .558 0l.269.108.01.003zM10.404 2 4.25 4.461 1.846 3.5 1 3.839v.4l6.5 2.6v7.922l.5.2.5-.2V6.84l6.5-2.6v-.4l-.846-.339L8 5.961 5.596 5l6.154-2.461z" />
                        </svg>
                        MANAGE STOCK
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-box-seam-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15.528 2.973a.75.75 0 0 1 .472.696v8.662a.75.75 0 0 1-.472.696l-7.25 2.9a.75.75 0 0 1-.557 0l-7.25-2.9A.75.75 0 0 1 0 12.331V3.669a.75.75 0 0 1 .471-.696L7.443.184l.01-.003.268-.108a.75.75 0 0 1 .558 0l.269.108.01.003zM10.404 2 4.25 4.461 1.846 3.5 1 3.839v.4l6.5 2.6v7.922l.5.2.5-.2V6.84l6.5-2.6v-.4l-.846-.339L8 5.961 5.596 5l6.154-2.461z" />
                        </svg>
                        MANAGE STOCK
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-box-seam-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15.528 2.973a.75.75 0 0 1 .472.696v8.662a.75.75 0 0 1-.472.696l-7.25 2.9a.75.75 0 0 1-.557 0l-7.25-2.9A.75.75 0 0 1 0 12.331V3.669a.75.75 0 0 1 .471-.696L7.443.184l.01-.003.268-.108a.75.75 0 0 1 .558 0l.269.108.01.003zM10.404 2 4.25 4.461 1.846 3.5 1 3.839v.4l6.5 2.6v7.922l.5.2.5-.2V6.84l6.5-2.6v-.4l-.846-.339L8 5.961 5.596 5l6.154-2.461z" />
                        </svg>
                        MANAGE STOCK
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-box-seam-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15.528 2.973a.75.75 0 0 1 .472.696v8.662a.75.75 0 0 1-.472.696l-7.25 2.9a.75.75 0 0 1-.557 0l-7.25-2.9A.75.75 0 0 1 0 12.331V3.669a.75.75 0 0 1 .471-.696L7.443.184l.01-.003.268-.108a.75.75 0 0 1 .558 0l.269.108.01.003zM10.404 2 4.25 4.461 1.846 3.5 1 3.839v.4l6.5 2.6v7.922l.5.2.5-.2V6.84l6.5-2.6v-.4l-.846-.339L8 5.961 5.596 5l6.154-2.461z" />
                        </svg>
                        MANAGE STOCK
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-box-seam-fill" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15.528 2.973a.75.75 0 0 1 .472.696v8.662a.75.75 0 0 1-.472.696l-7.25 2.9a.75.75 0 0 1-.557 0l-7.25-2.9A.75.75 0 0 1 0 12.331V3.669a.75.75 0 0 1 .471-.696L7.443.184l.01-.003.268-.108a.75.75 0 0 1 .558 0l.269.108.01.003zM10.404 2 4.25 4.461 1.846 3.5 1 3.839v.4l6.5 2.6v7.922l.5.2.5-.2V6.84l6.5-2.6v-.4l-.846-.339L8 5.961 5.596 5l6.154-2.461z" />
                        </svg>
                        MANAGE STOCK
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
