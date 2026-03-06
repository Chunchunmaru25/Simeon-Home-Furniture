<style>
    .hidden {
        display: none;
    }

    .bell-icon {
        border: 2.17px solid white;
        border-radius: 10px 10px 0 0;
        width: 15px;
        height: 17px;
        background: transparent;
        display: block;
        position: relative;
        top: -3px;
    }

    .bell-icon::before,
    .bell-icon::after {
        content: "";
        background: white;
        display: block;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        height: 2.17px;
    }

    .bell-icon::before {
        top: 100%;
        width: 20px;
    }

    .bell-icon::after {
        top: calc(100% + 4px);
        width: 7px;
    }

    .bell-notification {
        background: transparent;
        border: none;
        padding: 15px;
        border-radius: 50px;
        cursor: pointer;
        transition: background 300ms;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bell-notification:hover {
        background: rgba(170, 170, 170, 0.062);
    }

    .bell-notification:hover>.bell-container {
        animation: bell-ring-animation 650ms ease-out forwards;
    }

    .bell-badge {
        color: white;
        font-size: 10px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: red;
        position: absolute;
        right: 8px;
        top: 8px;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    @keyframes bell-ring-animation {
        20% {
            transform: rotate(15deg);
        }

        40% {
            transform: rotate(-15deg);
            scale: 1.1;
        }

        60% {
            transform: rotate(10deg);
            scale: 1.1;
        }

        80% {
            transform: rotate(-10deg);
        }

        0%,
        100% {
            transform: rotate(0deg);
        }
    }

    .bell-modal {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        transform: translateX(-50%);
        width: 350px;
        background: white;
        border: 1px solid #ccc;
        border-radius: 8px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
        z-index: 1001;
        margin-top: 10px;
        max-height: 300px;
        overflow: hidden;
        flex-direction: column;
        /* display: flex; */
    }

    .bell-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid #eee;
        background: #f9f9f9;
        flex-shrink: 0;
    }

    .bell-modal-title {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
        color: #111;
    }

    .bell-modal-summary {
        font-size: 12px;
        color: #666;
        margin: 0 12px;
        flex: 1;
        text-align: center;
    }

    .bell-close-btn {
        background: none;
        border: none;
        font-size: 22px;
        cursor: pointer;
        color: #777;
        line-height: 1;
    }

    .bell-close-btn:hover {
        color: #000;
    }

    .bell-modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 8px 0;
        max-height: calc(300px - 50px);
    }

    .notification-item {
        padding: 14px 16px;
        border-bottom: 1px solid #eee;
        background: #fafafa;
        transition: background 0.2s;
        display: block;
        text-decoration: none;
        color: inherit;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item.unread {
        background: #e6e9f0;
        font-weight: 500;
    }

    .notification-item:hover {
        background: #f0f0f0;
    }

    .notification-message {
        font-size: 14px;
        margin: 0 0 6px;
        line-height: 1.4;
        color: #000;
    }

    .notification-time {
        font-size: 12px;
        color: #888;
        margin: 0;
    }

    @media (max-width: 768px) {
        .bell-modal {
            position: fixed;
            top: 56px;
            right: 12px;
            left: auto;
            transform: none;
            width: 320px;
            max-height: 80vh;
            z-index: 10000;
            margin-top: 0;
        }
    }
</style>

@php
    $user = Auth::user();
    $user_id = $user->getRawOriginal('user_id');
    $notifications = \App\Models\Notification::where('user_id', $user_id)->orderBy('created_at', 'desc')->get();
    $notificationCount = $notifications->where('is_read', false)->count();
    $newNotificationCount = $notifications
        ->where('created_at', '>=', now()->subDay())
        ->where('is_read', false)
        ->count();
@endphp

<div class="bell-notification" id="bell-notification">
    <div class="bell-container">
        <div class="bell-icon"></div>
    </div>
    @if ($notificationCount > 0)
        <span class="bell-badge">{{ $notificationCount }}</span>
    @endif
</div>

<div class="bell-modal hidden" id="bell-modal">
    <div class="bell-modal-header">
        <h3 class="bell-modal-title">Notifications</h3>
        <p class="bell-modal-summary">You have {{ $newNotificationCount }} new notification</p>
        <button class="bell-close-btn" id="bell-close-modal">×</button>
    </div>

    <div class="bell-modal-body">
        @forelse ($notifications as $notification)
            @php
                $statusClass = $notification->is_read ? 'read' : 'unread';
            @endphp
            <a class="notification-item notification-status {{ $statusClass }}" data-id="{{ $notification->id }}"
                href="{{ $notification->link ?? '#' }}">
                <p class="notification-message">{{ $notification->message }}</p>
                <p class="notification-time">{{ $notification->created_at->diffForHumans() }}</p>
            </a>
        @empty
            <div class="notification-item text-center py-10 text-gray-500" style="color:#000">
                No notifications yet
            </div>
        @endforelse
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const bell = document.getElementById('bell-notification');
        const modal = document.getElementById('bell-modal');
        const closeBtn = document.getElementById('bell-close-modal');

        bell.addEventListener('click', (e) => {
            e.stopPropagation();
            modal.style.display = 'block';
        });

        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            modal.style.display = 'none';
        });

        modal.addEventListener('click', async function(e) {
            const item = e.target.closest('.notification-item');
            if (!item) return;

            const id = item.dataset.id;
            if (!id) return;
            try {
                const res = await fetch(`/notifications/mark-as-read/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                if (res.ok) {
                    return;
                }
            } catch (error) {
                console.error('Failed to mark notification as read', error);
            }
        });

        document.addEventListener('click', (e) => {
            if (!modal.contains(e.target) && !bell.contains(e.target)) {
                modal.style.display = 'none';
            }
        });

    });
</script>
