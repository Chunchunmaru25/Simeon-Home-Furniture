<!-- Banner Section Begin -->
<section class="banner spad">
    <div class="container">
        <div class="row">
            <!-- First Banner Item -->
            <div class="col-lg-7 offset-lg-4">
                <div class="skeleton-container">
                    <!-- Skeleton Placeholders -->
                    <div class="skeleton skeleton-image"></div>
                    <div class="skeleton skeleton-text"></div>

                    <!-- Real Content (Hidden Initially) -->
                    @php
                        // Get the sofa category
                        $sofas = App\Models\Category::where('type', 'S_2KP')
                            ->where('title', 'S0F4')
                            ->where('description', 'S0F4')
                            ->first();
                    @endphp

                    <div class="real-content">
                        @if ($sofas)
                            @php
                                $product_id = $sofas->product_id ?? null;
                                $decryptId = $product_id ? Crypt::decryptString($product_id) : null;

                                $folderPath = $decryptId ? 'product_list/' . $decryptId . '/thumbnail' : null;

                                $thumbnailPath = $folderPath
                                    ? collect(Storage::disk('public')->files($folderPath))
                                        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                        ->first()
                                    : null;

                                // Fallback URL if no thumbnail
                                $imageUrl = $thumbnailPath
                                    ? asset('storage/' . $thumbnailPath)
                                    : asset('images/default/noimage.avif');

                                // Fallback route
                                $shopUrl = $product_id ? route('shop.details', ['product_id' => $product_id]) : '#';
                            @endphp

                            <div class="banner__item">
                                <div class="banner__item__pic" data-aos="fade-left">
                                    <img src="{{ $imageUrl }}"
                                        style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                        loading="lazy">
                                </div>
                                <div class="banner__item__text" data-aos="fade-right">
                                    <h2>SOFA</h2>
                                    <a href="{{ $shopUrl }}">Shop now</a>
                                </div>
                            </div>
                        @else
                            @php
                                // Max per page
                                $MAX_RECOMMENDATIONS = 1;
                                $allProducts = [];

                                // 1. UBCF finalRecommendations
                                if (!empty($finalRecommendations)) {
                                    foreach ($finalRecommendations as $pid => $score) {
                                        $allProducts[] = $pid;
                                    }
                                }

                                // 2. finalRanking fallback
                                if (!empty($finalRanking)) {
                                    foreach ($finalRanking as $rank => $productIds) {
                                        foreach ($productIds as $pid) {
                                            if (!in_array($pid, $allProducts)) {
                                                $allProducts[] = $pid;
                                            }
                                        }
                                    }
                                }

                                // 3. remainingProducts fallback
                                if (!empty($remainingProducts)) {
                                    foreach ($remainingProducts as $product) {
                                        $pid = is_object($product) ? $product->product_id : $product;
                                        if (!in_array($pid, $allProducts)) {
                                            $allProducts[] = $pid;
                                        }
                                    }
                                }
                                if (empty($finalRecommendations) && empty($finalRanking) && empty($remainingProducts)) {
                                    $product_id = App\Models\Product::inRandomOrder()->limit(5)->value('product_id');
                                    $allProducts[] = $product_id;
                                }
                                $allProducts = array_values(array_unique($allProducts));

                                $products = App\Models\Product::whereIn('product_id', $allProducts)->get();

                                $firstSofa = $products
                                    ->filter(function ($product) {
                                        return str_contains(strtolower($product->name), 'sofa') ||
                                            str_contains(strtolower($product->description), 'sofa');
                                    })
                                    ->shuffle()
                                    ->first();

                                if ($firstSofa) {
                                    $sofas = $firstSofa->product_id;
                                } else {
                                    $sofas = null;
                                }
                            @endphp
                            @if ($sofas)
                                @php
                                    $product_id = $sofas ?? null;
                                    $decryptId = $product_id ? Crypt::decryptString($product_id) : null;

                                    $folderPath = $decryptId ? 'product_list/' . $decryptId . '/thumbnail' : null;

                                    $thumbnailPath = $folderPath
                                        ? collect(Storage::disk('public')->files($folderPath))
                                            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                            ->first()
                                        : null;

                                    // Fallback URL if no thumbnail
                                    $imageUrl = $thumbnailPath
                                        ? asset('storage/' . $thumbnailPath)
                                        : asset('images/default/noimage.avif');

                                    // Fallback route
                                    $shopUrl = $product_id ? route('shop.details', ['product_id' => $product_id]) : '#';
                                @endphp

                                <div class="banner__item">
                                    <div class="banner__item__pic" data-aos="fade-left">
                                        <img src="{{ $imageUrl }}"
                                            style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                            loading="lazy">
                                    </div>
                                    <div class="banner__item__text" data-aos="fade-right">
                                        <h2>SOFA</h2>
                                        <a href="{{ $shopUrl }}">Shop now</a>
                                    </div>
                                </div>
                            @else
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            <!-- Second Banner Item -->
            <div class="col-lg-5">
                <div class="skeleton-container">
                    <!-- Skeleton Placeholders -->
                    <div class="skeleton skeleton-image"></div>
                    <div class="skeleton skeleton-text"></div>

                    <!-- Real Content (Hidden Initially) -->
                    <div class="real-content">
                        @php
                            // Get the tables category using the provided filters
                            $tables = App\Models\Category::where('type', 'S_2KP')
                                ->where('title', 'T4B73')
                                ->where('description', 'T4B73')
                                ->first();
                        @endphp

                        @if ($tables)
                            @php
                                $product_id = $tables->product_id ?? null;
                                $decryptId = $product_id ? Crypt::decryptString($product_id) : null;

                                $folderPath = $decryptId ? 'product_list/' . $decryptId . '/thumbnail' : null;

                                $thumbnailPath = $folderPath
                                    ? collect(Storage::disk('public')->files($folderPath))
                                        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                        ->first()
                                    : null;

                                // Fallback URL if no thumbnail found
                                $imageUrl = $thumbnailPath
                                    ? asset('storage/' . $thumbnailPath)
                                    : asset('images/default/noimage.avif');

                                // Fallback route if no product_id
                                $shopUrl = $product_id ? route('shop.details', ['product_id' => $product_id]) : '#';
                            @endphp

                            <div class="banner__item banner__item--middle">
                                <div class="banner__item__pic" data-aos="fade-right">
                                    <img src="{{ $imageUrl }}"
                                        style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                        loading="lazy" alt="Tables">
                                </div>
                                <div class="banner__item__text" data-aos="fade-right">
                                    <h2>TABLES</h2>
                                    <a href="{{ $shopUrl }}">Shop now</a>
                                </div>
                            </div>
                        @else
                            @php
                                // Max per page
                                $MAX_RECOMMENDATIONS = 1;
                                $allProducts = [];

                                // 1. UBCF finalRecommendations
                                if (!empty($finalRecommendations)) {
                                    foreach ($finalRecommendations as $pid => $score) {
                                        $allProducts[] = $pid;
                                    }
                                }

                                // 2. finalRanking fallback
                                if (!empty($finalRanking)) {
                                    foreach ($finalRanking as $rank => $productIds) {
                                        foreach ($productIds as $pid) {
                                            if (!in_array($pid, $allProducts)) {
                                                $allProducts[] = $pid;
                                            }
                                        }
                                    }
                                }

                                // 3. remainingProducts fallback
                                if (!empty($remainingProducts)) {
                                    foreach ($remainingProducts as $product) {
                                        $pid = is_object($product) ? $product->product_id : $product;
                                        if (!in_array($pid, $allProducts)) {
                                            $allProducts[] = $pid;
                                        }
                                    }
                                }
                                if (empty($finalRecommendations) && empty($finalRanking) && empty($remainingProducts)) {
                                    $product_id = App\Models\Product::inRandomOrder()->limit(5)->value('product_id');
                                    $allProducts[] = $product_id;
                                }
                                $allProducts = array_values(array_unique($allProducts));

                                $products = App\Models\Product::whereIn('product_id', $allProducts)->get();

                                $firstTable = $products
                                    ->filter(function ($product) {
                                        return str_contains(strtolower($product->name), 'table') ||
                                            str_contains(strtolower($product->description), 'table');
                                    })
                                    ->shuffle()
                                    ->first();

                                if ($firstTable) {
                                    $tables = $firstTable->product_id;
                                } else {
                                    $tables = null;
                                }
                            @endphp
                            @if ($tables)
                                @php
                                    $product_id = $tables ?? null;
                                    $decryptId = $product_id ? Crypt::decryptString($product_id) : null;

                                    $folderPath = $decryptId ? 'product_list/' . $decryptId . '/thumbnail' : null;

                                    $thumbnailPath = $folderPath
                                        ? collect(Storage::disk('public')->files($folderPath))
                                            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                            ->first()
                                        : null;

                                    // Fallback URL if no thumbnail
                                    $imageUrl = $thumbnailPath
                                        ? asset('storage/' . $thumbnailPath)
                                        : asset('images/default/noimage.avif');

                                    // Fallback route
                                    $shopUrl = $product_id ? route('shop.details', ['product_id' => $product_id]) : '#';
                                @endphp

                                <div class="banner__item banner__item--middle">
                                    <div class="banner__item__pic" data-aos="fade-right">
                                        <img src="{{ $imageUrl }}"
                                            style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                            loading="lazy" alt="Tables">
                                    </div>
                                    <div class="banner__item__text" data-aos="fade-right">
                                        <h2>TABLES</h2>
                                        <a href="{{ $shopUrl }}">Shop now</a>
                                    </div>
                                </div>
                            @else
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            <!-- Third Banner Item -->
            <!-- Third Banner Item -->
            <div class="col-lg-7">
                <div class="skeleton-container">
                    <!-- Skeleton Placeholders -->
                    <div class="skeleton skeleton-image"></div>
                    <div class="skeleton skeleton-text"></div>

                    <!-- Real Content (Hidden Initially) -->
                    <div class="real-content">
                        @php
                            // Get the chairs category
                            $chairs = App\Models\Category::where('type', 'S_2KP')
                                ->where('title', 'C#41R')
                                ->where('description', 'C#41R')
                                ->first();
                        @endphp

                        @if ($chairs)
                            @php
                                $product_id = $chairs->product_id ?? null;
                                $decryptId = $product_id ? Crypt::decryptString($product_id) : null;

                                $folderPath = $decryptId ? 'product_list/' . $decryptId . '/thumbnail' : null;

                                $thumbnailPath = $folderPath
                                    ? collect(Storage::disk('public')->files($folderPath))
                                        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                        ->first()
                                    : null;

                                // Fallback URL if no thumbnail found
                                $imageUrl = $thumbnailPath
                                    ? asset('storage/' . $thumbnailPath)
                                    : asset('images/default/noimage.avif');

                                // Fallback route if no product_id
                                $shopUrl = $product_id ? route('shop.details', ['product_id' => $product_id]) : '#';
                            @endphp

                            <div class="banner__item banner__item--last">
                                <div class="banner__item__pic" data-aos="fade-left">
                                    <img src="{{ $imageUrl }}"
                                        style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                        loading="lazy" alt="Chairs">
                                </div>
                                <div class="banner__item__text" data-aos="fade-left">
                                    <h2>CHAIRS</h2>
                                    <a href="{{ $shopUrl }}">Shop now</a>
                                </div>
                            </div>
                        @else
                            @php
                                // Max per page
                                $MAX_RECOMMENDATIONS = 1;
                                $allProducts = [];

                                // 1. UBCF finalRecommendations
                                if (!empty($finalRecommendations)) {
                                    foreach ($finalRecommendations as $pid => $score) {
                                        $allProducts[] = $pid;
                                    }
                                }

                                // 2. finalRanking fallback
                                if (!empty($finalRanking)) {
                                    foreach ($finalRanking as $rank => $productIds) {
                                        foreach ($productIds as $pid) {
                                            if (!in_array($pid, $allProducts)) {
                                                $allProducts[] = $pid;
                                            }
                                        }
                                    }
                                }

                                // 3. remainingProducts fallback
                                if (!empty($remainingProducts)) {
                                    foreach ($remainingProducts as $product) {
                                        $pid = is_object($product) ? $product->product_id : $product;
                                        if (!in_array($pid, $allProducts)) {
                                            $allProducts[] = $pid;
                                        }
                                    }
                                }
                                if (empty($finalRecommendations) && empty($finalRanking) && empty($remainingProducts)) {
                                    $product_id = App\Models\Product::inRandomOrder()->limit(5)->value('product_id');
                                    $allProducts[] = $product_id;
                                }
                                $allProducts = array_values(array_unique($allProducts));

                                $products = App\Models\Product::whereIn('product_id', $allProducts)->get();

                                $firstChair = $products
                                    ->filter(function ($product) {
                                        return str_contains(strtolower($product->name), 'chair') ||
                                            str_contains(strtolower($product->description), 'chair');
                                    })
                                    ->shuffle()
                                    ->first();

                                if ($firstChair) {
                                    $chairs = $firstChair->product_id;
                                } else {
                                    $chairs = null;
                                }
                            @endphp
                            @if ($chairs)
                                @php
                                    $product_id = $chairs ?? null;
                                    $decryptId = $product_id ? Crypt::decryptString($product_id) : null;

                                    $folderPath = $decryptId ? 'product_list/' . $decryptId . '/thumbnail' : null;

                                    $thumbnailPath = $folderPath
                                        ? collect(Storage::disk('public')->files($folderPath))
                                            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                            ->first()
                                        : null;

                                    // Fallback URL if no thumbnail
                                    $imageUrl = $thumbnailPath
                                        ? asset('storage/' . $thumbnailPath)
                                        : asset('images/default/noimage.avif');

                                    // Fallback route
                                    $shopUrl = $product_id ? route('shop.details', ['product_id' => $product_id]) : '#';
                                @endphp

                                <div class="banner__item banner__item--last">
                                    <div class="banner__item__pic" data-aos="fade-left">
                                        <img src="{{ $imageUrl }}"
                                            style="width: 500px; height: 700px; object-fit: cover; border-radius: 8px;"
                                            loading="lazy" alt="Chairs">
                                    </div>
                                    <div class="banner__item__text" data-aos="fade-left">
                                        <h2>CHAIRS</h2>
                                        <a href="{{ $shopUrl }}">Shop now</a>
                                    </div>
                                </div>
                            @else
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Banner Section End -->
