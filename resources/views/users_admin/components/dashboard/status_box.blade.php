<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}"> 
</head>

<body class="w-full ">{{-- TEST CHANGE --}}

    {{-- Status Card --}}
    <div class="row g-3 mb-3">
            <!-- Total Order -->
        <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100 status-card-hover"
            style="background:#f0fdf4; border-left:4px solid #22c55e;">

            <div class="card-body d-flex justify-content-between align-items-center py-3">

            <div>
                <h2 class="text-sm font-semibold text-gray-600">
                    Total Orders <span class="text-xs text-gray-400">(month)</span>
                </h2>
                <h4 class="fw-bold mb-1">{{ $totalOrders }}</h4>
                <small class="text-success fw-medium text-xs">
                    +5% from yesterday orders placed
                </small>
            </div>

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                style="width:45px; height:45px; background:#dcfce7;">
                <svg width="20" height="20" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                <path d="M7 17L17 7M17 7H8M17 7V16"/>
                </svg>
            </div>

            </div>
        </div>
        </div>

            <!-- Total Product -->
        <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100 status-card-hover"
            style="background:#fefce8; border-left:4px solid #eab308;">

            <div class="card-body d-flex justify-content-between align-items-center py-3">

            <div>
                <h6 class="text-muted fw-semibold mb-1">Total Products</h6>
                <h4 class="fw-bold mb-1">{{ $totalProducts }}</h4>
                <small class="text-warning fw-medium text-xs">
                    +6% from yesterday items sold
                </small>
            </div>

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                style="width:45px; height:45px; background:#fef9c3;">
                <svg width="20" height="20" fill="none" stroke="#ca8a04" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6h16z"/>
                </svg>
            </div>

            </div>
        </div>
        </div>

            <!-- Total User-->
        <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100 status-card-hover"
            style="background:#fdf2f8; border-left:4px solid #ec4899;">

            <div class="card-body d-flex justify-content-between align-items-center py-3">

            <div>
                <h6 class="text-muted fw-semibold mb-1">New Users</h6>
                <h4 class="fw-bold mb-1">{{ $totalUsers }}</h4>
                <small class="text-danger fw-medium text-xs">
                +10% from yesterday
                </small>
            </div>

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                style="width:45px; height:45px; background:#fce7f3;">
                <svg width="20" height="20" fill="none" stroke="#db2777" stroke-width="2" viewBox="0 0 24 24">
                <path d="M5.121 17.804A9 9 0 1118.9 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>

            </div>
        </div>
        </div>

            <!-- Total Revenue-->
        <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100 status-card-hover"
            style="background:#faf5ff; border-left:4px solid #a855f7;">

            <div class="card-body d-flex justify-content-between align-items-center py-3">

            <div>
                <h6 class="text-muted fw-semibold mb-1">Daily Sales</h6>
                <h4 class="fw-bold mb-1">₱ {{ number_format($totalRevenue, 2) }}</h4>
                <small class="text-primary fw-medium text-xs">
                    +20% growth from yesterday
                </small>
            </div>

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                style="width:45px; height:45px; background:#ede9fe;">
                <svg width="20" height="20" fill="none" stroke="#9333ea" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v2"/>
                </svg>
            </div>

            </div>
        </div>
        </div>

    </div>

    {{-- Status Chart --}}
    <div class="flex flex-wrap gap-2.5 w-full items-stretch">

            <!--  Order Card -->
            <div class="flex-1 min-w-[260px] bg-white p-4 rounded-xl shadow-sm flex flex-col">

                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-semibold text-base lg:text-lg">📦 Order Overview</h2>
                    <button class="text-xs lg:text-sm px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        View All
                    </button>
                </div>

                <div class="flex flex-col lg:flex-row gap-3 w-full">
                    <!-- Legend -->
                    <div class="w-full lg:w-5/12">
                        <div id="ordersLegend" class="flex flex-col gap-2 text-xs"></div>
                    </div>

                    <!-- Chart -->
                    <div class="w-full lg:w-7/12">
                        <div class="relative h-[220px]">
                        <canvas id="ordersChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Card -->
            <div class="flex-1 min-w-[260px] bg-white p-4 rounded-xl shadow-sm flex flex-col">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-semibold text-base lg:text-lg">📅 Sales by Time (Now)</h2>
                    <button class="text-xs lg:text-sm px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        View All
                    </button>
                </div>
                <div class="relative w-full flex-1 min-h-[180px]">
                    <canvas id="salesTimeChart"></canvas>
                </div>

                <div class="mt-4 text-sm font-medium" id="salesComparison"></div>
            </div>

            <!-- Insights Card -->
            <div class="flex-1 min-w-[260px] bg-white p-4 rounded-xl shadow-sm flex flex-col">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-semibold text-base lg:text-lg">👤User Insights</h2>
                </div>
                <div class="relative w-full flex-1 min-h-[180px]">
                    <canvas id="insightsChart"></canvas>
                </div>

                <div id="insightsComparison"></div>
            </div>
    </div>
    


    <div class="row g-2 mt-3">

        <!-- LEFT: Furniture Products -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex flex-column">

                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                        <h5 class="fw-semibold mb-0">Top high sell product</h5>

                        <div class="d-flex gap-2 align-items-center">
                            <form method="GET" id="filterForm">
                                <select name="filter"
                                    class="text-xs border border-gray-300 rounded-md px-2 py-1
                                        focus:outline-none focus:ring-1 focus:ring-blue-500"
                                    onchange="this.form.submit();">
                                    <option value="most_sell">Monthly</option>
                                    <option value="latest">Weekly</option>
                                    <option value="highest_revenue">Today</option>
                                </select>
                            </form>

                            <a href="{{ route('products.allproducts') }}"
                            class="btn btn-dark btn-sm">
                                View
                            </a>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-xs table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Units Sold</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $index => $product)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                            class="rounded"
                                            style="height:50px; object-fit:cover;">
                                    </td>
                                    <td class="fw-medium">{{ $product->name }}</td>
                                    <td>₱{{ number_format($product->price, 2) }}</td>
                                    <td>
                                        @if($product->stock > 0)
                                            <span class="badge bg-success-subtle text-success">
                                                In Stock ({{ $product->stock }})
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">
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
            </div>
        </div>

        <!-- RIGHT: Customers -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <h5 class="fw-semibold mb-4">High-Value Customers</h5>

                        <div class="d-flex gap-2 align-items-center">
                            <form method="GET" id="filterForm">
                                <select name="filter"
                                    class="text-xs border border-gray-300 rounded-md px-2 py-1
                                        focus:outline-none focus:ring-1 focus:ring-blue-500"
                                    onchange="this.form.submit();">
                                    <option value="most_sell">Monthly</option>
                                    <option value="latest">Weekly</option>
                                    <option value="highest_revenue">Today</option>
                                </select>
                            </form>

                            <a href="{{ route('products.allproducts') }}"
                            class="btn btn-dark btn-sm">
                                View
                            </a>
                        </div>
                </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Name</th>
                                    <th>Units Order</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customers as $customer)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-medium">
                                        {{ $customer->user->name ?? 'N/A' }}
                                    </td>
                                    <td>{{ $customer->total_orders }}</td>
                                    <td>₱{{ number_format($customer->total_spent, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>

</body>

</html>
