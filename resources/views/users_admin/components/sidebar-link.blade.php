{{-- DASHBOARD --}}
<li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-columns-gap" viewBox="0 0 16 16">
            <path
                d="M6 1v3H1V1zM1 0a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V1a1 1 0 0 0-1-1zm14 12v3h-5v-3zm-5-1a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1zM6 8v7H1V8zM1 7a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1zm14-6v7h-5V1zm-5-1a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V1a1 1 0 0 0-1-1z" />
        </svg>
        <span class="text">Dashboard</span>
    </a>
</li>


{{-- PRODUCTS --}}
<li>
    {{-- BUTTON --}}
    <button class="menu-item" onclick="toggleMenu(this)" id="DropdownBtn">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-boxes" viewBox="0 0 16 16">
            <path
                d="M7.752.066a.5.5 0 0 1 .496 0l3.75 2.143a.5.5 0 0 1 .252.434v3.995l3.498 2A.5.5 0 0 1 16 9.07v4.286a.5.5 0 0 1-.252.434l-3.75 2.143a.5.5 0 0 1-.496 0l-3.502-2-3.502 2.001a.5.5 0 0 1-.496 0l-3.75-2.143A.5.5 0 0 1 0 13.357V9.071a.5.5 0 0 1 .252-.434L3.75 6.638V2.643a.5.5 0 0 1 .252-.434zM4.25 7.504 1.508 9.071l2.742 1.567 2.742-1.567zM7.5 9.933l-2.75 1.571v3.134l2.75-1.571zm1 3.134 2.75 1.571v-3.134L8.5 9.933zm.508-3.996 2.742 1.567 2.742-1.567-2.742-1.567zm2.242-2.433V3.504L8.5 5.076V8.21zM7.5 8.21V5.076L4.75 3.504v3.134zM5.258 2.643 8 4.21l2.742-1.567L8 1.076zM15 9.933l-2.75 1.571v3.134L15 13.067zM3.75 14.638v-3.134L1 9.933v3.134z" />
        </svg>
        <span class="text">Products</span>
        <i class="fa-solid fa-caret-down"></i>
    </button>
    <ul id="DropdownMenu1" class="DropdownMenu {{ Request::routeIs('client.client.*') ? 'show' : '' }}">
        {{-- ALL PRODUCTS --}}
        <li class="{{ Route::currentRouteName() === 'a.allproducts' ? 'active' : '' }}">
            <a href="{{ route('a.allproducts') }}" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-cart4" viewBox="0 0 16 16">
                    <path
                        d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l.5 2H5V5zM6 5v2h2V5zm3 0v2h2V5zm3 0v2h1.36l.5-2zm1.11 3H12v2h.61zM11 8H9v2h2zM8 8H6v2h2zM5 8H3.89l.5 2H5zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
                </svg>
                <span class="text">All Products</span>
            </a>
        </li>
        {{-- CATEGORY --}}
        <li class="{{ Route::currentRouteName() === 'a.addproducts' ? 'active' : '' }}">
            <a href="" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-ui-checks-grid" viewBox="0 0 16 16">
                    <path
                        d="M2 10h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1m9-9h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1m0 9a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1zm0-10a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zM2 9a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2zm7 2a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-3a2 2 0 0 1-2-2zM0 2a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5.354.854a.5.5 0 1 0-.708-.708L3 3.793l-.646-.647a.5.5 0 1 0-.708.708l1 1a.5.5 0 0 0 .708 0z" />
                </svg>
                <span class="text">Category</span>
            </a>
        </li>
        {{-- COLLECTION --}}
        <li class="{{ Route::currentRouteName() === 'a.addproducts' ? 'active' : '' }}">
            <a href="" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-collection-fill" viewBox="0 0 16 16">
                    <path
                        d="M0 13a1.5 1.5 0 0 0 1.5 1.5h13A1.5 1.5 0 0 0 16 13V6a1.5 1.5 0 0 0-1.5-1.5h-13A1.5 1.5 0 0 0 0 6zM2 3a.5.5 0 0 0 .5.5h11a.5.5 0 0 0 0-1h-11A.5.5 0 0 0 2 3m2-2a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 0-1h-7A.5.5 0 0 0 4 1" />
                </svg>
                <span class="text">Collection</span>
            </a>
        </li>
        {{-- ARCHIVE --}}
        <li class="{{ Route::currentRouteName() === 'a.addproducts' ? 'active' : '' }}">
            <a href="" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-archive" viewBox="0 0 16 16">
                    <path
                        d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                </svg>
                <span class="text">Archive</span>
            </a>
        </li>
        {{-- AR MODEL --}}
        <li class="{{ Route::currentRouteName() === 'a.addproducts' ? 'active' : '' }}">
            <a href="" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-badge-ar" viewBox="0 0 16 16">
                    <path
                        d="m3.794 11 .47-1.542H6.27L6.739 11H8L5.996 5.001H4.607L2.595 11zm1.503-4.852.734 2.426h-1.52l.734-2.426zm5.598-1.147H8.5V11h1.173V8.763h1.064L11.787 11h1.327L11.91 8.583C12.455 8.373 13 7.779 13 6.9c0-1.147-.773-1.9-2.105-1.9zm-1.222 2.87V5.933h1.05c.63 0 1.05.347 1.05.989 0 .633-.408.95-1.067.95z" />
                    <path
                        d="M14 3a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z" />
                </svg>
                <span class="text">AR Model</span>
            </a>
        </li>
        {{-- REVIEWS --}}
        <li class="{{ Route::currentRouteName() === 'a.productreviews' ? 'active' : '' }}">
            <a href="{{ route('a.productreviews') }}" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-bag-heart icon" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M10.5 3.5a2.5 2.5 0 0 0-5 0V4h5zm1 0V4H15v10a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V4h3.5v-.5a3.5 3.5 0 1 1 7 0M14 14V5H2v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1M8 7.993c1.664-1.711 5.825 1.283 0 5.132-5.825-3.85-1.664-6.843 0-5.132" />
                </svg>
                <span class="text">Product Reviews</span>
            </a>
        </li>
        {{-- GALLERY --}}
        <li class="{{ Route::currentRouteName() === 'a.productgallery' ? 'active' : '' }}">
            <a href="{{ route('a.productgallery') }}" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-image-fill icon" viewBox="0 0 16 16">
                    <path
                        d="M.002 3a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2zm1 9v1a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062zm5-6.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0" />
                </svg>
                <span class="text">Product Gallery</span>
            </a>
        </li>
    </ul>
