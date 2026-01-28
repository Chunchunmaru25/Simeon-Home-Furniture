<div class="modal fade" id="viewCustomerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow">

      <!-- HEADER -->
      <div class="modal-header px-4 py-3 border-bottom">
        <div class="d-flex align-items-center gap-3">
          <div class="rounded-circle bg-primary bg-opacity-10 text-primary 
                      d-flex align-items-center justify-content-center"
            style="width:48px;height:48px;">
            <i class="bi bi-person fs-4"></i>
          </div>
          <div>
            <h5 class="mb-0 fw-semibold">Customer Profile</h5>
            <small class="text-muted">Detailed account information</small>
          </div>
        </div>

        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body px-4 py-4">

        <!-- BASIC INFO -->
        <div class="mb-4">
          <h6 class="text-uppercase text-muted small fw-semibold mb-3">
            Basic Information
          </h6>

          <div class="row g-4">
            <div class="col-md-4">
              <p class="text-muted small mb-1">Customer ID</p>
              <p class="fw-semibold mb-0" id="m-id">—</p>
            </div>

            <div class="col-md-4">
              <p class="text-muted small mb-1">Date Registered</p>
              <p class="fw-semibold mb-0" id="m-date">—</p>
            </div>

            <div class="col-md-4">
              <p class="text-muted small mb-1">Status</p>
              <span class="badge rounded-pill px-3 py-2 bg-success" id="m-status">
                Active
              </span>
            </div>
          </div>
        </div>

        <hr class="my-4">

        <!-- PERSONAL DETAILS -->
        <div class="mb-4">
          <h6 class="text-uppercase text-muted small fw-semibold mb-3">
            Personal Details
          </h6>

          <div class="row g-4">
            <div class="col-md-6">
              <p class="text-muted small mb-1">First Name</p>
              <p class="fw-semibold mb-0" id="m-firstname">—</p>
            </div>

            <div class="col-md-6">
              <p class="text-muted small mb-1">Last Name</p>
              <p class="fw-semibold mb-0" id="m-lastname">—</p>
            </div>

            <div class="col-md-12">
              <p class="text-muted small mb-1">Email Address</p>
              <p class="fw-semibold mb-0" id="m-email">—</p>
            </div>
          </div>
        </div>

      </div>

      <!-- FOOTER -->
      <div class="modal-footer px-4 py-3 bg-light border-top">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
          Close
        </button>
      </div>

    </div>
  </div>
</div>