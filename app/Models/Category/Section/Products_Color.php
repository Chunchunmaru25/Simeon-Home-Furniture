<?php

namespace App\Models\Category\Section;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Products_Color extends Model
{
    use SoftDeletes;

    protected $table = 'products_colors';

    protected $fillable = [
        'id',
        'name',
        'hex_code',
        'image',
        'image_name',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
