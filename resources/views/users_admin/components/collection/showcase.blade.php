<?php
use Illuminate\Support\Facades\Storage;
$showcases = App\Models\Category::where('type', 'D_7XZ')->inRandomOrder()->limit(3)->get();
?>
<section class="showcase">
    <div class="showcase-text">
        <h2>Crafted with<br>excellent material.</h2>
        <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea laborum fugit iure quod,
            sunt ducimus quisquam aut mollitia obcaecati, quae, ipsam vel fugiat?
        </p>
        <a href="{{ route('category.edit', ['D_7XZ']) }}"><button>Edit</button></a>
    </div>

    <div class="product-grid">
        @forelse ($showcases as $showcase)
            @php
                $product_id = $showcase->product_id;
                $DecryptId = Crypt::decryptString($product_id);
                $folderPath = 'product_list/' . $DecryptId . '/thumbnail';
                $thumbnailPath = collect(storage::disk('public')->files($folderPath))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                    ->values()
                    ->first();
            @endphp
            <div class="product-card">
                <img src="{{ asset('storage/' . $thumbnailPath) }}" alt="">
                <h4>{{ $showcase->title }}</h4>
                <span>{{ $showcase->description }}</span>
            </div>
        @empty
            <div class="product-card">
                <img src="{{ asset('images/default/add-image.png') }}" alt="">
                <h4>No showcase Yet</h4>
                <a href="{{ route('category.edit', ['D_7XZ']) }}"><span>Add</span></a>
            </div>
        @endforelse
    </div>
</section>
