<link rel="stylesheet" href="{{ asset('css/Jerome.css') }}">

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
                            <div class="count-box">
                                <span>{{ $days ?? '02' }}</span>
                                <small>Days</small>
                            </div>
                            <div class="count-box">
                                <span>{{ $hours ?? '14' }}</span>
                                <small>Hours</small>
                            </div>
                            <div class="count-box">
                                <span>{{ $minutes ?? '23' }}</span>
                                <small>Min</small>
                            </div>
                            <div class="count-box">
                                <span>{{ $seconds ?? '56' }}</span>
                                <small>Sec</small>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <div class="coupon-modern">
                                <strong>50%</strong>
                                <span style="color: black;">Coupon</span>
                            </div>
                            <div class="coupon-modern">
                                <strong>20%</strong>
                                <span style="color: black;">Coupon</span>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-6 modern-right position-relative">

                        <div class="modern-right-header position-relative">
                            <h5 class="fw-bold mb-4 m-3">🔥 Featured Deals</h5>
                        </div>

                        @foreach ($featuredProducts ?? [
        (object)
[
            'image' => 'https://via.placeholder.com/100',
            'name' => 'Luxury Sofa Collection',
            'discount' => 40,
            'price' => 53999,
            'old_price' => 89999,
        ],
        (object) [
            'image' => 'https://via.placeholder.com/100',
            'name' => 'Modern Dining Set',
            'discount' => 35,
            'price' => 32999,
            'old_price' => 49999,
        ],
        (object) [
            'image' => 'https://via.placeholder.com/100',
            'name' => 'Elegant Coffee Table',
            'discount' => 25,
            'price' => 14999,
            'old_price' => 19999,
        ],
        (object) [
            'image' => 'https://via.placeholder.com/100',
            'name' => 'Modern Dining Set',
            'discount' => 35,
            'price' => 32999,
            'old_price' => 49999,
        ],
    ] as $product)
                            <div class="deal-card">

                                <img src="{{ $product->image }}">

                                <div class="flex-grow-1 ms-3">
                                    <span class="discount-badge">
                                        -{{ $product->discount }}%
                                    </span>

                                    <h6 class="fw-semibold mt-2 mb-1">
                                        {{ $product->name }}
                                    </h6>

                                    <div>
                                        <span class="price-modern">
                                            ₱{{ number_format($product->price) }}
                                        </span>
                                        <small class="text-muted text-decoration-line-through ms-2">
                                            ₱{{ number_format($product->old_price) }}
                                        </small>
                                    </div>
                                </div>

                            </div>
                        @endforeach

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
        const min = 10000;
        const max = 100000;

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

                }, randomDelay);
            }
        } catch (e) {
            console.warn("Invalid cookie_settings JSON");
        }
    });
</script>
