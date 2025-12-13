<?php

namespace App\Models\Category\Pivot;

use Illuminate\Database\Eloquent\Model;

class Pivot_Room extends Model
{
     protected $table = 'pivots_rooms';

    protected $fillable = [
        'id',
        'product_id',
        'rooms_code',
        'additional_price',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
