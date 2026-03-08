@php
    $feedbacks = \App\Models\Feedback::all();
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
<div class="bg-[#f2f4f7] min-h-screen px-6 py-8">

    <!-- HEADER -->
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-8 mb-8">

        <!-- TITLE + SUBTITLE -->
        <div class="max-w-xl">

            <div class="flex items-start gap-4">
                <!-- Left Accent Line -->
                <div class="w-1.5 h-12 bg-indigo-500 rounded-full mt-1"></div>

                <div>
                    <h1 class="text-3xl font-semibold tracking-tight text-gray-800">
                        Product Reviews
                    </h1>

                    <p class="text-gray-500 text-sm mt-2">
                        Manage and monitor customer feedback, ratings, and product satisfaction insights.
                    </p>
                </div>
            </div>

        </div>


        <!-- STATS WRAPPER -->
        <div class="w-full xl:w-auto flex justify-start xl:justify-center">

            <div class="flex flex-col sm:flex-row gap-6">

                <!-- AVG RATINGS -->
                <div
                    class="relative bg-white border border-gray-200 rounded-2xl w-full sm:w-[220px] p-6 shadow-sm hover:shadow-md transition">

                    <!-- Top Accent Line -->
                    <div class="absolute top-0 left-0 w-full h-1 bg-indigo-500 rounded-t-2xl"></div>

                    <p class="text-xs font-medium text-gray-500 tracking-wide">
                        Avg Ratings
                    </p>

                    <div class="mt-3">
                        <h2 class="text-3xl font-bold text-gray-800">
                            {{ $average }}
                        </h2>

                        <div class="text-yellow-400 text-sm mt-2">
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
                    </div>
                </div>


                <!-- TOTAL REVIEWS -->
                <div
                    class="relative bg-white border border-gray-200 rounded-2xl w-full sm:w-[220px] p-6 shadow-sm hover:shadow-md transition">

                    <!-- Top Accent Line -->
                    <div class="absolute top-0 left-0 w-full h-1 bg-amber-500 rounded-t-2xl"></div>

                    <p class="text-xs font-medium text-gray-500 tracking-wide">
                        Total Reviews
                    </p>

                    <div class="mt-3">
                        <h2 class="text-3xl font-bold text-gray-800">
                            {{ $feedbackCount }}
                        </h2>
                    </div>
                </div>

            </div>

        </div>

    </div>


    <!-- FILTER BOX -->
    <div class="bg-inherit border border-gray-200 rounded-2xl p-2 shadow-sm mb-1">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <!-- SEARCH -->
            <div class="relative w-full lg:w-[500px]">
                <input type="text" placeholder="Search reviews, customers..."
                    class="w-full border border-gray-300 rounded-full pl-5 pr-10 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50">
                <span class="absolute right-4 top-2.5 text-gray-400 text-sm">
                    🔍
                </span>
            </div>

            <!-- FILTERS -->
            <div class="flex flex-wrap items-center gap-3 text-sm">

                <h1 class="bg-sky-950 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                    Sort by
                </h1>
                <select
                    class="border border-gray-300 rounded-lg px-3 py-2 bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option>Highest - Lowest</option>
                </select>

                <select
                    class="border border-gray-300 rounded-lg px-3 py-2 bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option>Product</option>
                </select>

                <select
                    class="border border-gray-300 rounded-lg px-3 py-2 bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option>Rating</option>
                </select>

                <input type="date"
                    class="border border-gray-300 rounded-lg px-3 py-2 bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none">

                <button class="bg-sky-950 text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition">
                    Filter
                </button>

            </div>

        </div>

    </div>

    <!-- MAIN CONTAINER -->
    <div class="bg-white border border-gray-200 rounded-2xl p-3 shadow-sm">

        @forelse ($reviews as $review)
            @php
                $user = App\Models\User::where('user_id', $review->user_id)->first();
                $product = App\Models\Product::where('product_id', $review->product_id)->first();
            @endphp
            <div class="border-2 border-gray-200 rounded-2xl p-4 mb-3 bg-gray-50 hover:shadow-md transition">
                <!-- REVIEW HEADER -->
                <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-4">
                    <div>
                        <p class="font-semibold text-base">Review Date</p>
                        <p class="text-sm text-gray-400">
                            {{ \Carbon\Carbon::parse($review->created_at)->format('m/d/Y') }}
                        </p>
                    </div>

                    <span class="bg-blue-50 text-blue-600 text-xs px-4 py-1 rounded-full">
                        Active
                    </span>
                </div>

                <!-- CONTENT GRID -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-5 items-center text-sm">


                    <div>
                        <p class="text-gray-500 font-semibold text-base">Fullname</p>
                        <p class="text-sm font-medium mt-1">{{ $user->firstname }}{{ $user->lastname }}</p>
                    </div>

                    <div>
                        @php
                            $product_id = $review->product_id;
                            $decryptId = $product_id ? Crypt::decryptString($product_id) : null;

                            $folderPath = $decryptId ? 'product_list/' . $decryptId . '/thumbnail' : null;

                            $thumbnailPath = $folderPath
                                ? collect(Storage::disk('public')->files($folderPath))
                                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                    ->first()
                                : null;

                            // Fallback URL if no thumbnail found
                            $imageUrl = $thumbnailPath
                                ? asset('storage/' . $thumbnailPath)
                                : asset('images/default/noimage.avif');

                            // Fallback route if no product_id
                            $shopUrl = $product_id ? route('shop.details', ['product_id' => $product_id]) : '#';
                        @endphp
                        <a href="{{ $shopUrl }}">
                            <p class="text-gray-500 font-semibold text-base">Product Image</p>
                            <img src="{{ asset($imageUrl) }}" class="w-32 h-32 object-cover rounded-lg mt-3 shadow-sm">
                        </a>
                    </div>

                    <div>
                        <p class="text-gray-500 font-semibold text-base">Product Name</p>
                        <p class="text-sm font-medium mt-2">{{ $product->name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 font-semibold text-base ">Rating</p>
                        <div class="text-yellow-400 text-2xl sm:text-3xl mt-2 flex">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $review->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>

                    <div>
                        <p class="text-gray-500 font-semibold text-base">Review</p>
                        <p class="text-sm font-medium mt-2 break-words text-gray-700 leading-relaxed">
                            {{ $review->comment }}
                        </p>
                    </div>

                    <div class="text-right">
                        <button data-bs-toggle="modal" data-bs-target="#modal{{ $review->id }}"
                            class="border border-gray-300 px-4 py-2 rounded-lg text-xs bg-white hover:bg-gray-500 transition shadow-sm">
                            👁 View
                        </button>
                    </div>
                </div>
            </div>
        @empty

        @endforelse
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modal{{ $review->id }}">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 rounded-3xl overflow-hidden shadow-xl">

            <div class="flex flex-col lg:flex-row">

                <!-- LEFT PANEL -->
                <div class="bg-gray-100 lg:w-[38%] p-8 border-b lg:border-b-0 lg:border-r border-gray-200">

                    <div class="bg-white rounded-2xl p-4 shadow-sm">
                        <img src="{{ $review->product_image }}" class="w-full h-56 object-cover rounded-xl">
                    </div>

                    <div class="mt-6">
                        <h6 class="text-lg font-semibold text-gray-800 flex justify-center">
                            {{ $review->rating }}
                        </h6>

                        <p class="text-indigo-600 break-words font-semibold text-base mt-2">
                        <p class="text-lg font-medium mt-2 flex justify-center">Avg rate
                            {{ number_format($reviews->avg('rating'), 1) }}</p>
                        <div class="text-yellow-400 text-2xl sm:text-3xl mt-2 flex justify-center">
                            @for ($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </div>
                        </p>
                    </div>

                </div>

                <!-- RIGHT PANEL -->
                <div class="lg:w-[62%] bg-white p-8 relative">

                    <!-- CLOSE BUTTON -->
                    <button class="absolute top-2 right-4 text-gray-400 hover:text-gray-700 text-lg transition"
                        data-bs-dismiss="modal">
                        ✕
                    </button>

                    <!-- USER HEADER -->
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4">

                        <div>
                            <h5 class="text-2xl font-semibold text-gray-800">
                                {{ $review->fullname }}
                            </h5>

                            <p class="text-xl text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($review->date)->format('d F Y') }}
                            </p>
                        </div>

                        <div class="text-yellow-400 text-2xl sm:text-3xl mt-2 flex">
                            @for ($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </div>

                    </div>

                    <!-- REVIEW TEXT -->
                    <div class="mt-6">
                        <p class="text-gray-700 leading-relaxed text-[15px]">
                            {{ $review->review }}
                        </p>
                    </div>

                    <!-- ACTION BAR -->
                    <div
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-10 border-t border-gray-200 pt-6">

                        <div class="flex items-center gap-2 text-2xl">
                            <button id="heart-btn-{{ $review->id }}"
                                class="flex items-center gap-2 text-gray-500 hover:text-red-500">
                                {{-- ❤️ --}}
                                <span id="heart-count-{{ $review->id }}">
                                    {{ $review->helpful }}
                                </span>
                            </button>
                        </div>

                        <div class="flex gap-3">

                            <button
                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm transition shadow-sm">
                                Reply
                            </button>

                            <button
                                class="bg-red-400 hover:bg-red-600 text-white px-5 py-2 rounded-lg text-sm transition shadow-sm">
                                Delete
                            </button>
                            <button
                                class="bg-yellow-300 hover:bg-yellow-700 text-white px-5 py-2 rounded-lg text-sm transition shadow-sm">
                                warning
                            </button>
                        </div>
                    </div>
                    <br>
                    <span>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Error laudantium blanditiis sunt earum
                        adipisci repellat nobis minus deleniti minima sit!
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
