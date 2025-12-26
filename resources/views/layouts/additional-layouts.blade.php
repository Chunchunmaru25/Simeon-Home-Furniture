{{-- MODAL AUTH --}}
@include('layouts.auth')

{{-- COOKIE CONSENT --}}
@include('layouts.reusable.cookie')

<script>
    async function handlePostLogin() {
        // alert('handlePostLogin() called'); 

        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (!csrfMeta) {
            // alert('❌ CSRF meta tag not found!');
            return;
        }
        const csrfToken = csrfMeta.getAttribute('content');

        const raw = localStorage.getItem('guest_user_events');
        if (!raw) return;

        let parsed;
        try {
            parsed = JSON.parse(raw);
        } catch (e) {
            // console.error('Failed to parse user_events:', e);
            return;
        }

        if (!parsed.events || parsed.events.length === 0) return;

        try {
            const response = await fetch('/user-events', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    events: parsed.events
                })
            });

            if (response.ok) {
                localStorage.removeItem('guest_user_events');
                // alert('✅ Guest events migrated');
            } else {
                const text = await response.text();
                // alert('❌ Migration failed: ' + text);
            }

        } catch (err) {
            // alert('❌ Network error: ' + err.message);
        }
    }
</script>

@if (session('just_logged_in'))
    <script>
        handlePostLogin();
    </script>
@endif
