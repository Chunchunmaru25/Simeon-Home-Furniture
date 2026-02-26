<style>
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
        padding: 15px 15px;
        border-radius: 50px;
        cursor: pointer;
        transition: 300ms;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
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

    .bell-notification:hover {
        background: rgba(170, 170, 170, 0.062);
    }

    .bell-notification:hover>.bell-container {
        animation: bell-ring-animation 650ms ease-out 0s 1 normal both;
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

    /* Modal styles */
    .bell-modal {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        transform: translateX(-50%);
        width: 350px;
        background: white;
        border: 1px solid #ccc;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        z-index: 1001;
        margin-top: 10px;
        max-height: 400px;
    }

    .bell-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
        background: #f9f9f9;
        border-radius: 8px 8px 0 0;
        flex-shrink: 0;
    }

    .bell-modal-title {
        font-size: 16px;
        font-weight: bold;
        margin: 0;
        color: black;
    }

    .bell-modal-summary {
        font-size: 12px;
        color: #666;
        margin: 0 10px;
        flex: 1;
        text-align: center;
    }

    .bell-close-btn {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #666;
    }

    .bell-close-btn:hover {
        color: #000;
    }

    .bell-modal-body {
        padding: 0;
        margin: 0;
        max-height: 300px;
        overflow-y: auto;
        flex: 1;
    }

    .notification-item {
        padding: 15px;
        margin: 5px 0;
        border-bottom: 1px solid #eee;
        background: #fafafa;
        transition: background 0.2s;
        display: block;
        text-decoration: none;
        color: inherit;
    }

    .notification-item.unread {
        background: #dbdedf;
    }

    .notification-item.read {
        background: #fafafa;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-message {
        font-size: 14px;
        margin: 0 0 5px 0;
        line-height: 1.4;
        color: #000;
    }

    .notification-time {
        font-size: 12px;
        color: #999;
        margin: 0 0 10px 0;
    }

    .bell-mark-unread-text {
        font-size: 12px;
        color: #007bff;
        cursor: pointer;
        text-decoration: none;
    }

    .bell-mark-unread-text:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .bell-modal {
            position: fixed;
            top: 60px;
            right: 10px;
            width: 300px;
            transform: none;
            z-index: 10000;
            max-height: 400px;
        }
    }
</style>
@php
    $user = Auth::user();
    $user_id = $user->getRawOriginal('user_id');
    $notifications = \App\Models\Notification::where('user_id', $user_id)->orderBy('created_at', 'desc')->get();
    $notificationCount = $notifications->count();
    $newNotification = \App\Models\Notification::where('user_id', $user_id)->where('created_at', '>=', now()->subDay());
    $newNotificationCount = $newNotification->count();
@endphp
<div class="bell-notification" id="bell-notification">
    <div class="bell-container">
        <div class="bell-icon"></div>
    </div>
    @if ($notificationCount > 0)
        <span class="bell-badge">{{ $notificationCount }}</span>
    @endif
</div>

<div class="bell-modal" id="bell-modal">
    <div class="modal-content">
        <div class="bell-modal-header">
            <h3 class="bell-modal-title">Notifications</h3>
            <p class="bell-modal-summary">You have {{ $newNotificationCount }} new notification.</p>
            <button class="bell-close-btn" id="bell-close-modal">&times;</button>
        </div>
        @forelse($notifications as $notification)
            @php
                $status = [
                    false => 'unread',
                    true => 'read',
                ];
            @endphp
            <div class="bell-modal-body">
                <a class="notification-status notification-item {{ $status[$notification->is_read] }}"
                    data-id="{{ $notification->id }}" href="{{ $notification->link }}">
                    <p class="notification-message">{{ $notification->message }}</p>
                    <p class="notification-time">{{ $notification->created_at->diffForHumans() }}</p>
                    {{-- <span class="bell-mark-unread-text">Mark as Unread</span> --}}
                </a>
            </div>
        @empty
            <div class="bell-modal-body">
                <div class="notification-item">
                    <p class="notification-message text-center">No New Notification</p>
                    {{-- <p class="notification-time"></p> --}}
                    {{-- <span class="bell-mark-unread-text">Mark as Unread</span> --}}
                </div>
            </div>
        @endforelse
    </div>
</div>

<script>
    const bellNotification = document.getElementById('bell-notification');
    const bellModal = document.getElementById('bell-modal');
    const bellCloseBtn = document.getElementById('bell-close-modal');
    const bellMarkUnreadTexts = document.querySelectorAll('.bell-mark-unread-text');

    bellNotification.addEventListener('click', (e) => {
        e.stopPropagation();
        bellModal.style.display = 'block';
    });
    bellCloseBtn.addEventListener('click', () => {
        bellModal.style.display = 'none';
    });
    document.addEventListener('click', (e) => {
        if (!bellModal.contains(e.target)) {
            bellModal.style.display = 'none';
        }
    });
    bellModal.addEventListener('click', (e) => {
        e.stopPropagation();
    });
    bellMarkUnreadTexts.forEach(text => {
        text.addEventListener('click', () => {
            alert('Marked as unread!');
        });
    });


    // UPDATE READ STATUS
    document.addEventListener('click', function(e) {
        const item = e.target.closest('.notification-status');
        if (!item) return;

        const notificationId = item.getAttribute('data-id');
        try {
            fetch(`/notifications/mark-as-read/${notificationId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Notification marked as read');
                        item.classList.remove('unread');
                        item.classList.add('read');
                    }
                })
                .catch(error => console.error('Error:', error));
        } catch (error) {
            console.error('Error:', error);
        }
    });
</script>
