<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class t_addproduct extends Model
{
    protected $fillable = [
        'id',
        'code',
        'name',
        'description',
        'price',
        'colors_code',
        'materials_code',
        'slugs_code',
        'types_code',
        'rooms_code',
        'created_at',
        'updated_at',
    ];
}
