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
                    <div class="col-md-4 text-center">
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-dark rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="dropdown">
                                Change Status
                            </button>

                            <ul class="dropdown-menu shadow border-0 rounded-3">
                                @if ($order->status === 'topay')
                                    <button type="button" id="declineOrder" class="btn dropdown-item change-status"
                                        data-id="{{ $order->id }}" data-order="{{ $order->order_number }}">
                                        Decline
                                    </button>

                                    <li>@include('users_admin.components.orders.detailsBtn.approve')</li>
                                @elseif ($order->status === 'toprocess')
                                    <li><button id="MessageCustomer" class="dropdown-item change-status"
                                            data-id="{{ $order->id }}">
                                            Message Customer
                                        </button></li>
                                    <li>@include('users_admin.components.orders.detailsBtn.ship')</li>
                                @elseif ($order->status === 'toship')
                                    <li></li>@include('users_admin.components.orders.detailsBtn.pickup')</li>
                                @elseif ($order->status === 'toreceive')
                                    <li><button id="MessageCustomer" class="dropdown-item change-status"
                                            data-id="{{ $order->id }}">
                                            Message Customer
                                        </button></li>
                                @elseif ($order->status === 'torate')
                                    <li><button id="MessageCustomer" class="dropdown-item change-status"
                                            data-id="{{ $order->id }}">
                                            Message Customer
                                        </button></li>
                                @endif
                            </ul>
                        </div>
                    </div>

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
            <style>
                /* From Uiverse.io by gharsh11032000 */
                .form-container {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    /* use left, not right */
                    transform: translate(-50%, -50%);
                    /* this actually moves it to center */
                    max-width: 400px;
                    background-color: #fff;
                    padding: 32px 24px;
                    font-size: 14px;
                    font-family: inherit;
                    color: #212121;
                    display: flex;
                    flex-direction: column;
                    gap: 20px;
                    box-sizing: border-box;
                    border-radius: 10px;
                    box-shadow: 0px 0px 3px rgba(0, 0, 0, 0.084), 0px 2px 3px rgba(0, 0, 0, 0.168);
                    z-index: 9999;
                    /* ensure it’s on top */
                }

                .form-container button:active {
                    scale: 0.95;
                }

                .form-container .logo-container {
                    text-align: center;
                    font-weight: 600;
                    font-size: 18px;
                }

                .form-container .form {
                    display: flex;
                    flex-direction: column;
                }

                .form-container .form-group {
                    display: flex;
                    flex-direction: column;
                    gap: 2px;
                }

                .form-container .form-group label {
                    display: block;
                    margin-bottom: 5px;
                }

                .form-container .form-group input {
                    width: 100%;
                    padding: 12px 16px;
                    border-radius: 6px;
                    font-family: inherit;
                    border: 1px solid #ccc;
                }

                .form-container .form-group input::placeholder {
                    opacity: 0.5;
                }

                .form-container .form-group input:focus {
                    outline: none;
                    border-color: #1778f2;
                }

                .form-container .form-submit-btn {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    font-family: inherit;
                    color: #fff;
                    background-color: #212121;
                    border: none;
                    width: 100%;
                    padding: 12px 16px;
                    font-size: inherit;
                    gap: 8px;
                    margin: 12px 0;
                    cursor: pointer;
                    border-radius: 6px;
                    box-shadow: 0px 0px 3px rgba(0, 0, 0, 0.084), 0px 2px 3px rgba(0, 0, 0, 0.168);
                }

                .form-container .form-submit-btn:hover {
                    background-color: #313131;
                }

                .form-container .link {
                    color: #1778f2;
                    text-decoration: none;
                }

                .form-container .signup-link {
                    align-self: center;
                    font-weight: 500;
                }

                .form-container .signup-link .link {
                    font-weight: 400;
                }

                .form-container .link:hover {
                    text-decoration: underline;
                }

                .hidden {
                    display: none;
                }
            </style>
            <div id="declineModal" class="hidden">
                <!-- From Uiverse.io by gharsh11032000 -->
                <div class="form-container">
                    <div class="logo-container">
                        Forgot Password
                    </div>

                    <form action="{{ route('a.declineOrder') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <input type="hidden" id="id" name="id">
                            <input type="hidden" id="order" name="order">
                            <label for="email">Reason for Declining</label>
                            <input type="text" name="reason" id="reason" placeholder="Reason for declining"
                                class="form-control" required>
                        </div>

                        <button class="form-submit-btn" type="submit">Submit</button>
                    </form>

                </div>
            </div>

            <script>
                const declineBtn = document.getElementById('declineOrder');
                const declineModal = document.getElementById('declineModal');
                const id = declineBtn.dataset.id;
                const order = declineBtn.dataset.order;

                declineBtn.addEventListener('click', () => {
                    document.getElementById('id').value = id;
                    document.getElementById('order').value = order;

                    declineModal.classList.remove('hidden');
                });
            </script>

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
                <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>
    </div>
</div>
