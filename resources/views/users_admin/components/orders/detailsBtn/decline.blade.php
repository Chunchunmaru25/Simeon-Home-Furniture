<button type="button" id="declineOrder" class="btn dropdown-item change-status" data-id="{{ $order->id }}"
    data-order="{{ $order->order_number }}">
    Decline
</button>

<style>
    /* From Uiverse.io by gharsh11032000 */
    .form-container {
        position: fixed;
        top: 50%;
        left: 50%;
        /* use left, not right */
        transform: translate(-50%, -50%);
        /* this actually moves it to center */
        max-width: 400px;
        background-color: #fff;
        padding: 32px 24px;
        font-size: 14px;
        font-family: inherit;
        color: #212121;
        display: flex;
        flex-direction: column;
        gap: 20px;
        box-sizing: border-box;
        border-radius: 10px;
        box-shadow: 0px 0px 3px rgba(0, 0, 0, 0.084), 0px 2px 3px rgba(0, 0, 0, 0.168);
        z-index: 9999;
        /* ensure it’s on top */
    }

    .form-container button:active {
        scale: 0.95;
    }

    .form-container .logo-container {
        text-align: center;
        font-weight: 600;
        font-size: 18px;
    }

    .form-container .form {
        display: flex;
        flex-direction: column;
    }

    .form-container .form-group {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .form-container .form-group label {
        display: block;
        margin-bottom: 5px;
    }

    .form-container .form-group input {
        width: 100%;
        padding: 12px 16px;
        border-radius: 6px;
        font-family: inherit;
        border: 1px solid #ccc;
    }

    .form-container .form-group input::placeholder {
        opacity: 0.5;
    }

    .form-container .form-group input:focus {
        outline: none;
        border-color: #1778f2;
    }

    .form-container .form-submit-btn {
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: inherit;
        color: #fff;
        background-color: #212121;
        border: none;
        width: 100%;
        padding: 12px 16px;
        font-size: inherit;
        gap: 8px;
        margin: 12px 0;
        cursor: pointer;
        border-radius: 6px;
        box-shadow: 0px 0px 3px rgba(0, 0, 0, 0.084), 0px 2px 3px rgba(0, 0, 0, 0.168);
    }

    .form-container .form-submit-btn:hover {
        background-color: #313131;
    }

    .form-container .link {
        color: #1778f2;
        text-decoration: none;
    }

    .form-container .signup-link {
        align-self: center;
        font-weight: 500;
    }

    .form-container .signup-link .link {
        font-weight: 400;
    }

    .form-container .link:hover {
        text-decoration: underline;
    }

    .hidden {
        display: none;
    }
</style>
<div id="declineModal" class="hidden">
    <!-- From Uiverse.io by gharsh11032000 -->
    <div class="form-container">
        <div class="logo-container">
            Forgot Password
        </div>

        <form action="{{ route('a.declineOrder') }}" method="post">
            @csrf
            <div class="form-group">
                <input type="text" id="id" name="id">
                <input type="text" id="order" name="order">
                <label for="email">Reason for Declining</label>
                <input type="text" name="reason" id="reason" placeholder="Reason for declining"
                    class="form-control" required>
            </div>

            <button class="form-submit-btn" type="submit">Submit</button>
        </form>

    </div>
</div>

<script>
    const declineBtn = document.getElementById('declineOrder');
    const declineModal = document.getElementById('declineModal');
    const id = declineBtn.dataset.id;
    const order = declineBtn.dataset.order;

    declineBtn.addEventListener('click', () => {
        document.getElementById('id').value = id;
        document.getElementById('order').value = order;

        declineModal.classList.remove('hidden');
    });
</script>
{{-- <div id="declineModal" style="display: none">
    <div class="p-4 bg-red-100 rounded-lg z-40000000 fixed">
        <form action="{{ route('a.declineOrder', ['id' => $order->id, 'order_number' => $order->order_number]) }}"
            method="post">
            @csrf
            <span>Reason for Declining</span>
            <input type="text" name="reason" id="reason" placeholder="Reason for declining" class="form-control">
            <button type="submit" class="btn btn-danger">Submit</button>
        </form>
    </div>
</div> --}}
