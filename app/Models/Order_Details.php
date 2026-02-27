<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\t_addproduct;

class Order_Details extends Model
{
    protected $fillable = [ //test lang 
        'user_id',
        'product_id',
        'cart_number',
        'order_number',
        'material_index',
        'base_color',
        'texture_path',
        'metallic',
        'roughness',
        'width',
        'height',
        'length',
        'quantity'
    ];

    public function product()
{
    return $this->belongsTo(t_addproduct::class, 'product_id', 'id');
}

    public function order()
{
    return $this->belongsTo(Order::class, 'order_number', 'order_number');
}
}
