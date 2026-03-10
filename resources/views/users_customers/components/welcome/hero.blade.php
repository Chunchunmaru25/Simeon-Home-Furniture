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
                $allProducts = isset($allProducts) && is_array($allProducts) ? $allProducts : [];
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
