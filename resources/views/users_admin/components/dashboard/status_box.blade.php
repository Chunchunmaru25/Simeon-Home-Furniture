<style>
.cards-wrapper {
  display: flex;
  gap: 14px; 
  flex-wrap: wrap;
  margin-bottom: 0.8rem;
  padding: 5px;
}

.status-card {
  flex: 1;
  min-width: 220px; 
  border-radius: 0.8rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-height: 100px; /* reduce height */
  padding: 12px 16px; /* IMPORTANT: add compact padding */
  border: none; 
  box-shadow: 0 8px 18px rgba(0,0,0,0.08); /* softer shadow */
  transition: all 0.2s ease;
}

.status-card:hover {
  transform: translateY(-4px); 
}

.status-card .content h2 {
  margin: 0;
  font-size: 0.75rem; /* slightly smaller */
  font-weight: 600;
  color: #6b7280;
}

.status-card .number {
  margin-top: 4px;
  font-size: 1.25rem; /* reduced from 1.5rem */
  font-weight: 700;
  letter-spacing: 0.3px;
}

.status-card .subtext {
  margin-top: 2px;
  font-size: 0.7rem;
  font-weight: 500;
}

.status-card .icon {
  width: 44px;  /* smaller icon */
  height: 44px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.status-card svg {
  width: 20px;
  height: 20px;
}

.status-card .content {
  background: transparent !important;
}

.status-card .status-content h2 {
  margin: 0;
  font-size: 0.875rem;
  font-weight: 600;
  color: #6b7280;
}


</style>

<div class="cards-wrapper">

    <div class="status-card" style="background:#f0fdf4; border-left:4px solid #22c55e;">
        <!-- Total Orders -->
      <div class="content flex flex-col justify-center">
        <h2 class="text-sm text-gray-600 font-semibold">Total Orders</h2>
        <div class="number">{{ $totalOrders }}</div>
        <div class="subtext text-xs text-green-700 mt-1">All recorded orders</div>
      </div>
      <div class="icon flex items-center justify-center ">
        <!-- Arrow Up Icon -->
        <svg width="24" height="24" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
          <path d="M7 17L17 7M17 7H8M17 7V16"/>
        </svg>
      </div>
    </div>

    <div class="status-card" style="background:#fefce8; border-left:4px solid #eab308;">
        <!-- Total Products -->
        <div class="content flex flex-col justify-center">
            <h2 class="text-sm text-gray-600 font-semibold">Total Products</h2>
            <div class="number">{{ $totalProducts }}</div>
            <div class="subtext text-xs text-yellow-700 mt-1">Available in inventory</div>
        </div>
        <div class="icon flex items-center justify-center bg-yellow-100 rounded-full w-12 h-12">
            <svg width="24" height="24" fill="none" stroke="#ca8a04" stroke-width="2" viewBox="0 0 24 24">
            <path d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6h16z"/>
            </svg>
        </div>

    </div>

    <div class="status-card" style="background:#fdf2f8; border-left:4px solid #ec4899;">
        <!-- Total Users -->
         <div class="content flex flex-col justify-center">
        <h2 class="text-sm text-gray-600 font-semibold">Total Users</h2>
        <div class="number">{{ $totalUsers }}</div>
        <div class="subtext text-xs text-pink-700 mt-1">Registered accounts</div>
      </div>
      <div class="icon flex items-center justify-center bg-pink-100 rounded-full w-12 h-12">
        <svg width="24" height="24" fill="none" stroke="#db2777" stroke-width="2" viewBox="0 0 24 24">
          <path d="M5.121 17.804A9 9 0 1118.9 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
      </div>
    </div>

    <div class="status-card" style="background:#faf5ff; border-left:4px solid #a855f7;">
        <!-- Total Revenue -->
               <div class="content flex flex-col justify-center">
        <h2 class="text-sm text-gray-600 font-semibold">Total Revenue</h2>
        <div class="number">₱{{ number_format($totalRevenue, 2) }}</div>
        <div class="subtext text-xs text-purple-700 mt-1">Total earnings</div>
      </div>
      <div class="icon flex items-center justify-center bg-purple-100 rounded-full w-12 h-12">
        <svg width="24" height="24" fill="none" stroke="#9333ea" stroke-width="2" viewBox="0 0 24 24">
          <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v2"/>
        </svg>
      </div>
    </div>

</div>



