<link rel="stylesheet" href="{{ asset('css/products/productColor.css') }}">
@php
    use Illuminate\Support\Facades\Crypt;

    $Request_productId = request('product_id');
    $ColorName = request('colorName');

    $decryptId = Crypt::decryptString($Request_productId);
@endphp
<div class="main-wrapper">
    <div class="product-list-wrapper">
        @include('layouts\dashboard\all-products\product-list')
    </div>

    <div class="productColor-container">
        <div class="productColor-header">
            <h3>Product Details</h3>
            {{ $Request_productId }}
            {{ $ColorName }}
            {{ $decryptId }}
        </div>

        <div class="productColor-body">
            <p>This modal is active by default.</p>
        </div>
    </div>
</div>
