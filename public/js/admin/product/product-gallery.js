(function () {

    const galleries = document.querySelectorAll('.gallery-outer');

    galleries.forEach(gallery => {
        const list = gallery.querySelector('.gallery-list');
        const prev = gallery.querySelector('.g-prev');
        const next = gallery.querySelector('.g-next');

        if (!list) return;

        function updateOverflow() {
            const isOverflowing = list.scrollWidth > list.clientWidth;

            if (isOverflowing) {
                prev.style.display = "flex";
                next.style.display = "flex";
            } else {
                prev.style.display = "none";
                next.style.display = "none";
            }
        }

        updateOverflow();
        window.addEventListener("resize", updateOverflow);

        let isDown = false,
            startX, scrollLeft;

        list.addEventListener('mousedown', (e) => {
            isDown = true;
            startX = e.pageX - list.offsetLeft;
            scrollLeft = list.scrollLeft;
            e.preventDefault();
        });

        window.addEventListener('mouseup', () => isDown = false);
        list.addEventListener('mouseleave', () => isDown = false);

        list.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            const x = e.pageX - list.offsetLeft;
            const walk = (x - startX) * 1;
            list.scrollLeft = scrollLeft - walk;
        });

        let touchStartX = 0,
            touchScrollLeft = 0;

        list.addEventListener('touchstart', e => {
            touchStartX = e.touches[0].pageX;
            touchScrollLeft = list.scrollLeft;
        }, {
            passive: true
        });

        list.addEventListener('touchmove', e => {
            const dx = e.touches[0].pageX - touchStartX;
            list.scrollLeft = touchScrollLeft - dx;
        }, {
            passive: true
        });

        const scrollAmount = 240;

        if (prev) prev.addEventListener('click', () => {
            list.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });

        if (next) next.addEventListener('click', () => {
            list.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });
    });

})();

document.addEventListener("DOMContentLoaded", () => {

    const items = document.querySelectorAll('.gallery-item');

    items.forEach(item => {

        item.addEventListener('click', e => {

            if (e.target.tagName === 'BUTTON') return;

            items.forEach(i => {
                if (i !== item) i.classList.remove('show-actions');
            });

            item.classList.toggle('show-actions');
        });
    });

    document.addEventListener('click', e => {
        if (!e.target.closest('.gallery-item')) {
            items.forEach(item => item.classList.remove('show-actions'));
        }
    });

});


// DROPZONE MODAL
const modal = document.getElementById('DropZoneModal');
const closeBtn = document.getElementById('closeDropZoneModal');

document.querySelectorAll('.OpenDropZoneModal').forEach(icon => {
    icon.addEventListener('click', () => {
        const productId = icon.getAttribute('data-id');
        modal.style.display = 'block';
        document.getElementById('product_id').value = productId;
        const url = new URL(window.location);
        url.searchParams.set('product_id', productId);
        window.history.replaceState({}, '', url);
    });
});
closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});

window.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.style.display = 'none';
        const url = new URL(window.location);
        url.searchParams.delete('product_id');
        window.history.replaceState({}, '', url);
    }
});
// END DROPZONE MODAL



// MAKE AS THUMBNAIL
const thumbnailModal = document.getElementById('ThumbnailModal');
const thumbnailcloseBtn = document.getElementById('closeThumbnailModal');

document.querySelectorAll('.MakeAsThumbnail').forEach(thumbnail => {
    thumbnail.addEventListener('click', () => {
        const productId = thumbnail.getAttribute('data-id');
        const img = thumbnail.closest('.gallery-item').querySelector('img');
        const fileName = img.getAttribute('src').split('/').pop();

        // Show modal
        thumbnailModal.style.display = 'block';

        // Build storage path in JS
        const imagePath = `/storage/product_list/${productId}/${fileName}`;

        // Set innerHTML
        document.getElementById('ThumbnailContent').innerHTML = `
                <input type="hidden" name="product_id_thumbnail" value="${productId}">
                <input type="hidden" name="fileName_thumbnail" value="${fileName}">
                <img src="${imagePath}" alt="no image"></img>
        
        `;
    });
});

thumbnailcloseBtn.addEventListener('click', () => {
    thumbnailModal.style.display = 'none';
    const url = new URL(window.location);
    url.searchParams.delete('product_id');
    window.history.replaceState({}, '', url);
});

window.addEventListener('click', (e) => {
    if (e.target === thumbnailModal) {
        thumbnailModal.style.display = 'none';
        const url = new URL(window.location);
        url.searchParams.delete('product_id');
        window.history.replaceState({}, '', url);
    }
});
// END MAKE AS THUMBNAIL