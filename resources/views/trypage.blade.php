{{-- {{ dd(now(), now()->addDays(1)) }} --}}
{{-- <script>
    window.APP_AUTH = {
        loggedIn: {{ auth()->check() ? 'true' : 'false' }},
        userId: {{ auth()->check() ? auth()->id() : 'null' }}
    };
</script>

<style>
    .first {
        height: 10000px
    }
</style>
<div class="product-list">
    <div class="first">
        <a href="/productA" class="track-behavior"
            data-product="eyJpdiI6IklkMkt5YUFXQmNLS2I1M3NDUHlaNUE9PSIsInZhbHVlIjoiMGtZaWJYUjg4UzdLRlg4bDFFTEZmZz09IiwibWFjIjoiYzJkOGY2MjRhZmI5N2RkOTVjMTE5MjU0NmJhOTZkNWMwY2FiNzc3YmUxZGZkODNkYmE0NjI2MjA5YTI3NmM1NiIsInRhZyI6IiJ9"
            data-action="add-to-favorite" data-weight="1">Product
            A</a>
    </div>
    <a href="/productB" class="track-behavior"
        data-product="eyJpdiI6IklkMkt5YUFXQmNLS2I1M3NDUHlaNUE9PSIsInZhbHVlIjoiMGtZaWJYUjg4UzdLRlg4bDFFTEZmZz09IiwibWFjIjoiYzJkOGY2MjRhZmI5N2RkOTVjMTE5MjU0NmJhOTZkNWMwY2FiNzc3YmUxZGZkODNkYmE0NjI2MjA5YTI3NmM1NiIsInRhZyI6IiJ9"
        data-action="view" data-weight="2">Product B</a>
</div>
@include('layouts.js') --}}
{{-- <div class="ar-container">
    <model-viewer id="furniture" src="{{ asset('images/FuturisticBuildings.glb') }}" ar
        ar-modes="webxr scene-viewer quick-look" camera-controls auto-rotate>
    </model-viewer>

    <!-- UI Overlay (hidden by default) -->
    <div class="ui-overlay" id="arUI">
        <button onclick="changeModel('{{ asset('images/1.glb') }}')">Chair</button>
        <button onclick="changeModel('{{ asset('images/tripo_pbr_model_8697bd5e-9cf8-423d-952d-d3777bbfbbb1.glb') }}')">
            Table
        </button>
        <button onclick="changeColor()">Change Color</button>
    </div>
</div>
<style>
    .ar-container {
        position: relative;
        width: 100%;
        height: 100vh;
    }

    model-viewer {
        width: 100%;
        height: 100%;
    }

    /* Hidden until AR starts */
    .ui-overlay {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: none;
        gap: 10px;
        z-index: 10;
    }

    .ui-overlay button {
        padding: 12px 16px;
        font-size: 16px;
    }
</style>
<script>
    const modelViewer = document.getElementById("furniture");
    const arUI = document.getElementById("arUI");

    // When AR starts (camera opens)
    modelViewer.addEventListener("ar-status", (event) => {
        if (event.detail.status === "session-started") {
            arUI.style.display = "flex";
        }

        if (event.detail.status === "not-presenting") {
            arUI.style.display = "none";
        }
    });

    function changeModel(model) {
        modelViewer.src = model;
    }

    function changeColor() {
        // Example: background only (materials need Three.js)
        modelViewer.style.backgroundColor = "#eee";
    }
</script>

<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script> --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div id="guest-events-container" style="height: 10000px">
        <h2>Guest User Events</h2>
    </div>

    <script>
        (async () => {
            const container = document.getElementById('guest-events-container');

            const raw = localStorage.getItem('guest_user_events');
            if (!raw) {
                container.innerHTML += "<p>No guest_user_events found in localStorage.</p>";
                return;
            }

            let parsed;
            try {
                parsed = JSON.parse(raw);

                // Handle string inside a string
                if (typeof parsed === "string") {
                    parsed = JSON.parse(parsed);
                }

            } catch (e) {
                container.innerHTML += `<p style="color:red;">Failed to parse guest_user_events: ${e}</p>`;
                return;
            }

            // Handle both single object or array
            let events = [];
            if (parsed.events && Array.isArray(parsed.events)) {
                events = parsed.events;
            } else if (!Array.isArray(parsed)) {
                events = [parsed];
            } else {
                events = parsed;
            }

            if (events.length === 0) {
                container.innerHTML += "<p>No events to show.</p>";
                return;
            }

            // Print each event in HTML
            events.forEach((event, index) => {
                const div = document.createElement('div');
                div.style.border = "1px solid #ccc";
                div.style.padding = "8px";
                div.style.marginBottom = "10px";
                div.style.borderRadius = "5px";
                div.innerHTML = `
            <strong>Event ${index + 1}</strong><br>
            Action: ${event.action || '-'}<br>
            Product ID: ${event.product_id || '-'}<br>
            Timestamp: ${event.timestamp || '-'}<br>
            Visit ID: ${event.visit_id || '-'}<br>
            Weight: ${event.weight ?? '-'}
        `;
                container.appendChild(div);
            });

        })();
    </script>

</body>
<script src="{{ asset('js\admin\cookie.js') }}"></script>
@include('layouts.js')

</html>
