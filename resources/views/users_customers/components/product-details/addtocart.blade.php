<?php
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Inventory;

$productDetails = Inventory::where('product_id', $product_id)->first();
?>
<div class="purchase-controls buttons">
    <input type="number" value="1" name="quantity" id="purchaseQuantity" min="1">

    <button class="purchase-button cart-button" id="addtocart" type="button">
        <span class="add-to-cart">
            <img style="width: 30px" src="{{ asset('images/svg/add-cart-ecommerce-svgrepo-white.svg') }}">
        </span>
        <span class="added">added</span>
        <i class="fa fa-circle-thin"></i>
        <i class="fa fa-check"></i>
    </button>
</div>
<div id="purchase-modal" class="modal">
    <div class="modal-container">
        <form id="purchase-formNoAR" action="{{ route('cart.addToCartNoAR') }}" method="post"
            enctype="multipart/form-data">
            @csrf
            <div class="content-header">
                <span class="purchase-modalclose">&times;</span>
                <h2>Purchase Summary</h2>
            </div>
            <div class="modal-content">
                <div>
                    <input type="hidden" name="product_id" id="productId" value="{{ $product_id }}">
                </div>
                <div>
                    <label for="">Base Color</label>
                    <input type="color" name="preferredColor">
                </div>
                <div>
                    <label for="">Width (cm):</label>
                    <input type="text" name="width" value="{{ $productDetails->width }}">
                </div>
                <div>
                    <label for="">Length (cm):</label>
                    <input type="text" name="length" value="{{ $productDetails->length }}">
                </div>
                <div>
                    <label for="">Height (cm):</label>
                    <input type="text" name="height" value="{{ $productDetails->height }}">
                </div>
                <div>
                    <label for="">Quantity</label>
                    <input type="number" name="quantity" id="modalQuantity">
                </div>
                <div>
                    <label for="">Additional Information</label>
                    <textarea name="addinfo" id="" placeholder="Please Provide Additional Information"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="purchase-button cart-button track-behavior" data-action="add-to-cart"
                    data-product="{{ $product_id }}" id="cartBtn1" type="button" modal="modalyarn">
                    <span class="add-to-cart">
                        <img style="width: 30px" src="{{ asset('images/svg/add-cart-ecommerce-svgrepo-white.svg') }}">
                    </span>
                    <span class="added">added</span>
                    <i class="fa fa-circle-thin"></i>
                    <i class="fa fa-check"></i>
                </button>
            </div>
        </form>
    </div>
</div>
<script>
    document.querySelector('.purchase-modalclose').addEventListener('click', () => {
        document.getElementById('purchase-modal').style.display = "none";
    });

    const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};

    document.getElementById('addtocart').addEventListener('click', () => {
        if (!isLoggedIn) {
            const authmodal = document.getElementById("authModal");
            authmodal.style.display = "flex";
        } else {
            document.getElementById('purchase-modal').style.display = "block";
            document.getElementById('modalQuantity').value = document.getElementById('purchaseQuantity').value;
        }
    });

    const cartBtn1 = document.getElementById('cartBtn1');
    const form = document.getElementById('purchase-formNoAR');

    cartBtn1.addEventListener('click', () => {
        const formData = new FormData(form);

        fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                },
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        throw err;
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    cartBtn1.classList.add('clicked');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    alert(data.message || 'Something went wrong');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (error.errors) {
                    const messages = Object.values(error.errors).flat().join('\n');
                    alert('Validation errors:\n' + messages);
                } else {
                    alert(error.message || 'An unexpected error occurred.');
                }
            });
    });
</script>
