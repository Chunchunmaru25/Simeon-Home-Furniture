// POPUP DOTS (Menu Toggle)
document.addEventListener('DOMContentLoaded', function () {
    const gallery = document.querySelector('.products-grid');

    gallery.addEventListener('click', function (event) {
        const dots = event.target.closest('.menu-dots');
        if (dots) {
            const card = dots.closest('.product-card');
            const popup = card.querySelector('.popup-menu');

            // Close any other open popups
            document.querySelectorAll('.popup-menu.show').forEach(openPopup => {
                if (openPopup !== popup) {
                    openPopup.classList.remove('show');
                }
            });

            // Toggle the current popup
            popup.classList.toggle('show');

            event.stopPropagation();
        }
    });

    // Close popups when clicking outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.menu-dots') && !event.target.closest('.popup-menu')) {
            document.querySelectorAll('.popup-menu.show').forEach(popup => {
                popup.classList.remove('show');
            });
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.tool-tip').forEach(tooltip => {
        const icon = tooltip.querySelector('.warning-icon');

        icon.addEventListener('mouseenter', () => {
            tooltip.classList.add('show');
        });

        tooltip.addEventListener('mouseleave', () => {
            tooltip.classList.remove('show');
        });
    });
});


// const folderBtn = document.getElementById("folderBtn");
// const images = folderBtn.querySelectorAll("img");

// function layoutImages(open = false) {
//     const count = images.length;
//     const spread = open ? 20 : 6;
//     const rotate = open ? 6 : 2;
//     const lift = open ? 90 : 0;

//     images.forEach((img, i) => {
//         const mid = (count - 1) / 2;
//         const offset = i - mid;

//         img.style.setProperty("--x", `${offset * spread}px`);
//         img.style.setProperty("--r", `${offset * rotate}deg`);
//         img.style.setProperty("--y", open ? `-${lift}px` : `0px`);
//         img.style.opacity = open ? 1 : 0;
//         img.style.zIndex = i + 1;
//     });
// }

// layoutImages();

// folderBtn.addEventListener("click", e => {
//     e.stopPropagation();
//     folderBtn.classList.toggle("open");
//     layoutImages(folderBtn.classList.contains("open"));
// });

// document.addEventListener("click", () => {
//     folderBtn.classList.remove("open");
//     layoutImages(false);
// });

// COLOR MANAGEMENT FUNCTIONS
function deleteColor(img, productId, colorName) {
    if (confirm(`Are you sure you want to delete the ${colorName} variant?`)) {
        img.classList.add('fade-out');
        setTimeout(() => {
            img.remove();
        }, 300);
    }
}

function addColor(productId) {
    alert(`Add color functionality for product ${productId}. Implement a modal or file input here.`);
}