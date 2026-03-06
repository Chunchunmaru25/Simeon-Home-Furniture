    <link rel="stylesheet" href="{{ asset('css/skeleton.css') }}">
    <script src="{{ asset('js/main.js') }}"></script>
    @php
        $MAX_RECOMMENDATIONS = PHP_INT_MAX;
        $collected = [];
        $allProducts = [];
    @endphp
    <section class="hero">
        <div class="hero__slider owl-carousel">
            @php
                $heros = App\Models\Category::where('type', 'H_K2')->inRandomOrder()->get();
            @endphp
            @forelse($heros as $hero)
                @php
                    $product_id = $hero->product_id;
                    $decryptId = Crypt::decryptString($product_id);
                    $folderPath = 'product_list/' . $decryptId . '/thumbnail';
                    $thumbnailPath = collect(Storage::disk('public')->files($folderPath))
                        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                        ->values()
                        ->first();
                @endphp
                <div class="hero__items set-bg skeleton-container" data-setbg="{{ asset('storage/' . $thumbnailPath) }}">
                    <div class="skeleton skeleton-bg"></div>

                    <div class="container">
                        <div class="row">
                            <div class="col-xl-5 col-lg-7 col-md-8">
                                <div class="hero__text">
                                    <div class="skeleton skeleton-small"></div>
                                    <div class="skeleton skeleton-large"></div>
                                    <div class="skeleton skeleton-medium"></div>
                                    <div class="skeleton skeleton-medium"></div>
                                    <div class="skeleton skeleton-button"></div>
                                    <div class="mt-3">
                                        <span class="skeleton skeleton-icon"></span>
                                        <span class="skeleton skeleton-icon"></span>
                                        <span class="skeleton skeleton-icon"></span>
                                        <span class="skeleton skeleton-icon"></span>
                                    </div>

                                    <div class="real-content">
                                        <h6>Collection</h6>
                                        <h2>{{ $hero->title }}</h2>
                                        <p>{{ $hero->description }}</p>
                                        <a href="{{ route('shop.details', ['product_id' => $product_id]) }}"
                                            class="primary-btn">Shop now <span class="arrow_right"></span></a>
                                        <div class="hero__social">
                                            <a href="{{ route('admin.auth') }}"><i class="fa fa-facebook"></i></a>
                                            <a href="#"><i class="fa fa-twitter"></i></a>
                                            <a href="#"><i class="fa fa-pinterest"></i></a>
                                            <a href="#"><i class="fa fa-instagram"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                @php

                    $guestUserId = Illuminate\Support\Facades\Cookie::get('guest_user_id');
                    $allProducts = [];
                    if ($guestUserId) {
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
                    }

                    // If no guest_user_id OR no recommendations available, fallback to random products
                    if (!$guestUserId || empty($allProducts)) {
                        $randomProducts = App\Models\Product::inRandomOrder()->limit(5)->pluck('product_id')->toArray();
                        $allProducts = array_merge($allProducts, $randomProducts);
                    }

                    // Remove duplicates and reindex
                    $allProducts = array_values(array_unique($allProducts));
                @endphp
                @foreach ($allProducts as $product_id)
                    @php
                        $product = App\Models\Product::where('product_id', $product_id)->first();
                        $decryptId = Crypt::decryptString($product_id);
                        $folderPath = 'product_list/' . $decryptId . '/thumbnail';
                        $thumbnailPath = collect(Storage::disk('public')->files($folderPath))
                            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                            ->values()
                            ->first();
                    @endphp
                    <div class="hero__items set-bg skeleton-container"
                        data-setbg="{{ asset('storage/' . $thumbnailPath) }}">
                        <div class="skeleton skeleton-bg"></div>

                        <div class="container">
                            <div class="row">
                                <div class="col-xl-5 col-lg-7 col-md-8">
                                    <div class="hero__text">
                                        <div class="skeleton skeleton-small"></div>
                                        <div class="skeleton skeleton-large"></div>
                                        <div class="skeleton skeleton-medium"></div>
                                        <div class="skeleton skeleton-medium"></div>
                                        <div class="skeleton skeleton-button"></div>
                                        <div class="mt-3">
                                            <span class="skeleton skeleton-icon"></span>
                                            <span class="skeleton skeleton-icon"></span>
                                            <span class="skeleton skeleton-icon"></span>
                                            <span class="skeleton skeleton-icon"></span>
                                        </div>

                                        <div class="real-content">
                                            <h6>Collection</h6>
                                            <h2>{{ $product->name }}</h2>
                                            <p>{{ $product->description }}</p>
                                            <a href="{{ route('shop.details', ['product_id' => $product_id]) }}"
                                                class="primary-btn">Shop now <span class="arrow_right"></span></a>
                                            <div class="hero__social">
                                                <a href="{{ route('admin.auth') }}"><i class="fa fa-facebook"></i></a>
                                                <a href="#"><i class="fa fa-twitter"></i></a>
                                                <a href="#"><i class="fa fa-pinterest"></i></a>
                                                <a href="#"><i class="fa fa-instagram"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse

        </div>
    </section>
    <!-- Hero Section End -->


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
                                    if (
                                        empty($finalRecommendations) &&
                                        empty($finalRanking) &&
                                        empty($remainingProducts)
                                    ) {
                                        $product_id = App\Models\Product::inRandomOrder()
                                            ->limit(5)
                                            ->value('product_id');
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
                                        $shopUrl = $product_id
                                            ? route('shop.details', ['product_id' => $product_id])
                                            : '#';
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
                                    if (
                                        empty($finalRecommendations) &&
                                        empty($finalRanking) &&
                                        empty($remainingProducts)
                                    ) {
                                        $product_id = App\Models\Product::inRandomOrder()
                                            ->limit(5)
                                            ->value('product_id');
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
                                        $shopUrl = $product_id
                                            ? route('shop.details', ['product_id' => $product_id])
                                            : '#';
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
                                    if (
                                        empty($finalRecommendations) &&
                                        empty($finalRanking) &&
                                        empty($remainingProducts)
                                    ) {
                                        $product_id = App\Models\Product::inRandomOrder()
                                            ->limit(5)
                                            ->value('product_id');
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
                                        $shopUrl = $product_id
                                            ? route('shop.details', ['product_id' => $product_id])
                                            : '#';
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


    <!-- Start Product Section -->
    <div class="product-section">
        <div class="container">
            <div class="row">

                <!-- Start Column 1 -->
                <div class="col-md-12 col-lg-3 mb-5 mb-lg-0" data-aos="fade-right">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-large"></div> <!-- Title -->
                        <div class="skeleton skeleton-medium"></div> <!-- Paragraph 1 -->
                        <div class="skeleton skeleton-medium"></div> <!-- Paragraph 2 -->
                        <div class="skeleton skeleton-button"></div> <!-- Button -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <h2 class="mb-4 section-title">Crafted with excellent material.</h2>
                            <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea laborum fugit
                                iure
                                quod,
                                sunt ducimus voluptatibus quisquam aut mollitia obcaecati, quae, ipsam vel fugiat? Quia
                                inventore
                                hic aliquid cupiditate quaerat.</p>
                            <p><a href="#" class="explore-btn">Explore</a></p>
                        </div>
                    </div>
                </div>
                <!-- End Column 1 -->
                @php
                    $showcases = App\Models\Category::where('type', 'D_7XZ')->inRandomOrder()->limit(3)->get();
                @endphp
                @if ($showcases)
                    @forelse ($showcases as $showcase)
                        @php
                            $product_id = $showcase->product_id;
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
                        <!-- Start Column 2 -->
                        <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0" data-aos="fade-up">
                            <div class="skeleton-container">
                                <!-- Skeleton Placeholders -->
                                <div class="skeleton skeleton-image"></div>
                                <div class="skeleton skeleton-small"></div>
                                <div class="skeleton skeleton-icon"></div>

                                <!-- Real Content -->
                                <div class="real-content">
                                    <a class="product-item" href="{{ $shopUrl }}">
                                        <img src="{{ $imageUrl }}" class="img-fluid product-thumbnail"
                                            style="width: 400px; height: 500px; object-fit: cover;" loading="lazy">
                                        <h3 class="product-title">{{ $showcase->title }}</h3>
                                        <strong class="product-price">{{ $showcase->description }}3</strong>

                                        <span class="icon-cross">
                                            <img src="{{ asset('images/svg/plus.svg') }}" class="img-fluid"
                                                loading="lazy">
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- End Column 2 -->
                    @empty
                        @php
                            $products = App\Models\Product::inRandomOrder()->limit(3)->get();
                        @endphp
                        @foreach ($products as $product)
                            @php
                                $product_id = $product->product_id;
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
                            <!-- Start Column 2 -->
                            <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0" data-aos="fade-up">
                                <div class="skeleton-container">
                                    <!-- Skeleton Placeholders -->
                                    <div class="skeleton skeleton-image"></div>
                                    <div class="skeleton skeleton-small"></div>
                                    <div class="skeleton skeleton-icon"></div>

                                    <!-- Real Content -->
                                    <div class="real-content">
                                        <a class="product-item" href="{{ $shopUrl }}">
                                            <img src="{{ $imageUrl }}" class="img-fluid product-thumbnail"
                                                style="width: 400px; height: 500px; object-fit: cover;"
                                                loading="lazy">
                                            <h3 class="product-title">{{ $product->name }}</h3>
                                            <strong class="product-price">{{ $product->description }}3</strong>

                                            <span class="icon-cross">
                                                <img src="{{ asset('images/svg/plus.svg') }}" class="img-fluid"
                                                    loading="lazy">
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Column 2 -->
                        @endforeach
                    @endforelse
                @endif

            </div>
        </div>
    </div>
    <!-- End Product Section -->


    <!-- Deals Section Begin -->
    @php
        $weekly = App\Models\Category::where('type', 'W_4LK')->first();
    @endphp
    @if ($weekly)
        @php
            $product_id = $weekly->product_id;
            $discount = App\Models\discount::where('product_id', $product_id)->first();
            if (!$discount) {
                return;
            }

            $decryptId = $product_id ? Crypt::decryptString($product_id) : null;

            $folderPath = $decryptId ? 'product_list/' . $decryptId . '/thumbnail' : null;

            $thumbnailPath = $folderPath
                ? collect(Storage::disk('public')->files($folderPath))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                    ->first()
                : null;

            // Fallback URL if no thumbnail found
            $imageUrl = $thumbnailPath ? asset('storage/' . $thumbnailPath) : asset('images/default/noimage.avif');

            // Fallback route if no product_id
            $shopUrl = $product_id ? route('shop.details', ['product_id' => $product_id]) : '#';
        @endphp
        <section class="categories spad">
            <div class="container">
                <div class="row">
                    <!-- Column 1: Text -->
                    <div class="col-lg-3" data-aos="fade-right">
                        <div class="skeleton-container">
                            <div class="skeleton skeleton-large"></div>
                            <div class="real-content">
                                <div class="categories__text">
                                    <h2>Sofa<br /> <span>Bed Collection</span> <br /> Accessories</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column 2: Hot Deal Image -->
                    <div class="col-lg-4" data-aos="flip-right" data-aos-anchor-placement="top-bottom">
                        <div class="skeleton-container">
                            <!-- Skeleton Placeholders -->
                            <div class="skeleton skeleton-image" style="height: 400px; width: 400px;"></div>
                            <!-- Image -->
                            <div class="skeleton skeleton-text" style="position: absolute; top: 10px; right: 10px;">
                            </div>
                            <!-- Sticker -->

                            <!-- Real Content (Hidden Initially) -->
                            <div class="real-content">
                                <div class="categories__hot__deal">
                                    <img src="{{ $imageUrl }}" alt=""
                                        style="width: 400px; height: 400px; object-fit: cover;">
                                    <div class="hot__deal__sticker">
                                        <span>Sale Of</span>
                                        <h5>{{ $discount->discount_value ?? null }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 3: Countdown -->
                    <div class="col-lg-4 offset-lg-1">
                        <div class="skeleton-container">
                            <!-- Skeleton Placeholders -->
                            <div class="skeleton skeleton-medium"></div> <!-- "Deal Of The Week" span -->
                            <div class="skeleton skeleton-large"></div> <!-- h2 -->
                            <div class="skeleton skeleton-small" style="display: inline-block; margin-right: 10px;">
                            </div>
                            <!-- Days -->
                            <div class="skeleton skeleton-small" style="display: inline-block; margin-right: 10px;">
                            </div>
                            <!-- Hours -->
                            <div class="skeleton skeleton-small" style="display: inline-block; margin-right: 10px;">
                            </div>
                            <!-- Minutes -->
                            <div class="skeleton skeleton-small" style="display: inline-block;"></div>
                            <!-- Seconds -->
                            <div class="skeleton skeleton-button"></div> <!-- Button -->

                            <!-- Real Content (Hidden Initially) -->
                            <div class="real-content">
                                <div class="categories__deal__countdown">
                                    <span data-aos="fade-left">Deal Of The Week</span>
                                    <h2 data-aos="fade-left">{{ $weekly->title }}</h2>
                                    <input type="text" id="couponDate"
                                        value="{{ $discount->ends_at->format('Y-m-d\TH:i:s') ?? null }}"
                                        style="display:none">
                                    <div class="categories__deal__countdown__timer" id="countdown"
                                        data-aos="fade-left">
                                        <div class="cd-item">
                                            <span id="days"></span>
                                            <p>Days</p>
                                        </div>
                                        <div class="cd-item">
                                            <span id="hours"></span>
                                            <p>Hours</p>
                                        </div>
                                        <div class="cd-item">
                                            <span id="minutes"></span>
                                            <p>Minutes</p>
                                        </div>
                                        <div class="cd-item">
                                            <span id="seconds"></span>
                                            <p>Seconds</p>
                                        </div>
                                    </div>
                                    <a href="{{ $shopUrl }}" class="primary-btn" data-aos="fade-up">Shop
                                        now</a>
                                </div>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {

                                        const countdownTarget = new Date("{{ $discount->ends_at->toIso8601String() }}").getTime();

                                        const countdown = setInterval(() => {
                                            const now = new Date().getTime();
                                            const distance = countdownTarget - now;

                                            if (distance < 0) {
                                                clearInterval(countdown);
                                                document.getElementById("days").textContent = '00';
                                                document.getElementById("hours").textContent = '00';
                                                document.getElementById("minutes").textContent = '00';
                                                document.getElementById("seconds").textContent = '00';
                                                return;
                                            }

                                            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                                            document.getElementById("days").textContent = String(days).padStart(2, '0');
                                            document.getElementById("hours").textContent = String(hours).padStart(2, '0');
                                            document.getElementById("minutes").textContent = String(minutes).padStart(2, '0');
                                            document.getElementById("seconds").textContent = String(seconds).padStart(2, '0');
                                        }, 1000);

                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        @php
            $discount = App\Models\Discount::orderBy('discount_value', 'desc')->first();
            $highestDiscount = $discount->discount_value ?? null;
            $product_id = $discount->product_id ?? null;
            $product = App\Models\Product::where('product_id', $product_id)->first();
        @endphp
        @if ($highestDiscount)
            <section class="categories spad">
                <div class="container">
                    <div class="row">
                        <!-- Column 1: Text -->
                        <div class="col-lg-3" data-aos="fade-right">
                            <div class="skeleton-container">
                                <div class="skeleton skeleton-large"></div>
                                <div class="real-content">
                                    <div class="categories__text">
                                        <h2>Sofa<br /> <span>Bed Collection</span> <br /> Accessories</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Column 2: Hot Deal Image -->
                        <div class="col-lg-4" data-aos="flip-right" data-aos-anchor-placement="top-bottom">
                            <div class="skeleton-container">
                                <!-- Skeleton Placeholders -->
                                <div class="skeleton skeleton-image" style="height: 400px; width: 400px;"></div>
                                <!-- Image -->
                                <div class="skeleton skeleton-text"
                                    style="position: absolute; top: 10px; right: 10px;">
                                </div>
                                <!-- Sticker -->

                                <!-- Real Content (Hidden Initially) -->
                                <div class="real-content">
                                    <div class="categories__hot__deal">
                                        <img src="{{ $imageUrl }}" alt=""
                                            style="width: 400px; height: 400px; object-fit: cover;">
                                        <div class="hot__deal__sticker">
                                            <span>Sale Of</span>
                                            <h5>{{ $discount->discount_value ?? null }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Column 3: Countdown -->
                        <div class="col-lg-4 offset-lg-1">
                            <div class="skeleton-container">
                                <!-- Skeleton Placeholders -->
                                <div class="skeleton skeleton-medium"></div> <!-- "Deal Of The Week" span -->
                                <div class="skeleton skeleton-large"></div> <!-- h2 -->
                                <div class="skeleton skeleton-small"
                                    style="display: inline-block; margin-right: 10px;">
                                </div>
                                <!-- Days -->
                                <div class="skeleton skeleton-small"
                                    style="display: inline-block; margin-right: 10px;">
                                </div>
                                <!-- Hours -->
                                <div class="skeleton skeleton-small"
                                    style="display: inline-block; margin-right: 10px;">
                                </div>
                                <!-- Minutes -->
                                <div class="skeleton skeleton-small" style="display: inline-block;"></div>
                                <!-- Seconds -->
                                <div class="skeleton skeleton-button"></div> <!-- Button -->

                                <!-- Real Content (Hidden Initially) -->
                                <div class="real-content">
                                    <div class="categories__deal__countdown">
                                        <span data-aos="fade-left">Deal Of The Week</span>
                                        <h2 data-aos="fade-left">{{ $product->name }}</h2>
                                        <input type="text" id="couponDate"
                                            value="{{ $discount->ends_at->format('Y-m-d\TH:i:s') ?? null }}"
                                            style="display:none">
                                        <div class="categories__deal__countdown__timer" id="countdown"
                                            data-aos="fade-left">
                                            <div class="cd-item">
                                                <span id="days"></span>
                                                <p>Days</p>
                                            </div>
                                            <div class="cd-item">
                                                <span id="hours"></span>
                                                <p>Hours</p>
                                            </div>
                                            <div class="cd-item">
                                                <span id="minutes"></span>
                                                <p>Minutes</p>
                                            </div>
                                            <div class="cd-item">
                                                <span id="seconds"></span>
                                                <p>Seconds</p>
                                            </div>
                                        </div>
                                        <a href="{{ $shopUrl }}" class="primary-btn" data-aos="fade-up">Shop
                                            now</a>
                                    </div>
                                    <script>
                                        document.addEventListener("DOMContentLoaded", function() {

                                            const countdownTarget = new Date("{{ $discount->ends_at->toIso8601String() }}").getTime();

                                            const countdown = setInterval(() => {
                                                const now = new Date().getTime();
                                                const distance = countdownTarget - now;

                                                if (distance < 0) {
                                                    clearInterval(countdown);
                                                    document.getElementById("days").textContent = '00';
                                                    document.getElementById("hours").textContent = '00';
                                                    document.getElementById("minutes").textContent = '00';
                                                    document.getElementById("seconds").textContent = '00';
                                                    return;
                                                }

                                                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                                                document.getElementById("days").textContent = String(days).padStart(2, '0');
                                                document.getElementById("hours").textContent = String(hours).padStart(2, '0');
                                                document.getElementById("minutes").textContent = String(minutes).padStart(2, '0');
                                                document.getElementById("seconds").textContent = String(seconds).padStart(2, '0');
                                            }, 1000);

                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @else
            <div style="display:none">
                Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ipsam culpa esse natus delectus accusantium
                dolorem maxime quas alias, expedita quam, magni optio. Veniam possimus dolorem, explicabo praesentium
                porro placeat veritatis?
            </div>
        @endif
    @endif
    <!-- Deals Section End -->


    <!-- Start Why Choose Us Section -->
    <div class="why-choose-section">
        <div class="container">
            <div class="row justify-content-between">
                <!-- Left Column: Text and Features -->
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-large"></div>
                        <div class="skeleton skeleton-medium"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Feature 1 Skeletons -->
                        <div class="skeleton skeleton-icon"></div>
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Feature 2 Skeletons -->
                        <div class="skeleton skeleton-icon"></div>
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Feature 3 Skeletons -->
                        <div class="skeleton skeleton-icon"></div>
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Feature 4 Skeletons -->
                        <div class="skeleton skeleton-icon"></div>
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-medium"></div>

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <h2 class="section-title">Why Choose Us</h2>
                            <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Autem numquam neque
                                sapiente
                                animi,
                                voluptatibus cum velit soluta expedita aspernatur necessitatibus, obcaecati et
                                aliquid
                                delectus
                                accusantium cupiditate, maiores dolorum earum magni.</p>

                            <div class="row my-5">
                                <div class="col-6 col-md-6">
                                    <div class="feature">
                                        <div class="icon">
                                            <img src="{{ asset('images/svg/truck.svg') }}" alt="Image"
                                                class="imf-fluid">
                                        </div>
                                        <h3>Fast &amp; Free Shipping</h3>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quidem, fugit!
                                            Eligendi,
                                            expedita rerum sed voluptatem veniam odit dignissimos. Assumenda
                                            quibusdam
                                            voluptatibus
                                            obcaecati ratione inventore nam ad cumque consectetur nulla sunt.</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-6">
                                    <div class="feature">
                                        <div class="icon">
                                            <img src="{{ asset('images/svg/cart.svg') }}" alt="Image"
                                                class="imf-fluid">
                                        </div>
                                        <h3>Easy to Shop</h3>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore neque
                                            quisquam nulla
                                            quos
                                            eligendi ipsum esse reiciendis! Voluptatem saepe magnam voluptatibus, in
                                            modi ex
                                            repellat, vitae velit suscipit laborum necessitatibus?</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-6">
                                    <div class="feature">
                                        <div class="icon">
                                            <img src="{{ asset('images/svg/support.svg') }}" alt="Image"
                                                class="imf-fluid">
                                        </div>
                                        <h3>24/7 Support</h3>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Officiis
                                            sapiente
                                            placeat
                                            alias
                                            iusto? Quam, aliquid eveniet magni fugiat magnam culpa numquam
                                            blanditiis
                                            sapiente
                                            a,
                                            omnis, debitis eaque. Eius, odit dignissimos?</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-6">
                                    <div class="feature">
                                        <div class="icon">
                                            <img src="{{ asset('images/svg/return.svg') }}" alt="Image"
                                                class="imf-fluid">
                                        </div>
                                        <h3>Hassle Free Returns</h3>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo, facere.
                                            Aperiam
                                            dolorum
                                            quam voluptatum sint, qui accusantium laborum voluptatem velit natus
                                            voluptates vel
                                            fuga. At, velit expedita! Recusandae, fugiat a!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Image -->
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div> <!-- Main image -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="img-wrap">
                                <img src="{{ asset('images/assets/why-choose-us.png') }}" alt="Image"
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Why Choose Us Section -->


    <!-- Start We Help Section -->
    <div class="we-help-section">
        <div class="container">
            <div class="row justify-content-between">
                <!-- Left Column: Image Grid -->
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"></div> <!-- Grid 1 -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content">
                            <div class="imgs-grid" data-aos="fade-up" data-aos-duration="3000">
                                <div class="grid grid-1"><img src="{{ asset('images/assets/interior-bed.jpg') }}"
                                        alt="">
                                </div>
                                <div class="grid grid-2"><img src="{{ asset('images/assets/interior-sofa.jpg') }}"
                                        alt="">
                                </div>
                                <div class="grid grid-3"><img src="{{ asset('images/assets/interior-table.jpg') }}"
                                        alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Text -->
                <div class="col-lg-5 ps-lg-5">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-large"></div> <!-- h2 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- Intro paragraph -->
                        <div class="skeleton skeleton-medium"></div> <!-- List item 1 -->
                        <div class="skeleton skeleton-medium"></div> <!-- List item 2 -->
                        <div class="skeleton skeleton-medium"></div> <!-- List item 3 -->
                        <div class="skeleton skeleton-medium"></div> <!-- List item 4 -->
                        <div class="skeleton skeleton-button"></div> <!-- Button -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content" data-aos="fade-left" data-aos-duration="3000">
                            <h2 class="section-title mb-4">We Help You Make Modern Interior Design</h2>
                            <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus
                                malesuada.
                                Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.
                                Pellentesque
                                habitant morbi tristique senectus et netus et malesuada</p>

                            <ul class="list-unstyled custom-list my-4">
                                <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quis similique
                                    laboriosam,
                                    impedit
                                    assumenda voluptas nostrum repellendus rem veritatis fugit facilis quam a
                                    deleniti,
                                    quia
                                    beatae
                                    dolorum aspernatur consectetur doloremque eaque?</li>
                                <li>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Suscipit a molestias
                                    vero
                                    temporibus
                                    hic voluptas, velit laborum optio consequatur aut modi deleniti culpa
                                    perspiciatis,
                                    voluptate
                                    possimus consectetur perferendis cupiditate cum.</li>
                                <li>Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus
                                    architecto
                                    et odio
                                    nostrum suscipit atque repudiandae sapiente voluptatibus voluptates aliquam
                                    nihil
                                    possimus
                                    quam
                                    fugit temporibus laudantium similique officia, dolor iure?</li>
                                <li>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempore aspernatur
                                    porro
                                    tempora
                                    dolorum perspiciatis libero modi aut cum neque consequuntur hic, tenetur nulla
                                    impedit,
                                    aliquam
                                    laborum quos nisi, quaerat similique.</li>
                            </ul>
                            <p><a href="#" class="explore-btn">Explore</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End We Help Section -->


    <!-- Start Popular Product -->
    <div class="popular-product">
        <div class="container">
            <div class="row">

                <!-- Product Item 1 -->
                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"
                            style="height: 100px; width: 100px; border-radius: 10px;"></div> <!-- Thumbnail -->
                        <div class="skeleton skeleton-text"></div> <!-- h3 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- p description -->
                        <div class="skeleton skeleton-small"></div> <!-- a link -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content" data-aos="fade-up">
                            <div class="product-item-sm d-flex">
                                <div class="thumbnail">
                                    <img src="{{ asset('images/assets/popular-bed.jpg') }}" alt="Image"
                                        class="img-fluid"
                                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                                </div>
                                <div class="pt-3">
                                    <h3>Nordic Chair</h3>
                                    <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio </p>
                                    <p><a href="#">Read More</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Item 2 -->
                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"
                            style="height: 100px; width: 100px; border-radius: 10px;"></div> <!-- Thumbnail -->
                        <div class="skeleton skeleton-text"></div> <!-- h3 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- p description -->
                        <div class="skeleton skeleton-small"></div> <!-- a link -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content" data-aos="fade-up">
                            <div class="product-item-sm d-flex">
                                <div class="thumbnail">
                                    <img src="{{ asset('images/assets/popular-sofa.jpg') }}" alt="Image"
                                        class="img-fluid"
                                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                                </div>
                                <div class="pt-3">
                                    <h3>Kruzo Aero Chair</h3>
                                    <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio </p>
                                    <p><a href="#">Read More</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Item 3 -->
                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-image"
                            style="height: 100px; width: 100px; border-radius: 10px;"></div> <!-- Thumbnail -->
                        <div class="skeleton skeleton-text"></div> <!-- h3 title -->
                        <div class="skeleton skeleton-medium"></div> <!-- p description -->
                        <div class="skeleton skeleton-small"></div> <!-- a link -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content" data-aos="fade-up">
                            <div class="product-item-sm d-flex">
                                <div class="thumbnail">
                                    <img src="{{ asset('images/assets/popular-table.jpg') }}" alt="Image"
                                        class="img-fluid"
                                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                                </div>
                                <div class="pt-3">
                                    <h3>Ergonomic Chair</h3>
                                    <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio </p>
                                    <p><a href="#">Read More</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Popular Product -->


    <!-- Instagram Section Begin -->
    <section class="instagram spad">
        <div class="container">
            <div class="row">
                <!-- Left Column: Image Grid -->
                <div class="col-lg-8">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders (one for each background image) -->
                        <div class="skeleton skeleton-image"></div> <!-- Item 1 -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content" data-aos="fade-up">
                            <div class="instagram__pic">
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-bed.jpg') }}">
                                </div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-bed2.jpg') }}">
                                </div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-sofa.jpg') }}">
                                </div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-sofa2.jpg') }}"></div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-table.jpg') }}"></div>
                                <div class="instagram__pic__item set-bg"
                                    data-setbg="{{ asset('images/assets/inst-table2.jpg') }}"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Text -->
                <div class="col-lg-4">
                    <div class="skeleton-container">
                        <!-- Skeleton Placeholders -->
                        <div class="skeleton skeleton-large"></div> <!-- h2 -->
                        <div class="skeleton skeleton-medium"></div> <!-- p -->
                        <div class="skeleton skeleton-text"></div> <!-- h3 -->

                        <!-- Real Content (Hidden Initially) -->
                        <div class="real-content" data-aos="fade-up">
                            <div class="instagram__text">
                                <h2>Instagram</h2>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut
                                    labore et dolore magna aliqua.</p>
                                <h3>#Simeon</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Instagram Section End -->

    <!-- Start Blog Section -->
    <div class="aesthetic-blogs py-5" style="background: #faf7f5; margin-top: 100px;">
        <div class="container">
            <!-- Header -->
            <div class="row align-items-center mb-5">
                <div class="col-md-6" data-aos="fade-up">
                    <h2 class="fw-bold" style="font-family:'Poppins', sans-serif; color:#2e2e2e;">Blogs</h2>
                </div>
                <div class="col-md-6 text-start text-md-end" data-aos="fade-up">
                    <a href="#" class="view-all">Browse All →</a>
                </div>
            </div>

            <!-- Blog Cards -->
            <div class="row g-4 aesthetic-images" style="margin-bottom: 100px;">
                <div class="col-12 col-sm-6 col-lg-4" data-aos="fade-up">
                    <div class="skeleton-container">
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-large"></div>
                        <div class="skeleton skeleton-medium"></div>
                        <div class="real-content">
                            <a href="#" class="aesthetic-card text-decoration-none d-block">
                                <div class="aesthetic-img">
                                    <img src="{{ asset('images/assets/banner-bed.jpg') }}" alt="Image"
                                        class="img-fluid">
                                </div>
                                <div class="aesthetic-body">
                                    <p class="blog-date">Dec 19, 2021 · Kristin Watson</p>
                                    <h4>First Time Home Owner Ideas</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4" data-aos="fade-up">
                    <div class="skeleton-container">
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-large"></div>
                        <div class="skeleton skeleton-medium"></div>
                        <div class="real-content">
                            <a href="#" class="aesthetic-card text-decoration-none d-block">
                                <div class="aesthetic-img">
                                    <img src="{{ asset('images/assets/banner-bed.jpg') }}" alt="Image"
                                        class="img-fluid">
                                </div>
                                <div class="aesthetic-body">
                                    <p class="blog-date">Dec 19, 2021 · Kristin Watson</p>
                                    <h4>First Time Home Owner Ideas</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4" data-aos="fade-up">
                    <div class="skeleton-container">
                        <div class="skeleton skeleton-text"></div>
                        <div class="skeleton skeleton-large"></div>
                        <div class="skeleton skeleton-medium"></div>
                        <div class="real-content">
                            <a href="#" class="aesthetic-card text-decoration-none d-block">
                                <div class="aesthetic-img">
                                    <img src="{{ asset('images/assets/banner-bed.jpg') }}" alt="Image"
                                        class="img-fluid">
                                </div>
                                <div class="aesthetic-body">
                                    <p class="blog-date">Dec 19, 2021 · Kristin Watson</p>
                                    <h4>First Time Home Owner Ideas</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog Section -->
