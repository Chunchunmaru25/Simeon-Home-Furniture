<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
    {
    protected $fillable = [ //test lang 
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

    public function orderDetails()
{
    return $this->hasMany(Order_Details::class, 'order_number', 'order_number');
}

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

}
