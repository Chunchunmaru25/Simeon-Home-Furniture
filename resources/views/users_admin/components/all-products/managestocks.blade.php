<div class="price-grid">
    <div class="input-group prefix">
        <h6 class="title">QUANTITY <span class="required-inputs" style="color: red">*</span></h6>
        <div class="input-wrapper">
            <input type="text" id="quantityInput" class="number-only" placeholder="0" name="quantityInput" required>
        </div>
    </div>

    <div class="input-group prefix">
        <h6 class="title">STATUS <span class="required-inputs" style="color: red">*</span></h6>
        <div class="input-wrapper">
            <select name="statusInput" id="" required>
                <option class="option" value="pre-order">pre order</option>
                <option class="option" value="in-stock">in stock</option>
                <option class="option" value="out-of-stock">out of stock</option>
            </select>
        </div>
    </div>
</div>
<div class="price-grid">

    <div class="input-group prefix">
        <h6 class="title">PRICE <span class="required-inputs" style="color: red">*</span></h6>
        <div class="input-wrapper">
            <span class="sign">₱</span>
            <input type="text" id="priceInput" class="number-only" placeholder="0" name="priceInput" required>
        </div>
    </div>

    <div class="input-group prefix">
        <h6 class="title">TOTAL</h6>
        <div class="input-wrapper">
            <span class="sign">₱</span>
            <input type="text" id="totalInput" class="number-only" placeholder="0" name="totalInput" readonly>
        </div>
    </div>

</div>
<!-- From Uiverse.io by PriyanshuGupta28 -->
<div class="checkbox-wrapper">
    <input onclick="checkInput()" id="terms-checkbox-37" name="checkbox" type="checkbox">
    <label class="terms-label" for="terms-checkbox-37">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 200 200" class="checkbox-svg">
            <mask fill="white" id="path-1-inside-1_476_5-37">
                <rect height="200" width="200"></rect>
            </mask>
            <rect mask="url(#path-1-inside-1_476_5-37)" stroke-width="40" class="checkbox-box" height="200"
                width="200"></rect>
            <path stroke-width="15" d="M52 111.018L76.9867 136L149 64" class="checkbox-tick"></path>
        </svg>
        <span class="label-text">Discount</span>
    </label>
</div>
<div class="discount_grid hidden">
    <div class="price-grid">
        <div class="input-group suffix">
            <h6 class="title">DISCOUNT</h6>
            <div class="input-wrapper">
                <input type="text" id="discountInput" class="number-only" placeholder="optional"
                    name="discountInput">
                <span class="sign">%</span>
            </div>
        </div>
    </div>
    <div class="price-grid">
        <div class="input-group suffix">
            <h6 class="title">STARTS_AT</h6>
            <div class="input-wrapper datetime">
                <input type="datetime-local" id="startsInput" placeholder="optional" name="startsInput">
                <span class="sign"></span>
            </div>
        </div>
    </div>
    <div class="price-grid">
        <div class="input-group suffix">
            <h6 class="title">ENDS_AT</h6>
            <div class="input-wrapper">
                <input type="datetime-local" id="endsInput" placeholder="optional" name="endsInput">
                <span class="sign"></span>
            </div>
        </div>
    </div>
</div>

<div class="sku">
    <h6 class="title">STOCK KEEPING UNIT</h6>
    <input type="text" id="skuInput" name="GeneratedSKU" value="" readonly required>
    <span class="right-icon" id="generateSKUBtn" style="cursor:pointer;">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
            <path
                d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
        </svg>
    </span>
</div>

<div class="price-grid">

    <div class="input-group suffix">
        <h6 class="title">LENGTH</h6>
        <div class="input-wrapper">
            <input type="text" id="discountInput" class="number-only" name="lengthInput" required>
            <span class="sign">cm</span>
        </div>
    </div>

    <div class="input-group suffix">
        <h6 class="title">WIDTH</h6>
        <div class="input-wrapper">
            <input type="text" id="discountInput" class="number-only" name="widthInput" required>
            <span class="sign">cm</span>
        </div>
    </div>

    <div class="input-group suffix">
        <h6 class="title">HEIGHT</h6>
        <div class="input-wrapper">
            <input type="text" id="discountInput" class="number-only" name="heightInput" required>
            <span class="sign">cm</span>
        </div>
    </div>
</div>

<div class="input price-dimension">
    <div class="addPrice">
        <h6 class="title">ADDITIONAL PRICE (DIMENSION)</h6>
        <span class="currency">₱</span>
        <input type="text" class="number-only" name="additionalPrice" required>
    </div>

    <div class="separator">/</div>

    <div class="perMeasurement">
        <input type="text" class="number-only" name="perInch" required>
        <span class="unit">Inch</span>
    </div>
</div>

<script>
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
<script>
    function checkInput() {
        const input = document.getElementById('terms-checkbox-37');
        const discount = document.querySelector('.discount_grid');
        if (input.checked) {
            discount.classList.remove('hidden');
        } else {
            discount.classList.add('hidden');
        }
    }
</script>
