<link rel="stylesheet" href="{{ asset('css/collection/hero.css') }}">
@php
    $heros = App\Models\Category::where('type', $requestType)->inRandomOrder()->get();
    $herocount = $heros->count();
@endphp
<div class="responsive-grid">
    @forelse ($heros as $hero)
        @php
            $product_id = $hero->product_id;
            $decryptId = Crypt::decryptString($product_id);
            $folderPath = 'product_list/' . $decryptId . '/thumbnail';
            $thumbnailPath = collect(Storage::disk('public')->files($folderPath))
                ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                ->values()
                ->first();
        @endphp
        <div class="card">
            <div class="top-section">
                <img src="{{ asset('storage/' . $thumbnailPath) }}" alt="" class="top-image">
                <div class="icons">
                    <div class="logo">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 94 94" class="svg">
                            <path fill="white"
                                d="M38.0481 4.82927C38.0481 2.16214 40.018 0 42.4481 0H51.2391C53.6692 0 55.6391 2.16214 55.6391 4.82927V40.1401C55.6391 48.8912 53.2343 55.6657 48.4248 60.4636C43.6153 65.2277 36.7304 67.6098 27.7701 67.6098C18.8099 67.6098 11.925 65.2953 7.11548 60.6663C2.37183 56.0036 3.8147e-06 49.2967 3.8147e-06 40.5456V4.82927C3.8147e-06 2.16213 1.96995 0 4.4 0H13.2405C15.6705 0 17.6405 2.16214 17.6405 4.82927V39.1265C17.6405 43.7892 18.4805 47.2018 20.1605 49.3642C21.8735 51.5267 24.4759 52.6079 27.9678 52.6079C31.4596 52.6079 34.0127 51.5436 35.6268 49.4149C37.241 47.2863 38.0481 43.8399 38.0481 39.0758V4.82927Z">
                            </path>
                            <path fill="white"
                                d="M86.9 61.8682C86.9 64.5353 84.9301 66.6975 82.5 66.6975H73.6595C71.2295 66.6975 69.2595 64.5353 69.2595 61.8682V4.82927C69.2595 2.16214 71.2295 0 73.6595 0H82.5C84.9301 0 86.9 2.16214 86.9 4.82927V61.8682Z">
                            </path>
                            <path fill="white"
                                d="M2.86102e-06 83.2195C2.86102e-06 80.5524 1.96995 78.3902 4.4 78.3902H83.6C86.0301 78.3902 88 80.5524 88 83.2195V89.1707C88 91.8379 86.0301 94 83.6 94H4.4C1.96995 94 0 91.8379 0 89.1707L2.86102e-06 83.2195Z">
                            </path>
                        </svg>
                    </div>
                    <div class="social-media">
                        <form action="{{ route('collection.deletehero', ['id' => $hero->id]) }}" method="post">
                            @method('DELETE')
                            @csrf
                            <button type="submit"> <i class="bi bi-trash3 svg delete"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="bottom-section">
                <span class="title">{{ $hero->title }}</span>
                <span class="description">{{ $hero->description }}</span>
                {{-- <div class="row row1">
                    <div class="item">
                        <span class="big-text">2626</span>
                        <span class="regular-text">UI elements</span>
                    </div>
                    <div class="item">
                        <span class="big-text">100%</span>
                        <span class="regular-text">Free for use</span>
                    </div>
                    <div class="item">
                        <span class="big-text">38,631</span>
                        <span class="regular-text">Contributers</span>
                    </div>
                </div> --}}
            </div>
        </div>
    @empty
        <div class="card">
            <div class="top-section">
                <img src="{{ asset('images/default/noimage.avif') }}" alt="" class="top-image">
                <div class="icons">
                    <div class="logo">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 94 94" class="svg">
                            <path fill="white"
                                d="M38.0481 4.82927C38.0481 2.16214 40.018 0 42.4481 0H51.2391C53.6692 0 55.6391 2.16214 55.6391 4.82927V40.1401C55.6391 48.8912 53.2343 55.6657 48.4248 60.4636C43.6153 65.2277 36.7304 67.6098 27.7701 67.6098C18.8099 67.6098 11.925 65.2953 7.11548 60.6663C2.37183 56.0036 3.8147e-06 49.2967 3.8147e-06 40.5456V4.82927C3.8147e-06 2.16213 1.96995 0 4.4 0H13.2405C15.6705 0 17.6405 2.16214 17.6405 4.82927V39.1265C17.6405 43.7892 18.4805 47.2018 20.1605 49.3642C21.8735 51.5267 24.4759 52.6079 27.9678 52.6079C31.4596 52.6079 34.0127 51.5436 35.6268 49.4149C37.241 47.2863 38.0481 43.8399 38.0481 39.0758V4.82927Z">
                            </path>
                            <path fill="white"
                                d="M86.9 61.8682C86.9 64.5353 84.9301 66.6975 82.5 66.6975H73.6595C71.2295 66.6975 69.2595 64.5353 69.2595 61.8682V4.82927C69.2595 2.16214 71.2295 0 73.6595 0H82.5C84.9301 0 86.9 2.16214 86.9 4.82927V61.8682Z">
                            </path>
                            <path fill="white"
                                d="M2.86102e-06 83.2195C2.86102e-06 80.5524 1.96995 78.3902 4.4 78.3902H83.6C86.0301 78.3902 88 80.5524 88 83.2195V89.1707C88 91.8379 86.0301 94 83.6 94H4.4C1.96995 94 0 91.8379 0 89.1707L2.86102e-06 83.2195Z">
                            </path>
                        </svg>
                    </div>
                    {{-- <div class="social-media">
                        <i class="bi bi-pencil-square svg edit"></i>
                        <i class="bi bi-trash3 svg delete"></i>
                    </div> --}}
                </div>
            </div>
            <div class="bottom-section">
                <div id="openModalBtn" style="cursor: pointer">
                    <span class="title">ADD</span>
                    <span class="description">Add New Hero</span>
                </div>
            </div>
        </div>
    @endforelse
    <div class="card">
        <div class="top-section">
            <img src="{{ asset('images/default/add-image.png') }}" alt="" class="top-image">
            <div class="icons">
                <div class="logo">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 94 94" class="svg">
                        <path fill="white"
                            d="M38.0481 4.82927C38.0481 2.16214 40.018 0 42.4481 0H51.2391C53.6692 0 55.6391 2.16214 55.6391 4.82927V40.1401C55.6391 48.8912 53.2343 55.6657 48.4248 60.4636C43.6153 65.2277 36.7304 67.6098 27.7701 67.6098C18.8099 67.6098 11.925 65.2953 7.11548 60.6663C2.37183 56.0036 3.8147e-06 49.2967 3.8147e-06 40.5456V4.82927C3.8147e-06 2.16213 1.96995 0 4.4 0H13.2405C15.6705 0 17.6405 2.16214 17.6405 4.82927V39.1265C17.6405 43.7892 18.4805 47.2018 20.1605 49.3642C21.8735 51.5267 24.4759 52.6079 27.9678 52.6079C31.4596 52.6079 34.0127 51.5436 35.6268 49.4149C37.241 47.2863 38.0481 43.8399 38.0481 39.0758V4.82927Z">
                        </path>
                        <path fill="white"
                            d="M86.9 61.8682C86.9 64.5353 84.9301 66.6975 82.5 66.6975H73.6595C71.2295 66.6975 69.2595 64.5353 69.2595 61.8682V4.82927C69.2595 2.16214 71.2295 0 73.6595 0H82.5C84.9301 0 86.9 2.16214 86.9 4.82927V61.8682Z">
                        </path>
                        <path fill="white"
                            d="M2.86102e-06 83.2195C2.86102e-06 80.5524 1.96995 78.3902 4.4 78.3902H83.6C86.0301 78.3902 88 80.5524 88 83.2195V89.1707C88 91.8379 86.0301 94 83.6 94H4.4C1.96995 94 0 91.8379 0 89.1707L2.86102e-06 83.2195Z">
                        </path>
                    </svg>
                </div>
                {{-- <div class="social-media">
                        <i class="bi bi-pencil-square svg edit"></i>
                        <i class="bi bi-trash3 svg delete"></i>
                    </div> --}}
            </div>
        </div>
        <div class="bottom-section">
            <div id="openModalBtn" style="cursor: pointer">
                <span class="title">ADD</span>
                <span class="description">Add New Hero</span>
            </div>
        </div>
    </div>
