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
// SEARCH ORDER_NUMBER

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('input[placeholder="Search orders..."]');

    if (!searchInput) {
        console.warn("Search input not found");
        return;
    }
    const orderCards = document.querySelectorAll(
        '.bg-white.border.border-gray-200.rounded-xl.p-5.shadow-sm');
    searchInput.addEventListener('input', filterOrders);

    searchInput.addEventListener('change', filterOrders);
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            filterOrders();
        }
    });

    function filterOrders() {
        const query = searchInput.value.trim().toLowerCase();

        if (query === '') {
            orderCards.forEach(card => {
                card.style.display = '';
            });
            return;
        }

        let found = false;

        orderCards.forEach(card => {
            const orderNumberEl = card.querySelector('.text-xs.text-gray-500.mt-1');

            if (!orderNumberEl) {
                card.style.display = 'none';
                return;
            }

            const text = orderNumberEl.textContent || '';

            const orderNum = extractOrderNumber(text);

            if (orderNum.toLowerCase().includes(query) ||
                orderNum.toLowerCase() === query) {
                card.style.display = '';
                found = true;
            } else {
                card.style.display = 'none';
            }
        });

        if (!found && query !== '') {
            console.log("No matching orders found for:", query);
        }
    }

    function extractOrderNumber(str) {
        str = str.replace(/order\s*#?:\s*/i, '').trim();
        return str;
    }

    if (searchInput.value.trim() !== '') {
        filterOrders();
    }

});