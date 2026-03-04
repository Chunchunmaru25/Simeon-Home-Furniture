@php
    $heros = App\Models\Category::where('type', 'H_K2')->inRandomOrder()->limit(1)->get();
@endphp
<section class="hero">
    @forelse ($heros as $hero)
        @php
            $product_id = $hero->getRawOriginal('product_id');
            $decryptId = Crypt::decryptString($product_id);
            $folderPath = 'product_list/' . $decryptId . '/thumbnail';
            $thumbnailPath = collect(Storage::disk('public')->files($folderPath))
                ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                ->values()
                ->first();
        @endphp
        <div class="hero-slide" style="background-image: url({{ asset('storage/' . $thumbnailPath) }});">
            <div class="hero-content">
                <p class="collection">COLLECTION</p>
                <h1 class="title">{{ $hero->title }}</h1>
                <p class="description">
                    {{ $hero->description }}
                </p>
                <a href="{{ route('category.edit', [$hero->type => $product_id]) }}" class="btn">Edit →</a>
                <div class="social-icons">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-pinterest"></i></a>
                    <a href="#"><i class="fa fa-instagram"></i></a>
                </div>
            </div>
            <button class="arrow left">←</button>
            <button class="arrow right">→</button>
        </div>
    @empty
        <div class="hero-slide" style="background-image: url({{ asset('images/assets/banner-bed.jpg') }});">
            <div class="hero-content">
                <p class="collection">COLLECTION</p>
                <h1 class="title">No Hero Yet</h1>
                <p class="description">
                    Add new Hero
                </p>
                <a href="{{ route('category.edit', ['H_K2']) }}" class="btn">Add →</a>
                <div class="social-icons">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-pinterest"></i></a>
                    <a href="#"><i class="fa fa-instagram"></i></a>
                </div>
            </div>
            <button class="arrow left">←</button>
            <button class="arrow right">→</button>
        </div>
    @endforelse
</section>
