<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
    'user_id',
    'product_id', 
    'cart_number',
    'material_index',
    'base_color',
    'texture_path',
    'metallic',
    'roughness',
    'width',
    'height',
    'length',
    'quantity',
    'additional_information',
    ];

}
