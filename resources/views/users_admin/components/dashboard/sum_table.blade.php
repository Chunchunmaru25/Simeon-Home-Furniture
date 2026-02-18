<style>
body {
  overflow-x: hidden;
}

.dashboard-card {
  border-radius: 16px;
  padding: 1.1rem;
  border: 1px solid #eef2f7; /* soft border */
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
  transition: all 0.25s ease; 
  background-color: #ffffff;
  width: 100%;
  box-sizing: border-box;
}

.dashboard-card:hover {
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
  transform: translateY(-2px);
}

.dashboard-table {
  max-width: 1500px;
  min-width: 0;
  margin: 0 auto;
  padding: 0 5px;
  margin-bottom: 20px;
}

/* Table styling inside dashboard card */
.dashboard-card table {
  width: 100%;
  border-collapse: collapse;
  table-layout: fixed;
}

.dashboard-card th,
.dashboard-card td {
  padding: 0.5rem 0.75rem;
  text-align: left;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.dashboard-card th {
  font-weight: 600;
  border-bottom: 2px solid #d1d5db; /* soft gray line */
}

.dashboard-card td {
  border-bottom: 1px solid #e5e7eb; /* subtle row separator */
}

.dashboard-card tbody tr:last-child td {
  border-bottom: none;
}
.dashboard-container {
  max-width: 1500px;
  margin: 0 auto;     /* centers horizontally */
  padding: 0 5px;    /* left & right spacing */
  margin-bottom: 10px;
}

.grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1.1rem;
}
.dashboard-table .grid > * {
  min-width: 0;   /* IMPORTANT FIX */
}

.dashboard-table .grid {
  display: grid;
  grid-template-columns: 1fr; /* default: 1 column on mobile */
  gap: 1.1rem;
}

.dashboard-section {
  margin-bottom: 24px;
}

/* ===== TABLE HEADER ===== */
.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;          /* ✅ allow wrapping */
    gap: 10px;                /* spacing when wrapped */
}

.table-header h4 {
    font-size: 22px;
    font-weight: 700;
}

/* ===== ACTIONS ===== */
.table-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;         
    min-width: 0;   
}

.table-actions select {
    padding: 4px 8px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    background: #fff;
    font-size: 12px;
}

.btn-view {
    background: #0f172a;
    color: #fff;
    padding: 4px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
}

.btn-view:hover {
    background: #112038;
    transition: 0.5s ease;
}

/* ===== TABLE STYLING ===== */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #f3f4f6;
}

th, td {
    padding: 14px 16px;
    text-align: left;
}

th {
    font-weight: 800;
    font-size: 10px;
    border-bottom: 1px solid #e5e7eb;
}
td {
    font-size: 10px;
}

tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: 0.2s ease;
}

tbody tr:hover {
    background: #f9fafb;
}

/* ===== IMAGE ===== */
.product-img {
    width: 60px;
    height: 60px;
    object-fit: contain;
}

/* ===== BADGES ===== */
.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.badge-in {
    background: #e0f2fe;
    color: #0284c7;
}

.badge-out {
    background: #fee2e2;
    color: #dc2626;
}

.revenue {
    font-weight: 600;
}

/* ================= COMPACT DASHBOARD MODE ================= */
.dashboard-card {
  padding: 0.8rem;
}

.dashboard-card h5,
.dashboard-card h6 {
  font-size: 14px;
}

.dashboard-card table th,
.dashboard-card table td {
  padding: 8px 10px;
  font-size: 11px;
}

.btn-view {
  padding: 4px 10px;
  font-size: 12px;
}

.product-img {
  width: 40px;
  height: 40px;
}


@media (min-width: 768px) {
  .grid {
    grid-template-columns: 1fr 1fr;
  }
}

/* Desktop / larger screens: wide left, narrow right */
@media (min-width: 768px) {
  .dashboard-table .grid {
    grid-template-columns: 1fr 1fr; /* Furniture Products 2x width, Customer Insight 1x width */
  }
}

</style>

<body class="bg-gray-50 text-gray-800">

<!-- Top Cards: Charts -->
<div class="dashboard-container">

    <div class="grid">
        <div class="dashboard-card">
            <h6 class="font-semibold mb-4">Category Contribution</h6>
            <canvas id="categoryChart"></canvas>
        </div>

        <div class="dashboard-card">
            <h6 class="font-semibold mb-4">Order Status</h6>
            <canvas id="statusChart"></canvas>
        </div>
    </div>

</div>

<!-- Bottom Cards: Tables -->
<div class="dashboard-table">

    <div class="grid">
        <!-- Furniture Products -->
        <div class="dashboard-card">

            <div class="table-header">
                <h5>Furniture Products</h5>

                <div class="table-actions">
                    <form method="GET">
                        <select name="filter" onchange="this.form.submit()">
                            <option value="most_sell">Most Sell</option>
                            <option value="latest">Latest</option>
                            <option value="highest_revenue">Highest Revenue</option>
                        </select>
                    </form>

                    <a href="{{ route('products.allproducts') }}" class="btn-view">
                        View
                    </a>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <colgroup>
                        <col style="width: 10%;">
                        <col style="width: 25%;">
                        <col style="width: 25%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Images</th>
                            <th>Product Name</th>
                            <th>Revenue</th>
                            <th>Inventory</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <img src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->image }}"
                                    class="product-img">
                            </td>

                            <td>{{ $product->name }}</td>

                            <td class="revenue">
                                ₱{{ number_format($product->price, 2) }}
                            </td>

                            <td>
                                @if($product->stock > 0)
                                    <span class="badge badge-in">
                                        In Stock ({{ $product->stock }})
                                    </span>
                                @else
                                    <span class="badge badge-out">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    <!-- Customer Insight -->
    <div class="dashboard-card">

    <div class="table-header">
        <h5>Customer Insight</h5>
    </div>

    <div class="table-wrapper">
        <table>
            <colgroup>
                <col style="width: 5%;">
                <col style="width: 20%;">
                <col style="width: 20%;">
            </colgroup>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Orders</th>
                    <th>Revenue</th>
                </tr>
            </thead>

          <tbody>
            @foreach($customers as $customer)
              <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                <td class="p-2 font-medium">
                    {{ $customer->user->name ?? 'N/A' }}
                </td>

                <td class="p-2">
                    {{ $customer->total_orders }}
                </td>

                <td class="revenue">
                    ₱{{ number_format($customer->total_spent, 2) }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
    </div>

        </div>
    </div>
</div>

</body>

