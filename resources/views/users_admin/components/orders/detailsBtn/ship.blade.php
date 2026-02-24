<form action="{{ route('a.shipOrder', ['id' => $order->id, 'order_number' => $order->order_number]) }}" method="post">
    @csrf
    <button type="submit" id="shipOrder" class="dropdown-item change-status" data-status="toship">
        Ship
    </button>
</form>
