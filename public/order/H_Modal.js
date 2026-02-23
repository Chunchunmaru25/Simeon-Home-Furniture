document.addEventListener("DOMContentLoaded", function () {

    let currentOrderId = null;

    document.addEventListener('click', function (e) {
        const viewBtn = e.target.closest('.open-order-details');
        if (!viewBtn) return;
        currentOrderId = viewBtn.dataset.id;
        console.log("Identifier ID:", currentOrderId);

        const modal = document.getElementById('orderDetailsModal');
        const modalbody = modal.getElementById('OrderDetailsKatawan');

        modalbody.innerHTML = "Loading...";

        fetch(`/orders/admin/orders/details/history/${currentOrderId}`)
            .then(response => response.text())
            .then(html => {
                modalbody.innerHTML = html;
                console.log("Fetched details for Order ID:", currentOrderId);
            })
            .catch(error => {
                console.error("Error fetching order details:", error);
            });
    });
});