<form action="{{ route('a.pickupOrder', ['id' => $order->id, 'order_number' => $order->order_number]) }}" method="post">
    @csrf
    <button type="submit" id="pickupOrder" class="btn bg-blue-400 hover:bg-blue-600 rounded-pill px-4 change-status"
        data-status="toreceive">
        Picked Up
    </button>
</form>
