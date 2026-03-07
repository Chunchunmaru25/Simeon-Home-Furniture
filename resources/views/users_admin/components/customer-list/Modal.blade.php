<div class="modal fade" id="viewCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

            <div class="modal-body p-0">
                <div class="row g-0">

                    <!-- LEFT : PROFILE -->
                    <div class="col-md-4 bg-white border-end p-4">

                        <div class="text-center">

                            <!-- Avatar -->
                            <div class="position-relative d-inline-block mb-3">
                                <div class="rounded-circle bg-primary bg-gradient
                            d-flex align-items-center justify-content-center shadow"
                                    style="width:110px;height:110px;">
                                    <i class="bi bi-person-fill fs-1 text-white"></i>
                                </div>
                            </div>

                            <h4 class="fw-bold mb-1" id="m-fullname">—</h4>

                            <span class="badge rounded-pill px-3 py-2 fw-semibold bg-success bg-opacity-10 text-success"
                                id="m-status-badge">
                                —
                            </span>
                        </div>

                        <hr class="my-4">

                        <!-- Info -->
                        <div class="vstack gap-3">

                            <div class="d-flex gap-3">
                                <div class="icon-box bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Email</small>
                                    <div class="fw-semibold" id="m-email">—</div>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                <div class="icon-box bg-info bg-opacity-10 text-info">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Customer ID</small>
                                    <div class="fw-semibold" id="m-id">—</div>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                <div class="icon-box bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Date Registered</small>
                                    <div class="fw-semibold" id="m-date">—</div>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                <div class="icon-box bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Change Status</small>
                                    <div class="fw-semibold" id="m-date"></div>
                                    <select class="fw-semibold" name="" id="">
                                        <option value="">-</option>
                                        <option value="">Suspend</option>
                                        <option value="">In-active</option>
                                        <option value="">Activate</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- RIGHT : DETAILS -->
                    <div class="col-md-8 bg-light p-4">

                        <!-- ACTIVITY -->
                        <h6 class="fw-bold mb-3 text-uppercase text-muted">User Activity</h6>

                        <div class="row g-3 mb-4">

                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-3 h-100">
                                    <div class="card-body">
                                        <small class="text-muted">Completed</small>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h3 class="fw-bold text-success mb-0">4</h3>
                                            <i class="bi bi-check-circle fs-3 text-success opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-3 h-100">
                                    <div class="card-body">
                                        <small class="text-muted">Pending</small>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h3 class="fw-bold text-warning mb-0">2</h3>
                                            <i class="bi bi-hourglass-split fs-3 text-warning opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-3 h-100">
                                    <div class="card-body">
                                        <small class="text-muted">Cancelled</small>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h3 class="fw-bold text-danger mb-0">0</h3>
                                            <i class="bi bi-x-circle fs-3 text-danger opacity-50"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- ORDER HISTORY -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0">Order History</h6>
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary">
                                <span>Customer</span>
                            </span>
                        </div>

                        <div class="table-responsive bg-white rounded-3 shadow-sm">
                            <table class="table table-hover align-middle mb-0" id="ordersTable">
                                <thead class="table-light small text-muted">
                                    <tr>
                                        <th>ID</th>
                                        <th>Firstname</th>
                                        <th>Lastname</th>
                                        <th>Subtotal</th>
                                        <th>Additional Cost</th>
                                        <th>Total Bill</th>
                                        <th>Payment Method</th>
                                        <th>Payment Status</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{--  --}}
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer bg-white border-top">
                <button class="btn btn-light px-4" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<!-- SMALL HELPER STYLE -->
<style>
    .icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
</style>
