{{-- MODAL AUTH --}}
@include('layouts.auth')

{{-- COOKIE CONSENT --}}
@include('layouts.reusable.cookie')

{{-- CHATBOT --}}
@include('layouts\chatbot\chatbot')

{{-- SCROLL BAR --}}
@include('layouts.reusable.scrollbar')
{{-- Promotions --}}
<!--FLASH SALE MODAL -->
<div class="modal fade" id="flashSaleModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content modern-modal border-0">

            <div class="modal-body p-0">
                <div class="row g-0 flex-column flex-lg-row">

                    <!-- LEFT SIDE -->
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

                        <!--COUNTDOWN -->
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

                        <!-- COUPONS -->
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

                    <!-- RIGHT SIDE -->
                    <div class="col-lg-6 modern-right position-relative">

                        <div class="modern-right-header">
                            <button type="button"
                                class="btn-close custom-close position-absolute top-0 end-0 m-2"
                                data-bs-dismiss="modal"></button>

                            <h5 class="fw-bold mb-4 m-3">🔥 Featured Deals</h5>
                        </div>

                        @foreach($featuredProducts ?? [
                        (object)[
                        'image'=>'https://via.placeholder.com/100',
                        'name'=>'Luxury Sofa Collection',
                        'discount'=>40,
                        'price'=>53999,
                        'old_price'=>89999
                        ],
                        (object)[
                        'image'=>'https://via.placeholder.com/100',
                        'name'=>'Modern Dining Set',
                        'discount'=>35,
                        'price'=>32999,
                        'old_price'=>49999
                        ],
                        (object)[
                        'image'=>'https://via.placeholder.com/100',
                        'name'=>'Modern Dining Set',
                        'discount'=>35,
                        'price'=>32999,
                        'old_price'=>49999
                        ],
                        (object)[
                        'image'=>'https://via.placeholder.com/100',
                        'name'=>'Modern Dining Set',
                        'discount'=>35,
                        'price'=>32999,
                        'old_price'=>49999
                        ],
                        (object)[
                        'image'=>'https://via.placeholder.com/100',
                        'name'=>'Modern Dining Set',
                        'discount'=>35,
                        'price'=>32999,
                        'old_price'=>49999
                        ]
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

        </div>
    </div>
</div>
<link rel="stylesheet" href="{{ asset('css/jerome.css') }}">
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            let modal = new bootstrap.Modal(
                document.getElementById('flashSaleModal')
            );
            modal.show();
        }, 20000);
    });
</script>

<style>
    /* ===== TOP PROGRESS BAR ===== */
    .progress-bar-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: rgba(0, 0, 0, 0.08);
        z-index: 9999;
    }

    .progress-bar {
        height: 100%;
        background: #111;
        width: 0%;
        transition: width 0.15s linear;
    }

    /* ===== PROGRESS CIRCLE ===== */
    .progress-circle-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 56px;
        height: 56px;
        z-index: 9999;
    }

    /* SVG ring */
    .progress-circle {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .progress-background {
        fill: none;
        stroke: #e5e7eb;
        stroke-width: 4;
    }

    .progress-circle-bar {
        fill: none;
        stroke: #111;
        stroke-width: 4;
        stroke-linecap: round;
        stroke-dasharray: 283;
        stroke-dashoffset: 283;
        transition: stroke-dashoffset 0.15s linear;
    }

    /* ===== BACK TO TOP BUTTON ===== */
    .scroll-to-top {
        position: absolute;
        inset: 6px;
        /* makes it smaller inside ring */
        background: #111;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transform: scale(0.85);
        transition: all 0.25s ease;
    }

    .scroll-to-top.visible {
        opacity: 1;
        transform: scale(1);
    }

    .scroll-to-top:hover {
        background: #4f46e5;
    }

    .scroll-to-top svg {
        width: 14px;
        height: 14px;
        stroke: #fff;
    }
</style>
<!-- progress bar -->
<div class="progress-bar-container">
    <div class="progress-bar"></div>
</div>

<!-- progress circle -->
<div class="progress-circle-container">
    <svg class="progress-circle" viewBox="0 0 100 100">
        <circle class="progress-background" cx="50" cy="50" r="45"></circle>
        <circle class="progress-circle-bar" cx="50" cy="50" r="45"></circle>
    </svg>

    <div class="scroll-to-top">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 19V5M5 12l7-7 7 7" />
        </svg>
    </div>
</div>
<script>
    const progressBar = document.querySelector('.progress-bar');
    const progressCircle = document.querySelector('.progress-circle-bar');
    const scrollBtn = document.querySelector('.scroll-to-top');

    const CIRCUMFERENCE = 283;

    function updateProgress() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? scrollTop / docHeight : 0;

        /* top bar */
        progressBar.style.width = (progress * 100) + '%';

        /* circle */
        progressCircle.style.strokeDashoffset =
            CIRCUMFERENCE - (progress * CIRCUMFERENCE);

        /* button visibility */
        if (scrollTop > 300) {
            scrollBtn.classList.add('visible');
        } else {
            scrollBtn.classList.remove('visible');
        }
    }

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    updateProgress();
    window.addEventListener('scroll', updateProgress);
    window.addEventListener('resize', updateProgress);
</script>
