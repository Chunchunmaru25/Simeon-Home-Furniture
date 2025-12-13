// POP UP DOTS
document.addEventListener('DOMContentLoaded', function () {
    const gallery = document.querySelector('.products-grid');

    gallery.addEventListener('click', function (event) {
        const dots = event.target.closest('.menu-dots');
        if (dots) {
            const card = dots.closest('.product-card');
            const popup = card.querySelector('.popup-menu');

            document.querySelectorAll('.popup-menu.show').forEach(openPopup => {
                if (openPopup !== popup) {
                    openPopup.classList.remove('show');
                }
            });

            popup.classList.toggle('show');

            event.stopPropagation();
        }
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.menu-dots') && !event.target.closest('.popup-menu')) {
            document.querySelectorAll('.popup-menu.show').forEach(popup => {
                popup.classList.remove('show');
            });
        }
    });
});


// MODAL 