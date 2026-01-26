<div class="product-categories">

    <div class="categories">
        <h6 class="title">Product Color <span class="required-inputs" style="color: red">*</span></h6>
        <div class="tag-input" id="color-tag-input">
            <span id="colorDropdownBtn" class="right-icon" style="cursor:pointer;">
                <svg class="icon" width="16" height="16" viewBox="0 0 16 16"
                    xmlns="http://www.w3.org/2000/svg">
                    <polygon points="8,11 2,4 14,4" fill="gray" stroke="gray" stroke-width="1" />
                </svg>
            </span>
            <span class="right-icon-dropdown" id="color-dropdown">
                <div>
                    <ul>
                        @foreach ($colors as $color)
                            @if (!empty($color->image))
                                <li>
                                    <div class="color-choices" data-id="{{ $color->id }}"
                                        data-name="{{ $color->name }}">
                                        <div class="color-name">
                                            {{ $color->name }}
                                        </div>
                                        <div class="color-code">
                                            <img src="data:image/jpeg;base64,{{ base64_encode($color->image) }}"
                                                style="width: 25px; height: 25px; border-radius: 4px;">
                                        </div>
                                    </div>
                                </li>
                            @else
                                <li>
                                    <div class="color-choices" data-id="{{ $color->id }}"
                                        data-name="{{ $color->name }}">
                                        <div class="color-name">
                                            {{ $color->name }}
                                        </div>
                                        <div class="color-code">
                                            <div
                                                style="
                                                                            width: 25px; height: 25px; border-radius: 4px;
                                                                            border: 1px solid #ccc;
                                                                            background: {{ $color->hex_code }};
                                                                        ">
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </span>
        </div>

        <div class="ifHasColor" id="color-ifHasColor" style="display: none">
            <div class="prices-container" id="color-prices-container">
                <!-- Price inputs will be added here dynamically -->
            </div>
        </div>
    </div>


    <div class="categories">
        <h6 class="title">Product Material <span class="required-inputs" style="color: red">*</span></h6>
        <div class="tag-input" id="material-tag-input">
            <span id="materialDropdownBtn" class="right-icon" style="cursor:pointer;">
                <svg class="icon" width="16" height="16" viewBox="0 0 16 16"
                    xmlns="http://www.w3.org/2000/svg">
                    <polygon points="8,11 2,4 14,4" fill="gray" stroke="gray" stroke-width="1" />
                </svg>
            </span>
            <span class="right-icon-dropdown" id="material-dropdown">
                <div>
                    <ul>
                        @foreach ($materials as $material)
                            <li data-material="{{ $material->id }}">{{ $material->name }}</li>
                        @endforeach
                    </ul>
                </div>
            </span>
        </div>

        <div class="ifHasMaterial" id="ifHasMaterial" style="display: none">
            <div class="prices-container" id="Material-prices-container">
                <!-- Price inputs will be added here dynamically -->
            </div>
        </div>
    </div>


    <div class="categories">
        <h6 class="title">Product Slug <span class="required-inputs" style="color: red">*</span></h6>
        <div class="tag-input" id="slug-tag-input">
            <span id="slugDropdownBtn" class="right-icon" style="cursor:pointer;">
                <svg class="icon" width="16" height="16" viewBox="0 0 16 16"
                    xmlns="http://www.w3.org/2000/svg">
                    <polygon points="8,11 2,4 14,4" fill="gray" stroke="gray" stroke-width="1" />
                </svg>
            </span>
            <span class="right-icon-dropdown" id="slug-dropdown">
                <div>
                    <ul>
                        @foreach ($slugs as $slug)
                            <li data-slug="{{ $slug->id }}">{{ $slug->name }}</li>
                        @endforeach
                    </ul>
                </div>
            </span>
        </div>
    </div>

    <div class="categories">
        <h6 class="title">Product Type <span class="required-inputs" style="color: red">*</span></h6>
        <div class="tag-input" id="type-tag-input">
            <span id="typeDropdownBtn" class="right-icon" style="cursor:pointer;">
                <svg class="icon" width="16" height="16" viewBox="0 0 16 16"
                    xmlns="http://www.w3.org/2000/svg">
                    <polygon points="8,11 2,4 14,4" fill="gray" stroke="gray" stroke-width="1" />
                </svg>
            </span>
            <span class="right-icon-dropdown" id="type-dropdown">
                <div>
                    <ul>
                        @foreach ($types as $type)
                            <li data-type="{{ $type->id }}">{{ $type->name }}</li>
                        @endforeach
                    </ul>
                </div>
            </span>
        </div>
    </div>

    <div class="categories">
        <h6 class="title">Product Room <span class="required-inputs" style="color: red">*</span></h6>
        <div class="tag-input" id="room-tag-input">
            <span id="roomDropdownBtn" class="right-icon" style="cursor:pointer;">
                <svg class="icon" width="16" height="16" viewBox="0 0 16 16"
                    xmlns="http://www.w3.org/2000/svg">
                    <polygon points="8,11 2,4 14,4" fill="gray" stroke="gray" stroke-width="1" />
                </svg>
            </span>
            <span class="right-icon-dropdown" id="room-dropdown">
                <div>
                    <ul>
                        @foreach ($rooms as $room)
                            <li data-room="{{ $room->id }}">{{ $room->name }}</li>
                        @endforeach
                    </ul>
                </div>
            </span>
        </div>
    </div>

</div>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        function setupDropdownSearch(dropdownId) {
            const dropdown = document.getElementById(dropdownId);
            const ul = dropdown.querySelector("ul");

            const searchInput = document.createElement("input");
            searchInput.classList.add("dropdown-search");
            searchInput.placeholder = "Search...";
            dropdown.prepend(searchInput);

            searchInput.addEventListener("input", () => {
                const filter = searchInput.value.toLowerCase();
                const lis = ul.querySelectorAll("li");
                lis.forEach(li => {
                    const text = li.textContent.toLowerCase();
                    li.style.display = text.includes(filter) ? "" : "none";
                });
            });
        }

        setupDropdownSearch("color-dropdown");
        setupDropdownSearch("material-dropdown");
        setupDropdownSearch("slug-dropdown");
        setupDropdownSearch("type-dropdown");
        setupDropdownSearch("room-dropdown");

        document.querySelectorAll(".right-icon-dropdown ul li").forEach(li => {
            li.addEventListener("click", () => {
                console.log("Selected:", li.textContent);
            });
        });
    });
</script>
