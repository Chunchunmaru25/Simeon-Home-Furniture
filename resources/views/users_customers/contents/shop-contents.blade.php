@php
    use App\Models\Inventory;
    use App\Models\discount;
    use App\Models\Product;
    use App\Models\User;
    use App\Models\Client;
    use App\Models\Cart;

    $MAX_RECOMMENDATIONS = PHP_INT_MAX;
    $collected = [];
    $allProducts = [];

    if (!empty($finalRanking)) {
        foreach ($finalRanking as $rank => $productIds) {
            foreach ($productIds as $pid) {
                $allProducts[] = $pid;
            }
        }
    }

    if (!empty($remainingProducts)) {
        foreach ($remainingProducts as $product) {
            $pid = is_object($product) ? $product->product_id : $product;
            $allProducts[] = $pid;
        }
    }

    $allProducts = array_slice($allProducts, 0, $MAX_RECOMMENDATIONS);

    $perPage = 24;
    $currentPage = request()->get('page', 1);
    $paginatedProducts = array_slice($allProducts, ($currentPage - 1) * $perPage, $perPage);
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
        $paginatedProducts,
        count($allProducts),
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'pageName' => 'page'],
    );

@endphp
<style>
    .product__hover li a {
        width: 50px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product__hover li a img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        pointer-events: none;
        display: block;
    }

    .shop-header {
        font-size: 18px;
        font-weight: bold;
        text-align: left;
        color: #333;
        margin: 20px
    }

    .filter-container {
        margin: 20px;
    }
</style>
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-option">
    <div class="container breadcrumb-margin">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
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

<!-- Shop Section Begin -->
<div class="shop-container">

    <div class="filter-container">
        <div class="shop-filter custom-buttons">
            <div class="filter-btn js-show-filter">
                <i class="icon-filter zmdi zmdi-filter-list"></i>
                <i class="icon-close-filter zmdi zmdi-close dis-none"></i>
                Filter
            </div>

            <div class="search-btn js-show-search">
                <i class="icon-search zmdi zmdi-search"></i>
                <i class="icon-close-search zmdi zmdi-close dis-none"></i>
                Search
            </div>
        </div>
    </div>

    <div>
        <div class="shop-header">
            <p>Showing {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }}
                results</p>
        </div>
    </div>

    @include('users_customers.components.shop-filter')
    <div class="products-container">

        @foreach ($paginator as $pid)
            @if (count($collected) >= $MAX_RECOMMENDATIONS)
                @break
            @endif

            @php
                $collected[] = $pid;
                $decryptedPid = Crypt::decryptString($pid);

                $thumnailpath = 'product_list/' . $decryptedPid . '/' . 'thumbnail';
                $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                    ->values()
                    ->first();
                $thumbnailUrl = $thumbnails ? Storage::url($thumbnails) : null;

                $user_id = Auth::user();

                $productDetails = Product::where('product_id', $pid)->first();
                $inventoryDetails = Inventory::where('product_id', $pid)->first();
                $Discount = Discount::where('product_id', $pid)->first();

                $HasModel = true;
                if ($productDetails->HasModel <= 0 || $productDetails->HasModel === null) {
                    $HasModel = false;
                } else {
                    $HasModel = true;
                }

                $hasdiscount = true;
                if ($Discount->discount_value <= 0 || $Discount->discount_value === null) {
                    $hasdiscount = false;
                    $totalPrice = $Discount->price;
                } else {
                    $hasdiscount = true;
                    $totalPrice =
                        $Discount && !is_null($Discount->discount_value)
                            ? $inventoryDetails->price - $inventoryDetails->price * ($Discount->discount_value / 100)
                            : null;
                }

                if (!$productDetails || $productDetails->display == 0) {
                    continue;
                }

                $Modelfolder = 'product_list/' . $decryptedPid . '/Model/';
                $existModelFolder = Storage::disk('public')->exists($Modelfolder);
                if (!$existModelFolder) {
                    dd('Model Folder does not exist', $Modelfolder);
                }
                $ModelFile = collect(Storage::disk('public')->files($Modelfolder))
                    ->filter(fn($file) => preg_match('/\.(glb)$/i', $file))
                    ->first();

                $ModelFileUrl = asset('storage/' . $ModelFile);

            @endphp

            <div class="product-card-wrapper">
                <div class="product__item">
                    <div class="product__item__pic set-bg"
                        data-setbg="{{ $thumbnailUrl ?? asset('images/default/noimage.avif') }}">
                        @if ($hasdiscount)
                            <span class="label">{{ $Discount->discount_value }}% Off</span>
                        @endif
                        <ul class="product__hover">
                            <li class="track-behavior" data-product="{{ $pid }}" data-action="click"><a
                                    href="{{ route('shop.details', ['product_id' => $pid]) }}"><img
                                        src="{{ asset('images/svg/view.svg') }}" alt=""><span>Details</span></a>
                            </li>
                            @if ($HasModel)
                                <li class="track-behavior" data-product="{{ $pid }}" data-action="click"><a
                                        href="{{ route('shop.detailsAR', ['product_id' => $pid]) }}"><img
                                            src="{{ asset('images/svg/ar-symbol-svgrepo-com.svg') }}"
                                            alt=""><span>AR</span></a>
                                </li>
                            @else
                                <li class="track-behavior" data-product="{{ $pid }}" data-action="click"><a
                                        href="{{ route('shop.details', ['product_id' => $pid]) }}"><img
                                            src="{{ asset('images/svg/no-Ar.svg') }}"
                                            alt=""><span>AR</span></a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <div class="product__item__text">
                        <h6>{{ $productDetails->name }}</h6>
                        <a href="{{ route('shop.details', ['product_id' => $pid]) }}" class="add-cart">View Product</a>
                        <div class="rating">
                            <i class="fa fa-star-o"></i>
                            <i class="fa fa-star-o"></i>
                            <i class="fa fa-star-o"></i>
                            <i class="fa fa-star-o"></i>
                            <i class="fa fa-star-o"></i>
                        </div>
                        @if ($hasdiscount)
                            <div style="display: flex; justify-content: column; gap: 20px;">
                                <h5>&#8369;{{ number_format($totalPrice ?? '0.00') }}</h5>
                                <h5
                                    style="color:red; text-decoration: line-through; font-weight: lighter; font-size: smaller;">
                                    &#8369;{{ number_format($inventoryDetails->price ?? '0.00') }}</h5>
                            </div>
                        @else
                            <h5>&#8369;{{ number_format($inventoryDetails->price ?? '0.00') }}</h5>
                        @endif
                        {{-- <div class="product__color__select">
                            <label for="pc-4"><input type="radio" id="pc-4"></label>
                            <label class="active black" for="pc-5"><input type="radio" id="pc-5"></label>
                            <label class="grey" for="pc-6"><input type="radio" id="pc-6"></label>
                        </div> --}}
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    <!-- Pagination Links -->
    <div class="pagination-container" style="text-align: center; margin: 20px;">
        {{ $paginator->links('pagination::simple-tailwind') }}

    </div>

</div>
