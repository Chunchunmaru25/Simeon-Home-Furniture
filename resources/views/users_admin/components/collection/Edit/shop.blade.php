<?php
$sofas = App\Models\Category::where('type', $requestType)->where('title', 'S0F4')->where('description', 'S0F4')->first();
$tables = App\Models\Category::where('type', $requestType)->where('title', 'T4B73')->where('description', 'T4B73')->first();
$chairs = App\Models\Category::where('type', $requestType)->where('title', 'C#41R')->where('description', 'C#41R')->first();
$products = App\Models\Product::all();
?>
<div class="flex flex-wrap gap-3 justify-center sm:justify-start md:gap-4 lg:gap-6">
    @if ($sofas)
        @php
            $sofaProductId = $sofas->product_id ?? null;
            $sofaDecryptId = $sofaProductId ? Crypt::decryptString($sofaProductId) : null;

            $sofaFolderPath = $sofaDecryptId ? 'product_list/' . $sofaDecryptId . '/thumbnail' : null;

            $sofaThumbnailPath = $sofaFolderPath
                ? collect(Storage::disk('public')->files($sofaFolderPath))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                    ->first()
                : null;

            $sofaImageUrl = $sofaThumbnailPath
                ? asset('storage/' . $sofaThumbnailPath)
                : asset('images/default/noimage.avif');

            $sofaProduct = App\Models\Product::where('product_id', $sofaProductId)->first();
        @endphp

        <div
            class="w-[230px] rounded-[20px] bg-[#1b233d] p-[5px] overflow-hidden shadow-[0_7px_20px_rgba(100,100,111,0.2)] transition-transform duration-500 ease-[cubic-bezier(0.175,0.885,0.32,1.275)]">

            <!-- Top Section -->
            <div class="w-full aspect-video rounded-[15px] relative overflow-hidden">
                <img src="{{ $sofaImageUrl }}" alt=""
                    class="w-full h-full object-cover object-center transition-transform duration-500 hover:scale-110">
                <div class="relative h-[150px] rounded-[15px] flex flex-col bg-gradient-to-br from-cyan-600 to-cyan-300"
                    style="background: url({{ $sofaImageUrl }})">
                    <!-- Icons -->
                    <div class="absolute top-0 w-full h-[30px] flex justify-between items-center">

                        <!-- Logo -->
                        <div class="h-full aspect-square pl-[15px] py-[7px]">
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

                        <!-- Social Icons -->
                        <div class="h-full px-[15px] flex gap-[7px] items-center">

                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="mt-[15px] px-[5px] py-[10px]">
                <span class="block text-[17px] font-extrabold text-white text-center tracking-[2px]">
                    {{ $sofaProduct->name ?? '' }}
                </span>
                <span class="block text-[10px] text-white text-center tracking-[2px]">
                    {{ $sofaProduct->description ?? '' }}
                </span>
            </div>
        </div>
    @endif

    @if ($tables)
        @php
            $tableProductId = $tables->product_id ?? null;
            $tableDecryptId = $tableProductId ? Crypt::decryptString($tableProductId) : null;

            $tableFolderPath = $tableDecryptId ? 'product_list/' . $tableDecryptId . '/thumbnail' : null;

            $tableThumbnailPath = $tableFolderPath
                ? collect(Storage::disk('public')->files($tableFolderPath))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                    ->first()
                : null;

            $tableImageUrl = $tableThumbnailPath
                ? asset('storage/' . $tableThumbnailPath)
                : asset('images/default/noimage.avif');

            $tableProduct = App\Models\Product::where('product_id', $tableProductId)->first();
        @endphp

        <div
            class="w-[230px] rounded-[20px] bg-[#1b233d] p-[5px] overflow-hidden shadow-[0_7px_20px_rgba(100,100,111,0.2)] transition-transform duration-500 ease-[cubic-bezier(0.175,0.885,0.32,1.275)]">

            <!-- Top Section -->
            <div class="w-full aspect-video rounded-[15px] relative overflow-hidden">
                <img src="{{ $tableImageUrl }}" alt=""
                    class="w-full h-full object-cover object-center transition-transform duration-500 hover:scale-110">
                <div class="relative h-[150px] rounded-[15px] flex flex-col bg-gradient-to-br from-cyan-600 to-cyan-300"
                    style="background: url({{ $tableImageUrl }})">
                    <!-- Icons -->
                    <div class="absolute top-0 w-full h-[30px] flex justify-between items-center">

                        <!-- Logo -->
                        <div class="h-full aspect-square pl-[15px] py-[7px]">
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

                        <!-- Social Icons -->
                        <div class="h-full px-[15px] flex gap-[7px] items-center">

                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="mt-[15px] px-[5px] py-[10px]">
                <span class="block text-[17px] font-extrabold text-white text-center tracking-[2px]">
                    {{ $tableProduct->name ?? '' }}
                </span>
                <span class="block text-[10px] text-white text-center tracking-[2px]">
                    {{ $tableProduct->description ?? '' }}
                </span>
            </div>
        </div>
    @endif
    @if ($chairs)
        @php
            $chairProductId = $chairs->product_id ?? null;
            $chairDecryptId = $chairProductId ? Crypt::decryptString($chairProductId) : null;

            $chairFolderPath = $chairDecryptId ? 'product_list/' . $chairDecryptId . '/thumbnail' : null;

            $chairThumbnailPath = $chairFolderPath
                ? collect(Storage::disk('public')->files($chairFolderPath))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                    ->first()
                : null;

            $chairImageUrl = $chairThumbnailPath
                ? asset('storage/' . $chairThumbnailPath)
                : asset('images/default/noimage.avif');

            $chairProduct = App\Models\Product::where('product_id', $chairProductId)->first();
        @endphp

        <div
            class="w-[230px] rounded-[20px] bg-[#1b233d] p-[5px] overflow-hidden shadow-[0_7px_20px_rgba(100,100,111,0.2)] transition-transform duration-500 ease-[cubic-bezier(0.175,0.885,0.32,1.275)]">

            <!-- Top Section -->
            <div class="w-full aspect-video rounded-[15px] relative overflow-hidden">
                <img src="{{ $chairImageUrl }}" alt=""
                    class="w-full h-full object-cover object-center transition-transform duration-500 hover:scale-110">
                <div class="relative h-[150px] rounded-[15px] flex flex-col bg-gradient-to-br from-cyan-600 to-cyan-300"
                    style="background: url({{ $chairImageUrl }})">
                    <!-- Icons -->
                    <div class="absolute top-0 w-full h-[30px] flex justify-between items-center">

                        <!-- Logo -->
                        <div class="h-full aspect-square pl-[15px] py-[7px]">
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

                        <!-- Social Icons -->
                        <div class="h-full px-[15px] flex gap-[7px] items-center">

                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="mt-[15px] px-[5px] py-[10px]">
                <span class="block text-[17px] font-extrabold text-white text-center tracking-[2px]">
                    {{ $chairProduct->name ?? '' }}
                </span>
                <span class="block text-[10px] text-white text-center tracking-[2px]">
                    {{ $chairProduct->description ?? '' }}
                </span>
            </div>
        </div>
    @endif
    {{-- =============================================================================================== --}}
    <!-- From Uiverse.io by gharsh11032000 -->
    <style>
        /* From Uiverse.io by gharsh11032000 */
        .card {
            position: relative;
            width: 300px;
            height: 200px;
            background-color: #f2f2f2;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            perspective: 1000px;
            box-shadow: 0 0 0 5px #ffffff80;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card svg {
            width: 48px;
            fill: #333;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(255, 255, 255, 0.2);
        }

        .card__content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 20px;
            box-sizing: border-box;
            background-color: #f2f2f2;
            transform: rotateX(-90deg);
            transform-origin: bottom;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card:hover .card__content {
            transform: rotateX(0deg);
        }

        .card__title {
            margin: 0;
            font-size: 24px;
            color: #333;
            font-weight: 700;
        }

        .card:hover svg {
            scale: 0;
        }

        .card__description {
            margin: 10px 0 0;
            font-size: 14px;
            color: #777;
            line-height: 1.4;
        }
    </style>
    <button id="openModalBtn">
        <div class="card">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path
                    d="M20 5H4V19L13.2923 9.70649C13.6828 9.31595 14.3159 9.31591 14.7065 9.70641L20 15.0104V5ZM2 3.9934C2 3.44476 2.45531 3 2.9918 3H21.0082C21.556 3 22 3.44495 22 3.9934V20.0066C22 20.5552 21.5447 21 21.0082 21H2.9918C2.44405 21 2 20.5551 2 20.0066V3.9934ZM8 11C6.89543 11 6 10.1046 6 9C6 7.89543 6.89543 7 8 7C9.10457 7 10 7.89543 10 9C10 10.1046 9.10457 11 8 11Z">
                </path>
            </svg>
            <div class="card__content">
                <p class="card__title">Card Title</p>
                <p class="card__description">Add or update new shop.</p>
            </div>
        </div>
    </button>