</li>


{{-- ORDERS --}}
<li>
    {{-- BUTTON --}}
    <button class="menu-item" onclick="toggleMenu(this)" id="DropdownBtn">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-clipboard-check" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0L6 9.707a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0" />
            <path
                d="M10 1.5v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1h4zm-5 0A1.5 1.5 0 0 0 3.5 3v11A1.5 1.5 0 0 0 5 15.5h6A1.5 1.5 0 0 0 12.5 14V3A1.5 1.5 0 0 0 11 1.5h-1V1a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v.5H5z" />
        </svg>
        <span class="text">Orders</span>
        <i class="fa-solid fa-caret-down"></i>
    </button>
    <ul id="DropdownMenu3" class="DropdownMenu {{ Request::routeIs('client.client.*') ? 'show' : '' }}">
        {{-- ALL ORDERS --}}
        <li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    fill="currentColor" class="bi bi-card-checklist" viewBox="0 0 16 16">
                    <path
                        d="M14.5 3a.5.5 0 0 1 .5.5v10a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h13zm-13-1A1.5 1.5 0 0 0 0 3.5v10A1.5 1.5 0 0 0 1.5 15h13a1.5 1.5 0 0 0 1.5-1.5v-10A1.5 1.5 0 0 0 14.5 2h-13z" />
                    <path
                        d="M10 5.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-6.854-2.354a.5.5 0 0 0-.708.708l1 1a.5.5 0 0 0 .708 0l2-2a.5.5 0 1 0-.708-.708L4.5 6.793l-.854-.647zM3.146 9.646a.5.5 0 0 1 .708 0L4.5 10.293l1.646-1.647a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-1-1a.5.5 0 0 1 0-.708z" />
                </svg>
                <span class="text">All Orders</span>
            </a>
        </li>
        <li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    fill="currentColor" class="bi bi-arrow-return-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M1.5 1.5a.5.5 0 0 1 .5.5v4a.5.5 0 0 0 .5.5h7.793l-2.147-2.146a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 7H2.5A1.5 1.5 0 0 1 1 5.5v-4a.5.5 0 0 1 .5-.5z" />
                </svg>
                <span class="text">Returns and Refunds</span>
            </a>
        </li>
        <li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    fill="currentColor" class="bi bi-truck" viewBox="0 0 16 16">
                    <path
                        d="M0 1a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v3h2.293a1 1 0 0 1 .707.293l1.707 1.707A1 1 0 0 1 16 6.707V10a1 1 0 0 1-1 1h-1a2 2 0 1 1-4 0H6a2 2 0 1 1-4 0H1a1 1 0 0 1-1-1V1zM10 1H1v9h1a2 2 0 1 1 4 0h4a2 2 0 1 1 4 0h1V6.707L13.293 5H10V1z" />
                </svg>
                <span class="text">Order Tracking</span>
            </a>
        </li>
    </ul>
