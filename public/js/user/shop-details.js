// ============================
// Thumbnail click (already done)
// ============================
const thumbLinks = document.querySelectorAll('.nav-link');
const mainImage = document.getElementById('mainImage');
const modelView = document.getElementById('modelView');
const zoomBtn = document.querySelector('.OpenImage');

thumbLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();
        thumbLinks.forEach(l => l.classList.remove('active'));
        this.classList.add('active');

        if (this.id === 'ViewModel') {
            // Show the included model view and hide the image/zoom
            mainImage.style.display = 'none';
            zoomBtn.style.display = 'none';
            modelView.style.display = 'block';
        } else {
            // Default: Show the image and hide the model view
            mainImage.style.display = 'block';
            zoomBtn.style.display = 'flex';  // Restore zoom button visibility
            modelView.style.display = 'none';
            mainImage.src = this.dataset.img;
        }
    });
});

// ============================
// Lightbox / Zoom Click
// ============================
zoomBtn.addEventListener('click', function () {
    // Only proceed if the image is visible (not in model view mode)
    if (mainImage.style.display !== 'none') {
        // Create overlay
        const overlay = document.createElement('div');
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100vw';
        overlay.style.height = '100vh';
        overlay.style.backgroundColor = 'rgba(0,0,0,0.8)';
        overlay.style.display = 'flex';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';
        overlay.style.zIndex = '9999';
        overlay.style.cursor = 'zoom-out';

        // Create zoomed image
        const zoomedImg = document.createElement('img');
        zoomedImg.src = mainImage.src;
        zoomedImg.style.maxWidth = '90%';
        zoomedImg.style.maxHeight = '90%';
        zoomedImg.style.boxShadow = '0 0 20px rgba(0,0,0,0.5)';
        zoomedImg.style.borderRadius = '10px';

        overlay.appendChild(zoomedImg);
        document.body.appendChild(overlay);

        // Close overlay on click
        overlay.addEventListener('click', function () {
            document.body.removeChild(overlay);
        });
    }
});


// Select all tab links and tab panes
const tabLinks = document.querySelectorAll('.product__details__tab .nav-link');
const tabPanes = document.querySelectorAll('.product__details__tab .tab-pane');

tabLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();

        // Remove active class from all links
        tabLinks.forEach(l => l.classList.remove('active'));

        // Add active class to clicked link
        this.classList.add('active');

        // Hide all tab panes
        tabPanes.forEach(pane => pane.classList.remove('active'));

        // Show the corresponding tab pane
        const targetId = this.getAttribute('href'); // e.g., "#tabs-5"
        const targetPane = document.querySelector(targetId);
        if (targetPane) {
            targetPane.classList.add('active');
        }
    });
});