<?php

namespace App\Models\Category\Pivot;

use Illuminate\Database\Eloquent\Model;

class Pivot_Slug extends Model
{
     protected $table = 'pivots_slugs';

    protected $fillable = [
        'id',
        'product_id',
        'slugs_code',
        'additional_price',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