</li>


{{-- CUSTOMERS --}}
<li>
    <button class="menu-item" onclick="toggleMenu(this)" id="DropdownBtn">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-people" viewBox="0 0 16 16">
            <path
                d="M5.5 7a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM13 8a2 2 0 1 0-1.999-2A2 2 0 0 0 13 8zM1 14s-1 0-1-1 1-4 5.5-4S11 13 11 13s0 1-1 1H1zm12.5 0a3.5 3.5 0 0 0 3.5-3.5 4.5 4.5 0 0 0-5-4.473v1.001a3.5 3.5 0 0 1 1.5 6.972z" />
        </svg>
        <span class="text">Customers</span>
        <i class="fa-solid fa-caret-down"></i>
    </button>
    <ul id="DropdownMenu3" class="DropdownMenu {{ Request::routeIs('client.client.*') ? 'show' : '' }}">
        <li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                    <path
                        d="M13 7c1.105 0 2-.672 2-1.5S14.105 4 13 4s-2 .672-2 1.5S11.895 7 13 7zM5.5 6a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM13 8c-1.5 0-4 .9-4 2.5V13h8v-2.5C17 8.9 14.5 8 13 8zM5.5 7C3 7 0 8.5 0 11v2h11v-2c0-2.5-3-4-5.5-4z" />
                </svg>
                <span class="text">List</span>
            </a>
        </li>
    </ul>
</li>


