<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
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
    ];

}
