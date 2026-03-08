<div class="modal fade hidden" id="{{ $id }}">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 rounded-3xl overflow-hidden shadow-xl">

            <div class="flex flex-col lg:flex-row">

                <!-- LEFT PANEL -->
                <div class="bg-gray-100 lg:w-[38%] p-8 border-b lg:border-b-0 lg:border-r border-gray-200">

                    <div class="bg-white rounded-2xl p-4 shadow-sm">
                        <img src="{{ $product_image }}" class="w-full h-56 object-cover rounded-xl">
                    </div>

                    <div class="mt-6">
                        <h6 class="text-lg font-semibold text-gray-800 flex justify-center">
                            {{ $rating }}
                        </h6>

                        <p class="text-indigo-600 break-words font-semibold text-base mt-2">
                        <p class="text-lg font-medium mt-2 flex justify-center">Avg rate
                            {{ $average }}</p>
                        <div class="text-yellow-400 text-2xl sm:text-3xl mt-2 flex justify-center">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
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
                                {{ $fullname }}
                            </h5>

                            <p class="text-xl text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($date)->format('d F Y') }}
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
