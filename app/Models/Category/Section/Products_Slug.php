<?php

namespace App\Models\Category\Section;

use Illuminate\Database\Eloquent\Model;

class Products_Slug extends Model
{
    protected $table = 'products_slugs';
    protected $fillable = [
        'id',
        'name',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
