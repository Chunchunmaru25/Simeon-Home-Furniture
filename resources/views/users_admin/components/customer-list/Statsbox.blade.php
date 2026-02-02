<div class="row justify-content-end mb-4 g-4">

    <!-- Total Users -->
    <div class="col-12 col-sm-6 col-md-3">
      <div class="bg-white rounded-4 shadow-sm p-4 h-100 border-start border-4 border-dark">

        <div class="d-flex justify-content-between align-items-center">
          <small class="text-muted fw-semibold">Total Users</small>

          {{-- AUTO ARROW ICON --}}
          <i class="bi fs-3
        {{ $growthPercent > 0 ? 'bi-arrow-up-right text-success' : '' }}
        {{ $growthPercent < 0 ? 'bi-arrow-down-right text-danger' : '' }}
        {{ $growthPercent == 0 ? 'bi-dash text-muted' : '' }}">
          </i>
        </div>

        <h2 class="fw-bold mt-3 mb-1 fs-2">
          {{ $totalUsers }}
        </h2>

        <small class="d-flex align-items-center gap-1
      {{ $growthPercent > 0 ? 'text-success' : ($growthPercent < 0 ? 'text-danger' : 'text-muted') }}">

          {{ number_format(abs($growthPercent), 1) }}%
          <span class="ms-1">this month</span>
        </small>

      </div>
    </div>


    <!-- New Users -->
    <div class="col-12 col-sm-6 col-md-3">
      <div class="bg-primary bg-opacity-10 rounded-4 shadow-sm p-4 h-100 border-start border-4 border-primary">

        <div class="d-flex justify-content-between align-items-center">
          <small class="text-muted fw-semibold">New Users</small>
          <i class="bi bi-person-plus fs-3 text-primary"></i>
        </div>

        <h2 class="fw-bold mt-3 mb-1 text-primary fs-2">
          {{ $newUsers }}
        </h2>

        <small class="text-muted">
          Added this month
        </small>

      </div>
    </div>

    <!-- Active Users -->
    <div class="col-12 col-sm-6 col-md-3">
      <div class="bg-success bg-opacity-10 rounded-4 shadow-sm p-4 h-100 border-start border-4 border-success">
        <div class="d-flex justify-content-between align-items-center">
          <small class="text-muted fw-semibold">Active Users</small>
          <i class="bi bi-check-circle fs-3 text-success opacity-75"></i>
        </div>

        <h2 class="fw-bold mt-3 mb-1 text-success fs-4 fs-md-2">{{ $activeUsers }}</h2>

        <small class="text-muted d-block mt-2">
          Currently active accounts
        </small>
      </div>
    </div>
  </div>