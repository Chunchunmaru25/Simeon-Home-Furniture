<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
@php
    use App\Models\t_addproduct;
    use App\Models\Category\Section\Products_Color;
    use App\Models\Category\Section\Products_Material;
    use App\Models\Category\Section\Products_Slug;
    use App\Models\Category\Section\Products_Type;
    use App\Models\Category\Section\Products_Room;
    use Illuminate\Support\Facades\Storage;

    // Fetch all products
    $products = t_addproduct::all();
    $colors = Products_Color::all();
    $materials = Products_Material::all();
    $slugs = Products_Slug::all();
    $types = Products_Type::all();
    $rooms = Products_Room::all();
@endphp
@if (session('openColorModal'))
    <script>
        window.addEventListener("load", function() {
            document.getElementById('AddProductModal').style.display = 'block';
        });
    </script>
@endif
@if (session('removeProductId'))
    <script>
        window.addEventListener("load", function() {
            const url = new URL(window.location);
            url.searchParams.delete('product_id');
            window.history.replaceState({}, '', url);
        });
    </script>
@endif



<!-- Trigger Button -->
<form id="AddNewColumn" action="{{ route('a.AddNewColumn') }}" method="POST">
    @csrf
    <button id="open-modal">Add Product</button>
</form>
{{-- <img src="data:image/jpeg;base64,{{ base64_encode($product->color_image) }}" alt="Color Image"> --}}
<a href="{{ route('a.addcolor') }}">ADD COLOR</a>
<a href="{{ route('a.hexpicker') }}">HEX PICKER</a>
<a href="{{ route('a.dropzone') }}">DROP ZONE</a>
<a href="{{ route('a.addmaterial') }}">ADD MATERIAL</a>
<a href="{{ route('a.addSlug') }}">ADD SLUGS</a>
<a href="{{ route('a.addType') }}">ADD TYPE</a>
<a href="{{ route('a.addRoom') }}">ADD ROOM</a>
<a href="{{ route('a.Modal') }}">MODAL</a>
<!-- AddModal -->
<div id="AddProductModal" class="modal">
    <article class="modal-container">
        <header class="modal-container-header">
            <h1 class="modal-container-title">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                    aria-hidden="true">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                </svg>
                ADD PRODUCT
            </h1>
            <button id="closeAddProductModal" class="icon-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                </svg>
            </button>
        </header>
        <section class="modal-container-body rtf">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Color</th>
                            <th>Material</th>
                            <th>Slug</th>
                            <th>Type</th>
                            <th>Room</th>
                            <th>Action</th>
                            <th>DELETE</th>
                        </tr>
                    </thead>
                    <tbody>

                        @php
                            $grouped = $products->groupBy('code');
                            $hasColor = false;
                            $hasMaterial = false;
                        @endphp

                        @foreach ($grouped as $code => $items)
                            <tr>
                                {{-- Colors list — display unique colors from all grouped products --}}
                                <td>
                                    @foreach ($items as $item)
                                        @if ($item->colors_code)
                                            @php $hasColor = true; @endphp
                                        @endif
                                    @endforeach

                                    @if ($hasColor)
                                        @foreach ($items as $item)
                                            @if ($item->colors_code)
                                                @if (!empty($item->colors_code))
                                                    @php
                                                        $products_color_id = Products_Color::find($item->colors_code);
                                                        if ($products_color_id) {
                                                            $image_name = $products_color_id->image_name;
                                                            $hex_code = $products_color_id->hex_code;
                                                            $image = $products_color_id->image;
                                                            $image_name = $products_color_id->image_name;
                                                            $name = $products_color_id->name;
                                                        }
                                                    @endphp

                                                    @if (!empty($image))
                                                        Name: {{ $name }}
                                                        <img src="data:image/jpeg;base64,{{ base64_encode($image) }}"
                                                            style="width: 25px; height: 25px; border-radius: 4px;">
                                                    @elseif(empty($image))
                                                        Name: {{ $name }}
                                                        <div
                                                            style="
                                                                width: 25px;
                                                                height: 25px;
                                                                border-radius: 4px;
                                                                border: 1px solid #ccc;
                                                                background: {{ $hex_code }};
                                                            ">
                                                        </div>
                                                    @else
                                                        Name: {{ $name }}
                                                        <div>
                                                            No Image / Hex
                                                        </div>
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                    @else
                                        <div>No Color Variants</div>
                                    @endif
                                </td>


                                <td>
                                    @foreach ($items as $item)
                                        @if ($item->materials_code)
                                            @php $hasMaterial = true; @endphp
                                        @endif
                                    @endforeach

                                    @if ($hasMaterial)
                                        @foreach ($items as $item)
                                            @if ($item->materials_code)
                                                @if (!empty($item->materials_code))
                                                    @php
                                                        $products_materials_id = Products_Material::find(
                                                            $item->materials_code,
                                                        );
                                                        if ($products_materials_id) {
                                                            $materials_name = $products_materials_id->name;
                                                        }
                                                    @endphp

                                                    @if (!empty($materials_name))
                                                        Material: {{ $materials_name }}
                                                    @else
                                                        <div>
                                                            No Material Name
                                                        </div>
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                    @else
                                        <div>No Material Variants</div>
                                    @endif
                                </td>

                                <td>
                                    @php $hasSlug = false; @endphp

                                    @foreach ($items as $item)
                                        @if ($item->slugs_code)
                                            @php $hasSlug = true; @endphp
                                        @endif
                                    @endforeach

                                    @if ($hasSlug)
                                        @foreach ($items as $item)
                                            @if ($item->slugs_code)
                                                @if (!empty($item->slugs_code))
                                                    @php
                                                        $products_slug_id = Products_Slug::find($item->slugs_code);
                                                        $slug_name = $products_slug_id ? $products_slug_id->name : null;
                                                    @endphp

                                                    @if (!empty($slug_name))
                                                        Slug: {{ $slug_name }}
                                                    @else
                                                        <div>No Slug Name</div>
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                    @else
                                        <div>No Slug Variants</div>
                                    @endif
                                </td>
                                <td>
                                    @php $hasType = false; @endphp

                                    @foreach ($items as $item)
                                        @if ($item->types_code)
                                            @php $hasType = true; @endphp
                                        @endif
                                    @endforeach

                                    @if ($hasType)
                                        @foreach ($items as $item)
                                            @if ($item->types_code)
                                                @if (!empty($item->types_code))
                                                    @php
                                                        $products_type_id = Products_Type::find($item->types_code);
                                                        $type_name = $products_type_id ? $products_type_id->name : null;
                                                    @endphp

                                                    @if (!empty($type_name))
                                                        Type: {{ $type_name }}
                                                    @else
                                                        <div>No Type Name</div>
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                    @else
                                        <div>No Type Variants</div>
                                    @endif
                                </td>

                                <td>
                                    @php $hasRoom = false; @endphp

                                    @foreach ($items as $item)
                                        @if ($item->rooms_code)
                                            @php $hasRoom = true; @endphp
                                        @endif
                                    @endforeach

                                    @if ($hasRoom)
                                        @foreach ($items as $item)
                                            @if ($item->rooms_code)
                                                @if (!empty($item->rooms_code))
                                                    @php
                                                        $products_room_id = Products_Room::find($item->rooms_code);
                                                        $room_name = $products_room_id ? $products_room_id->name : null;
                                                    @endphp

                                                    @if (!empty($room_name))
                                                        Room: {{ $room_name }}
                                                    @else
                                                        <div>No Room Name</div>
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                    @else
                                        <div>No Room Variants</div>
                                    @endif
                                </td>

                                <td>
                                    <button class="AddColor ActionBtn" data-id="{{ $code }}">Add Color</button>
                                    /
                                    <button class="AddMaterial ActionBtn" data-id="{{ $code }}">Add
                                        Material</button>
                                    /
                                    <button class="AddSlug ActionBtn" data-id="{{ $code }}">Add Slug</button>
                                    /
                                    <button class="AddType ActionBtn" data-id="{{ $code }}">Add Type</button>
                                    /
                                    <button class="AddRoom ActionBtn" data-id="{{ $code }}">Add Room</button>
                                </td>

                                <td><a href="">delete</a></td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </section>
        <footer class="modal-container-footer">
            <button class="button is-ghost">Cancel</button>
            <button class="button is-primary" type="button" name="InputDetails" id="InputProductDetails">Next</button>
        </footer>
    </article>
