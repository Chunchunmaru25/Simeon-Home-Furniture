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


<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>
                    <svg class="checkbox" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor"
                            stroke-width="2" />
                        <path d="M7 12l3 3 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <svg class="checkbox" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <rect id="checkbox" x="3" y="3" width="18" height="18" rx="2"
                            stroke="currentColor" stroke-width="2" fill="black" />
                        <path d="M6 6l12 12M18 6l-12 12" stroke="white" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </th>
                <th>
                    <div class="table-content">
                        <div class="header-text">
                            SKU
                        </div>
                        <div class="filter-arrow">
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <polygon points="8,4 2,12 14,12" fill="none" stroke="gray" stroke-width="1" />
                            </svg>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <polygon points="8,11 2,4 14,4" fill="gray" stroke="gray" stroke-width="1" />
                            </svg>
                        </div>
                    </div>
                </th>
                <th>IMAGE</th>
                <th>QUANTITY</th>
                <th>PRICE</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            @if (!empty($products) && count($products) > 0)
                @foreach ($products as $product)
                    @php
                        $product_id = $product->product_id;
                        $decryptId = Crypt::decryptString($product_id);

                        $thumnailpath = 'product_list/' . $decryptId . '/' . 'thumbnail';
                        $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
                            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
                            ->values()
                            ->all();
                        $firstThumbnail = $thumbnails[0] ?? null;

                        $sku = Inventory::where('product_id', $product_id)->value('sku');
                        $decryptSKU = crypt::decryptString($sku);

                        $status = Inventory::where('product_id', $product_id)->value('status');
                        $statusUpper = ucwords($status);

                        $price = Inventory::where('product_id', $product_id)->value('price');
                    @endphp
                    <tr>
                        <td data-label="radio"><input class="checklist" type="checkbox"></td>
                        <td>{{ $decryptSKU }}</td>
                        <td data-label="images">
                            @if ($firstThumbnail)
                                <img class="table-image" src="{{ asset('storage/' . $firstThumbnail) }}" alt="">
                            @else
                                <img class="table-image" src="{{ asset('images/default/noimage.png') }}" alt="">
                            @endif
                        </td>
                        <td class="quantity" data-label="quantity"><input type="number"
                                value="{{ Inventory::where('product_id', $product_id)->value('quantity') }}" readonly>
                        </td>
                        <td class="quantity" data-label="quantity">
                            @if ($price >= 0.00000001)
                                <input type="number" value="{{ $price }}" readonly>
                            @else
                                <input type="number" value="0.00" readonly>
                            @endif
                        </td>
                        <td>{{ $statusUpper }}</td>


                        <td data-label="icon">
                            <svg class="action-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                <path
                                    d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5H9v-.5a.5.5 0 0 1 .5-.5H10v-.5a.5.5 0 0 1 .5-.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
                            </svg>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="11" class="text-center">NO PRODUCT YET</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

{{-- MOBILE --}}
<div class="mobile-offer-list">
    <div class="offer-card">
        <div class="offer-select">
            <svg class="checkbox" width="24" height="24" viewBox="0 0 24 24" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2" />
                <path d="M7 12l3 3 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <svg class="checkbox" width="24" height="24" viewBox="0 0 24 24" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <rect id="checkbox" x="3" y="3" width="18" height="18" rx="2" stroke="currentColor"
                    stroke-width="2" fill="black" />
                <path d="M6 6l12 12M18 6l-12 12" stroke="white" stroke-width="2" stroke-linecap="round" />
            </svg>
        </div>
        <div class="offer-sku">
            SKU: 4693691121
        </div>
        <div class="offer-header">
            <div class="offer-amount">$612,239</div>
            <span class="offer-status pending">Awaiting Response</span>
        </div>
        <div class="offer-row">
            <span>Offer Date</span>
            <span>3/29/2021</span>
        </div>

        <div class="offer-row">
            <span>Pre-Approved</span>
            <span>Yes</span>
        </div>

        <div class="offer-row">
            <span>Expiration Date</span>
            <span>4/2/2021</span>
        </div>
        <button type="button" class="offer-btn">
            <svg class="action-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                <path
                    d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5H9v-.5a.5.5 0 0 1 .5-.5H10v-.5a.5.5 0 0 1 .5-.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
            </svg>
        </button>
    </div>
</div>
