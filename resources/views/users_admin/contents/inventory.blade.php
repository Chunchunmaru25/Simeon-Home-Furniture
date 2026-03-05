@php
    use App\Models\Inventory;
    use App\Models\Product;
    use App\Models\Category\Pivot\Pivot_Color;
    use App\Models\Category\Pivot\Pivot_Material;
    use App\Models\Category\Pivot\Pivot_Room;
    use App\Models\Category\Pivot\Pivot_Slug;
    use App\Models\Category\Pivot\Pivot_Type;
    use Illuminate\Support\Facades\Crypt;
    use Illuminate\Support\Facades\Storage;

    $products = Product::all();
    $inventories = Inventory::all();
    $pivots_colors = Pivot_Color::all();
    $pivots_materials = Pivot_Material::all();
    $pivots_rooms = Pivot_Room::all();
    $pivots_slugs = Pivot_Slug::all();
    $pivots_types = Pivot_Type::all();
@endphp
<style>
    @media(max-width: 768px) {
        .table {
            display: none;
        }
    }
</style>
<div class="w-full overflow-x-auto bg-white rounded-xl shadow">
    <table class="table md:table min-w-full text-sm text-left text-gray-700">


        <!-- HEADER -->
        <thead class="bg-gray-100 text-xs uppercase text-gray-600 tracking-wider">
            <tr>
                <th class="px-4 py-3">
                    <div class="flex items-center justify-center">
                        <!-- Checkbox Icon -->
                        <input type="checkbox">
                    </div>
                </th>

                <th class="px-4 py-3">
                    {{-- <div class="flex items-center justify-between"> --}}
                    <span>SKU</span>
                    {{-- <div class="flex flex-col">
                            <svg class="w-3 h-3 text-gray-400" viewBox="0 0 16 16">
                                <polygon points="8,4 2,12 14,12" fill="none" stroke="gray" stroke-width="1" />
                            </svg>
                            <svg class="w-3 h-3 text-gray-400" viewBox="0 0 16 16">
                                <polygon points="8,11 2,4 14,4" fill="gray" stroke="gray" stroke-width="1" />
                            </svg>
                        </div> --}}
                    {{-- </div> --}}
                </th>

                <th class="px-4 py-3">IMAGE</th>
                <th class="px-4 py-3">QUANTITY</th>
                <th class="px-4 py-3">PRICE</th>
                <th class="px-4 py-3">STATUS</th>
                <th class="px-4 py-3 text-center">ACTION</th>
            </tr>
        </thead>

        <!-- BODY -->
        <tbody class="divide-y divide-gray-200">
            @if (!empty($products) && count($products) > 0)
                @foreach ($products as $product)
                    @php
                        $product_id = $product->product_id;
                        $decryptId = Crypt::decryptString($product_id);

                        $thumnailpath = 'product_list/' . $decryptId . '/' . 'thumbnail';
                        $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                            ->values()
                            ->first();
                        $thumbnailUrl = 'storage/' . $thumbnails;

                        $sku = Inventory::where('product_id', $product_id)->value('sku');
                        $decryptSKU = Crypt::decryptString($sku);

                        $status = Inventory::where('product_id', $product_id)->value('status');
                        $statusUpper = ucwords($status);

                        $price = Inventory::where('product_id', $product_id)->value('price');
                    @endphp

                    <tr class="hover:bg-gray-50 transition">

                        <!-- Checkbox -->
                        <td class="px-4 py-3">
                            <input type="checkbox" class="w-4 h-4 text-black border-gray-300 rounded focus:ring-black">
                        </td>

                        <!-- SKU -->
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $decryptSKU }}
                        </td>

                        <!-- Image -->
                        <td class="px-4 py-3">
                            @if ($thumbnails)
                                <img class="w-14 h-14 object-cover rounded-lg border"
                                    src="{{ asset('storage/' . $thumbnails) }}">
                            @else
                                <img class="w-14 h-14 object-cover rounded-lg border"
                                    src="{{ asset('images/default/noimage.png') }}">
                            @endif
                        </td>

                        <!-- Quantity -->
                        <td class="px-4 py-3">
                            <input type="number"
                                value="{{ Inventory::where('product_id', $product_id)->value('quantity') }}" readonly
                                class="w-20 px-2 py-1 border rounded-md bg-gray-50 text-center">
                        </td>

                        <!-- Price -->
                        <td class="px-4 py-3">
                            @if ($price >= 0.00000001)
                                <input type="number" value="{{ $price }}" readonly
                                    class="w-24 px-2 py-1 border rounded-md bg-gray-50 text-center">
                            @else
                                <input type="number" value="0.00" readonly
                                    class="w-24 px-2 py-1 border rounded-md bg-gray-50 text-center">
                            @endif
                        </td>

                        <!-- Status -->
                        <td class="px-4 py-3">
                            <span
                                class="px-2 py-1 text-xs font-semibold rounded-full
                                {{ $status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $statusUpper }}
                            </span>
                        </td>

                        <!-- Action -->
                        <td class="px-4 py-3 text-center">
                            <button
                                onclick="editInventory('{{ $product_id }}', '{{ $price }}', '{{ $thumbnails }}', '{{ $sku }}', '{{ $status }}', '{{ $decryptSKU }}')"
                                class="editBtn p-2 rounded-lg hover:bg-gray-200 transition">
                                <svg class="w-4 h-4 text-gray-600 hover:text-black" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10z" />
                                </svg>
                            </button>
                            <button
                                onclick="createDiscount('{{ $product_id }}', '{{ $price }}', '{{ $thumbnails }}', '{{ $sku }}', '{{ $status }}', '{{ $decryptSKU }}')"
                                class="editBtn p-2 rounded-lg hover:bg-gray-200 transition">
                                <svg width="20px" height="20px" viewBox="0 0 1024 1024" fill="#000000" class="icon"
                                    version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M361.45 1023.91c-14.34 0-28.682-5.454-39.586-16.358L16.458 702.148c-21.84-21.84-21.84-57.348-0.016-79.172l441.16-441.158c20.48-20.48 59.956-31.526 88.092-24.636l206.536 50.646c24.588 6.062 49.332 27.854 60.19 53.004a7.998 7.998 0 0 1-4.17 10.514c-4.032 1.75-8.78-0.11-10.514-4.17-8.716-20.2-29.932-39.024-49.318-43.804L541.88 172.726c-22.886-5.624-56.3 3.75-72.968 20.402L27.754 634.288c-7.516 7.514-11.638 17.542-11.638 28.26 0 10.732 4.138 20.762 11.654 28.292l305.404 305.404c15.592 15.576 40.976 15.576 56.566-0.016l441.126-441.142c16.67-16.668 25.994-50.098 20.386-72.984l-37.336-152.266a8 8 0 0 1 5.858-9.686 8.008 8.008 0 0 1 9.672 5.876l37.336 152.264c7.014 28.588-3.796 67.298-24.606 88.106L401.05 1007.552c-10.92 10.906-25.274 16.358-39.6 16.358z"
                                            fill=""></path>
                                        <path
                                            d="M663.934 423.986c-16.386 0-32.76-6.232-45.224-18.7-24.964-24.962-24.964-65.564-0.016-90.512 21.95-21.95 56.348-25.026 81.764-7.28a65.05 65.05 0 0 1 8.748 7.234 7.994 7.994 0 0 1 0.062 11.31c-3.11 3.138-8.17 3.186-11.308 0.078a48.916 48.916 0 0 0-6.61-5.468c-19.074-13.31-44.866-11.028-61.348 5.438-18.714 18.714-18.7 49.162 0.016 67.892 18.716 18.7 49.164 18.714 67.91-0.032 5.638-5.686 9.824-12.7 12.058-20.262 1.25-4.234 5.75-6.67 9.936-5.39a8 8 0 0 1 5.404 9.936c-2.982 10.092-8.542 19.418-16.074 27.01-12.496 12.498-28.916 18.746-45.318 18.746z"
                                            fill=""></path>
                                        <path
                                            d="M663.824 392.026c-8.466 0-16.464-3.312-22.494-9.342a31.76 31.76 0 0 1-9.376-22.666c0.016-17.636 14.374-31.978 31.994-31.978 4.42 0 7.998 3.578 7.998 7.998s-3.578 8-7.998 8c-8.81 0-15.98 7.17-15.996 15.996a15.768 15.768 0 0 0 4.686 11.326 15.768 15.768 0 0 0 11.248 4.67h0.078a15.952 15.952 0 0 0 11.874-5.326 8 8 0 0 1 11.902 10.684 31.922 31.922 0 0 1-23.728 10.638h-0.188z"
                                            fill=""></path>
                                        <path
                                            d="M663.95 368.03a8.002 8.002 0 0 1-7.81-6.31 8.024 8.024 0 0 1 6.138-9.514c281.864-60.692 345.6-302.204 345.6-344.116 0-4.42 3.578-8 8-8a7.994 7.994 0 0 1 7.998 8c0 43.914-66.064 296.844-358.222 359.752a8.1 8.1 0 0 1-1.704 0.188z"
                                            fill=""></path>
                                        <path
                                            d="M738.856 192.05a7.944 7.944 0 0 1-4.592-1.454 7.99 7.99 0 0 1-1.954-11.138C836.024 31.24 989.85 0.09 1015.908 0.09h0.016c4.42 0 7.998 3.578 7.998 8s-3.578 7.998-7.998 7.998h-0.016c-23.292 0-171.98 31.774-270.508 172.542a7.934 7.934 0 0 1-6.544 3.42zM312.1 607.95c-39.694-0.016-71.984-32.322-71.984-71.986 0-39.694 32.292-71.984 71.984-72 39.696 0.016 71.986 32.306 71.986 71.984s-32.292 71.986-71.986 72.002z m0-127.992c-30.868 0.016-55.988 25.136-55.988 56.004 0 30.854 25.122 55.974 55.988 55.99 30.87-0.016 55.99-25.136 55.99-56.006 0-30.866-25.122-55.972-55.99-55.988zM488.064 783.912c-39.696-0.016-71.986-32.322-71.986-71.984 0-39.696 32.292-71.986 71.986-72.002 39.696 0.016 71.984 32.306 71.984 72.002 0 39.662-32.288 71.968-71.984 71.984z m0-127.99c-30.87 0.016-55.988 25.136-55.988 56.006 0 30.854 25.12 55.972 55.988 55.988 30.868-0.016 55.988-25.134 55.988-55.988 0-30.87-25.12-55.99-55.988-56.006zM248.114 783.912a7.996 7.996 0 0 1-5.654-13.654l303.938-303.952a7.996 7.996 0 1 1 11.308 11.31L253.77 781.568a7.976 7.976 0 0 1-5.656 2.344z"
                                            fill=""></path>
                                    </g>
                                </svg>
                            </button>
                        </td>

                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-500">
                        NO PRODUCT YET
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>


