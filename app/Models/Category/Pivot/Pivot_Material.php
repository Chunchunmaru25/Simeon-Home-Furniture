<?php

namespace App\Models\Category\Pivot;

use Illuminate\Database\Eloquent\Model;

class Pivot_Material extends Model
{
     protected $table = 'pivots_materials';

    protected $fillable = [
        'id',
        'product_id',
        'materials_code',
        'additional_price',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
