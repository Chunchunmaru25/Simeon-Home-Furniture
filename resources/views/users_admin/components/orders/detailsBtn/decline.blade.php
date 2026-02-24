<button type="button" id="declineOrder" class="btn dropdown-item change-status">
    Decline
</button>
<div id="declineModal" style="display: none">
    <div class="p-4 bg-red-100 rounded-lg z-40000000 fixed">
        <form action="{{ route('a.declineOrder', ['id' => $order->id, 'order_number' => $order->order_number]) }}"
            method="post">
            @csrf
            <span>Reason for Declining</span>
            <input type="text" name="reason" id="reason" placeholder="Reason for declining" class="form-control">
            <button type="submit" class="btn btn-danger">Submit</button>
        </form>
    </div>
</div>
<script>
    const declineBtn = document.getElementById('declineOrder');
    const declineModal = document.getElementById('declineModal');

    declineBtn.addEventListener('click', () => {
        declineModal.style.display = 'block';
    });
</script>
