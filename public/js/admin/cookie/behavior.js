// ================= COOKIE MODAL =================
const cookie_modal = document.getElementById('cookieModal');
const cookie_overlay = document.getElementById('cookieOverlay');
const cookieItems = document.querySelectorAll('.cookie-item');

function openModal(show = true) {
    if (!cookie_modal || !cookie_overlay) return;

    if (show) {
        cookie_overlay.style.display = 'block';
        cookie_modal.style.display = 'block';

        cookie_overlay.offsetHeight;
        cookie_modal.offsetHeight;

        cookie_overlay.style.opacity = '1';
        cookie_modal.classList.add('show');

        document.body.style.overflow = 'hidden';
    } else {
        cookie_overlay.style.opacity = '0';
        cookie_modal.classList.remove('show');

        document.body.style.overflow = '';

        setTimeout(() => {
            cookie_overlay.style.display = 'none';
            cookie_modal.style.display = 'none';
        }, 300);
    }
}

function toggleDetails(header) {
    const item = header.parentElement;
    const content = item.querySelector('.details-content');
    const arrow = header.querySelector('.arrow');
    const isOpen = content.classList.contains('open');

    if (isOpen) {
        content.style.height = content.scrollHeight + 'px';
        setTimeout(() => {
            content.style.height = '0px';
            content.style.opacity = '0';
            content.style.transform = 'translateY(-20px)';
            arrow.style.transform = 'rotate(0deg)';
            setTimeout(() => {
                content.classList.remove('open');
            }, 300);
        }, 10);
    } else {
        cookieItems.forEach(otherItem => {
            if (otherItem !== item) {
                const otherContent = otherItem.querySelector('.details-content');
                const otherArrow = otherItem.querySelector('.arrow');
                if (otherContent.classList.contains('open')) {
                    otherContent.style.height = otherContent.scrollHeight + 'px';
                    setTimeout(() => {
                        otherContent.style.height = '0px';
                        otherContent.style.opacity = '0';
                        otherContent.style.transform = 'translateY(-20px)';
                        otherArrow.style.transform = 'rotate(0deg)';
                        setTimeout(() => {
                            otherContent.classList.remove('open');
                        }, 300);
                    }, 10);
                }
            }
        });
        // Open this one
        content.classList.add('open');
        setTimeout(() => {
            content.style.height = content.scrollHeight + 'px';
            content.style.opacity = '1';
            content.style.transform = 'translateY(0)';
            arrow.style.transform = 'rotate(180deg)';
        }, 10);
    }
}


// ================= COOKIE FUNCTIONS =================
function acceptAll() {
    const settings = {
        essential: true,
        preference: true,
        analytics: true,
        advertisement: false
    };

    localStorage.setItem('cookie_settings', JSON.stringify(settings));

    const guestId = generateGuestUserId(); // will generate cookie if not exists

    // Send to server
    fetch('/set-guest-id', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ guest_user_id: guestId })
    });

    sessionStorage.removeItem('cookie_declined');
    openModal(false);
}

function saveSettings() {
    const preference = document.getElementById('prefCookies').checked;
    const analytics = document.getElementById('analyticsCookies').checked;

    const settings = {
        essential: true,
        preference: preference,
        analytics: analytics,
        advertisement: false
    };

    if (preference) localStorage.setItem('cookie_preference', 'true');
    else localStorage.removeItem('cookie_preference');

    if (analytics) localStorage.setItem('cookie_analytics', 'true');
    else localStorage.removeItem('cookie_analytics');

    localStorage.setItem('cookie_settings', JSON.stringify(settings));

    if (settings.essential) {
        sessionStorage.removeItem('cookie_declined');
        const guestId = generateGuestUserId();

        // Send guest ID to server
        fetch('/set-guest-id', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ guest_user_id: guestId })
        });
    }

    openModal(false);
}

function declineAll() {
    sessionStorage.setItem('cookie_declined', 'true');
    openModal(false);
}

// ================= COOKIE HELPERS =================
function setCookie(name, value, days = 365) {
    const expires = new Date(Date.now() + days * 864e5).toUTCString();
    document.cookie = `${name}=${value}; expires=${expires}; path=/; SameSite=Lax`;
}

function getCookie(name) {
    return document.cookie
        .split('; ')
        .find(row => row.startsWith(name + '='))
        ?.split('=')[1];
}

function generateGuestUserId() {
    let guestId = getCookie('guest_user_id');
    if (guestId) return guestId;

    // SAFE UUID fallback for iOS
    const uuid = (crypto.randomUUID)
        ? crypto.randomUUID()
        : 'xxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, c => {
            const r = Math.random() * 16 | 0;
            const v = c === 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });

    guestId = 'user_' + uuid;
    setCookie('guest_user_id', guestId);
    console.log('Guest User ID created:', guestId);
    return guestId;
}

function shouldShowCookieModal() {
    const cookieSettings = localStorage.getItem('cookie_settings');
    const declinedSession = sessionStorage.getItem('cookie_declined');
    const guestId = getCookie('guest_user_id');
    // Continuously show if both cookie_settings and guest_user_id are missing (ignore declined if both are absent)
    return (!cookieSettings && !guestId) || (declinedSession && !cookieSettings);
}

// ================= INITIAL CHECK AND CONTINUOUS DETECTION =================
const cookieSettings = localStorage.getItem('cookie_settings');
const declinedSession = sessionStorage.getItem('cookie_declined');

if (!cookieSettings && !declinedSession) {
    openModal(true);
}

if (shouldShowCookieModal()) {
    openModal(true);
}

// Continuous check: Reopen modal every 5 seconds if both cookie_settings and guest_user_id are still missing
setInterval(() => {
    if (!localStorage.getItem('cookie_settings') && !getCookie('guest_user_id')) {
        openModal(true);
    }
}, 5000);  // Adjust interval as needed (e.g., 10000 for 10 seconds)