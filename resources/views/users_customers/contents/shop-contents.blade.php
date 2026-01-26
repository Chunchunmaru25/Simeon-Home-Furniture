@php
    $MAX_RECOMMENDATIONS = 100;
    $collected = [];
@endphp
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
            <p>Showing 1–12 of 126 results</p>
        </div>
    </div>

    <style>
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

    @include('users_customers.components.shop-filter')

    <div class="products-container">

        {{-- STEP 1: Ranked products --}}
        @foreach ($finalRanking as $rank => $productIds)
            @foreach ($productIds as $pid)
                @if (count($collected) >= $MAX_RECOMMENDATIONS)
                    @break

                    2
                @endif

                @php
                    $collected[] = $pid;
                @endphp

                <div class="product-card-wrapper">
                    <div class="product__item">
                        <div class="product__item__pic set-bg" data-setbg="{{ asset('3D/images/AR-table.png') }}">
                            <span class="label">Sale</span>
                        </div>

                        <div class="product__item__text">
                            <h6>Product ID: {{ $pid }}</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <h5>67.24</h5>
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach

        {{-- STEP 2: Remaining products (BOTTOM ONLY) --}}
        @if (!empty($remainingProducts))
            @foreach ($remainingProducts as $product)
                @if (count($collected) >= $MAX_RECOMMENDATIONS)
                    @break
                @endif

                @php
                    $pid = is_object($product) ? $product->product_id : $product;
                    $collected[] = $pid;
                @endphp

                <div class="product-card-wrapper">
                    <div class="product__item">
                        <div class="product__item__text">
                            <h6>Product ID: {{ $pid }}</h6>
                            <span class="badge bg-secondary">Fallback</span>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

    </div>


    {{-- <div class="pagination">
        <div class="product-pagination">
            <a class="active" href="#">1</a>
            <a href="#">2</a>
            <a href="#">3</a>
            <span>...</span>
            <a href="#">21</a>
        </div>
    </div> --}}

</div>