</div>

{{-- Input Product Details Modal --}}
<div id="InputDetailsModal" class="modal">
    <article class="modal-container">
        <header class="modal-container-header">
            <h1 class="modal-container-title">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                    aria-hidden="true">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                </svg>
                DETAILS
            </h1>
            <button id="closeInputDetailsModal" class="icon-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                </svg>
            </button>
        </header>
        <form action="{{ route('a.SaveNewProduct') }}" method="post">
            @csrf
            <section class="modal-container-body rtf">
                {{-- CONTENT --}}
                <input type="text" name="product_name" id="product_name" placeholder="Product Name" required>
                <textarea name="product_description" id="product_description" placeholder="Product Description" required></textarea>
            </section>
            <footer class="modal-container-footer">
                <button class="button is-ghost">Decline</button>
                <button class="button is-primary" type="submit">Save</button>
            </footer>
        </form>
    </article>
</div>


<!-- COLOR MODAL -->
<div id="colorModal" class="modal">
    <article class="modal-container">
        <header class="modal-container-header">
            <h1 class="modal-container-title">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                    aria-hidden="true">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                </svg>
                ADD COLOR
            </h1>
            <button id="closeColorModal" class="icon-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                </svg>
            </button>
        </header>
        <form action="{{ route('a.product.addColors') }}" method="POST">
            @csrf
            <section class="modal-container-body rtf">
                {{-- CONTENT --}}
                <div class="unsellectAll">
                    <button id="selectAllColorsBtn" type="button">Select All</button>
                    <button id="deselectAllColorsBtn" type="button">Deselect All</button>
                </div>

                <input type="hidden" id="product_id_color" name="product_id">

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Color Name</th>
                                <th>Color Image</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($colors->count() == 0)
                                <tr>
                                    <td colspan="3">No Colors Available</td>
                                </tr>
                            @else
                                @foreach ($colors as $color)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_colors[]"
                                                value="{{ $color->id }}" class="colorCheckbox">
                                        </td>

                                        <td>{{ $color->name }}</td>

                                        <td>
                                            @if (!empty($color->image))
                                                <img src="data:image/jpeg;base64,{{ base64_encode($color->image) }}"
                                                    style="width: 25px; height: 25px; border-radius: 4px;">
                                            @else
                                                <div
                                                    style="
                                        width: 25px; height: 25px; border-radius: 4px;
                                        border: 1px solid #ccc;
                                        background: {{ $color->hex_code }};
                                    ">
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </section>
            <footer class="modal-container-footer">
                <button class="button is-ghost">Decline</button>
                <button class="button is-primary" type="submit">Submit</button>
            </footer>
        </form>
    </article>
