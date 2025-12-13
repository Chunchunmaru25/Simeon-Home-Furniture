<?php

namespace App\Models\Category\Pivot;

use Illuminate\Database\Eloquent\Model;

class Pivot_Color extends Model
{
    protected $table = 'pivots_colors';

    protected $fillable = [
        'id',
        'product_id',
        'colors_code',
        'additional_price',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
