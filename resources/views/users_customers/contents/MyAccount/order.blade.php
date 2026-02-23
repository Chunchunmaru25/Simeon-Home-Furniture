<!DOCTYPE html>
<html lang="en">

<head>
    <title>@include('layouts.client_info.bussname') - Shopping Cart</title>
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

    <section class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text breadcrumb-margin">
                        <h4>My Account</h4>
                        <div class="breadcrumb__links">
                            <a href="./index.html">Home</a>
                            <a href="./shop.html">Shop</a>
                            <span>My Account</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="account-section py-2">
        <!-- MOBILE MENU BUTTON -->
        <div class="mobile-account-card d-lg-none">

            <div class="mobile-card-left">
                <h5>
                    Hi, {{ Auth::user()->firstname ?? 'User' }}!
                </h5>
            </div>

            <button class="mobile-card-toggle" id="openAccountMenu">
                <img src="{{ asset('myacc/Sidebar.svg') }}" alt="menu">
            </button>

        </div>


        <div class="container">
            <div class="row g-4">

                @include('users_customers.contents.MyAccount.Sidebar')

                <!-- Online Orders -->
                <div class="col-lg-9 col-12">
                    <div class="orders-card">

                        <div class="orders-header">
                            <h5>Online Orders</h5>
                            <p>View your order history</p>
                        </div>

                        <div class="order-tabs">
                            <button class="tab-btn active" data-tab="all">All</button>
                            <button class="tab-btn" data-tab="to_pay">To Pay</button>
                            <button class="tab-btn" data-tab="to_process">To Process</button>
                            <button class="tab-btn" data-tab="to_ship">To Ship</button>
                            <button class="tab-btn" data-tab="to_receive">To Receive</button>
                            <button class="tab-btn" data-tab="to_rate">To Rate</button>
                        </div>

                        @php
                            $userId = Auth::user()->getRawOriginal('user_id');

                            $orders = \App\Models\Order_Details::where('user_id', $userId)
                                ->get()
                                ->groupBy('order_number');
                        @endphp


                        @forelse ($orders as $orderNumber => $orderGroup)

                            @php
                                $firstOrder = $orderGroup->first();
                                $groupedCarts = $orderGroup->groupBy('cart_number');
                                $statusModel = App\Models\Order::where('order_number', $orderNumber)->first();
                                $statusRaw = $statusModel->status ?? 'topay';

                                $statusMap = [
                                    'topay' => 'to_pay',
                                    'toprocess' => 'to_process',
                                    'toship' => 'to_ship',
                                    'toreceive' => 'to_receive',
                                    'torate' => 'to_rate',
                                ];

                                $status = $statusMap[$statusRaw] ?? 'topay';
                            @endphp
                            <div class="order-item" data-status="{{ $status }}">


                                <!-- HEADER -->
                                <div class="order-top">
                                    <span class="store-name">{{ $orderNumber }}</span>

                                    <span
                                        class="order-status
                                          @if ($statusRaw === 'topay') status-pay
                                            @elseif ($statusRaw === 'toprocess') status-process
                                            @elseif ($statusRaw === 'toship') status-ship
                                            @elseif ($statusRaw === 'toreceive') status-receive
                                            @elseif ($statusRaw === 'torate') status-rate @endif

                                        ">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}

                                    </span>
                                </div>


                                <!-- BODY -->
                                @foreach ($groupedCarts as $cartNumber => $cartItems)
                                    @php
                                        $order = $cartItems->first();
                                    @endphp

                                    <div class="order-body">

                                        <!-- PRINT CART NUMBER -->
                                        {{-- <div class="text-sm text-gray-500 mb-2">
                                            Cart #: {{ $cartNumber }}
                                        </div> --}}

                                        <img src="{{ $order->image ?? asset('images/sample-chair.jpg') }}"
                                            class="order-img">

                                        <div class="order-info">
                                            <h6 class="product-name">
                                                {{ $order->product_name ?? 'Sample Product Name' }}
                                            </h6>

                                            <div class="product-meta">
                                                <span>Color: {{ $order->base_color ?? 'N/A' }}</span>
                                                <span>
                                                    Size:
                                                    {{ $order->width }} ×
                                                    {{ $order->length }} ×
                                                    {{ $order->height }}
                                                </span>
                                            </div>

                                            <div class="product-price">
                                                ₱{{ number_format($order->price ?? 0, 2) }}
                                                <small> qty {{ $order->quantity ?? 1 }}</small>
                                            </div>
                                        </div>

                                    </div>
                                @endforeach


                                <!-- ACTIONS -->
                                <div class="order-actions">

                                    @if ($statusRaw === 'topay' || $statusRaw === 'toship')
                                        <button class="btn-cancel" data-id="{{ $firstOrder->id ?? '' }}">
                                            Cancel
                                        </button>
                                    @endif

                                    @if ($statusRaw === 'toreceive')
                                        <button class="btn-cancel" data-id="{{ $firstOrder->id ?? '' }}">
                                            Received
                                        </button>
                                    @endif

                                    @if ($statusRaw === 'toreceive' || $statusRaw === 'torate')
                                        <button class="btn-cancel" data-id="{{ $firstOrder->id ?? '' }}">
                                            Contact Seller
                                        </button>
                                    @endif

                                    @if ($statusRaw === 'torate')
                                        <button class="btn-feedback" data-id="{{ $firstOrder->id ?? '' }}">
                                            Write Feedback
                                        </button>
                                        <button class="btn-feedback" data-id="{{ $firstOrder->id ?? '' }}">
                                            Refund
                                        </button>
                                    @endif

                                    <button class="btn-details" data-order="{{ $orderNumber }}">
                                        Order Details
                                    </button>

                                </div>

                            </div>

                        @empty
                            <div class="empty-orders">
                                <p>No orders found.</p>
                            </div>
                        @endforelse


                    </div>
                </div>


            </div>
        </div>
    </section>


    <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
    <link rel="stylesheet" href="{{ asset('myacc/Myaccount/Order.css') }}">

    <script>
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', function() {

                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const tab = this.dataset.tab;
                const items = document.querySelectorAll('.order-item');

                items.forEach(item => {
                    if (tab === 'all') {
                        item.style.display = 'block';
                    } else {
                        item.style.display =
                            item.dataset.status === tab ? 'block' : 'none';
                    }
                });
            });
        });
    </script>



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
