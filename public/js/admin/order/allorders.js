// 3 DOTS BUTTON
document.addEventListener('click', function (e) {

    if (e.target.closest('.action-btn')) {
        const button = e.target.closest('.action-btn');
        const menu = button.nextElementSibling;

        document.querySelectorAll('.menu-dropdown').forEach(drop => {
            if (drop !== menu) {
                drop.classList.add('hidden');
            }
        });

        menu.classList.toggle('hidden');
    } else {
        document.querySelectorAll('.menu-dropdown').forEach(drop => {
            drop.classList.add('hidden');
        });
    }

});

// VIEW MODAL
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('view-modal');
    const modalContent = document.getElementById('modal-content');

    document.addEventListener('click', function (e) {

        const viewBtn = e.target.closest('.view-link');
        if (!viewBtn) return;

        const orderId = viewBtn.dataset.orderId;

        const modal = document.getElementById('view-modal');
        const modalContent = document.getElementById('modal-content');
        const modalBody = modal.querySelector('.py-5');

        modalBody.innerHTML = "Loading...";

        fetch(`/orders/admin/orders/${orderId}`)
            .then(response => response.text())
            .then(html => {
                modalBody.innerHTML = html;
            });

        modal.classList.remove('hidden');

        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    });

    function closeModal() {
        modalContent.classList.add('scale-95', 'opacity-0');
        modalContent.classList.remove('scale-100', 'opacity-100');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }

    document.querySelectorAll('.close-modal').forEach(btn => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', function (e) {
        if (e.target.classList.contains('overlay')) {
            closeModal();
        }
    });

});