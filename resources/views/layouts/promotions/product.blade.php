<link rel="stylesheet" href="{{ asset('css/Jerome.css') }}">
@php
    use Carbon\Carbon;

    $discounts = App\Models\Discount::with([
        'product' => function ($query) {
            $query->where('display', true);
        },
    ])
        ->inRandomOrder()
        ->limit(3)
        ->get();

    $DisplayProducts = $discounts->pluck('product')->filter();
@endphp
<div class="modal fade" id="flashSaleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content modern-modal border-0" style="overflow: visible;">

            <div class="modal-body p-0">
                <div class="row g-0 flex-column flex-lg-row">

                    <div class="col-lg-6 modern-left p-4 p-lg-5 text-white">

                        <span class="sale-badge mb-3 d-inline-block">
                            ⚡ {{ $saleTag ?? 'Weekend Flash Sale' }}
                        </span>

                        <h1 class="fw-bold mb-3 big-title">
                            Up to <span class="highlight">
                                {{ $saleDiscount ?? '50%' }}
                            </span> OFF
                        </h1>

                        <p class="opacity-75 mb-2">
                            {{ $saleTitle ?? 'Premium Furniture Collection' }}
                        </p>

                        <p class="small opacity-75">
                            {{ $saleDescription ?? 'Transform your space with exclusive luxury deals. Limited stocks only!' }}
                        </p>

                        <p class="xl opacity-75">
                            End In
                        </p>

                        <div class="countdown-wrapper mt-3">
                            @php
                                $endsIn = Carbon::now()->addDays(5);
                            @endphp
                            <input type="text" id="couponDate" value="{{ $endsIn }}" style="display:none">
                            <div class="count-box">
                                <span id="days">00</span>
                                <small>Days</small>
                            </div>
                            <div class="count-box">
                                <span id="hours">00</span>
                                <small>Hours</small>
                            </div>
                            <div class="count-box">
                                <span id="minutes">00</span>
                                <small>Min</small>
                            </div>
                            <div class="count-box">
                                <span id="seconds">00</span>
                                <small>Sec</small>
                            </div>
                        </div>

                        <script>
                            const couponDate = document.getElementById('couponDate');
                            const coupon = couponDate.value;
                            const countdownTarget = new Date(coupon).getTime();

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
                        </script>
                        <a href="">
                            <div class="d-flex flex-wrap gap-3 mt-4">
                                <div class="coupon-modern">
                                    <strong>50%</strong>
                                    <span style="color: black;">Coupon</span>
                                </div>
                                <div class="coupon-modern">
                                    <strong>20%</strong>
                                    <span style="color: black;">Coupon</span>
                                </div>
                                <div class="coupon-modern">
                                    <strong style="font-size: small">Free Delivery</strong>
                                    <span style="color: black;">Coupon</span>
                                </div>
                            </div>
                        </a>

                    </div>

                    <div class="col-lg-6 modern-right position-relative">

                        <div class="modern-right-header position-relative">
                            <h5 class="fw-bold mb-4 m-3">🔥 Featured Deals</h5>
                        </div>
                        @forelse($DisplayProducts as $discount)
                            @php
                                $pid = $discount->product_id;
                                $decryptId = Crypt::decryptString($pid);
                                $thumnailpath = 'product_list/' . $decryptId . '/' . 'thumbnail';
                                $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                    ->values()
                                    ->first();
                            @endphp
                            <a href="{{ route('shop.details', ['product_id' => $pid]) }}" class="bobosikayl">
                                <div class="deal-card">
                                    <img src="{{ asset('storage/' . $thumbnails) }}">
                                    <div class="flex-grow-1 ms-3">
                                        <span class="discount-badge">
                                            %
                                        </span>

                                        <h6 class="fw-semibold mt-2 mb-1">
                                            {{ $decryptId }}
                                        </h6>

                                        <div>
                                            <span class="price-modern">
                                                ₱{{ number_format(10000) }}
                                            </span>
                                            <small class="text-muted text-decoration-line-through ms-2">
                                                ₱{{ number_format(10000) }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            @php
                                $displayProducts = App\Models\Product::where('display', true)
                                    ->inRandomOrder()
                                    ->limit(3)
                                    ->get();
                            @endphp
                            @foreach ($displayProducts as $displayProduct)
                                @php
                                    $product_id = $displayProduct->product_id;
                                    $decryptId = Crypt::decryptString($product_id);
                                    $thumnailpath = 'product_list/' . $decryptId . '/' . 'thumbnail';
                                    $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                                        ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                        ->values()
                                        ->first();
                                @endphp
                                <a href="{{ route('shop.details', ['product_id' => $displayProduct->product_id]) }}"
                                    class="bobosikayl">
                                    <div class="deal-card">
                                        <img src="{{ asset('storage/' . $thumbnails) }}">
                                        <div class="flex-grow-1 ms-3">
                                            <span class="discount-badge">
                                                Feature
                                            </span>

                                            <h6 class="fw-semibold mt-2 mb-1">
                                                {{ $displayProduct->name }}
                                            </h6>

                                            <div>
                                                <span class="price-modern">
                                                    {{ $displayProduct->description }}
                                                </span>
                                                {{-- <small class="text-muted text-decoration-line-through ms-2">
                                                    ₱{{ number_format(10000) }}
                                                </small> --}}
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        @endforelse
                    </div>

                </div>
            </div>
            <button type="button" class="btn-close custom-close" id="closeFlashSaleModal" aria-label="Close"
                style="position: absolute; top: 10px; right: 10px; z-index: 1051; background: white; opacity: 1;">x</button>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const min = 1000;
        const max = 3000;

        try {
            const cookieSettings = JSON.parse(localStorage.getItem("cookie_settings"));
            const P_AD = JSON.parse(sessionStorage.getItem('P_AD'));
            if (cookieSettings.essential === true && !P_AD) {
                const randomDelay = Math.floor(Math.random() * (max - min + 1)) + min;
                console.log(randomDelay);
                setTimeout(function() {
                    const modalElement = document.getElementById('flashSaleModal');
                    const closeBtn = document.getElementById('closeFlashSaleModal');

                    let modal = new bootstrap.Modal(modalElement, {
                        backdrop: 'static',
                        keyboard: false
                    });

                    modal.show();

                    closeBtn.addEventListener('click', function() {
                        modal.hide();
                        sessionStorage.setItem('P_AD', JSON.stringify('true'));
                    });
                    document.addEventListener('click', (e) => {
                        const href = e.target.closest('.bobosikayl');
                        if (href) {
                            sessionStorage.setItem('P_AD', JSON.stringify('true'));
                        }
                    })

                }, randomDelay);
            }
        } catch (e) {
            console.warn("Invalid cookie_settings JSON");
        }
    });
</script>
