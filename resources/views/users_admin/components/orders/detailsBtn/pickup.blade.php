<form action="{{ route('a.pickupOrder', ['id' => $order->id, 'order_number' => $order->order_number]) }}" method="post">
    @csrf
    <button type="submit" id="pickupOrder" class="dropdown-item change-status" data-status="toreceive">
        Picked Up
    </button>
</form>
