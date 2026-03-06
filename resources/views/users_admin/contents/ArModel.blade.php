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
$Modelfolder = 'product_list/' . $decryptId . '/Model/';
$existModelFolder = Storage::disk('public')->exists($Modelfolder);
if (!$existModelFolder) {
    dd('Model Folder does not exist', $Modelfolder);
}
$ModelFile = collect(Storage::disk('public')->files($Modelfolder))
    ->filter(fn($file) => preg_match('/\.(glb)$/i', $file))
    ->first();

$ModelFileUrl = asset('storage/' . $ModelFile);

$productDetails = \App\Models\Product::where('product_id', $product_id)->first();
$HasModel = true;
if ($productDetails->HasModel <= 0 || $productDetails->HasModel === null) {
    $HasModel = false;
} else {
    $HasModel = true;
}
?>
<link rel="stylesheet" href="{{ asset('css/ARModel.css') }}">
        <h1 class="flex items-center gap-3 text-2xl font-bold">
            <button onclick="window.history.back()" 
                class="flex items-center justify-center hover:bg-gray-100 transition">
                <i class="bi bi-arrow-left"></i>
            </button>
        </h1>
@if ($HasModel)
    <a href="{{ route('products.ArModelUpdate', ['product_id' => $product_id]) }}">Upload New Model</a>
    @include('users_customers\contents\model-view')
@else
    @include('users_admin\components\ar-model\uploadModel')
@endif
