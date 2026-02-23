<button onclick="decline()" id="declineOrder" class="btn bg-red-500 hover:bg-red-800 rounded-pill px-4 change-status">
    Decline
</button>
<div id="declineModal" style="display: none">
    <div
        class="p-4 bg-red-100 rounded-lg z-40000000 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
        <form action="{{ route('a.declineOrder', ['id' => $order->id, 'order_number' => $order->order_number]) }}"
            method="post">
            @csrf
            <span>Reason for Declining</span>
            <input type="text" name="reason" id="reason" placeholder="Reason for declining" class="form-control">
            <button type="submit" class="btn btn-danger">Submit</button>
        </form>
    </div>
</div>
