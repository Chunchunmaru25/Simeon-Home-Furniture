<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    //
    protected $fillable = [
        'id',
        'product_id',
        'sku',
        'quantity',
        'price',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
