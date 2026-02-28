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
                Hi, {{ $user->first_name ?? 'User' }}!
            </h5>
        </div>

        <button class="mobile-card-toggle" id="openAccountMenu">
            <img src="{{ asset('myacc/Sidebar.svg') }}" alt="menu">
        </button>

    </div>


    <div class="container">
        <div class="row g-4">

            @include('users_customers.contents.MyAccount.Sidebar')


            <!-- RIGHT CONTENT -->
            <div class="col-lg-9 col-md-8">
                <div class="account-content-clean">
                    <!-- HEADER -->
                    <div class="content-header mb-4">
                        <h5 class="mb-0 fw-semibold">Account Overview</h5>
                        <p class="text-muted small mb-0">Manage your personal information and orders</p>
                    </div>


                    <!-- ADDRESSES -->
                    <div class="row g-4 mb-4">
                        <!-- SHIPPING -->
                        <div class="col-md-6">
                            <div class="info-card">
                                <div class="info-card-header">
                                    <h6>Address Book</h6>
                                    <span class="badge-soft">Shipping</span>
                                </div>

                                <p class="mb-0">
                                    <strong>{{ $address->full_name ?? 'No name yet' }}</strong><br>
                                    {{ $address->street ?? 'No address yet' }}<br>
                                    {{ $address->barangay ?? '' }} {{ $address->city ?? '' }}<br>
                                    {{ $address->province ?? '' }}<br>
                                    {{ $address->phone ?? '' }}
                                </p>
                            </div>
                        </div>

                        <!-- BILLING -->
                        <div class="col-md-6">
                            <div class="info-card">
                                <div class="info-card-header">
                                    <h6>Billing Address</h6>
                                    <span class="badge-soft dark">Default</span>
                                </div>

                                <p class="mb-0">
                                    <strong>{{ $billing->full_name ?? 'No name yet' }}</strong><br>
                                    {{ $billing->street ?? 'No address yet' }}<br>
                                    {{ $billing->barangay ?? '' }} {{ $billing->city ?? '' }}<br>
                                    {{ $billing->province ?? '' }}<br>
                                    {{ $billing->phone ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- ORDERS -->
                    <div class="info-card">
                        <div class="info-card-header mb-3">
                            <h6>Recent Orders</h6>
                        </div>

                        <div class="table-responsive">
                            <table class="table orders-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                @php
                                    $user = Auth::user();
                                    $userId = $user->getRawOriginal('user_id');

                                    // Get all order details for the user, grouped by order_number
                                    $ordersGrouped = \App\Models\Order_Details::where('user_id', $userId)
                                        ->get()
                                        ->groupBy('order_number');
                                @endphp

                                <tbody>
                                    @forelse($ordersGrouped as $orderNumber => $orderItems)
                                        @php
                                            $first = $orderItems->first(); // first item for display
                                            $order = \App\Models\Order::where('order_number', $orderNumber)->first(); // order info
                                        @endphp

                                        <tr>
                                            <td class="fw-medium">
                                                {{-- <img src="{{ $first->image ?? 'https://via.placeholder.com/50' }}"
                                                    class="order-img-rounded"> --}}
                                                #{{ $orderNumber }}

                                            </td>

                                            <td class="text-muted">
                                                {{ optional($order->created_at ?? null)->format('M d, Y') }}
                                            </td>

                                            <td>
                                                <div>
                                                    @php
                                                        $statusMapping = [
                                                            'topay' => 'To_Pay',
                                                            'toprocess' => 'To_Process',
                                                            'toship' => 'To_Ship',
                                                            'toreceive' => 'To_Receive',
                                                            'torate' => 'To_Rate',
                                                        ];
                                                    @endphp
                                                    {{ $statusMapping[$order->status] }}
                                                </div>
                                            </td>

                                            <td class="fw-semibold">
                                                ₱{{ number_format($order->totalBill ?? 0, 2) }}
                                            </td>

                                            <td class="text-end">
                                                @php
                                                    $encryptedOrder = Crypt::encryptString($orderNumber); // encrypt to send in URL
                                                @endphp
                                                <a href="{{ route('MyAccount.OrderDetails', ['order' => $encryptedOrder]) }}"
                                                    class="manage-btn">
                                                    Manage
                                                    <i class="fa-solid fa-chevron-right"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No orders yet
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<link rel="stylesheet" href="{{ asset('myacc/Myaccount/overview.css') }}">

<link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
