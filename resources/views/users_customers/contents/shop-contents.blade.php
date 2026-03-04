@php
    use App\Models\Inventory;
    use App\Models\Discount;
    use App\Models\Product;
    use Carbon\Carbon;
    use Illuminate\Pagination\LengthAwarePaginator;

    // Max per page
    $MAX_RECOMMENDATIONS = PHP_INT_MAX;
    $perPage = 24;
    $currentPage = request()->get('page', 1);

    $allProducts = [];

    // 1. UBCF finalRecommendations
    if (!empty($finalRecommendations)) {
        foreach ($finalRecommendations as $pid => $score) {
            $allProducts[] = $pid;
        }
    }

    // 2. finalRanking fallback
    if (count($allProducts) < $perPage && !empty($finalRanking)) {
        foreach ($finalRanking as $rank => $productIds) {
            foreach ($productIds as $pid) {
                if (!in_array($pid, $allProducts)) {
                    $allProducts[] = $pid;
                }
            }
        }
    }

    // 3. remainingProducts fallback
    if (count($allProducts) < $perPage && !empty($remainingProducts)) {
        foreach ($remainingProducts as $product) {
            $pid = is_object($product) ? $product->product_id : $product;
            if (!in_array($pid, $allProducts)) {
                $allProducts[] = $pid;
            }
        }
    }

    $allProducts = array_values(array_unique($allProducts));
    $totalProducts = count($allProducts);

    // Step 2: Paginate manually
    $paginatedProducts = array_slice($allProducts, ($currentPage - 1) * $perPage, $perPage);

    $paginator = new LengthAwarePaginator($paginatedProducts, $totalProducts, $perPage, $currentPage, [
        'path' => request()->url(),
        'pageName' => 'page',
    ]);

    $collected = [];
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
{{-- <pre>
finalRecommendations: {{ json_encode($finalRecommendations) }}
finalRanking: {{ json_encode($finalRanking) }}
remainingProducts count: {{ count($remainingProducts) }}
</pre> --}}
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

                // Thumbnail
                $thumbnailPath = 'product_list/' . $decryptedPid . '/thumbnail';
                $thumbnailFile = collect(Storage::disk('public')->files($thumbnailPath ?? ''))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                    ->first();

                $thumbnailUrl = $thumbnailFile ? Storage::url($thumbnailFile) : null;

                // Models
                $productDetails = Product::where('product_id', $pid)->first();
                $inventoryDetails = Inventory::where('product_id', $pid)->first();
                $Discount = Discount::where('product_id', $pid)->first();

                if (!$productDetails || $productDetails->display == 0) {
                    continue;
                }

                $HasModel = !empty($productDetails->HasModel) && $productDetails->HasModel > 0;

                $hasdiscount = false;
                $displayPrice = $inventoryDetails->price ?? 0;
                $originalPrice = $inventoryDetails->price ?? 0;
                $discountRate = 0;

                if ($Discount && $Discount->discount_value > 0) {
                    $tz = 'Asia/Manila';
                    $now = Carbon::now($tz);

                    $startsAt = $Discount->starts_at ? Carbon::parse($Discount->starts_at)->setTimezone($tz) : null;

                    $endsAt = $Discount->ends_at ? Carbon::parse($Discount->ends_at)->setTimezone($tz) : null;

                    $isActive = true;

                    if ($startsAt) {
                        $isActive = $isActive && $now->gte($startsAt);
                    }

                    if ($endsAt) {
                        $isActive = $isActive && $now->lt($endsAt);
                    }

                    if ($isActive) {
                        $hasdiscount = true;
                        $discountRate = $Discount->discount_value;
                        $displayPrice = $originalPrice * (1 - $discountRate / 100);
                    }
                }

                // Model folder
                $ModelFileUrl = null;
                $modelFolder = 'product_list/' . $decryptedPid . '/Model/';

                if (Storage::disk('public')->exists($modelFolder)) {
                    $ModelFile = collect(Storage::disk('public')->files($modelFolder))
                        ->filter(fn($file) => preg_match('/\.(glb)$/i', $file))
                        ->first();

                    if ($ModelFile) {
                        $ModelFileUrl = asset('storage/' . $ModelFile);
                    }
                }
            @endphp

            <div class="product-card-wrapper">
                <div class="product__item">
                    <div class="product__item__pic set-bg"
                        data-setbg="{{ $thumbnailUrl ?? asset('images/default/noimage.avif') }}">
                        @if ($hasdiscount)
                            <span class="label">{{ $discountRate }}% Off</span>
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
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <h5>₱{{ number_format($displayPrice, 2) }}</h5>
                                <h5
                                    style="color: #e74c3c; text-decoration: line-through; font-weight: lighter; font-size: 0.92em;">
                                    ₱{{ number_format($originalPrice, 2) }}
                                </h5>
                            </div>
                        @else
                            <h5>₱{{ number_format($originalPrice, 2) }}</h5>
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
