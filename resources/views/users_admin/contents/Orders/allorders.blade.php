<?php
use App\Models\Order;
use App\Models\Order_Details;

$orders = Order::all();
$orderCount = $orders->count();
$requestId = request('order_number');
$CryptRequestId = null;

if (!empty($requestId)) {
    try {
        $CryptRequestId = decrypt($requestId);
    } catch (\Exception $e) {
        $CryptRequestId = $requestId; // prevent crash if invalid
    }
}

?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/5.3.45/css/materialdesignicons.css"
    rel="stylesheet">
<div class="bg-gray-100 min-h-screen p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h5 class="text-lg font-semibold">
            Order List
            <span class="text-gray-400 font-normal">({{ $orderCount }})</span>
        </h5>

        <div class="flex flex-wrap items-center justify-end gap-3">
            <!-- Search -->
            <div class="relative">
                <input type="text" placeholder="Search orders..." value="{{ $CryptRequestId ?? '' }}"
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <i class="bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Filter by Status -->
            <select
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>

            <!-- Filter by Payment Status -->
            <select
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">All Payment Status</option>
                <option value="paid">Paid</option>
                <option value="unpaid">Unpaid</option>
                <option value="refunded">Refunded</option>
            </select>

            <!-- Filter by Payment Method -->
            <select
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">All Payment Methods</option>
                <option value="credit_card">Credit Card</option>
                <option value="paypal">PayPal</option>
                <option value="bank_transfer">Bank Transfer</option>
            </select>
        </div>
    </div>
    <!-- Table -->
    <div class="space-y-4">

        @forelse ($orders as $order)
            @php
                $order_number = $order->order_number;

                $PaymentstatusStyles = [
                    'pending' => ['bg-yellow-100', 'text-yellow-700'],
                    'authorized' => ['bg-blue-100', 'text-blue-700'],
                    'paid' => ['bg-green-100', 'text-green-700'],
                    'settled' => ['bg-green-100', 'text-green-700'],
                    'failed' => ['bg-red-100', 'text-red-700'],
                    'voided' => ['bg-gray-100', 'text-gray-700'],
                    'refunded' => ['bg-purple-100', 'text-purple-700'],
                    'chargeback' => ['bg-pink-100', 'text-pink-700'],
                    'abandoned' => ['bg-orange-100', 'text-orange-700'],
                ];
                $statusStyles = [
                    'topay' => ['bg-yellow-100', 'text-yellow-700'],
                    'toship' => ['bg-orange-100', 'text-orange-700'],
                    'toreceive' => ['bg-blue-100', 'text-blue-700'],
                    'torate' => ['bg-green-100', 'text-green-700'],
                ];

                $statusMap = [
                    'topay' => 'To Pay',
                    'toship' => 'to Ship',
                    'toreceive' => 'To Receive',
                    'torate' => 'To Rate',
                ];

                // Default values
                $bgcolor = 'bg-gray-100';
                $txtcolor = 'text-gray-700';
                $statsbgcolor = 'bg-gray-100';
                $statstxtcolor = 'text-gray-700';

                $paymentStatus = $order->PaymentStatus ?? null;
                if (isset($PaymentstatusStyles[$paymentStatus])) {
                    [$bgcolor, $txtcolor] = $PaymentstatusStyles[$paymentStatus];
                }

                $orderStatus = $order->status ?? null;
                if (isset($statusStyles[$orderStatus])) {
                    [$statsbgcolor, $statstxtcolor] = $statusStyles[$orderStatus];
                }
            @endphp

            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition relative">

                <!-- Top Section -->
                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">

                    <!-- Left Info -->
                    <div>
                        <div class="text-sm text-gray-500">Customer</div>
                        <div class="font-semibold text-gray-900">
                            {{ $order->firstname ?? 'N/A' }} {{ $order->lastname ?? '' }}
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            Order #: {{ $order->order_number ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- Status Badges -->
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 text-xs rounded-full {{ $statsbgcolor }} {{ $statstxtcolor }} ">
                            {{ $statusMap[$orderStatus] ?? 'Unknown Status' }}
                        </span>

                        <span class="px-3 py-1 text-xs rounded-full {{ $bgcolor }} {{ $txtcolor }}">
                            {{ $order->paymentMethod ?? 'Unknown' }}
                        </span>
                    </div>

                </div>

                <!-- Divider -->
                <div class="my-4 border-t border-gray-200"></div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">

                    <div>
                        <div class="text-gray-500">Payment Method</div>
                        <div class="font-medium">{{ $order->paymentMethod ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-gray-500">Sub Total</div>
                        <div class="font-medium">₱{{ number_format($order->subtotal ?? 0, 2) }}</div>
                    </div>

                    <div>
                        <div class="text-gray-500">Additional Cost</div>
                        <div class="font-medium">₱{{ number_format($order->additionalCost ?? 0, 2) }}</div>
                    </div>

                    <div>
                        <div class="text-gray-500">Total Bill</div>
                        <div class="font-semibold text-gray-900">
                            ₱{{ number_format($order->totalBill ?? 0, 2) }}
                        </div>
                    </div>

                </div>

                <!-- Action Button -->
                <div class="absolute top-4 right-4">
                    <button class="text-gray-500 hover:text-gray-700 action-btn"
                        data-order-id="{{ $order->id ?? '' }}">
                        <i class="bx bx-dots-vertical-rounded text-xl"></i>
                    </button>

                    <!-- Dropdown -->
                    <div
                        class="hidden absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-lg border border-gray-100 z-50 menu-dropdown">
                        <ul class="py-2 text-sm text-gray-700">
                            <li>
                                <button data-order-id="{{ $order->id ?? '' }}" type="button"
                                    class="w-full text-center px-4 py-2 hover:bg-gray-100 view-link">
                                    Customized
                                </button>
                            </li>
                        </ul>
                        <ul class="py-2 text-sm text-gray-700">
                            <li>
                                <button id="orderDetailsBtn-{{ $order->id }}" type="button"
                                    class="w-full text-center px-4 py-2 hover:bg-gray-100 open-order-details"
                                    data-id="{{ $order->id }}" data-bs-toggle="modal"
                                    data-bs-target="#orderDetailsModal">
                                    Order Details
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!--Details Modal-->
            @include('users_admin\components\orders\DetailsModal')
            {{-- VIEW --}}
            <div id="view-modal"
                class="fixed inset-0 hidden z-50 flex items-center justify-center px-4 sm:px-6 lg:px-8">
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/60 backdrop-blur-sm overlay"></div>

                <!-- Modal Content -->
                <div id="modal-content"
                    class="relative w-full max-w-6xl min-w-[300px] h-[70vh] max-h-[90vh] bg-white rounded-2xl shadow-2xl
               transform transition-all duration-300 scale-95 opacity-0
               sm:p-6 p-4 z-10 flex flex-col overflow-hidden resize"
                    style="resize: both;">
                    <!-- Header -->

                    <div class="flex items-center justify-between border-b pb-4">
                        <h2 class="text-lg sm:text-2xl font-semibold text-gray-800">
                            <span>
                                Order #{{ $order->order_number }}
                            </span>
                            <span class="px-3 py-1 text-xs rounded-full {{ $bgcolor }} {{ $txtcolor }}">
                                {{ $order->status }}
                            </span>
                        </h2>
                        <button class="text-gray-400 hover:text-gray-600 text-xl close-modal">
                            ✕
                        </button>
                    </div>

                    <!-- Content -->
                    <div class="py-5 overflow-y-auto overflow-x-hidden text-gray-600 text-sm sm:text-base flex-1">
                        @include('users_admin\components\orders\viewModal')
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end gap-3 border-t pt-4">
                        <button class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-700 close-modal">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm text-center">
                <div class="text-gray-500">No orders Yet.</div>
            </div>
        @endforelse

    </div>

</div>
<link rel="stylesheet" href="{{ asset('order/O_Modal.css') }}">
<script src="{{ asset('order/O_Modal.js') }}"></script>
<script src="{{ asset('js/admin/order/allorders.js') }}"></script>
