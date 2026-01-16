// COLOR BUTTON SELECTION
document.querySelectorAll('.color-options button').forEach(btn => {
    btn.addEventListener('click', () => {
        document
            .querySelectorAll('.color-options button')
            .forEach(b => b.classList.remove('active'));

        btn.classList.add('active');
    });
});

// GALLERY IMAGES AND MODAL
const thumbnails = document.querySelectorAll('.thumb');
const previewImage = document.getElementById('previewImage');

const openBtn = document.querySelector('.OpenImage img');
const modal = document.getElementById('imageModal');
const modalImage = document.getElementById('modalImage');
const closeBtn = document.querySelector('.image-modal-close');

thumbnails.forEach(thumb => {
    thumb.addEventListener('click', () => {
        thumbnails.forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
        previewImage.src = thumb.src;
    });
});

openBtn.addEventListener('click', () => {
    modalImage.src = previewImage.src;
    modal.classList.add('active');
});

closeBtn.addEventListener('click', () => {
    modal.classList.remove('active');
});

modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.classList.remove('active');
    }
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        modal.classList.remove('active');
    }
});