{{-- MOBILE --}}
<div class="md:hidden space-y-4 mt-4">
    @if (!empty($products) && count($products) > 0)
        @foreach ($products as $product)
            @php
                $product_id = $product->product_id;
                $decryptId = Crypt::decryptString($product_id);

                $thumnailpath = 'product_list/' . $decryptId . '/' . 'thumbnail';
                $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                    ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                    ->values()
                    ->first();

                $inventory = Inventory::where('product_id', $product_id)->first();

                $decryptSKU = $inventory ? Crypt::decryptString($inventory->sku) : '';
                $statusUpper = $inventory ? ucwords($inventory->status) : '';
                $price = $inventory ? $inventory->price : 0;
                $quantity = $inventory ? $inventory->quantity : 0;
            @endphp

            <div class="bg-white rounded-xl shadow p-4 space-y-3">

                <!-- Top Row -->
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" class="w-4 h-4 text-black border-gray-300 rounded focus:ring-black">

                        @if ($thumbnails)
                            <img class="w-16 h-16 object-cover rounded-lg border"
                                src="{{ asset('storage/' . $thumbnails) }}">
                        @else
                            <img class="w-16 h-16 object-cover rounded-lg border"
                                src="{{ asset('images/default/noimage.png') }}">
                        @endif
                    </div>

                    <span
                        class="px-2 py-1 text-xs font-semibold rounded-full
                        {{ $statusUpper == 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $statusUpper }}
                    </span>
                </div>

                <!-- SKU -->
                <div class="text-sm font-semibold text-gray-900">
                    SKU: {{ $decryptSKU }}
                </div>

                <!-- Quantity + Price -->
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-gray-500 text-xs">Quantity</div>
                        <div class="font-medium">{{ $quantity }}</div>
                    </div>

                    <div>
                        <div class="text-gray-500 text-xs">Price</div>
                        <div class="font-medium">
                            ₱{{ number_format($price, 2) }}
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="pt-2">
                    <button
                        onclick="editInventory('{{ $product_id }}', '{{ $price }}', '{{ $thumbnails }}', '{{ $sku }}', '{{ $status }}', '{{ $decryptSKU }}')"
                        class="w-full mb-2 bg-gray-100 hover:bg-gray-200 text-sm font-medium py-2 rounded-lg transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10z" />
                        </svg>
                        Edit Product
                    </button>
                    <button
                        onclick="createDiscount('{{ $product_id }}', '{{ $price }}', '{{ $thumbnails }}', '{{ $sku }}', '{{ $status }}', '{{ $decryptSKU }}')"
                        class="w-full mb-2 bg-gray-100 hover:bg-gray-200 text-sm font-medium py-2 rounded-lg transition flex items-center justify-center gap-2">
                        <svg width="20px" height="20px" viewBox="0 0 1024 1024" fill="#000000" class="icon"
                            version="1.1" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M361.45 1023.91c-14.34 0-28.682-5.454-39.586-16.358L16.458 702.148c-21.84-21.84-21.84-57.348-0.016-79.172l441.16-441.158c20.48-20.48 59.956-31.526 88.092-24.636l206.536 50.646c24.588 6.062 49.332 27.854 60.19 53.004a7.998 7.998 0 0 1-4.17 10.514c-4.032 1.75-8.78-0.11-10.514-4.17-8.716-20.2-29.932-39.024-49.318-43.804L541.88 172.726c-22.886-5.624-56.3 3.75-72.968 20.402L27.754 634.288c-7.516 7.514-11.638 17.542-11.638 28.26 0 10.732 4.138 20.762 11.654 28.292l305.404 305.404c15.592 15.576 40.976 15.576 56.566-0.016l441.126-441.142c16.67-16.668 25.994-50.098 20.386-72.984l-37.336-152.266a8 8 0 0 1 5.858-9.686 8.008 8.008 0 0 1 9.672 5.876l37.336 152.264c7.014 28.588-3.796 67.298-24.606 88.106L401.05 1007.552c-10.92 10.906-25.274 16.358-39.6 16.358z"
                                    fill=""></path>
                                <path
                                    d="M663.934 423.986c-16.386 0-32.76-6.232-45.224-18.7-24.964-24.962-24.964-65.564-0.016-90.512 21.95-21.95 56.348-25.026 81.764-7.28a65.05 65.05 0 0 1 8.748 7.234 7.994 7.994 0 0 1 0.062 11.31c-3.11 3.138-8.17 3.186-11.308 0.078a48.916 48.916 0 0 0-6.61-5.468c-19.074-13.31-44.866-11.028-61.348 5.438-18.714 18.714-18.7 49.162 0.016 67.892 18.716 18.7 49.164 18.714 67.91-0.032 5.638-5.686 9.824-12.7 12.058-20.262 1.25-4.234 5.75-6.67 9.936-5.39a8 8 0 0 1 5.404 9.936c-2.982 10.092-8.542 19.418-16.074 27.01-12.496 12.498-28.916 18.746-45.318 18.746z"
                                    fill=""></path>
                                <path
                                    d="M663.824 392.026c-8.466 0-16.464-3.312-22.494-9.342a31.76 31.76 0 0 1-9.376-22.666c0.016-17.636 14.374-31.978 31.994-31.978 4.42 0 7.998 3.578 7.998 7.998s-3.578 8-7.998 8c-8.81 0-15.98 7.17-15.996 15.996a15.768 15.768 0 0 0 4.686 11.326 15.768 15.768 0 0 0 11.248 4.67h0.078a15.952 15.952 0 0 0 11.874-5.326 8 8 0 0 1 11.902 10.684 31.922 31.922 0 0 1-23.728 10.638h-0.188z"
                                    fill=""></path>
                                <path
                                    d="M663.95 368.03a8.002 8.002 0 0 1-7.81-6.31 8.024 8.024 0 0 1 6.138-9.514c281.864-60.692 345.6-302.204 345.6-344.116 0-4.42 3.578-8 8-8a7.994 7.994 0 0 1 7.998 8c0 43.914-66.064 296.844-358.222 359.752a8.1 8.1 0 0 1-1.704 0.188z"
                                    fill=""></path>
                                <path
                                    d="M738.856 192.05a7.944 7.944 0 0 1-4.592-1.454 7.99 7.99 0 0 1-1.954-11.138C836.024 31.24 989.85 0.09 1015.908 0.09h0.016c4.42 0 7.998 3.578 7.998 8s-3.578 7.998-7.998 7.998h-0.016c-23.292 0-171.98 31.774-270.508 172.542a7.934 7.934 0 0 1-6.544 3.42zM312.1 607.95c-39.694-0.016-71.984-32.322-71.984-71.986 0-39.694 32.292-71.984 71.984-72 39.696 0.016 71.986 32.306 71.986 71.984s-32.292 71.986-71.986 72.002z m0-127.992c-30.868 0.016-55.988 25.136-55.988 56.004 0 30.854 25.122 55.974 55.988 55.99 30.87-0.016 55.99-25.136 55.99-56.006 0-30.866-25.122-55.972-55.99-55.988zM488.064 783.912c-39.696-0.016-71.986-32.322-71.986-71.984 0-39.696 32.292-71.986 71.986-72.002 39.696 0.016 71.984 32.306 71.984 72.002 0 39.662-32.288 71.968-71.984 71.984z m0-127.99c-30.87 0.016-55.988 25.136-55.988 56.006 0 30.854 25.12 55.972 55.988 55.988 30.868-0.016 55.988-25.134 55.988-55.988 0-30.87-25.12-55.99-55.988-56.006zM248.114 783.912a7.996 7.996 0 0 1-5.654-13.654l303.938-303.952a7.996 7.996 0 1 1 11.308 11.31L253.77 781.568a7.976 7.976 0 0 1-5.656 2.344z"
                                    fill=""></path>
                            </g>
                        </svg>
                        Edit Product
                    </button>
                </div>

            </div>
        @endforeach
    @else
        <div class="text-center text-gray-500 py-10">
            NO PRODUCT YET
        </div>
    @endif
