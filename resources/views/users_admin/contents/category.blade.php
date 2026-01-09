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
<form id="addColorForm" method="POST" action="" enctype="multipart/form-data">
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
                    <div id="closeAddProductModal" class="icon-button">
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
                    <button class="button is-ghost">Cancel</button>
                    <button class="button is-primary" type="submit">Submit</button>
                </footer>
            </div>
        </article>
    </div>
</form>
<div class="product-meta-grid">

    <!-- COLORS -->
    <div class="meta-box">
        <div class="meta-header">
            <h3>Colors</h3>
            <button class="add-btn" id="addColor" data-type="color">+</button>
        </div>
        <script>
            document.getElementById('addColor').addEventListener('click', () => {
                document.getElementById('addColorModal').style.display = 'block';
            })
        </script>

        <div class="meta-list">
            @foreach ($product_colors as $color)
                <div class="meta-item">
                    <div class="meta-left">
                        @if ($color->hex_code)
                            <span class="color-dot" style="background: {{ $color->hex_code }}"></span>
                        @elseif($color->image)
                            <img src="{{ asset('storage/' . $color->image) }}">
                        @endif
                        <span>{{ $color->name }}</span>
                    </div>

                    <button class="trash-btn" title="Remove">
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
            <button class="add-btn" data-type="material">+</button>
        </div>

        <div class="meta-list">
            @foreach ($products_materials as $material)
                <div class="meta-item">
                    <span>{{ $material->name }}</span>
                    <button class="trash-btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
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
            <button class="add-btn" data-type="room">+</button>
        </div>

        <div class="meta-list">
            @foreach ($products_rooms as $room)
                <div class="meta-item">
                    <span>{{ $room->name }}</span>
                    <button class="trash-btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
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
            <button class="add-btn" data-type="slug">+</button>
        </div>

        <div class="meta-list">
            @foreach ($products_slugs as $slug)
                <div class="meta-item">
                    <span>{{ $slug->name }}</span>
                    <button class="trash-btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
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
            <button class="add-btn" data-type="type">+</button>
        </div>

        <div class="meta-list">
            @foreach ($products_types as $type)
                <div class="meta-item">
                    <span>{{ $type->name }}</span>
                    <button class="trash-btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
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
<style>
    .product-meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1rem;
    }

    /* Box */
    .meta-box {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        display: flex;
        flex-direction: column;
        max-height: 420px;
    }

    .meta-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #eee;
    }

    .meta-header h3 {
        font-size: 0.95rem;
        font-weight: 600;
        margin: 0;
    }

    /* List */
    .meta-list {
        padding: 0.5rem;
        overflow-y: auto;
    }

    /* Item */
    .meta-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.45rem 0.6rem;
        border-radius: 6px;
        cursor: pointer;
    }

    .meta-item:hover {
        background: #f3f4f6;
    }

    /* Left side */
    .meta-left {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Color dot */
    .color-dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 1px solid #ddd;
    }

    /* Image */
    .meta-left img {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        object-fit: cover;
    }

    /* Buttons */
    .add-btn,
    .trash-btn {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    /* Add */
    .add-btn {
        background: #111;
        color: #fff;
    }

    .add-btn:hover {
        background: #4f46e5;
    }

    /* Trash */
    .trash-btn {
        background: transparent;
        color: #6b7280;
    }

    .trash-btn:hover {
        color: #dc2626;
        background: rgba(220, 38, 38, 0.1);
    }
</style>
<script>
    document.querySelectorAll('.add-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            console.log('Add:', btn.dataset.type);
        });
    });

    document.querySelectorAll('.trash-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            console.log('Remove clicked');
        });
    });
</script>
