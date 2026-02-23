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

        fetch(`/orders/admin/orders/details/${currentOrderId}`)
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





const declineButtons = document.getElementById('declineOrder');
const declineModal = document.getElementById('declineModal');
const reasonInput = document.getElementById('reason');
const approveButtons = document.getElementById('approveOrder');
const shipButtons = document.getElementById('shipOrder');
const pickupButtons = document.getElementById('pickupOrder');
const messageCustomer = document.getElementById('messageCustomer');

function decline() {
    declineModal.style.display = 'block';
    console.log("declined clicked");
}