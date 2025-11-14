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


// // SKELETON LOADING FUNCTIONALITY
// // Universal Skeleton Loading Script - Fixed for Full Universality
// // Waits for the entire browser (all resources) to load before checking readiness
// window.onload = () => {
//     // Target all skeleton containers on any page
//     document.querySelectorAll('.skeleton-container').forEach(container => {
//         const realContent = container.querySelector('.real-content');
//         const images = realContent ? realContent.querySelectorAll('img') : [];
//         const bgSrc = container.getAttribute('data-setbg'); // Optional: For background images

//         let totalAssets = images.length + (bgSrc ? 1 : 0); // Count all assets to preload
//         let loadedCount = 0;

//         // Function to check if all assets are loaded
//         const checkReveal = () => {
//             loadedCount++;
//             if (loadedCount === totalAssets) {
//                 revealContent(container);
//             }
//         };

//         if (totalAssets > 0) {
//             // Preload all <img> elements
//             images.forEach(img => {
//                 const preloadImg = new Image();
//                 preloadImg.src = img.src;
//                 preloadImg.onload = checkReveal;
//                 preloadImg.onerror = () => {
//                     console.warn('Image failed to load:', img.src);
//                     checkReveal(); // Reveal anyway on error
//                 };
//             });

//             // Preload background image if present
//             if (bgSrc) {
//                 const bgImg = new Image();
//                 bgImg.src = bgSrc;
//                 bgImg.onload = () => {
//                     container.style.backgroundImage = `url('${bgSrc}')`; // Apply background
//                     checkReveal();
//                 };
//                 bgImg.onerror = () => {
//                     console.warn('Background image failed to load:', bgSrc);
//                     checkReveal();
//                 };
//             }
//         } else {
//             // No assets? Wait a delay to ensure context is rendered
//             setTimeout(() => revealContent(container), 500);
//         }
//     });

//     // Function to reveal real content (only when all conditions met)
//     function revealContent(container) {
//         // Hide skeletons
//         container.querySelectorAll('.skeleton').forEach(s => s.style.display = 'none');

//         // Show real content with fade-in
//         const realContent = container.querySelector('.real-content');
//         if (realContent) {
//             realContent.style.display = 'block';
//             container.classList.add('loaded');
//         }
//     }

//     // Optional: Expose for manual use (e.g., after AJAX)
//     window.revealSkeletonContent = revealContent;
// };

// Universal Skeleton Loading Script - Fixed for Full Universality
// Waits for the entire browser (all resources) to load before checking readiness
// window.onload = () => {
//     // Target all skeleton containers on any page
//     document.querySelectorAll('.skeleton-container').forEach(container => {
//         const realContent = container.querySelector('.real-content');
//         const images = realContent ? realContent.querySelectorAll('img') : [];
//         const bgSrc = container.getAttribute('data-setbg'); // Optional: For background images

//         let totalAssets = images.length + (bgSrc ? 1 : 0); // Count all assets to preload
//         let loadedCount = 0;

//         // Function to check if all assets are loaded
//         const checkReveal = () => {
//             loadedCount++;
//             if (loadedCount === totalAssets) {
//                 revealContent(container);
//             }
//         };

//         if (totalAssets > 0) {
//             // Preload all <img> elements
//             images.forEach(img => {
//                 const preloadImg = new Image();
//                 preloadImg.src = img.src;
//                 preloadImg.onload = checkReveal;
//                 preloadImg.onerror = () => {
//                     console.warn('Image failed to load:', img.src);
//                     checkReveal(); // Reveal anyway on error
//                 };
//             });

//             // Preload background image if present
//             if (bgSrc) {
//                 const bgImg = new Image();
//                 bgImg.src = bgSrc;
//                 bgImg.onload = () => {
//                     container.style.backgroundImage = `url('${bgSrc}')`; // Apply background
//                     checkReveal();
//                 };
//                 bgImg.onerror = () => {
//                     console.warn('Background image failed to load:', bgSrc);
//                     checkReveal();
//                 };
//             }
//         } else {
//             // No assets? Wait a delay to ensure context is rendered
//             setTimeout(() => revealContent(container), 500);
//         }
//     });

//     // Function to reveal real content (only when all conditions met)
//     function revealContent(container) {
//         // Hide skeletons
//         container.querySelectorAll('.skeleton').forEach(s => s.style.display = 'none');

//         // Show real content with fade-in
//         const realContent = container.querySelector('.real-content');
//         if (realContent) {
//             realContent.style.display = 'block';
//             container.classList.add('loaded');
//         }
//     }

//     // Optional: Expose for manual use (e.g., after AJAX)
//     window.revealSkeletonContent = revealContent;
// };

window.addEventListener('load', () => {  // Use addEventListener for better practice
    // Target all skeleton containers on any page
    document.querySelectorAll('.skeleton-container').forEach(container => {
        const realContent = container.querySelector('.real-content');
        const images = realContent ? realContent.querySelectorAll('img') : [];
        const bgSrc = container.getAttribute('data-setbg'); // Optional: For background images

        let totalAssets = images.length + (bgSrc ? 1 : 0); // Count all assets to preload
        let loadedCount = 0;
        const minDelay = 300; // Minimum delay in ms to prevent flashing (adjust as needed)
        let delayTimer = null;

        // Function to check if all assets are loaded
        const checkReveal = () => {
            loadedCount++;
            if (loadedCount === totalAssets) {
                // Clear any existing timer and set a new one for minimum delay
                if (delayTimer) clearTimeout(delayTimer);
                delayTimer = setTimeout(() => revealContent(container), minDelay);
            }
        };

        if (totalAssets > 0) {
            // Preload all <img> elements
            images.forEach(img => {
                // Skip if already loaded (e.g., from cache)
                if (img.complete && img.naturalHeight !== 0) {
                    checkReveal();
                    return;
                }
                const preloadImg = new Image();
                preloadImg.src = img.src;
                preloadImg.onload = checkReveal;
                preloadImg.onerror = () => {
                    console.warn('Image failed to load:', img.src);
                    checkReveal(); // Reveal anyway on error
                };
            });

            // Preload background image if present
            if (bgSrc) {
                const bgImg = new Image();
                bgImg.src = bgSrc;
                bgImg.onload = () => {
                    container.style.backgroundImage = `url('${bgSrc}')`; // Apply background
                    checkReveal();
                };
                bgImg.onerror = () => {
                    console.warn('Background image failed to load:', bgSrc);
                    checkReveal();
                };
            }
        } else {
            // No assets? Wait a delay to ensure context is rendered
            setTimeout(() => revealContent(container), 500);
        }
    });

    // Function to reveal real content (only when all conditions met)
    function revealContent(container) {
        // Hide skeletons
        container.querySelectorAll('.skeleton').forEach(s => s.style.display = 'none');

        // Show real content with fade-in
        const realContent = container.querySelector('.real-content');
        if (realContent) {
            realContent.style.display = 'block';
            container.classList.add('loaded');
        }
    }

    // Optional: Expose for manual use (e.g., after AJAX)
    window.revealSkeletonContent = revealContent;
});