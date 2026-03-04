<?php
use Illuminate\Support\Facades\Storage;
$shops = App\Models\Category::where('type', 'S_2KP')->inRandomOrder()->limit(3)->get();
$classSets = [['sofa'], ['tables'], ['chairs']];
$nameSet = ['SOFA', 'TABLES', 'CHAIRS'];
?>
<section class="shop-grid">
    @forelse($shops as $shop)
        @php
            $product_id = $shop->product_id;
            $DecryptId = Crypt::decryptString($product_id);
            $folderPath = 'product_list/' . $DecryptId . '/thumbnail';
            $thumbnailPath = collect(storage::disk('public')->files($folderPath))
                ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                ->values()
                ->first();

            $currentClass = $classSets[$loop->index % count($classSets)];
        @endphp
        <div class="item item--{{ implode(' ', $currentClass) }}">
            <img src="{{ asset('storage/' . $thumbnailPath) }}" alt="">
            <div class="label">
                <h3>{{ $nameSet[$loop->index % count($nameSet)] }}</h3>
                <a href="{{ route('category.edit', ['S_2KP' => $product_id]) }}"><span>EDIT</span></a>

            </div>
        </div>
    @empty
        <div class="item item--sofa">
            <img src="{{ asset('images/default/add-image.png') }}" alt="">
            <div class="label">
                <h3>No Value Yet</h3>
                <a href="{{ route('category.edit', ['S_2KP']) }}"><span>Add</span></a>
            </div>
        </div>
    @endforelse

</section>
