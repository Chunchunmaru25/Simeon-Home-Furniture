<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     protected $fillable = [
        'product_id',
        'name',
        'description',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function orders()
{
    return $this->hasMany(Order::class, 'product_id');
}

}