</div>
<script>
    function createDiscount(product_id, price, thumbnailUrl, sku, status, decryptSKU) {
        document.getElementById('discount-modal-item-id').value = product_id;
        document.getElementById('discount-original-price').value = price;
        document.getElementById('discount-sku-hidden').value = sku;
        document.getElementById('discount-decryptSKU').value = decryptSKU;

        const defaultThumbnail = "{{ asset('images/default/noimage.avif') }}";
        const preview = document.getElementById('discount-thumbnailPreview');

        if (thumbnailUrl) {
            preview.src = `storage/${thumbnailUrl}`;
            preview.classList.remove('hidden');
        } else {
            preview.src = defaultThumbnail;
            preview.classList.remove('hidden');
        }

        document.getElementById('createDiscount').classList.remove('hidden');
    }
</script>

<x-modal id="createDiscount" title="Create Discount" action="{{ route('inventory.discount') }}" primaryBtn="Submit"
    secondaryBtn="Cancel">
    <div class="space-y-4">
        <!-- Thumbnail -->
        <div>
            <img id="discount-thumbnailPreview" src="" alt="Thumbnail Preview"
                class="mt-2 w-full h-32 object-cover rounded-lg border border-gray-300">
        </div>

        <!-- SKU -->
        <div>
            <input type="hidden" name="sku" id="discount-sku-hidden"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
        </div>
        <div>
            <label for="discount-decryptSKU" class="block text-sm font-medium text-gray-700">SKU</label>
            <input type="text" name="decryptSKU" id="discount-decryptSKU" readonly
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
        </div>

        <!-- Product ID -->
        <div>
            <input type="hidden" name="product_id" id="discount-modal-item-id"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50"
                readonly>
        </div>

        <!-- Discount fields -->
        <div class="space-y-4">
            <div>
                <label for="discount-original-price" class="block text-sm font-medium text-gray-700">Original
                    Price</label>
                <input type="number" id="discount-original-price" readonly
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-100">
            </div>

            <div>
                <label for="discount-percentage" class="block text-sm font-medium text-gray-700">Discount (%)</label>
                <div class="relative">
                    <input type="text" name="discount" id="discount-percentage" min="0" max="100"
                        required step="0.01" oninput="if(this.value.length > 2) this.value = this.value.slice(0,2)"
                        class="block w-full px-3 py-2 pr-10 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
                    <span class="absolute inset-y-0 right-3 flex items-center text-gray-500">%</span>
                </div>
            </div>

            <div>
                <label for="discount-final-price" class="block text-sm font-medium text-gray-700">Final Price</label>
                <input type="number" name="total" id="discount-final-price" readonly step="0.01" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-100">
            </div>

            <div>
                <label for="discount-starts-at" class="block text-sm font-medium text-gray-700">Starts at</label>
                <input type="datetime-local" name="starts_at" id="discount-starts-at" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
            </div>

            <div>
                <label for="discount-ends-at" class="block text-sm font-medium text-gray-700">Ends at</label>
                <input type="datetime-local" name="ends_at" id="discount-ends-at" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
            </div>
        </div>
    </div>
