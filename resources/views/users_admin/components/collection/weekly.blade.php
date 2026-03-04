@php
    use Carbon\Carbon;
    $weekly = App\Models\Category::where('type', 'W_4LK')->first();
@endphp
<section class="hero-week">
    <div class="hero-left">
        <p>Sofa</p>
        <h2>Bed Collection</h2>
        <p>Accessories</p>
    </div>
    @if ($weekly)
        @php
            $product_id = $weekly->product_id;
            $decryptId = Crypt::decryptString($product_id);
            $folderPath = 'product_list/' . $decryptId . '/thumbnail';
            $thumbnailPath = collect(Storage::disk('public')->files($folderPath))
                ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                ->values()
                ->first();
            $discount = App\Models\discount::where('product_id', $product_id)->first();
        @endphp
        <div class="hero-center">
            <span class="sale-badge">Sale Off<br><strong>{{ $discount->discount_value }}</strong></span>
            <img src="{{ asset('storage/' . $thumbnailPath) }}" alt="Product">
        </div>

        <div class="hero-right">
            <span class="deal-label">{{ $weekly->title }}</span>
            <h1>{{ $weekly->description }}</h1>

            <div class="countdown">
                @php
                    $endsIn = $discount?->ends_at;
                @endphp
                <input type="text" id="couponDate" value="{{ $discount->ends_at->format('Y-m-d\TH:i:s') }}"
                    style="display:none">
                <div><strong id="days"></strong><span>Days</span></div>
                <div><strong id="hours"></strong><span>Hours</span></div>
                <div><strong id="minutes"></strong><span>Minutes</span></div>
                <div><strong id="seconds"></strong><span>Seconds</span></div>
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

            <a href="{{ route('category.edit', ['W_4LK']) }}"> <button class="btn">EDIT</button></a>
        </div>
    @else
        <div class="hero-center">
            <span class="sale-badge">No Weekly<br><strong>123</strong></span>
            <img src="{{ asset('images/default/noimage.avif') }}" alt="Product">
        </div>

        <div class="hero-right">
            <span class="deal-label">No weekly</span>
            <h1>NaN NaN NaN NaN</h1>

            <div class="countdown">
                <div><strong>NaN</strong><span>NaN NaN NaN NaN</span></div>
                <div><strong>NaN</strong><span>NaN NaN NaN NaN</span></div>
                <div><strong>NaN</strong><span>NaN NaN NaN NaN</span></div>
                <div><strong>NaN</strong><span>NaN NaN NaN NaN</span></div>
            </div>

            <a href="{{ route('category.edit', ['W_4LK']) }}"> <button class="btn">EDIT</button></a>
        </div>
    @endif
</section>
