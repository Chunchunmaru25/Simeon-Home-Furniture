// BACK TO TOP BUTTON FUNCTIONALITY
const backToTop = document.getElementById('backToTop');

if (backToTop) {
    const SHOW_AFTER = 100;
    const updateVisibility = () => {
        if (window.pageYOffset > SHOW_AFTER) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    };

    window.addEventListener('scroll', updateVisibility, { passive: true });

    document.addEventListener('DOMContentLoaded', updateVisibility);
    updateVisibility();

    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// SKELETON LOADING FUNCTIONALITY
// Reusable JS for Skeleton Loading - Add to your global JS file
document.addEventListener('DOMContentLoaded', () => {
    // Target all skeleton containers on the page
    document.querySelectorAll('.skeleton-container').forEach(container => {
        const img = container.querySelector('.real-content img'); // If there's an image to preload
        if (img) {
            const preloadImg = new Image();
            preloadImg.src = img.src;

            preloadImg.onload = () => {
                revealContent(container);
            };

            preloadImg.onerror = () => {
                console.warn('Image failed to load:', img.src);
                revealContent(container); // Reveal anyway on error
            };
        } else {
            // No image? Reveal immediately or after a delay (e.g., for text-only content)
            setTimeout(() => revealContent(container), 1000); // Simulate load time
        }
    });

    function revealContent(container) {
        // Hide skeletons
        container.querySelectorAll('.skeleton').forEach(s => s.style.display = 'none');

        // Show real content with fade-in
        const realContent = container.querySelector('.real-content');
        if (realContent) {
            realContent.style.display = 'block';
            container.classList.add('loaded'); // Triggers fade-in
        }
    }
});