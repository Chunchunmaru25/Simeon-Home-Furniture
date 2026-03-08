@php
    $feedbacks = \App\Models\Feedback::where('product_id', $product_id)->get();
    $feedbackCount = $feedbacks->count();

    $feedbackSum = $feedbacks->sum('rating');
    $average = $feedbackCount > 0 ? round($feedbackSum / $feedbackCount, 1) : 0;

    $breakdown = [
        5 => 0,
        4 => 0,
        3 => 0,
        2 => 0,
        1 => 0,
    ];

    foreach ($feedbacks as $feedback) {
        if (isset($breakdown[$feedback->rating])) {
            $breakdown[$feedback->rating]++;
        }
    }

    $breakdownPercent = [];
    foreach ($breakdown as $rating => $count) {
        $breakdownPercent[$rating] = $feedbackCount > 0 ? round(($count / $feedbackCount) * 100) : 0;
    }
@endphp

<div class="container-feed">

    <div class="review-header">
        <div class="overall-rating">
            <div class="big-score">{{ $average }}</div>
            <div>
                <div class="stars">
                    @php
                        $fullStars = floor($average);
                        $halfStar = $average - $fullStars >= 0.5;
                    @endphp
                    @for ($i = 0; $i < 5; $i++)
                        @if ($i < $fullStars)
                            <i class="fas fa-star"></i>
                        @elseif ($i == $fullStars && $halfStar)
                            <i class="fas fa-star-half-alt"></i>
                        @else
                            <i class="far fa-star"></i>
                        @endif
                    @endfor
                </div>
                <div class="rating-count">Based on {{ $feedbackCount }} reviews</div>
            </div>
        </div>

        <div class="breakdown">
            <div class="bar-container">
                <span>5</span>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: {{ $breakdownPercent[5] }}%;"></div>
                </div>
                <span>{{ $breakdown[5] }}</span>
            </div>
            <div class="bar-container">
                <span>4</span>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: {{ $breakdownPercent[4] }}%;"></div>
                </div>
                <span>{{ $breakdown[4] }}</span>
            </div>
            <div class="bar-container">
                <span>3</span>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: {{ $breakdownPercent[3] }}%;"></div>
                </div>
                <span>{{ $breakdown[3] }}</span>
            </div>
            <div class="bar-container">
                <span>2</span>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: {{ $breakdownPercent[2] }}%;"></div>
                </div>
                <span>{{ $breakdown[2] }}</span>
            </div>
            <div class="bar-container">
                <span>1</span>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: {{ $breakdownPercent[1] }}%;"></div>
                </div>
                <span>{{ $breakdown[1] }}</span>
            </div>
        </div>
    </div>

    <div id="reviews-container">
        @if ($feedbackCount > 0)
            @foreach ($feedbacks as $feedback)
                @php
                    $user = App\Models\User::where('user_id', $feedback->user_id)->first();
                @endphp
                <div class="review-card">
                    <div class="review-header-info">
                        <div class="user-info">
                            <img src="{{ asset('images/profile.jpg') }}" alt="{{ $user->firstname ?? 'User' }}"
                                class="avatar">
                            <div class="user-details">
                                <h4>{{ $user->firstname ?? 'Anonymous' }}</h4>
                                <span>{{ $feedback->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="stars">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $feedback->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>

                    <div class="review-body">
                        <p>{{ $feedback->comment }}</p>
                    </div>

                    @if ($feedback->admin_reply)
                        <div class="admin-reply">
                            <span class="admin-badge">Admin Reply</span>
                            <p>{{ $feedback->admin_reply }}</p>
                        </div>
                    @endif

                    <div class="review-actions">
                        <button class="action-btn liked">
                            <i class="far fa-thumbs-up"></i> {{ $feedback->likes ?? 0 }}
                        </button>
                        <button class="action-btn">
                            <i class="far fa-thumbs-down"></i> {{ $feedback->dislikes ?? 0 }}
                        </button>
                    </div>
                </div>
            @endforeach
        @else
            <div class="review-card" style="text-align: center; padding: 40px;">
                <p style="color: var(--text-secondary);">No reviews found for this product.</p>
            </div>
        @endif
    </div>

</div>

<style>
    :root {
        --primary-color: #3b82f6;
        --bg-color: #f3f4f6;
        --card-bg: #ffffff;
        --text-main: #1f2937;
        --text-secondary: #6b7280;
        --border-color: #e5e7eb;
        --success: #10b981;
        --danger: #ef4444;
    }

    .container-feed {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .review-header {
        background: var(--card-bg);
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .overall-rating {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .big-score {
        font-size: 3rem;
        font-weight: 800;
        color: var(--text-main);
    }

    .stars {
        color: #fbbf24;
        font-size: 1.2rem;
    }

    .rating-count {
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .breakdown {
        display: flex;
        flex-direction: column;
        gap: 5px;
        width: 200px;
    }

    .bar-container {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.85rem;
    }

    .bar-bg {
        flex-grow: 1;
        height: 8px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }

    .bar-fill {
        height: 100%;
        background: var(--success);
        width: 0%;
    }

    .review-card {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
        width: 100%;
        box-sizing: border-box;
    }

    .review-header-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #ddd;
        object-fit: cover;
    }

    .user-details h4 {
        margin: 0;
        font-size: 1rem;
    }

    .user-details span {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .review-body {
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .admin-reply {
        background-color: #f8fafc;
        border-left: 4px solid var(--primary-color);
        padding: 15px;
        border-radius: 0 8px 8px 0;
        margin-top: 15px;
        font-size: 0.95rem;
    }

    .admin-badge {
        display: inline-block;
        background: var(--primary-color);
        color: white;
        font-size: 0.7rem;
        padding: 2px 6px;
        border-radius: 4px;
        margin-bottom: 5px;
        text-transform: uppercase;
        font-weight: bold;
    }

    .review-actions {
        display: flex;
        gap: 15px;
        border-top: 1px solid var(--border-color);
        padding-top: 15px;
        margin-top: 15px;
    }

    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.9rem;
        transition: color 0.2s;
    }

    .action-btn:hover {
        color: var(--text-main);
    }

    .action-btn.liked {
        color: var(--primary-color);
    }

    .action-btn.disliked {
        color: var(--danger);
    }

    @media (max-width: 600px) {
        .review-header {
            flex-direction: column;
            text-align: center;
        }

        .breakdown {
            width: 100%;
        }
    }
</style>
