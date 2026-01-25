const GUEST_USER_ID = "{{ request()->cookie('guest_user_id') ?? '' }}";
// ================= GET URL ID ================= //
function getProductIdFromUrl() {
    const params = new URLSearchParams(window.location.search);
    return params.get('product_id');
}

const PRODUCT_ID = getProductIdFromUrl();
// ================= GET URL ID ================= //

// ========== CATEGORY MAPPING ==========
const EVENT_CATEGORY = {
    filter: 'preference',
    'add-to-favorite': 'preference',
    'add-to-wishlist': 'preference',
    starred: 'preference',
    like: 'preference',
    dislike: 'preference',
    search: 'preference',
    'recently-viewed-items': 'preference',
    'theme-choice': 'preference',
    clicked: 'analytics',
    view: 'analytics',
    share: 'analytics',
    review: 'analytics',
    'time-spent-on-page': 'analytics',
    'scroll-depth': 'analytics',
    'abandoned-cart': 'analytics',
    'session-duration': 'analytics',
    'number-of-sessions': 'analytics',
    login: 'essential',
    session: 'essential'
};

const WEIGHT_CATEGORY = {
    filter: '0.5',
    'add-to-favorite': '0.5',
    'add-to-wishlist': '0.5',
    starred: '0.5',
    like: '1',
    dislike: '1',
    search: '1',
    'recently-viewed-items': '0.5',
    'theme-choice': '0.5',
    clicked: '0.5',
    view: '0.5',
    share: '1',
    review: '0.5',
    'abandoned-cart': '0.5',
    'session-duration': '0.5',
    'number-of-sessions': '0.5',
    login: 'essential',
    session: 'essential'
};
// ========== CATEGORY MAPPING ==========
// ========== AUTHENTICATION CHECK ==========
function UserLogged() {
    return window.IS_AUTHENTICATED === true;
}
// ========== AUTHENTICATION CHECK ==========
// ========== LOCALTIME ==========
function getLocalDatetime() {
    const date = new Date();

    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');

    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}
// ========== LOCALTIME ==========
// =====================================COOKIE MODAL======================================= //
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
// =====================================COOKIE MODAL======================================= //


// =====================================FUNCTION======================================= //
function acceptAll() {
    const settings = {
        essential: true,
        preference: true,
        analytics: true,
        advertisement: false
    };

    localStorage.setItem('cookie_settings', JSON.stringify(settings));

    if (!GUEST_USER_ID) {
        const guestId = generateGuestUserId(); // generate new
        fetch('/set-guest-id', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ guest_user_id: guestId })
        });
    }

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

const cookieSettings = localStorage.getItem('cookie_settings');
const declinedSession = sessionStorage.getItem('cookie_declined');

if (!cookieSettings && !declinedSession) {
    openModal(true);
}

// ================= COOKIE HELPERS ================= //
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
    return !cookieSettings || declinedSession || !guestId;
}
if (shouldShowCookieModal()) {
    openModal(true);
}
// ================= COOKIE HELPERS ================= //

// ========== CONSENT CHECK ==========
function isCategoryAllowed(action) {
    const defaultSettings = {
        essential: true,
        preference: false,
        analytics: false,
        advertisement: false
    };
    const settings = JSON.parse(localStorage.getItem('cookie_settings') || JSON.stringify(defaultSettings));
    const category = EVENT_CATEGORY[action];
    if (!category) return false;
    return !!settings[category];
}
// ========== CONSENT CHECK ========== //

// ========== LOCALSTORAGE HELPERS ==========
function getUserEvents() {
    const userId = getCookie('guest_user_id');
    if (!userId) return {
        user_id: null,
        events: []
    };

    const data = localStorage.getItem('guest_user_events');
    if (!data) return {
        user_id: userId,
        events: []
    };

    try {
        const parsed = JSON.parse(data);
        if (parsed.user_id !== userId) return {
            user_id: userId,
            events: []
        };
        return parsed;
    } catch {
        return {
            user_id: userId,
            events: []
        };
    }
}

function saveUserEvents(data) {
    localStorage.setItem('guest_user_events', JSON.stringify(data));
}
// ========== LOCALSTORAGE HELPERS ==========


// ========== ADD EVENT ==========
function resolveWeight(action, passedWeight) {
    if (action === 'scroll-depth' || action === 'time-spent-on-page') {
        return passedWeight;
    }

    const categoryWeight = WEIGHT_CATEGORY[action];
    if (categoryWeight !== undefined) {
        const numericWeight = Number(categoryWeight);
        return Number.isFinite(numericWeight) ? numericWeight : 0;
    }

    return passedWeight ?? 1;
}

