<div class="ibox">
    <div class="ibox-title">Payment method</div>
    <div class="ibox-content">
        <div class="payment-header">
            <div>
                Payment Method: <span id="selected-method">None Selected</span>
                <input type="hidden" id="payment-method-input" name="paymentMethod">
            </div>

            <div class="view-methods-wrapper">
                <button type="button" id="view-methods-btn" onclick="toggleMethods()">
                    View Methods
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" class="arrow-icon">
                        <path d="M8 12l-6-6h12z" />
                    </svg>
                </button>
            </div>
        </div>
        <div id="methods-container" style="display: none;">
            <div class="panel-group" id="accordion">
                <div class="panel">
                    <div class="panel-heading">
                        <h5 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"><span><i
                                        class="fa fa-money text-success"></i></span> Cash On Delivery</a>
                        </h5>
                        <div class="method-option" onclick="setPendingMethod('Cash On Delivery')">
                            <i class="fa fa-money text-success"></i> Cash On Delivery - Pay upon delivery
                        </div>
                    </div>
                </div>
                <div class="panel">
                    <div class="panel-heading">
                        <h5 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo"><span><i
                                        class="fa fa-mobile text-success"></i></span> Payment Center /
                                E-Wallet</a>
                        </h5>
                    </div>
                    <div id="collapseTwo" class="panel-collapse collapse">
                        <div class="panel-body">
                            <div class="ewallet-options">
                                <div class="method-option" onclick="setPendingMethod('711')">
                                    <img style="width: 20px; height: 20px;"
                                        src="{{ asset('images/svg/7-eleven-logo-icon.svg') }}" alt=""> <span
                                        style="margin: 5px 10px 5px 10px">711
                                        - open 24/4</span>
                                </div>
                                <div class="method-option" onclick="setPendingMethod('Gcash')">
                                    <img style="width: 20px; height: 20px;" src="{{ asset('images/svg/gcash.svg') }}"
                                        alt=""> <span style="margin: 5px 10px 5px 10px">Gcash
                                        - open 24/4</span>
                                </div>
                                <div class="method-option" onclick="setPendingMethod('Maya')">
                                    <img style="width: 20px; height: 20px;" src="{{ asset('images/svg/maya.svg') }}"
                                        alt=""> <span style="margin: 5px 10px 5px 10px">Maya
                                        - open 24/4</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel">
                    <div class="panel-heading">
                        <i class="fa fa-cc-amex text-success"></i>
                        <i class="fa fa-cc-mastercard text-warning"></i>
                        <i class="fa fa-cc-discover text-danger"></i>
                        <h5 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Credit Card</a>
                        </h5>
                        <div class="method-option" onclick="setPendingMethod('Credit Card')">
                            <i class="fa fa-credit-card text-primary"></i> Credit Card - Enter card details below
                        </div>
                    </div>
                    {{-- <div id="collapseThree" class="panel-collapse collapse">
                        <div class="panel-body">
                            <form role="form" id="payment-form">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="form-group">
                                            <label>CARD NUMBER</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="Number"
                                                    placeholder="Valid Card Number" required>
                                                <span class="input-group-addon"><i class="fa fa-credit-card"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-7">
                                        <div class="form-group">
                                            <label>EXPIRATION DATE</label>
                                            <input type="text" class="form-control" name="Expiry"
                                                placeholder="MM / YY" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-5">
                                        <div class="form-group">
                                            <label>CV CODE</label>
                                            <input type="text" class="form-control" name="CVC" placeholder="CVC"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div class="form-group">
                                            <label>NAME OF CARD</label>
                                            <input type="text" class="form-control" name="nameCard"
                                                placeholder="NAME AND SURNAME">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <button class="btn btn-primary" type="submit">Make a payment!</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> --}}
                </div>
            </div>
            <button type="button" onclick="confirmMethod()">CONFIRM</button>
        </div>
    </div>
</div>

<style>
    .arrow-icon {
        transition: transform 0.3s ease;
    }
</style>

<script>
    let pendingMethod = '';

    function toggleMethods() {
        var container = document.getElementById('methods-container');
        var arrow = document.querySelector('.arrow-icon');
        if (container.style.display === 'none') {
            container.style.display = 'block';
            container.classList.add('show');
            arrow.style.transform = 'rotate(180deg)';
        } else {
            container.classList.remove('show');
            setTimeout(() => {
                container.style.display = 'none';
            }, 300);
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    function setPendingMethod(method) {
        pendingMethod = method;
        document.querySelectorAll('.method-option').forEach(el => el.classList.remove('selected'));
        event.target.closest('.method-option').classList.add('selected');
    }

    function confirmMethod() {
        if (pendingMethod) {
            document.getElementById('selected-method').innerText = pendingMethod;
            document.getElementById('payment-method-input').value = pendingMethod;
            // console.log('Current payment method:', pendingMethod);
            pendingMethod = '';
            toggleMethods();
        }
    }

    document.getElementById('payment-form').addEventListener('submit', function(event) {
        event.preventDefault();
        if (pendingMethod === 'Credit Card') {
            confirmMethod();
        }
    });

    document.addEventListener('submit', function(event) {
        const paymentMethod = document.getElementById('payment-method-input').value;
        if (!paymentMethod) {
            event.preventDefault();
            alert('Please select and confirm a payment method.');
        }
    });
</script>
