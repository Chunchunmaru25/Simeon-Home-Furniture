const viewModal = document.getElementById("viewCustomerModal");

viewModal.addEventListener("show.bs.modal", function (event) {
    const btn = event.relatedTarget;

    const status = btn.dataset.status;
    const badge = document.getElementById("m-status-badge");

    document.getElementById("m-id").textContent = btn.dataset.id;
    document.getElementById("m-email").textContent = btn.dataset.email;
    document.getElementById("m-date").textContent = btn.dataset.date;
    document.getElementById("m-fullname").textContent =
        btn.dataset.firstname + " " + btn.dataset.lastname;

    badge.textContent = status;
    badge.className = "badge rounded-pill px-3 py-2 fw-semibold";

    if (status === "Active") badge.classList.add("bg-success");
    else if (status === "Suspended") badge.classList.add("bg-danger");
    else if (status === "On-leave") badge.classList.add("bg-warning");
    else badge.classList.add("bg-secondary");

    // document.getElementById("m-en").textContent = btn.dataset.en;

    const userId = btn.dataset.en;

    if (!userId) {
        console.error("No user ID found in data-en attribute");
        document.querySelector('#ordersTable tbody').innerHTML =
            '<tr><td colspan="5" class="text-center text-danger">No user ID</td></tr>';
        return;
    }

    console.log("Fetching orders for user:", userId);

    fetch(`/orders/customer-orders/${userId}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            const tbody = document.querySelector('#ordersTable tbody');
            tbody.innerHTML = '';

            const { currentOrders = [], orderHistory = [] } = data;

            if (currentOrders.length === 0 && orderHistory.length === 0) {
                tbody.innerHTML = '<tr><td colspan="11" class="text-center">No orders found</td></tr>';
                return;
            }

            // 1️⃣ Current Orders
            if (currentOrders.length > 0) {
                // Optional section header
                tbody.innerHTML += `
            <tr><td colspan="11" class="fw-bold text-center bg-light">Current Orders</td></tr>
        `;
                currentOrders.forEach(item => {
                    tbody.innerHTML += `
            <tr>
                <td>${item.id || '—'}</td>
                <td>${item.firstname || '—'}</td>
                <td>${item.lastname || '—'}</td>
                <td class="fw-semibold">₱${item.subtotal}</td>
                <td class="fw-semibold">₱${item.additionalCost}</td>
                <td class="fw-semibold">₱${item.totalBill}</td>
                <td>${item.paymentMethod || '—'}</td>
                <td>${item.paymentStatus || '—'}</td>
                <td>${item.date || '—'}</td>
                <td><span class="badge ${item.status_class || 'bg-secondary'}">${item.status || 'Unknown'}</span></td>
                 <td>
                    <a href="${allOrdersUrl}?order_number=${encodeURIComponent(item.id)}">
                        <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier"> 
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M23 4C23 2.34315 21.6569 1 20 1H4C2.34315 1 1 2.34315 1 4V8C1 9.65685 2.34315 11 4 11H20C21.6569 11 23 9.65685 23 8V4ZM21 4C21 3.44772 20.5523 3 20 3H4C3.44772 3 3 3.44772 3 4V8C3 8.55228 3.44772 9 4 9H20C20.5523 9 21 8.55228 21 8V4Z" fill="#0F0F0F"></path> 
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M23 16C23 14.3431 21.6569 13 20 13H4C2.34315 13 1 14.3431 1 16V20C1 21.6569 2.34315 23 4 23H20C21.6569 23 23 21.6569 23 20V16ZM21 16C21 15.4477 20.5523 15 20 15H4C3.44772 15 3 15.4477 3 16V20C3 20.5523 3.44772 21 4 21H20C20.5523 21 21 20.5523 21 20V16Z" fill="#0F0F0F"></path> 
                            </g>
                        </svg>
                    </a>
                </td>
            </tr>
            `;
                });
            }


            if (orderHistory.length > 0) {
                tbody.innerHTML += `
            <tr><td colspan="11" class="fw-bold text-center bg-light">Order History</td></tr>
        `;
                orderHistory.forEach(item => {
                    tbody.innerHTML += `
            <tr>
                <td>${item.id || '—'}</td>
                <td>${item.firstname || '—'}</td>
                <td>${item.lastname || '—'}</td>
               <td class="fw-semibold">₱${item.subtotal}</td>
                <td class="fw-semibold">₱${item.additionalCost}</td>
                <td class="fw-semibold">₱${item.totalBill}</td>
                <td>${item.paymentMethod || '—'}</td>
                <td>${item.paymentStatus || '—'}</td>
                <td>${item.date || '—'}</td>
                <td><span class="badge ${item.status_class || 'bg-secondary'}">${item.status || 'Unknown'}</span></td>
                 <td>
                    <a href="${historyOrdersUrl}?order_number=${encodeURIComponent(item.id)}">
                        <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier"> 
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M23 4C23 2.34315 21.6569 1 20 1H4C2.34315 1 1 2.34315 1 4V8C1 9.65685 2.34315 11 4 11H20C21.6569 11 23 9.65685 23 8V4ZM21 4C21 3.44772 20.5523 3 20 3H4C3.44772 3 3 3.44772 3 4V8C3 8.55228 3.44772 9 4 9H20C20.5523 9 21 8.55228 21 8V4Z" fill="#0F0F0F"></path> 
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M23 16C23 14.3431 21.6569 13 20 13H4C2.34315 13 1 14.3431 1 16V20C1 21.6569 2.34315 23 4 23H20C21.6569 23 23 21.6569 23 20V16ZM21 16C21 15.4477 20.5523 15 20 15H4C3.44772 15 3 15.4477 3 16V20C3 20.5523 3.44772 21 4 21H20C20.5523 21 21 20.5523 21 20V16Z" fill="#0F0F0F"></path> 
                            </g>
                        </svg>
                    </a>
                </td>
            </tr>
            `;
                });
            }
        })
        .catch(err => {
            console.error("Fetch error:", err);
            document.querySelector('#ordersTable tbody').innerHTML =
                '<tr><td colspan="5" class="text-danger text-center">Failed to load orders</td></tr>';
        });
});
