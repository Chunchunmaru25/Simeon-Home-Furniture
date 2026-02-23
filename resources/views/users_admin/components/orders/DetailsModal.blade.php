<!-- MODERN ORDER DETAILS MODAL -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- HEADER -->
            <div class="px-4 pt-4 pb-3 border-bottom">

                <div class="row align-items-start justify-between">

                    <!-- LEFT -->
                    <div class="col-md-4">
                        <h5 class="fw-bold mb-1 text-dark fs-2">
                            {{ $order->firstname }}
                        </h5>
                        <small class="text-muted fs-3">
                            Order #{{ $order->order_number }}
                        </small>
                    </div>

                    <!-- CENTER -->
                    {{-- <div class="col-md-4 text-center">
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-dark rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="dropdown">
                                Change Status
                            </button>

                            <ul class="dropdown-menu shadow border-0 rounded-3">
                                <li><a class="dropdown-item change-status" data-status="topay">To Pay</a></li>
                                <li><a class="dropdown-item change-status" data-status="toprocess">To Process</a></li>
                                <li><a class="dropdown-item change-status" data-status="toship">To Ship</a></li>
                                <li><a class="dropdown-item change-status" data-status="toreceive">To Receive</a></li>
                                <li><a class="dropdown-item change-status" data-status="torate">To Rate</a></li>
                            </ul>
                        </div>
                    </div> --}}

                    <!-- RIGHT -->
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="text-muted fs-5">Order Date</div>
                        <div class="fw-semibold text-dark">{{ $order->created_at->format('F j, Y') }}</div>

                        <div class="text-muted fs-5 mt-2">Order Time</div>
                        <div class="fw-semibold text-dark">{{ $order->created_at->format('g:i A') }}</div>
                    </div>

                </div>
            </div>

            <!-- PROGRESS STEPPER -->
            <div class="px-4 pt-4">
                <div class="stepper-wrapper">
                    @php
                        $statusSteps = [
                            'topay' => 1,
                            'toprocess' => 2,
                            'toship' => 3,
                            'toreceive' => 4,
                            'torate' => 5,
                        ];

                        $currentStep = $statusSteps[$order->status] ?? 1;

                        $labels = [
                            1 => 'To Pay',
                            2 => 'To Process',
                            3 => 'To Ship',
                            4 => 'To Receive',
                            5 => 'To Rate',
                        ];
                    @endphp

                    @for ($step = 1; $step <= 5; $step++)
                        <div class="step 
        {{ $step < $currentStep ? 'completed' : '' }}
        {{ $step == $currentStep ? 'active' : '' }}"
                            data-step="{{ $step }}">

                            <div class="step-circle">
                                {{ $step < $currentStep ? '✓' : $step }}
                            </div>

                            <div class="step-label">
                                {{ $labels[$step] }}
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- BODY -->
            <div id="OrderDetailsKatawan" class="modal-body pt-4">

                <div class="row g-4">

                    <!-- ORDER SUMMARY -->
                    <div class="col-md-6">
                        <div class="modern-card">
                            <h6 class="section-title">Order Summary</h6>

                            <div class="info-row">
                                <span>Status</span>
                                <strong id="modalStatusText">{{ $order->status }}</strong>
                            </div>

                            <div class="info-row">
                                <span>Payment Method</span>
                                <strong id="modalStatusText">{{ $order->paymentMethod }}</strong>
                            </div>

                            <div class="info-row">
                                <span>Payment Status</span>
                                <strong id="modalStatusText">{{ $order->PaymentStatus }}</strong>
                            </div>

                            <div class="info-row">
                                <span>Subtotal</span>
                                <strong>₱{{ number_format($order->subtotal, 2) }}</strong>
                            </div>

                            <div class="info-row">
                                <span>Additional Cost</span>
                                <strong>₱{{ number_format($order->additionalCost, 2) }}</strong>
                            </div>
                            <hr>

                            <div class="total-row">
                                Total Bill
                                <span>₱{{ number_format($order->totalBill, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- DELIVERY ADDRESS -->
                    <div class="col-md-6">
                        <div class="modern-card">
                            <h6 class="section-title">Delivery Address</h6>

                            <p class="mb-1">{{ $order->region }}</p>
                            <p class="mb-1">{{ $order->city }}</p>
                            <p class="mb-1">{{ $order->municipality }}</p>
                            <p class="mb-1">{{ $order->barangay }}</p>
                            <p class="mb-1">{{ $order->postal }}</p>
                            <p class="mb-1">{{ $order->address }}</p>


                            <hr>

                            <div class="info-row fs-6">
                                <span>Mobile</span>
                                <strong>{{ $order->fullPhone }}</strong>
                            </div>

                            <div class="info-row fs-6">
                                <span>Email</span>
                                <strong>{{ $order->email }}</strong>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modern-card mt-4">
                    <div class="text-muted mb-2">Order Notes</div>
                    <div class="fw-bold">{{ $order->OrderNotes }}</div>
                </div>

                <div id="statusSuccessAlert" class="alert alert-success mt-4 d-none rounded-3 text-center">
                    ✔ Status successfully updated!
                </div>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer border-0 justify-content-end pb-4 px-4">
                {{-- <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Close
                </button> --}}
                @if ($order->status === 'topay')
                    <button onclick="decline()" id="declineOrder"
                        class="btn bg-red-500 hover:bg-red-800 rounded-pill px-4 change-status">
                        Decline
                    </button>
                    <div id="declineModal" style="display: none">
                        <div
                            class="p-4 bg-red-100 rounded-lg z-40000000 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <form action="">
                                <span>Reason for Declining</span>
                                <input type="text" id="reason" placeholder="Reason for declining"
                                    class="form-control">
                            </form>
                        </div>
                    </div>
                    <button id="approveOrder"
                        class="btn bg-green-400 hover:bg-green-600 rounded-pill px-4 change-status"
                        data-status="toprocess">
                        Approve
                    </button>
                @elseif ($order->status === 'toprocess')
                    <button id="MessageCustomer"
                        class="btn bg-blue-400 hover:bg-blue-600 rounded-pill px-4 change-status"
                        data-id="{{ $order->id }}">
                        Message Customer
                    </button>
                    <button id="shipOrder" class="btn bg-green-400 hover:bg-green-600 rounded-pill px-4 change-status"
                        data-status="toship">
                        Ship
                    </button>
                @elseif ($order->status === 'toship')
                    <button id="pickupOrder" class="btn bg-blue-400 hover:bg-blue-600 rounded-pill px-4 change-status"
                        data-status="toreceive">
                        Picked Up
                    </button>
                @elseif ($order->status === 'toreceive')
                    <button id="MessageCustomer"
                        class="btn bg-blue-400 hover:bg-blue-600 rounded-pill px-4 change-status"
                        data-id="{{ $order->id }}">
                        Message Customer
                    </button>
                @elseif ($order->status === 'torate')
                    <button id="MessageCustomer"
                        class="btn bg-blue-400 hover:bg-blue-600 rounded-pill px-4 change-status"
                        data-id="{{ $order->id }}">
                        Message Customer
                    </button>
                @endif
            </div>

        </div>
    </div>
</div>
