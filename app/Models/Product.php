<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'product_id'; 
    public $incrementing = false;        
    protected $keyType = 'string';       
    public $timestamps = true;          
     protected $fillable = [
        'product_id',
        'name',
        'description',
        'HasModel',
        'display',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function orders()
{
    return $this->hasMany(Order::class, 'product_id');
}

}
