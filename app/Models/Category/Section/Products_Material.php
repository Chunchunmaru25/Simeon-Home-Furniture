<?php

namespace App\Models\Category\Section;

use Illuminate\Database\Eloquent\Model;

class Products_Material extends Model
{
    protected $table = 'products_materials';
    protected $fillable = [
        'id',
        'name',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
