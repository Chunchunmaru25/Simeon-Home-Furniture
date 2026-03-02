<style>
    <style>

    /* Reset & base */
    .order-groups-wrapper {
        width: 100%;
        min-height: 100px;
        /* avoid collapse when empty */
        margin: 0 auto;
        padding: 1rem 0.875rem;
        /* comfortable on mobile */
        font-family: system-ui, -apple-system, BlinkMacOSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: #111827;
        box-sizing: border-box;
    }

    @media (min-width: 640px) {
        .order-groups-wrapper {
            padding: 1.5rem 1.25rem;
        }
    }

    @media (min-width: 1024px) {
        .order-groups-wrapper {
            padding: 2rem 1.75rem;
            max-width: 1150px;
            /* comfortable reading width on desktop */
        }
    }

    /* ── Card base ── */
    .order-card {
        width: 100%;
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: all 0.18s ease;
    }

    .order-card:hover {
        border-color: #d1d5db;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* ── Single cart ── */
    .order-card.single {
        padding: 1.25rem 1.375rem;
    }

    .order-card.single .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .order-card.single .detail-item:last-child {
        border-bottom: none;
    }

    .order-card.single .label {
        font-weight: 500;
        color: #4b5563;
        flex-shrink: 0;
        padding-right: 1rem;
    }

    .order-card.single .value {
        text-align: right;
        font-weight: 400;
        color: #111827;
        word-break: break-word;
    }

    /* ── Multiple carts ── */
    .order-card.multiple .card-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: 1.125rem 1.375rem;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
        color: #111827;
    }

    .view-model-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.6rem 1.25rem;
        font-size: 0.95rem;
        font-weight: 500;
        color: white;
        background: linear-gradient(to bottom right, #2563eb, #3b82f6);
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
        min-width: 120px;
        box-shadow: 0 1px 3px rgba(37, 99, 235, 0.2);
    }

    .view-model-btn:hover,
    .view-model-btn:focus-visible {
        background: linear-gradient(to bottom right, #1d4ed8, #2563eb);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .common-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1.25rem 2rem;
        padding: 1.25rem 1.375rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .common-details .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .common-details .label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
    }

    .common-details .value {
        font-size: 1rem;
        font-weight: 500;
        color: #111827;
    }

    /* Material blocks ── like mini accordions but always open */
    .material-block {
        padding: 1.125rem 1.375rem;
        border-bottom: 1px solid #f3f4f6;
        background: #fcfcfc;
        /* very light contrast */
    }

    .material-block:last-of-type {
        border-bottom: none;
    }

    .material-block .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding: 0.6rem 0;
        font-size: 0.95rem;
    }

    .material-block .label {
        color: #4b5563;
        font-weight: 500;
        min-width: 110px;
        flex-shrink: 0;
    }

    .material-block .value {
        color: #374151;
        text-align: right;
        flex-grow: 1;
    }

    /* ── Mobile-first adjustments ── */
    @media (max-width: 640px) {

        .order-card.single .detail-item,
        .material-block .detail-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.4rem;
            padding: 0.8rem 0;
        }

        .order-card.single .value,
        .material-block .value {
            text-align: left;
        }

        .card-header {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .view-model-btn {
            width: 100%;
            padding: 0.75rem;
        }

        .common-details {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
    }

    @media (max-width: 480px) {
        .order-groups-wrapper {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        .order-card {
            border-radius: 10px;
        }

        .card-header h3 {
            font-size: 1.125rem;
        }
    }
</style>
</style>
<?php
// $order_details = App\Models\Order_Details::where('order_number', $order->order_number)->get();
// $groupedOrders = $order_details->groupBy('cart_number');

$user = Auth::user() ?? null;
?>
<div class="order-groups-wrapper">

    @foreach ($groupedOrders as $cartNumber => $orders)
        @if ($orders->count() === 1)
            @php
                $order = $orders->first();
                $Information = App\Models\Carts_Information::where('cart_number', $order->cart_number)->first();
            @endphp

            <!-- Single item -->
            <div class="order-card single">
                <div class="detail-item">
                    <span class="label">Cart #:</span>
                    <span class="value">{{ $order->cart_number }}</span>
                </div>
                <div class="detail-item">
                    <span class="label">Quantity:</span>
                    <span class="value">{{ $order->quantity ?? 1 }}</span>
                </div>
                <div class="detail-item">
                    <span class="label">Width:</span>
                    <span class="value">{{ $order->width }}</span>
                </div>
                <div class="detail-item">
                    <span class="label">Length:</span>
                    <span class="value">{{ $order->length }}</span>
                </div>
                <div class="detail-item">
                    <span class="label">Height:</span>
                    <span class="value">{{ $order->height }}</span>
                </div>
                <div class="detail-item">
                    <span class="label">Base Color:</span>
                    <span class="value">{{ $order->base_color }}</span>
                </div>
                <div class="detail-item">
                    <span class="label">Additional Info:</span>
                    <span class="value">{{ $Information->additional_information ?? '—' }}</span>
                </div>
            </div>
        @else
            <!-- Multiple items -->
            <div class="order-card multiple">

                <div class="card-header">
                    <h3>Cart #{{ $cartNumber }}</h3>
                    @php
                        $first = $orders->first();

                        $productId = $first;

                        $Information = App\Models\Carts_Information::where('cart_number', $cartNumber)->first();
                        $pass = [
                            'width' => $first->width,
                            'length' => $first->length,
                            'height' => $first->height,
                            'materials' => [],
                        ];
                        foreach ($orders as $order) {
                            $pass['materials'][] = [
                                'material_index' => $order->material_index,
                                'base_color' => $order->base_color,
                                'texture_path' => $order->texture_path,
                                'metallic' => $order->metallic,
                                'roughness' => $order->roughness,
                            ];
                        }
                        // $Information = App\Models\Carts_Information::where('cart_number', $order->cart_number)->first();
                    @endphp
                    <a href="{{ route('MyAccount.ViewModel', ['product_id' => $productId->product_id, 'cart_number' => $cartNumber]) . '?' . http_build_query($pass) }}"
                        class="view-model-btn" target="_blank">VIEW MODEL</a>
                </div>

                <div class="common-details">
                    <div class="detail-item">
                        <span class="label">Quantity:</span>
                        <span class="value">{{ $first->quantity ?? 1 }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Width:</span>
                        <span class="value">{{ $first->width }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Length:</span>
                        <span class="value">{{ $first->length }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Height:</span>
                        <span class="value">{{ $first->height }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Additional Info:</span>
                        <span class="value">{{ $Information->additional_information ?: '—' }}</span>
                    </div>
                </div>

                @foreach ($orders as $order)
                    <div class="material-block">
                        <div class="detail-item">
                            <span class="label">Material Index:</span>
                            <span class="value">{{ $order->material_index }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Base Color:</span>
                            <span class="value">{{ $order->base_color }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Texture:</span>
                            <span class="value">{{ $order->texture_path ?: '—' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Metallic:</span>
                            <span class="value">{{ $order->metallic }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Roughness:</span>
                            <span class="value">{{ $order->roughness }}</span>
                        </div>
                    </div>
                @endforeach

            </div>
        @endif
    @endforeach

</div>
