<link rel="stylesheet" href="{{ asset('css/cookie.css') }}">
<!-- Overlay -->
<div id="cookieOverlay" style="display: none"></div>

<!-- Cookie Modal -->
<div id="cookieModal" style="display: none">
    <div>
        <div class="icon-container">🪑</div>
        <div class="text-container">
            <h2>Furniture Store Cookie Settings</h2>
            <p>
                We use cookies to improve browsing experience, recommend furniture, and analyze traffic.
            </p>
        </div>
    </div>

    <!-- Cookie Options -->
    <div class="options-container">
        <div class="cookie-item">
            <div class="cookie-header" onclick="toggleDetails(this)">
                <div>
                    <p>Essential Cookies</p>
                    <p>Required for site functionality</p>
                </div>
                <div class="right-controls">
                    <span class="arrow">▼</span>
                    <label class="switch">
                        <input type="checkbox" checked disabled />
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            <div class="details-content">
                <p>Essential cookies are necessary for the website to function properly. They enable core
                    functionalities such as page navigation, access to secure areas, and basic site operations. Without
                    these cookies, the website may not work as intended.</p>
            </div>
        </div>

        <div class="cookie-item">
            <div class="cookie-header" onclick="toggleDetails(this)">
                <div>
                    <p>Preference Cookies</p>
                    <p>Save room, material & color preferences</p>
                </div>
                <div class="right-controls">
                    <span class="arrow">▼</span>
                    <label class="switch">
                        <input type="checkbox" id="prefCookies" />
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            <div class="details-content">
                <p>Preference cookies allow the website to remember your choices and settings, such as your preferred
                    room layouts, materials, and colors for furniture recommendations. This enhances your browsing
                    experience by personalizing the content to match your tastes and needs.</p>
            </div>
        </div>

        <div class="cookie-item">
            <div class="cookie-header" onclick="toggleDetails(this)">
                <div>
                    <p>Analytics Cookies</p>
                    <p>Help us improve our furniture catalog</p>
                </div>
                <div class="right-controls">
                    <span class="arrow">▼</span>
                    <label class="switch">
                        <input type="checkbox" id="analyticsCookies" />
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            <div class="details-content">
                <p>Analytics cookies collect information about how visitors use our website, such as which pages are
                    visited most often and how users navigate through the site. This data helps us analyze traffic
                    patterns and improve our furniture catalog by understanding user preferences and optimizing the
                    overall user experience.</p>
            </div>
        </div>

        <div class="cookie-item">
            <div class="cookie-header" onclick="toggleDetails(this)">
                <div>
                    <p>Advertisement Cookies</p>
                    <p>Not used on this site</p>
                </div>
                <div class="right-controls">
                    <span class="arrow">▼</span>
                    <label class="switch">
                        <input type="checkbox" disabled />
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            <div class="details-content">
                <p>We do not use advertisement cookies on this website. These cookies are typically used to track user
                    behavior across websites for targeted advertising purposes. Since we prioritize user privacy and do
                    not engage in such practices, this option is disabled.</p>
            </div>
        </div>
    </div>
    <div class="cookie_policy">
        <a href="">click here for our cookie policy</a>
    </div>
    <!-- Actions -->
    <div class="actions-container">
        <button onclick="acceptAll()">Accept All</button>
        <button onclick="saveSettings()">Save Settings</button>
        <button onclick="declineAll()">Decline All</button>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ================= COOKIE HELPERS =================
        function getCookie(name) {
            return document.cookie
                .split('; ')
                .find(row => row.startsWith(name + '='))
                ?.split('=')[1];
        }

        function setCookie(name, value, days = 365) {
            const expires = new Date(Date.now() + days * 864e5).toUTCString();
            document.cookie = `${name}=${value}; expires=${expires}; path=/; SameSite=Lax`;
        }

        function generateGuestUserId() {
            let guestId = getCookie('guest_user_id');
            if (guestId) return guestId;

            // SAFE UUID fallback for iOS
            const uuid = (crypto.randomUUID) ?
                crypto.randomUUID() :
                'xxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, c => {
                    const r = Math.random() * 16 | 0;
                    const v = c === 'x' ? r : (r & 0x3 | 0x8);
                    return v.toString(16);
                });

            guestId = 'user_' + uuid;
            setCookie('guest_user_id', guestId);
            console.log('Guest User ID created:', guestId);
            return guestId;
        }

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
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                },
                body: JSON.stringify({
                    guest_user_id: guestId
                })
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
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: JSON.stringify({
                        guest_user_id: guestId
                    })
                });
            }

            openModal(false);
        }

        function declineAll() {
            sessionStorage.setItem('cookie_declined', 'true');
            openModal(false);
        }

        // ================= EXPOSE FUNCTIONS GLOBALLY FOR ONCLICK =================
        // Attach functions to window so inline onclick handlers can access them
        window.toggleDetails = toggleDetails;
        window.acceptAll = acceptAll;
        window.saveSettings = saveSettings;
        window.declineAll = declineAll;

        // ================= CHECK AND OPEN MODAL =================
        const cookieSettings = localStorage.getItem('cookie_settings');
        const guestId = getCookie('guest_user_id');

        if (!cookieSettings || !guestId) {
            openModal(true);
        }
    });
</script>
