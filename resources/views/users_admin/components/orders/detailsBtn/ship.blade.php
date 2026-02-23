<form action="{{ route('a.shipOrder', ['id' => $order->id, 'order_number' => $order->order_number]) }}" method="post">
    @csrf
    <button type="submit" id="shipOrder" class="btn bg-green-400 hover:bg-green-600 rounded-pill px-4 change-status"
        data-status="toship">
        Ship
    </button>
</form>
