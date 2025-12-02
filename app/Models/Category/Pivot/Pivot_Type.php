<?php

namespace App\Models\Category\Pivot;

use Illuminate\Database\Eloquent\Model;

class Pivot_Type extends Model
{
     protected $table = 'pivots_types';

    protected $fillable = [
        'id',
        'product_id',
        'types_code',
        'additional_price',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
