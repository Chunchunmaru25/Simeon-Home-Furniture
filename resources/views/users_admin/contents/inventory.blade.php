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
                        class="w-full bg-gray-100 hover:bg-gray-200 text-sm font-medium py-2 rounded-lg transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                            <path
                                d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10z" />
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
    function editInventory(product_id, price, thumbnailUrl, sku, status, decryptSKU) {
        document.getElementById('modal-item-id').value = product_id;
        document.getElementById('price').value = price;
        document.getElementById('sku').value = sku;
        document.getElementById('status').value = status;
        document.getElementById('decryptSKU').value = decryptSKU;
        const defaultThumbnail = "{{ asset('images/default/noimage.avif') }}";
        const preview = document.getElementById('thumbnailPreview');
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
<x-modal id="inventoryDetails" title="Inventory" action="{{ route('inventory.edit') }}" primaryBtn="Submit"
    secondaryBtn="Cancel">
    <div class="space-y-4">
        <!-- Thumbnail  -->
        <div>
            <img id="thumbnailPreview" src="" alt="Thumbnail Preview"
                class="mt-2 w-full h-32 object-cover rounded-lg border border-gray-300">
        </div>

        <!-- SKU -->
        <div>
            <input type="hidden" name="sku" id="sku"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                       focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500
                       sm:text-sm bg-gray-50">
        </div>
        <div>
            <label for="sku" class="block text-sm font-medium text-gray-700">SKU</label>
            <input type="text" name="decryptSKU" id="decryptSKU"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                       focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500
                       sm:text-sm bg-gray-50"
                readonly>
        </div>

        <!-- Product ID -->
        <div>
            {{-- <label for="modal-item-id" class="block text-sm font-medium text-gray-700">Product ID</label> --}}
            <input type="hidden" name="product_id" id="modal-item-id"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                       focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500
                       sm:text-sm bg-gray-50"
                readonly>
        </div>

        <!-- Price -->
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
            <input type="number" name="price" id="price"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                       focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500
                       sm:text-sm bg-gray-50">
        </div>


        <!-- Status -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="status"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                       focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500
                       sm:text-sm bg-gray-50">
                <option value="pre-order">Pre-Order</option>
                <option value="in-stock">In-Stock</option>
                <option value="out-of-stock">Out-Of-Stock</option>
            </select>
            {{-- <input type="text" name="status" id="status"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                       focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500
                       sm:text-sm bg-gray-50"> --}}
        </div>
    </div>
</x-modal>
