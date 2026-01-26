// ================= INITIAL SETUP =================
const GUEST_USER_ID = window.APP?.guestUserId || null;
console.log('Guest User ID:', GUEST_USER_ID);

const VISIT_ID = crypto.randomUUID();

// ================= GET URL ID =================
function getProductIdFromUrl() {
    const params = new URLSearchParams(window.location.search);
    return params.get('product_id');
}

const PRODUCT_ID = getProductIdFromUrl();

// ================= CATEGORY MAPPING =================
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
    click: 'analytics',  // Added to match your HTML data-action="click"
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
    click: '0.5',  // Added to match
    view: '0.5',
    share: '1',
    review: '0.5',
    'abandoned-cart': '0.5',
    'session-duration': '0.5',
    'number-of-sessions': '0.5',
    login: 'essential',
    session: 'essential'
};

// ================= AUTHENTICATION CHECK =================
function UserLogged() {
    return window.IS_AUTHENTICATED === true;
}

// ================= LOCALTIME =================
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

// ================= CONSENT CHECK =================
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

// ================= LOCALSTORAGE HELPERS =================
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

// ================= ADD EVENT =================
function resolveWeight(action, passedWeight) {
    if (action === 'scroll-depth' || action === 'time-spent-on-page') {
        return passedWeight;
    }

    const categoryWeight = WEIGHT_CATEGORY[action];
    if (categoryWeight !== undefined) {  // Fixed: was incomplete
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
        timestamp: ts,
        visit_id: VISIT_ID  // Added for logged-in users (scroll-depth tracking)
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
                body: JSON.stringify({ events: [event] })  // Now includes visit_id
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
    const userId = GUEST_USER_ID || getCookie('guest_user_id') || generateGuestUserId();

    if (!userId) return;

    const guestEvent = {
        guest_user_id: userId,
        product_id: productId,
        action,
        weight: finalWeight,
        visit_id: VISIT_ID  // Already had it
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
            existingEvent.weight = Math.max(existingEvent.weight, finalWeight);  // Max for scroll-depth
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

// ================= TRACK CLICKS =================
document.querySelectorAll('.track-behavior').forEach(el => {
    el.addEventListener('click', function (e) {
        const productId = this.dataset.product;
        const action = this.dataset.action || 'clicked';  // Default to 'clicked' if not set
        const weight = Number(this.dataset.weight);
        const timestamp = getLocalDatetime();

        console.log('Track behavior clicked:', productId, action, weight);  // Debug log
        addUserEvent(productId, action, Number.isFinite(weight) ? weight : 1, timestamp);
    });
});

// ================= TIME SPENT =================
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

// ================= SCROLL DEPTH =================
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