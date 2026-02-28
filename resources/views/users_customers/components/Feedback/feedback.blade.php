<!DOCTYPE html>
<html lang="en">

<head>
    <title>@include('layouts.client_info.bussname') - Checkout</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="author" content="TemplatesJungle">
    <meta name="keywords"
        content="furniture, home furniture, modern furniture, office furniture, bedroom furniture, living room furniture, dining sets, sofas, chairs, tables, cabinets, wardrobes, beds, outdoor furniture, custom furniture, interior design, home decor, furniture store, augmented reality furniture, 3D furniture view">
    <meta name="description"
        content="Shop premium furniture with modern designs for your living room, bedroom, and office. Explore sofas, tables, and chairs in 3D with augmented reality.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('layouts.css')
</head>


<body>
    @include('layouts.additional-sessions')

    @include('layouts.header')

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text breadcrumb-margin">
                        <h4>Shopping Cart</h4>
                        <div class="breadcrumb__links">
                            <a href="./index.html">Home</a>
                            <a href="./shop.html">Shop</a>
                            <span>Shopping Cart</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        /* ========== PAGE LAYOUT ========== */
        .feedback-page {
            padding: 20px 16px 40px;
        }

        .container-feedback {
            max-width: 800px;
            margin: 0 auto;
        }

        /* ========== HEADER ========== */
        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0 0 4px;
        }

        .order-number {
            font-size: 0.9rem;
            color: #666;
        }

        /* ========== GRID ========== */
        .feedback-grid {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* ========== CARD ========== */
        .feedback-card {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 16px;
            transition: border-color 0.15s ease;
        }

        .feedback-card:hover {
            border-color: #ccc;
        }

        .product-title {
            font-size: 1rem;
            font-weight: 500;
            margin: 0 0 12px;
        }

        /* ========== PRODUCT OVERVIEW ========== */
        .product_overview {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-bottom: 14px;
        }

        .product_img img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eee;
        }

        .product_details_container {
            flex: 1;
            min-width: 0;
        }

        .product_details {
            font-size: 0.9rem;
            color: #444;
            margin-bottom: 4px;
            word-break: break-word;
        }

        /* ========== RATING SECTION ========== */
        .rating-section {
            margin-bottom: 12px;
        }

        .rating-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 4px;
        }

        /* ========== STARS ========== */
        .stars {
            display: inline-flex;
            flex-direction: row-reverse;
            gap: 4px;
        }

        .stars input {
            display: none;
        }

        .star {
            font-size: 1.4rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.15s ease;
        }

        /* hover effect */
        .star:hover,
        .star:hover~.star {
            color: #111;
        }

        /* checked effect */
        .stars input:checked~.star {
            color: #111;
        }

        /* ========== TEXTAREA ========== */
        .feedback-textarea {
            width: 100%;
            resize: vertical;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 8px;
            font-size: 0.9rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .feedback-textarea:focus {
            border-color: #111;
        }

        /* ========== BUTTON ========== */
        .form-actions {
            margin-top: 10px;
        }

        .submit-btn {
            width: 100%;
            border: none;
            background: #111;
            color: #fff;
            padding: 10px;
            font-size: 0.95rem;
            border-radius: 6px;
            cursor: pointer;
            transition: opacity 0.15s ease;
        }

        .submit-btn:hover {
            opacity: 0.85;
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            color: #666;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 500px) {
            .product_overview {
                flex-direction: column;
                align-items: flex-start;
            }

            .product_img img {
                width: 100%;
                height: auto;
                max-width: 140px;
            }

            .page-header h1 {
                font-size: 1.3rem;
            }
        }

        @media (min-width: 700px) {
            .feedback-page {
                padding-top: 40px;
            }

            .feedback-card {
                padding: 18px;
            }
        }
    </style>
    {{-- RATING --}}
    @php
        $req = request('order_number');

        if (!$req) {
            abort(400, 'No order number provided');
        }
        try {
            $order_number = Crypt::decryptString($req);
        } catch (\Exception $e) {
            abort(400, 'Invalid or corrupted order number');
        }
        $existOrder = App\Models\Order::where('order_number', $order_number)->first();
        if (!$existOrder) {
            return redirect()->route('welcome.index')->with('warning', 'Order not exist');
        }

        $product_ids = App\Models\Order_Details::where('order_number', $order_number)->distinct()->pluck('product_id');
    @endphp

    <div class="feedback-page">
        <div class="container-feedback">
            <header class="page-header">
                <h1>Order Feedback</h1>
                <div class="order-number">Order Number: <strong>{{ $order_number }}</strong></div>
            </header>

            <form id="feedback-form" action="{{ route('MyAccount.Feedback') }}" method="POST" class="feedback-grid">
                @csrf
                <input type="hidden" name="order_number" value="{{ $order_number }}">

                @forelse ($product_ids as $product_id)
                    @php
                        $decryptId = Crypt::decryptString($product_id);
                        $products = App\Models\Product::where('product_id', $product_id)->first();
                        $inventories = App\Models\Inventory::where('product_id', $product_id)->first();

                        // GET THE THUMBNAIL
                        $Imagefolder = "product_list/$decryptId/thumbnail";
                        $ExistImagelFolder = Storage::disk('public')->exists($Imagefolder);
                        if (!$ExistImagelFolder) {
                            dd('Folder does not exist', $Imagefolder);
                        }
                        $FirstImageFiles = collect(Storage::disk('public')->files($Imagefolder))
                            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                            ->first();
                    @endphp
                    <div class="feedback-card">
                        <h2 class="product-title">How was your experience with this product?</h2>
                        <a href="{{ route('shop.details', ['product_id' => $product_id]) }}" target="_blank"
                            style="text-decoration: none; color: black;">
                            <div class="product_overview">

                                <div class="product_img">
                                    <img src="{{ asset('storage/' . $FirstImageFiles) }}" alt="">
                                </div>

                                <div class="product_details_container">
                                    <div class="product_details">
                                        <span>Name: {{ $products->name }}</span>
                                    </div>

                                    <div class="product_details">
                                        <span>Description: {{ $products->description }}</span>
                                    </div>
                                </div>

                            </div>
                        </a>
                        <input type="hidden" name="products[{{ $product_id }}][product_id]"
                            value="{{ $product_id }}">

                        <div class="rating-section">
                            <div class="rating-label">Your rating</div>
                            <div class="stars-container">
                                <div class="stars">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star{{ $i }}-{{ $product_id }}"
                                            name="products[{{ $product_id }}][rating]" value="{{ $i }}"
                                            {{ $i === 5 ? 'checked' : '' }} />
                                        <label for="star{{ $i }}-{{ $product_id }}"
                                            class="star">★</label>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <textarea name="products[{{ $product_id }}][comment]" placeholder="Tell us more about your experience... (optional)"
                            maxlength="600" rows="4" class="feedback-textarea"></textarea>
                    </div>
                @empty
                    <div class="feedback-card empty-state">
                        <h2>No products found</h2>
                        <p>This order doesn't contain any products to rate.</p>
                    </div>
                @endforelse

                <div class="form-actions">
                    <button type="submit" class="submit-btn">Submit All Feedback</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.APP = {
            guestUserId: "{{ request()->cookie('guest_user_id') ?? '' }}"
        };
    </script>

    <script src="{{ asset('js/admin/cookie.js') }}"></script>

    @include('layouts.footer')

    @include('layouts.additional-layouts')

    @include('layouts.js')
</body>

</html>
