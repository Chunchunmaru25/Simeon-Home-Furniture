// IMAGE PREVIEW ADD
// document.addEventListener('DOMContentLoaded', function () {
//     const previewImageAdd = document.querySelector('#previewImage');
//     const previewImgAdd = document.querySelector('.previewImgAdd');

//     previewImageAdd.addEventListener('click', function (event) {
//         event.stopPropagation();

//         if (previewImgAdd.style.display === 'block') {
//             previewImgAdd.style.display = 'none';
//             previewImageAdd.classList.remove('active');
//         } else {
//             previewImgAdd.style.display = 'block';
//             previewImageAdd.classList.add('active');
//         }
//     });

//     document.addEventListener('click', function () {
//         previewImgAdd.style.display = 'none';
//         previewImageAdd.classList.remove('active');
//     });
// });

// GALLERY IMAGES AND MODAL
const previewImageGallery = document.getElementById('previewImage');
const thumbnails = document.querySelectorAll('.thumb');

const openBtn = document.querySelector('.OpenImage img');
const modal = document.getElementById('imageModal');
const modalImage = document.getElementById('modalImage');
const closeBtn = document.querySelector('.image-modal-close');

thumbnails.forEach(thumb => {
    thumb.addEventListener('click', () => {
        thumbnails.forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
        previewImageGallery.src = thumb.src;
    });
});

openBtn.addEventListener('click', () => {
    modalImage.src = previewImageGallery.src;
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
