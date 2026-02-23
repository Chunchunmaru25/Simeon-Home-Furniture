<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetailsHistory extends Model
{
        protected $fillable = [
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
}