</div>
@php
    $products = App\Models\Product::all();
@endphp


{{-- <button id="openModalBtn"
    class="rounded-xl bg-purple-900 px-8 py-4 text-lg font-semibold text-white shadow-lg hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300/50 transition-all">
    View Terms & Services
</button> --}}

<div id="termsModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm transition-opacity duration-300">
    <form action="{{ route('collection.hero') }}" method="post">
        @csrf
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl max-h-[90vh] flex flex-col rounded-2xl bg-white shadow-2xl">
                <header
                    class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4 md:px-8 md:py-5 rounded-t-2xl">
                    <div class="flex items-center gap-3">
                        <svg class="h-7 w-7 md:h-8 md:w-8 flex-shrink-0 text-purple-900" viewBox="0 0 24 24"
                            fill="currentColor">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M14 9V4H5v16h6.056c.328.417.724.785 1.18 1.085l1.39.915H3.993A.993.993 0 0 1 3 21.008V2.992C3 2.455 3.449 2 4.002 2h10.995L21 8v1h-7zm-2 2h9v5.949c0 .99-.501 1.916-1.336 2.465L16.5 21.498l-3.164-2.084A2.953 2.953 0 0 1 12 16.95V11zm2 5.949c0 .316.162.614.436.795l2.064 1.36 2.064-1.36a.954.954 0 0 0 .436-.795V13h-5v3.949z" />
                        </svg>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-900">Terms and Services</h2>
                    </div>

                    <div id="closeModalBtn"
                        class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-900/30 transition-colors">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                        </svg>
                    </div>
                </header>
                <div
                    class="flex-1 overflow-y-auto px-6 py-6 md:px-8 md:py-8 text-gray-700 leading-relaxed prose prose-sm sm:prose lg:prose-base max-w-none">
                    @foreach ($products as $product)
                        @php
                            $product_id = $product->product_id;
                            $decryptId = Crypt::decryptString($product_id);
                            $folderPath = 'product_list/' . $decryptId . '/thumbnail';
                            $thumbnailPath = collect(Storage::disk('public')->files($folderPath))
                                ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                                ->values()
                                ->first();
                        @endphp
                        <div class="w-full">
                            <div
                                class="
                                group 
                                w-full 
                                bg-[#353535] 
                                rounded-2xl 
                                flex items-center 
                                px-3 py-3 sm:px-4 sm:py-4 
                                gap-3 sm:gap-4 
                                transition-all duration-500 
                                hover:shadow-xl 
                                hover:scale-[1.02] 
                                cursor-pointer
                                min-h-[80px]
                                sm:min-h-[90px]
                                mb-1
                            ">

                                <!-- Image container -->
                                <div
                                    class="
                                    flex-shrink-0 
                                    w-14 h-14 
                                    sm:w-16 sm:h-16 
                                    rounded-xl 
                                    overflow-hidden 
                                    bg-gradient-to-br from-gray-300 to-indigo-400 
                                    group-hover:from-indigo-400 group-hover:to-red-800 
                                    transition-all duration-500
                                ">
                                    <img src="{{ asset('storage/' . $thumbnailPath) }}"
                                        alt="{{ $product->name ?? 'Product image' }}" class="w-full h-full object-cover"
                                        loading="lazy">
                                </div>

                                <!-- Text + checkbox container -->
                                <div class="flex-1 min-w-0 flex items-center justify-between gap-2 sm:gap-4">

                                    <!-- Text part -->
                                    <div class="min-w-0 flex-1">
                                        <h3
                                            class="
                                            text-sm sm:text-base 
                                            font-bold 
                                            text-black
                                            leading-tight 
                                            truncate
                                        ">
                                            Title:
                                            <input type="text" name="title[{{ $product->product_id }}]"
                                                value="{{ $product->name }}">
                                        </h3>

                                        <p
                                            class="
                                            text-xs sm:text-sm 
                                            text-black
                                            mt-0.5 sm:mt-1
                                        ">
                                            Description:
                                            <span class="font-medium">
                                                <input type="text" name="description[{{ $product->product_id }}]"
                                                    value="{{ $product->description }}">
                                            </span>
                                        </p>
                                    </div>

                                    <!-- Radio / Checkbox -->
                                    <label
                                        class="
                                        relative 
                                        flex items-center 
                                        cursor-pointer 
                                        flex-shrink-0
                                    ">
                                        <input type="radio" name="product_selection"
                                            value="{{ $product->product_id ?? '' }}" class="peer sr-only"
                                            @if ($loop->first) checked @endif />
                                        <span
                                            class="
                                            h-6 w-6 
                                            sm:h-7 sm:w-7 
                                            rounded-md 
                                            bg-gray-200 
                                            shadow-[0_2px_5px_rgba(0,0,0,0.2)] 
                                            transition-all duration-300 
                                            peer-checked:bg-blue-500 
                                            peer-checked:shadow-[0_3px_7px_rgba(33,150,243,0.3)]
                                        ">
                                            <!-- Checkmark -->
                                            <span
                                                class="
                                            absolute left-[9px] top-[4px] 
                                            sm:left-[10px] sm:top-[5px]
                                            h-0 w-[5px] 
                                            border-0 border-r-2 border-b-2 
                                            border-white 
                                            rotate-45 
                                            transition-all 
                                            peer-checked:h-[10px] 
                                            sm:peer-checked:h-12
                                        "></span>
                                        </span>
                                    </label>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <footer
                    class="flex items-center justify-end gap-4 border-t border-gray-200 bg-white px-6 py-5 md:px-8 rounded-b-2xl">
                    <div id="declineBtn"
                        class="cursor-pointer rounded-lg px-6 py-3 font-semibold text-gray-700 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Decline
                    </div>
                    <button id="acceptBtn"
                        class="rounded-lg bg-purple-900 px-7 py-3 font-semibold text-white hover:bg-purple-800 transition-colors focus:outline-none focus:ring-4 focus:ring-purple-300/50">
                        Accept
                    </button>
                </footer>
            </div>
        </div>
    </form>
</div>

<script>
    const modal = document.getElementById('termsModal');
    const openBtn = document.getElementById('openModalBtn');
    const closeBtn = document.getElementById('closeModalBtn');
    const declineBtn = document.getElementById('declineBtn');
    const acceptBtn = document.getElementById('acceptBtn');

    function openModal() {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);
    declineBtn.addEventListener('click', closeModal);

    // Close when clicking outside the modal content
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });
</script>