</div>


<!-- MATERIAL MODAL -->
<div id="materialModal" class="modal">
    <article class="modal-container">
        <header class="modal-container-header">
            <h1 class="modal-container-title">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                    aria-hidden="true">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                </svg>
                MATERIAL
            </h1>
            <button id="closeMaterialModal" class="icon-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                </svg>
            </button>
        </header>
        <form action="{{ route('a.product.addMaterials') }}" method="POST">
            @csrf
            <section class="modal-container-body rtf">
                {{-- CONTENT --}}
                <div class="unsellectAll">
                    <button id="selectAllMaterialsBtn" type="button">Select All</button>
                    <button id="deselectAllMaterialsBtn" type="button">Deselect All</button>
                </div>

                <input type="hidden" id="product_id_material" name="product_id">

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Material Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($materials->count() == 0)
                                <tr>
                                    <td colspan="2">No Materials Available</td>
                                </tr>
                            @else
                                @foreach ($materials as $material)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_materials[]"
                                                value="{{ $material->id }}" class="materialCheckbox">
                                        </td>

                                        <td>{{ $material->name }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </section>
            <footer class="modal-container-footer">
                <button class="button is-ghost">Decline</button>
                <button class="button is-primary" type="submit">Submit</button>
            </footer>
        </form>
    </article>
</div>

<!-- SLUGS MODAL -->
<div id="slugModal" class="modal">
    <article class="modal-container">
        <header class="modal-container-header">
            <h1 class="modal-container-title">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                    aria-hidden="true">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                </svg>
                SLUGS
            </h1>
            <button id="closeslugModal" class="icon-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                </svg>
            </button>
        </header>
        <form action="{{ route('a.product.addSlugs') }}" method="POST">
            @csrf

            <section class="modal-container-body rtf">
                {{-- CONTENT --}}
                <div class="unsellectAll">
                    <button id="selectAllslugBtn" type="button">Select All</button>
                    <button id="deselectAllslugBtn" type="button">Deselect All</button>
                </div>
                <input type="hidden" id="product_id_slug" name="product_id">

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Slugs</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($slugs->count() == 0)
                                <tr>
                                    <td colspan="2">No slugs Available</td>
                                </tr>
                            @else
                                @foreach ($slugs as $slug)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_slugs[]"
                                                value="{{ $slug->id }}" class="slugCheckbox">
                                        </td>

                                        <td>{{ $slug->name }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <button type="submit">Submit</button>
            </section>
            <footer class="modal-container-footer">
                <button class="button is-ghost">Decline</button>
                <button class="button is-primary" type="submit">Accept</button>
            </footer>
        </form>
    </article>
</div>

{{-- Types Modal --}}
<div id="typeModal" class="modal">
    <article class="modal-container">
        <header class="modal-container-header">
            <h1 class="modal-container-title">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                    aria-hidden="true">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                </svg>
                ADD TYPES
            </h1>
            <button id="closetypeModal" class="icon-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                </svg>
            </button>
        </header>
        <form action="{{ route('a.product.addTypes') }}" method="POST">
            @csrf
            <section class="modal-container-body rtf">
                {{-- CONTENT --}}
                <div class="unsellectAll">
                    <button id="selectAlltypeBtn" type="button">Select All</button>
                    <button id="deselectAlltypeBtn" type="button">Deselect All</button>
                </div>

                <input type="hidden" id="product_id_type" name="product_id">

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($types->count() == 0)
                                <tr>
                                    <td colspan="2">No types Available</td>
                                </tr>
                            @else
                                @foreach ($types as $type)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_types[]"
                                                value="{{ $type->id }}" class="typeCheckbox">
                                        </td>

                                        <td>{{ $type->name }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <button type="submit">Submit</button>
            </section>
            <footer class="modal-container-footer">
                <button class="button is-ghost">Decline</button>
                <button class="button is-primary" type="submit">Accept</button>
            </footer>
        </form>
    </article>
</div>

{{-- Room Modal --}}
<div id="roomModal" class="modal">
    <article class="modal-container">
        <header class="modal-container-header">
            <h1 class="modal-container-title">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                    aria-hidden="true">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                </svg>
                Terms and Services
            </h1>
            <button id="closeroomModal" class="icon-button">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                    <path fill="none" d="M0 0h24v24H0z" />
                    <path fill="currentColor"
                        d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                </svg>
            </button>
        </header>
        <form action="{{ route('a.product.addRooms') }}" method="POST">
            @csrf
            <section class="modal-container-body rtf">
                {{-- CONTENT --}}
                <div class="unsellectAll">
                    <button id="selectAllroomBtn" type="button">Select All</button>
                    <button id="deselectAllroomBtn" type="button">Deselect All</button>
                </div>
                <input type="hidden" id="product_id_room" name="product_id">

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($rooms->count() == 0)
                                <tr>
                                    <td colspan="2">No rooms Available</td>
                                </tr>
                            @else
                                @foreach ($rooms as $room)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_rooms[]"
                                                value="{{ $room->id }}" class="roomCheckbox">
                                        </td>

                                        <td>{{ $room->name }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <button type="submit">Submit</button>
            </section>
            <footer class="modal-container-footer">
                <button class="button is-ghost">Decline</button>
                <button class="button is-primary" type="submit">Accept</button>
            </footer>
        </form>
    </article>
</div>

@include('layouts.dashboard.all-products.product-list')

<script src="{{ asset('js/admin/products.js') }}"></script>