</x-modal>


<script>
    function editInventory(product_id, price, thumbnailUrl, sku, status, decryptSKU) {
        document.getElementById('edit-modal-item-id').value = product_id;
        document.getElementById('edit-price').value = price;
        document.getElementById('edit-sku-hidden').value = sku;
        document.getElementById('edit-decryptSKU').value = decryptSKU;
        document.getElementById('edit-status').value = status;

        const defaultThumbnail = "{{ asset('images/default/noimage.avif') }}";
        const preview = document.getElementById('edit-thumbnailPreview');

        if (thumbnailUrl) {
            preview.src = `storage/${thumbnailUrl}`;
            preview.classList.remove('hidden');
        } else {
            preview.src = defaultThumbnail;
            preview.classList.remove('hidden');
        }

        document.getElementById('inventoryDetails').classList.remove('hidden');
    }
</script>

<x-modal id="inventoryDetails" title="Edit Inventory" action="{{ route('inventory.edit') }}" primaryBtn="Submit"
    secondaryBtn="Cancel">
    <div class="space-y-4">
        <!-- Thumbnail -->
        <div>
            <img id="edit-thumbnailPreview" src="" alt="Thumbnail Preview"
                class="mt-2 w-full h-32 object-cover rounded-lg border border-gray-300">
        </div>

        <!-- SKU -->
        <div>
            <input type="hidden" name="sku" id="edit-sku-hidden"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
        </div>
        <div>
            <label for="edit-decryptSKU" class="block text-sm font-medium text-gray-700">SKU</label>
            <input type="text" name="decryptSKU" id="edit-decryptSKU" readonly
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
        </div>

        <!-- Product ID -->
        <div>
            <input type="hidden" name="product_id" id="edit-modal-item-id"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50"
                readonly>
        </div>

        <!-- Price -->
        <div>
            <label for="edit-price" class="block text-sm font-medium text-gray-700">Price</label>
            <input type="number" name="price" id="edit-price" step="0.01" min="0"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
        </div>

        <!-- Status -->
        <div>
            <label for="edit-status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="edit-status"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ... bg-gray-50">
                <option value="pre-order">Pre-Order</option>
                <option value="in-stock">In-Stock</option>
                <option value="out-of-stock">Out-Of-Stock</option>
            </select>
        </div>
    </div>
</x-modal>
<script>
    document.addEventListener('input', e => {
        if (e.target.id !== 'discount-percentage') return;

        const orig = parseFloat(document.getElementById('discount-original-price')?.value) || 0;
        const disc = parseFloat(e.target.value) || 0;
        const final = orig * (1 - disc / 100);

        const finalEl = document.getElementById('discount-final-price');
        if (finalEl) finalEl.value = isNaN(final) ? '' : final.toFixed(2);
    });
    document.addEventListener("DOMContentLoaded", function() {
        const numberInputs = document.querySelectorAll(".number-only");

        numberInputs.forEach(input => {
            input.addEventListener("keypress", function(e) {
                if (!/[0-9]/.test(e.key)) {
                    e.preventDefault();
                }
            });
            input.addEventListener("input", function() {
                this.value = this.value.replace(/[^0-9]/g, "");
            });
        });
    });
</script>
