<?php
$order_details = App\Models\Order_Details::where('order_number', $order->order_number)->get();
$groupedOrders = $order_details->groupBy('cart_number');
?>
<div class="space-y-6">
    @foreach ($groupedOrders as $cartNumber => $orders)
        @if ($orders->count() === 1)
            @php
                $order = $orders->first();
            @endphp
            <!-- Single -->
            <div class="bg-white shadow-md rounded-xl p-4 border border-gray-200">
                <p><span class="font-semibold">Product ID:</span> {{ $order->product_id }}</p>
                <p><span class="font-semibold">Quantity:</span> {{ $order->quantity ?? 1 }}</p>
                <p><span class="font-semibold">Width:</span> {{ $order->width }}</p>
                <p><span class="font-semibold">Length:</span> {{ $order->length }}</p>
                <p><span class="font-semibold">Height:</span> {{ $order->height }}</p>
                <p><span class="font-semibold">Base Color:</span> {{ $order->base_color }}</p>
            </div>
        @else
            <!-- Multiple -->
            <div class="bg-white shadow-md rounded-xl p-4 border border-gray-200">

                @php
                    $first = $orders->first();
                    $product_id = $first->product_id;

                    $product = \App\Models\Product::where('product_id', $product_id)->first();

                    if (!$product) {
                        $ModelFileUrl = null;
                    } else {
                        try {
                            $decryptId = Crypt::decryptString($product_id);
                        } catch (\Exception $e) {
                            $decryptId = null;
                        }

                        if ($decryptId) {
                            $Modelfolder = 'product_list/' . $decryptId . '/Model/';
                            $existModelFolder = Storage::disk('public')->exists($Modelfolder);

                            if ($existModelFolder) {
                                $ModelFile = collect(Storage::disk('public')->files($Modelfolder))->first(
                                    fn($file) => preg_match('/\.glb$/i', $file),
                                );

                                $ModelFileUrl = $ModelFile ? asset('storage/' . $ModelFile) : null;
                            } else {
                                $ModelFileUrl = null;
                            }
                        } else {
                            $ModelFileUrl = null;
                        }
                    }
                @endphp
                <h3 class="text-lg font-semibold mb-4">Cart #{{ $cartNumber }}
                    @php
                        $productId = App\Models\Order_Details::where('cart_number', $cartNumber)->first();
                    @endphp
                    <span>
                        @php
                            $pass = [
                                'width' => $first->width,
                                'length' => $first->length,
                                'height' => $first->height,
                                'materials' => [],
                            ];
                        @endphp
                        @foreach ($orders as $order)
                            @php
                                $pass['materials'][] = [
                                    'material_index' => $order->material_index,
                                    'base_color' => $order->base_color,
                                    'texture_path' => $order->texture_path,
                                    'metallic' => $order->metallic,
                                    'roughness' => $order->roughness,
                                ];
                            @endphp
                        @endforeach
                        <a href="{{ url()->route('orders.OrderModel', ['product_id' => $productId->product_id, 'cart_number' => $cartNumber]) . '?' . http_build_query($pass) }}"
                            class="bg-black p-4 rounded-md" target="_blank">VIEW
                            MODEL</a>
                    </span>
                </h3>
                <div class="mb-4 space-y-4">
                    <!-- Model Viewer -->
                    {{-- <div class="w-full max-w-3xl mx-auto">
                        @if ($ModelFileUrl)
                            <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
                            <model-viewer id="model-viewer" src="{{ $ModelFileUrl }}" alt="3D model" loading="eager" ar
                                ar-modes="webxr scene-viewer quick-look" ar-scale="fixed" ar-placement="floor"
                                camera-orbit="-30deg auto auto" max-camera-orbit="auto 100deg 20m" shadow-intensity="1"
                                shadow-softness="1" camera-controls touch-action="pan-y" interpolation-decay="200"
                                interaction-prompt="none"
                                class="w-full h-[100vh] sm:h-[100vh] md:h-[100vh] rounded-xl overflow-hidden border border-black"
                                style="resize: both">
                            </model-viewer>
                        @else
                            <p class="text-center text-gray-500">No 3D model available.</p>
                        @endif
                    </div> --}}

                    <!-- Product Details -->
                    <p><span class="font-semibold">Product ID:</span> {{ Crypt::decryptString($first->product_id) }}
                    </p>
                    <p><span class="font-semibold">Quantity:</span> {{ $first->quantity ?? 1 }}</p>
                    <p><span class="font-semibold">Width:</span> {{ $first->width }}</p>
                    <p><span class="font-semibold">Length:</span> {{ $first->length }}</p>
                    <p><span class="font-semibold">Height:</span> {{ $first->height }}</p>
                </div>


                @foreach ($orders as $order)
                    <div class="mb-2 p-2 bg-gray-50 border border-gray-100 rounded-md">
                        <p><span class="font-semibold">Material Index:</span> {{ $order->material_index }}</p>
                        <p><span class="font-semibold">Base Color:</span> {{ $order->base_color }}</p>
                        <p><span class="font-semibold">Texture:</span> {{ $order->texture_path }}</p>
                        <p><span class="font-semibold">Metallic:</span> {{ $order->metallic }}</p>
                        <p><span class="font-semibold">Roughness:</span> {{ $order->roughness }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach
</div>
