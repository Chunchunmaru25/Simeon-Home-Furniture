<!-- MODERN ORDER DETAILS MODAL -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                    <!-- HEADER -->
                    <div class="px-4 pt-4 pb-3 border-bottom">

                        <div class="row align-items-start">

                            <!-- LEFT -->
                            <div class="col-md-4">
                                <h5 class="fw-bold mb-1 text-dark fs-2">
                                    Jerome Olaviaga
                                </h5>
                                <small class="text-muted fs-3">
                                    Order #DTN-931-JYT-071
                                </small>
                            </div>

                            <!-- CENTER -->
                            <div class="col-md-4 text-center">
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-dark rounded-pill px-4 py-2 shadow-sm"
                                        data-bs-toggle="dropdown">
                                        Change Status
                                    </button>

                                    <ul class="dropdown-menu shadow border-0 rounded-3">
                                        <li><a class="dropdown-item change-status" data-step="1">To Pay</a></li>
                                        <li><a class="dropdown-item change-status" data-step="2">To Process</a></li>
                                        <li><a class="dropdown-item change-status" data-step="3">To Ship</a></li>
                                        <li><a class="dropdown-item change-status" data-step="4">To Receive</a></li>
                                        <li><a class="dropdown-item change-status" data-step="5">To Rate</a></li>
                                    </ul>
                                </div>
                            </div>

                            <!-- RIGHT -->
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="text-muted fs-5">Order Date</div>
                                <div class="fw-semibold text-dark">February 12, 2026</div>

                                <div class="text-muted fs-5 mt-2">Order Time</div>
                                <div class="fw-semibold text-dark">9:30 AM</div>
                            </div>

                        </div>
                    </div>

                    <!-- PROGRESS STEPPER -->
                    <div class="px-4 pt-4">
                        <div class="stepper-wrapper">

                            <div class="step active" data-step="1">
                                <div class="step-circle">✓</div>
                                <div class="step-label">To Pay</div>
                            </div>

                            <div class="step" data-step="2">
                                <div class="step-circle">2</div>
                                <div class="step-label">To Process</div>
                            </div>

                            <div class="step" data-step="3">
                                <div class="step-circle">3</div>
                                <div class="step-label">To Ship</div>
                            </div>

                            <div class="step" data-step="4">
                                <div class="step-circle">4</div>
                                <div class="step-label">To Receive</div>
                            </div>

                            <div class="step" data-step="5">
                                <div class="step-circle">5</div>
                                <div class="step-label">To Rate</div>
                            </div>

                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="modal-body pt-4">

                        <div class="row g-4">

                            <!-- ORDER SUMMARY -->
                            <div class="col-md-6">
                                <div class="modern-card">
                                    <h6 class="section-title">Order Summary</h6>

                                    <div class="info-row">
                                        <span>Status</span>
                                        <strong id="modalStatusText">To Pay</strong>
                                    </div>

                                    <div class="info-row">
                                        <span>Quantity</span>
                                        <strong>1</strong>
                                    </div>

                                    <div class="info-row">
                                        <span>Subtotal</span>
                                        <strong>₱49,000</strong>
                                    </div>

                                    <div class="info-row">
                                        <span>Additional Cost</span>
                                        <strong>₱10,000</strong>
                                    </div>

                                    <div class="info-row">
                                        <span>Discount</span>
                                        <strong>₱2,000</strong>
                                    </div>

                                    <hr>

                                    <div class="total-row">
                                        Total Bill
                                        <span>₱57,000</span>
                                    </div>
                                </div>
                            </div>

                            <!-- DELIVERY ADDRESS -->
                            <div class="col-md-6">
                                <div class="modern-card">
                                    <h6 class="section-title">Delivery Address</h6>

                                    <p class="mb-1">Southville 1 Blk 27 Lot 30</p>
                                    <p class="mb-1">Niugan</p>
                                    <p class="mb-1">City Of Cabuyao</p>
                                    <p class="mb-1">Laguna</p>
                                   

                                    <hr>

                                    <div class="info-row fs-6">
                                        <span>Mobile</span>
                                        <strong>09452397169</strong>
                                    </div>

                                    <div class="info-row fs-6">
                                        <span>Email</span>
                                        <strong>olaviagajerome45@gmail.com</strong>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div id="statusSuccessAlert"
                            class="alert alert-success mt-4 d-none rounded-3 text-center">
                            ✔ Status successfully updated!
                        </div>

                    </div>

                    <!-- FOOTER -->
                    <div class="modal-footer border-0 justify-content-end pb-4 px-4">
                        <button class="btn btn-outline-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>

                </div>
            </div>
        </div>