</div>
{{-- <button id="openModalBtn"
    class="rounded-xl bg-purple-900 px-8 py-4 text-lg font-semibold text-white shadow-lg hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300/50 transition-all">
    View Terms & Services
</button> --}}

<div id="termsModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm transition-opacity duration-300">
    <form action="{{ route('collection.shop') }}" method="post">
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
                    class=" flex-1 overflow-y-auto px-6 py-6 md:px-8 md:py-8 text-gray-700 leading-relaxed prose prose-sm sm:prose lg:prose-base max-w-none">
                    <div class="flex justify-center items-center select-none gap-3">

                        <!-- OPTION 1 -->
                        <label class="cursor-pointer">
                            <input type="radio" name="engine" class="peer hidden" value="T4B73" />

                            <div
                                class="relative flex flex-col items-center justify-center w-20 min-h-20 rounded-lg border-2 border-[#b5bfd9] bg-white shadow-md transition-all duration-150
                hover:border-[#2260ff]
                peer-checked:border-[#2260ff]
                peer-checked:text-[#2260ff]
                peer-checked:shadow-lg
                peer-focus:ring-4 peer-focus:ring-[#b5c9fc]">

                                <!-- Circle indicator -->
                                <div
                                    class="absolute top-1 left-1 w-3 h-3 rounded-full border-2 border-[#b5bfd9] bg-white
                  scale-0 opacity-0 transition-all duration-200
                  peer-hover:scale-100 peer-hover:opacity-100
                  peer-checked:scale-100 peer-checked:opacity-100
                  peer-checked:bg-[#2260ff]
                  peer-checked:border-[#2260ff]">
                                </div>

                                <!-- Icon -->
                                <div class="w-8 h-8 text-gray-600 peer-checked:text-[#2260ff] transition-colors">
                                    <svg fill="#000000" width="30px" height="30px" viewBox="0 0 50 50"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                        </g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M10.585938 11L0.38085938 21.205078 A 1.0001 1.0001 0 0 0 0.18945312 21.396484L0 21.585938L0 21.832031 A 1.0001 1.0001 0 0 0 0 22.158203L0 28L3 28L3 50L9 50L9 28L11 28L11 43L17 43L17 28L33 28L33 43L39 43L39 28L41 28L41 50L47 50L47 28L50 28L50 22.167969 A 1.0001 1.0001 0 0 0 50 21.841797L50 21.585938L49.806641 21.392578 A 1.0001 1.0001 0 0 0 49.623047 21.207031 A 1.0001 1.0001 0 0 0 49.617188 21.203125L39.414062 11L39 11L10.585938 11 z M 11.414062 13L38.585938 13L46.585938 21L3.4140625 21L11.414062 13 z M 2 23L48 23L48 26L46.167969 26 A 1.0001 1.0001 0 0 0 45.841797 26L42.154297 26 A 1.0001 1.0001 0 0 0 41.984375 25.986328 A 1.0001 1.0001 0 0 0 41.839844 26L38.167969 26 A 1.0001 1.0001 0 0 0 37.841797 26L34.154297 26 A 1.0001 1.0001 0 0 0 33.984375 25.986328 A 1.0001 1.0001 0 0 0 33.839844 26L16.167969 26 A 1.0001 1.0001 0 0 0 15.841797 26L12.154297 26 A 1.0001 1.0001 0 0 0 11.984375 25.986328 A 1.0001 1.0001 0 0 0 11.839844 26L8.1679688 26 A 1.0001 1.0001 0 0 0 7.8417969 26L4.1542969 26 A 1.0001 1.0001 0 0 0 3.984375 25.986328 A 1.0001 1.0001 0 0 0 3.8398438 26L2 26L2 23 z M 5 28L7 28L7 48L5 48L5 28 z M 13 28L15 28L15 41L13 41L13 28 z M 35 28L37 28L37 41L35 41L35 28 z M 43 28L45 28L45 48L43 48L43 28 z">
                                            </path>
                                        </g>
                                    </svg>
                                </div>

                                <!-- Label -->
                                <span
                                    class="mt-1 text-[13px] text-gray-500 transition-colors peer-checked:text-[#2260ff]">
                                    Table
                                </span>
                            </div>
                        </label>


                        <!-- OPTION 2 -->
                        <label class="cursor-pointer">
                            <input type="radio" name="engine" checked class="peer hidden" value="C#41R" />

                            <div
                                class="relative flex flex-col items-center justify-center w-20 min-h-20 rounded-lg border-2 border-[#b5bfd9] bg-white shadow-md transition-all duration-150
                hover:border-[#2260ff]
                peer-checked:border-[#2260ff]
                peer-checked:text-[#2260ff]
                peer-checked:shadow-lg
                peer-focus:ring-4 peer-focus:ring-[#b5c9fc]">

                                <div
                                    class="absolute top-1 left-1 w-3 h-3 rounded-full border-2 border-[#b5bfd9] bg-white
                  scale-0 opacity-0 transition-all duration-200
                  peer-hover:scale-100 peer-hover:opacity-100
                  peer-checked:scale-100 peer-checked:opacity-100
                  peer-checked:bg-[#2260ff]
                  peer-checked:border-[#2260ff]">
                                </div>

                                <div class="w-8 h-8 text-gray-600 peer-checked:text-[#2260ff] transition-colors">
                                    <svg width="30px" height="30px" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                        </g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M2 4C2 2.34315 3.34315 1 5 1H11C12.6569 1 14 2.34315 14 4V5C12.1362 5 10.5701 6.27477 10.126 8H5.87398C5.42994 6.27477 3.86384 5 2 5V4Z"
                                                fill="#000000"></path>
                                            <path
                                                d="M12 9C12 7.89543 12.8954 7 14 7C15.1046 7 16 7.89543 16 9C16 10.1046 15.1046 11 14 11V15H2V11C0.895431 11 0 10.1046 0 9C0 7.89543 0.895431 7 2 7C3.10457 7 4 7.89543 4 9V10H12V9Z"
                                                fill="#000000"></path>
                                        </g>
                                    </svg>
                                </div>

                                <span
                                    class="mt-1 text-[13px] text-gray-500 transition-colors peer-checked:text-[#2260ff]">
                                    Chair
                                </span>
                            </div>
                        </label>


                        <!-- OPTION 3 -->
                        <label class="cursor-pointer">
                            <input type="radio" name="engine" class="peer hidden" value="S0F4" />

                            <div
                                class="relative flex flex-col items-center justify-center w-20 min-h-20 rounded-lg border-2 border-[#b5bfd9] bg-white shadow-md transition-all duration-150
                hover:border-[#2260ff]
                peer-checked:border-[#2260ff]
                peer-checked:text-[#2260ff]
                peer-checked:shadow-lg
                peer-focus:ring-4 peer-focus:ring-[#b5c9fc]">

                                <div
                                    class="absolute top-1 left-1 w-3 h-3 rounded-full border-2 border-[#b5bfd9] bg-white
                  scale-0 opacity-0 transition-all duration-200
                  peer-hover:scale-100 peer-hover:opacity-100
                  peer-checked:scale-100 peer-checked:opacity-100
                  peer-checked:bg-[#2260ff]
                  peer-checked:border-[#2260ff]">
                                </div>

                                <div class="w-8 h-8 text-gray-600 peer-checked:text-[#2260ff] transition-colors">
                                    <svg height="30px" width="30px" version="1.1" id="_x32_"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        viewBox="0 0 512 512" xml:space="preserve" fill="#000000">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                        </g>
                                        <g id="SVGRepo_iconCarrier">
                                            <style type="text/css">
                                                .st0 {
                                                    fill: #000000;
                                                }
                                            </style>
                                            <g>
                                                <path class="st0"
                                                    d="M458.736,163.51c-29.42,0-53.264,23.844-53.264,53.264c0,4.866,0,70.186,0,70.186 c0,11.636-9.436,21.066-21.066,21.066H127.593c-11.636,0-21.065-9.43-21.065-21.066c0,0,0-65.32,0-70.186 c0-29.42-23.85-53.264-53.27-53.264C23.844,163.51,0,187.354,0,216.774c0,18.972,9.92,35.631,24.856,45.066 c2.76,1.741,5.903,4.482,5.903,32.896c0,28.421,0,48.946,0,48.946c0,26.37,21.379,47.75,47.756,47.75h354.969 c26.37,0,47.757-21.38,47.757-47.75c0,0,0-20.525,0-48.946c0-28.414,3.143-31.155,5.896-32.896 C502.08,252.404,512,235.746,512,216.774C512,187.354,488.15,163.51,458.736,163.51z">
                                                </path>
                                                <polygon class="st0"
                                                    points="81.967,453.364 107.194,453.364 126.116,405.808 87.229,405.808 ">
                                                </polygon>
                                                <polygon class="st0"
                                                    points="385.884,405.808 404.806,453.364 430.033,453.364 424.771,405.808 ">
                                                </polygon>
                                                <path class="st0"
                                                    d="M121.389,216.774v70.186c0,3.42,2.785,6.205,6.204,6.205h256.814c3.42,0,6.198-2.784,6.198-6.205v-70.186 c0-32.57,22.983-59.858,53.579-66.547v-28.389c0-34.902-28.301-63.202-63.203-63.202H131.02c-34.902,0-63.203,28.301-63.203,63.202 v28.389C98.406,156.916,121.389,184.204,121.389,216.774z M350.763,132.958c5.928,0,10.736,4.809,10.736,10.737 c0,5.928-4.808,10.731-10.736,10.731s-10.737-4.803-10.737-10.731C340.026,137.768,344.835,132.958,350.763,132.958z M350.763,214.712c5.928,0,10.736,4.809,10.736,10.737c0,5.928-4.808,10.736-10.736,10.736s-10.737-4.808-10.737-10.736 C340.026,219.521,344.835,214.712,350.763,214.712z M257.135,132.958c5.928,0,10.737,4.809,10.737,10.737 c0,5.928-4.81,10.731-10.737,10.731c-5.928,0-10.737-4.803-10.737-10.731C246.398,137.768,251.207,132.958,257.135,132.958z M257.135,214.712c5.928,0,10.737,4.809,10.737,10.737c0,5.928-4.81,10.736-10.737,10.736c-5.928,0-10.737-4.808-10.737-10.736 C246.398,219.521,251.207,214.712,257.135,214.712z M163.507,132.958c5.928,0,10.737,4.809,10.737,10.737 c0,5.928-4.809,10.731-10.737,10.731c-5.928,0-10.737-4.803-10.737-10.731C152.77,137.768,157.579,132.958,163.507,132.958z M163.507,214.712c5.928,0,10.737,4.809,10.737,10.737c0,5.928-4.809,10.736-10.737,10.736c-5.928,0-10.737-4.808-10.737-10.736 C152.77,219.521,157.579,214.712,163.507,214.712z">
                                                </path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>

                                <span
                                    class="mt-1 text-[13px] text-gray-500 transition-colors peer-checked:text-[#2260ff]">
                                    Sofa
                                </span>
                            </div>
                        </label>
                    </div>
                    {{-- ========================== --}}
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
                                bg-[#d6d6d6] 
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
                                        alt="{{ $product->name ?? 'Product image' }}"
                                        class="w-full h-full object-cover" loading="lazy">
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
                                            {{ $product->name }}
                                        </h3>

                                        <p
                                            class="
                                            text-xs sm:text-sm 
                                            text-black
                                            mt-0.5 sm:mt-1
                                        ">
                                            Description:
                                            <span class="font-medium">
                                                {{ $product->description }}
                                            </span>
                                        </p>
                                        <input type="hidden" value="{{ $product->product_id }}" name="productId">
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
