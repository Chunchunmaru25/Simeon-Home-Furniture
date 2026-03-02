<?php
$product_id = request('product_id');
$ColorName = request('ColorName');

$products = \App\Models\Product::where('product_id', $product_id)->first();
if (!$products) {
    dd('no products exist', $products);
}
try {
    $decryptId = Crypt::decryptString($product_id);
} catch (\Exception $e) {
    dd('Invalid product ID', $product_id);
}

$hotspotsJsonPath = public_path('data/hotspot/hotspot.json');
$hotspots = [];
if (File::exists($hotspotsJsonPath)) {
    $allHotspots = json_decode(File::get($hotspotsJsonPath), true) ?? [];
    $hotspots = array_filter($allHotspots, fn($h) => $h['product_id'] === $product_id);
}
?>
<style>
    .hotspot {
        display: block;
        width: 20px;
        height: 20px;
        border-radius: 10px;
        border: none;
        background-color: blue;
        box-sizing: border-box;
        pointer-events: none;
    }

    .hotspot[slot="hotspot-hand"] {
        --min-hotspot-opacity: 0;
        background-color: red;
    }

    .hotspot[slot="hotspot-foot"]:not([data-visible]) {
        background-color: transparent;
        border: 3px solid blue;
    }

    .annotation {
        background-color: #888888;
        position: absolute;
        transform: translate(10px, 10px);
        border-radius: 10px;
        padding: 10px;
    }
</style>
<model-viewer id="dimension-demo" loading="eager" ar ar-modes="webxr scene-viewer quick-look" ar-scale="fixed"
    camera-orbit="-30deg auto auto" max-camera-orbit="auto 100deg 20m" shadow-intensity="1" shadow-softness="1"
    camera-controls touch-action="pan-y" interpolation-decay="200" interaction-prompt="none"
    src="{{ asset($ModelFileUrl) }}" ar-placement="floor" alt="A 3D model">
    <button class="track-behavior" data-product="{{ $product_id }}" data-action="ar_try_on" slot="ar-button"
        id="ar-button" style="background-image: url('{{ asset('images/gif/eye.gif') }}');">
        View in your space
    </button>

    @foreach ($hotspots as $hotspot)
        <button id="hostspotDisplay" class="hotspot" slot="hotspot-{{ $hotspot['label'] }}"
            data-position="{{ $hotspot['x'] }} {{ $hotspot['y'] }} {{ $hotspot['z'] }}" data-normal="0 0 1">
            <div class="annotation">{{ $hotspot['label'] }}</div>
        </button>
    @endforeach

    <button slot="hotspot-dot+X-Y+Z" class="dot" data-position="1 -1 1" data-normal="1 0 0"></button>
    <button slot="hotspot-dim+X-Y" class="dim" data-position="1 -1 0" data-normal="1 0 0"></button>
    <button slot="hotspot-dot+X-Y-Z" class="dot" data-position="1 -1 -1" data-normal="1 0 0"></button>
    <button slot="hotspot-dim+X-Z" class="dim" data-position="1 0 -1" data-normal="1 0 0"></button>
    <button slot="hotspot-dot+X+Y-Z" class="dot" data-position="1 1 -1" data-normal="0 1 0"></button>
    <button slot="hotspot-dim+Y-Z" class="dim" data-position="0 -1 -1" data-normal="0 1 0"></button>
    <button slot="hotspot-dot-X+Y-Z" class="dot" data-position="-1 1 -1" data-normal="0 1 0"></button>
    <button slot="hotspot-dim-X-Z" class="dim" data-position="-1 0 -1" data-normal="-1 0 0"></button>
    <button slot="hotspot-dot-X-Y-Z" class="dot" data-position="-1 -1 -1" data-normal="-1 0 0"></button>
    <button slot="hotspot-dim-X-Y" class="dim" data-position="-1 -1 0" data-normal="-1 0 0"></button>
    <button slot="hotspot-dot-X-Y+Z" class="dot" data-position="-1 -1 1" data-normal="-1 0 0"></button>
    <svg id="dimLines" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" class="dimensionLineContainer">
        <line class="dimensionLine"></line>
        <line class="dimensionLine"></line>
        <line class="dimensionLine"></line>
        <line class="dimensionLine"></line>
        <line class="dimensionLine"></line>
    </svg>
</model-viewer>
