<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdersHistory extends Model
{
       protected $fillable = [
        'user_id',
        'firstname',
        'lastname',
        'fullPhone',
        'email',
        'region',
        'city',
        'municipality',
        'barangay',
        'postal',
        'address',
        'OrderNotes',
        'paymentMethod',
        'subtotal',
        'additionalCost',
        'totalBill',
        'order_number',
        'cart_number',
        'status',
        'PaymentStatus',
        'cart_number',
        'updated_by',
        'reason',
        'orderStatus',
    ];

     public function orderDetailsHistory()
{
    return $this->hasMany(OrderDetailsHistory::class, 'order_number', 'order_number');
}
}
