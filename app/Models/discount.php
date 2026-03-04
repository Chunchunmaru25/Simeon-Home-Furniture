<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class discount extends Model
{
     protected $fillable = [
        'id',
        'product_id',
        'discount_value',
        'created_at',
        'updated_at',
         'starts_at',
         'ends_at',
    ];
    protected $casts = [
         'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];
}
