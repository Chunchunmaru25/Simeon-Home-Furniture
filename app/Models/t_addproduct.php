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
        'colors',
        'color_image',
        'color_image_path',
        'materials',
        'additional_price',
        'created_at',
        'updated_at',
    ];
}