{{-- INVENTORY --}}
<li>
    <button class="menu-item" onclick="toggleMenu(this)" id="DropdownBtn">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-boxes" viewBox="0 0 16 16">
            <path
                d="M4.81.063a.5.5 0 0 0-.32 0l-4 1.333A.5.5 0 0 0 0 1.875V6.5a.5.5 0 0 0 .32.47l4 1.5a.5.5 0 0 0 .36 0l4-1.5a.5.5 0 0 0 .32-.47V1.875a.5.5 0 0 0-.49-.479L4.81.063zM1 2.17l3 1V7L1 6V2.17zM5 7V3.17l3-1V6l-3 1z" />
            <path
                d="M11.81 5.063a.5.5 0 0 0-.32 0l-4 1.333A.5.5 0 0 0 7 6.875V11.5a.5.5 0 0 0 .32.47l4 1.5a.5.5 0 0 0 .36 0l4-1.5a.5.5 0 0 0 .32-.47V6.875a.5.5 0 0 0-.49-.479l-4-1.333zM8 7.17l3 1V12l-3-1V7.17zM12 12V8.17l3-1V11l-3 1z" />
        </svg>
        <span class="text">Inventory</span>
        <i class="fa-solid fa-caret-down"></i>
    </button>
    <ul id="DropdownMenu3" class="DropdownMenu {{ Request::routeIs('client.client.*') ? 'show' : '' }}">
        <li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                    <path
                        d="M13 7c1.105 0 2-.672 2-1.5S14.105 4 13 4s-2 .672-2 1.5S11.895 7 13 7zM5.5 6a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM13 8c-1.5 0-4 .9-4 2.5V13h8v-2.5C17 8.9 14.5 8 13 8zM5.5 7C3 7 0 8.5 0 11v2h11v-2c0-2.5-3-4-5.5-4z" />
                </svg>
                <span class="text">Items</span>
            </a>
        </li>
        <li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                    <path
                        d="M13 7c1.105 0 2-.672 2-1.5S14.105 4 13 4s-2 .672-2 1.5S11.895 7 13 7zM5.5 6a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM13 8c-1.5 0-4 .9-4 2.5V13h8v-2.5C17 8.9 14.5 8 13 8zM5.5 7C3 7 0 8.5 0 11v2h11v-2c0-2.5-3-4-5.5-4z" />
                </svg>
                <span class="text">Variants</span>
            </a>
        </li>
    </ul>
</li>


{{-- PROMOTIONS --}}
<li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-tag icon" viewBox="0 0 16 16">
            <path d="M6 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m-1 0a.5.5 0 1 0-1 0 .5.5 0 0 0 1 0" />
            <path
                d="M2 1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 1 6.586V2a1 1 0 0 1 1-1m0 5.586 7 7L13.586 9l-7-7H2z" />
        </svg>
        <span class="text">Promotions</span>
    </a>
</li>

{{-- <li>
    <button class="menu-item" onclick="toggleMenu(this)" id="DropdownBtn3">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-clipboard-check" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0L6 9.707a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0" />
            <path
                d="M10 1.5v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1h4zm-5 0A1.5 1.5 0 0 0 3.5 3v11A1.5 1.5 0 0 0 5 15.5h6A1.5 1.5 0 0 0 12.5 14V3A1.5 1.5 0 0 0 11 1.5h-1V1a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v.5H5z" />
        </svg>
        <span class="text">Orders</span>
        <i class="fa-solid fa-caret-down"></i>
    </button>
    <ul id="DropdownMenu3" class="DropdownMenu {{ Request::routeIs('client.client.*') ? 'show' : '' }}">
        <li class="{{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-item">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    fill="currentColor" class="bi bi-card-checklist" viewBox="0 0 16 16">
                    <path
                        d="M14.5 3a.5.5 0 0 1 .5.5v10a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h13zm-13-1A1.5 1.5 0 0 0 0 3.5v10A1.5 1.5 0 0 0 1.5 15h13a1.5 1.5 0 0 0 1.5-1.5v-10A1.5 1.5 0 0 0 14.5 2h-13z" />
                    <path
                        d="M10 5.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-6.854-2.354a.5.5 0 0 0-.708.708l1 1a.5.5 0 0 0 .708 0l2-2a.5.5 0 1 0-.708-.708L4.5 6.793l-.854-.647zM3.146 9.646a.5.5 0 0 1 .708 0L4.5 10.293l1.646-1.647a.5.5 0 0 1 .708.708l-2 2a.5.5 0 0 1-.708 0l-1-1a.5.5 0 0 1 0-.708z" />
                </svg>
                <span class="text">All Orders</span>
            </a>
        </li>
</li> --}}