async function addUserEvent(productId, action, weight = 1, timestamp = null) {
    if (!productId) return;
    if (!isCategoryAllowed(action)) return;

    const ts = timestamp || getLocalDatetime();
    const finalWeight = resolveWeight(action, weight);

    const event = {
        product_id: productId,
        action,
        weight: finalWeight,
        timestamp: ts
    };

    // =====================
    // Logged-in user
    // =====================
    if (UserLogged()) {
        try {
            const response = await fetch('/ifUserlogged', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },
                body: JSON.stringify({ events: [event] })
            });

            if (!response.ok) throw new Error('DB save failed');
            return; // stop here if saved successfully
        } catch (err) {
            console.error('Failed to save logged-in event:', err);
            // fall through to guest/local storage
        }
    }

    // =====================
    // Guest user
    // =====================
    // Use Blade-provided cookie first, fallback to generated UUID
    const userId = GUEST_USER_ID || getCookie('guest_user_id') || generateGuestUserId();

    if (!userId) return;

    const guestEvent = {
        guest_user_id: userId,
        product_id: productId,
        action,
        weight: finalWeight,
        timestamp: ts
    };

    try {
        const response = await fetch('/save-guest-event', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(guestEvent)
        });

        if (!response.ok) throw new Error('Guest DB save failed');
    } catch (err) {
        console.error('Failed to save guest event to database:', err);
    }




    // =====================
    // LocalStorage fallback
    // =====================
    const userData = getUserEvents();

    const existingEvent = userData.events.find(
        e =>
            e.product_id === productId &&
            e.action === action &&
            e.visit_id === VISIT_ID
    );

    if (existingEvent) {
        if (action === 'scroll-depth') {
            existingEvent.weight = Math.max(existingEvent.weight, finalWeight);
        } else {
            existingEvent.weight += finalWeight;
        }
        existingEvent.timestamp = ts;
    } else {
        userData.events.push({
            ...event,
            visit_id: VISIT_ID
        });
    }

    saveUserEvents(userData);
}

// ========== ADD EVENT ==========
// ========== TRACK CLICKS ==========
document.querySelectorAll('.track-behavior').forEach(el => {
    el.addEventListener('click', function (e) {
        const productId = this.dataset.product;
        const action = this.dataset.action || 'clicked';
        const weight = Number(this.dataset.weight);
        const timestamp = getLocalDatetime();

        addUserEvent(productId, action, Number.isFinite(weight) ? weight : 1, timestamp);
    });
});
// ========== TRACK CLICKS ==========
/* ================= TIME SPENT ================= */
let pageStartTime = Date.now();
let lastRecordedWeight = 0;

const TIME_INTERVAL_SECONDS = 30;
const WEIGHT_PER_INTERVAL = 0.2;
const MAX_TIME_WEIGHT = 10;

function trackTimeSpentOnPage() {
    if (!PRODUCT_ID) return;
    if (!isCategoryAllowed('time-spent-on-page')) return;

    const now = Date.now();
    const elapsedSeconds = Math.floor((now - pageStartTime) / 1000);

    const intervals = Math.floor(elapsedSeconds / TIME_INTERVAL_SECONDS);

    const totalWeight = Math.min(
        intervals * WEIGHT_PER_INTERVAL,
        MAX_TIME_WEIGHT
    );

    if (totalWeight > lastRecordedWeight) {
        addUserEvent(
            PRODUCT_ID,
            'time-spent-on-page',
            totalWeight - lastRecordedWeight
        );
        lastRecordedWeight = totalWeight;
    }
}

window.addEventListener('beforeunload', trackTimeSpentOnPage);

document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') {
        trackTimeSpentOnPage();
    } else {
        pageStartTime = Date.now();
    }
});

/* ================= SCROLL DEPTH ================= */
let maxScrollDepth = 0;
const SCROLL_PRECISION = 2;

function getScrollDepthPercent() {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    const windowHeight = window.innerHeight;
    const documentHeight = Math.max(
        document.body.scrollHeight,
        document.documentElement.scrollHeight
    );

    return Math.min(
        ((scrollTop + windowHeight) / documentHeight) * 100,
        100
    );
}

function trackScrollDepth() {
    if (!PRODUCT_ID) return;
    if (!isCategoryAllowed('scroll-depth')) return;

    const depth = getScrollDepthPercent();

    if (depth > maxScrollDepth) {
        maxScrollDepth = depth;

        const weight = Number((depth / 100).toFixed(SCROLL_PRECISION));
        addUserEvent(
            PRODUCT_ID,
            'scroll-depth',
            weight
        );
    }
}

let scrollTimeout;
window.addEventListener('scroll', () => {
    clearTimeout(scrollTimeout);
    scrollTimeout = setTimeout(trackScrollDepth, 150);
});

trackScrollDepth();