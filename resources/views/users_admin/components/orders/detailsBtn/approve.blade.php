<form action="{{ route('a.approveOrder', ['id' => $order->id, 'order_number' => $order->order_number]) }}" method="post">
    @csrf
    <button type="submit" id="approveOrder" class="dropdown-item change-status" data-status="toprocess">
        Approve
    </button>
</form>
