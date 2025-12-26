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

<script src="{{ asset('js/admin/cookie.js') }}"></script>
