    <!-- Modal Search -->
    <div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
        <div class="container-search-header">
            <button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
                <img src="{{ asset('cozastore-master/images/icons/icon-close2.png') }}" alt="CLOSE">
            </button>

            <form class="wrap-search-header flex-w p-l-15" action="{{ route('shop.index') }}" method="GET">
                <button class="flex-c-m trans-04">
                    <i class="zmdi zmdi-search"></i>
                </button>
                <input class="plh3" type="text" name="search" placeholder="Search..."
                    value="{{ request('search') }}">
            </form>
            <h5 class="cat-list-title">Browse Categories</h5>

            <ul class="cat-list">
                <li class="cat-list-item">
                    <a href="{{ route('shop.index', ['search' => 'Sofa']) }}">Sofa</a>
                </li>
                <li class="cat-list-item">
                    <a href="{{ route('shop.index', ['search' => 'Table']) }}">Table</a>
                </li>
                <li class="cat-list-item">
                    <a href="{{ route('shop.index', ['search' => 'Bedframe']) }}">BedFrame</a>
                </li>
                <li class="cat-list-item">
                    <a href="{{ route('shop.index', ['search' => 'Accessories']) }}">Accessories</a>
                </li>
                <li class="cat-list-item">
                    <a href="{{ route('shop.index', ['search' => 'Chair']) }}">Chair</a>
                </li>
            </ul>
        </div>
    </div>
