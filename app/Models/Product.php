<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'product_id'; //test lang 
    public $incrementing = false;        
    protected $keyType = 'string';       
    public $timestamps = true;          
     protected $fillable = [
        'product_id',
        'name',
        'description',
        'additional_information',
        'HasModel',
        'display',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function orderDetails()
    {
        return $this->hasMany(Order_Details::class, 'product_id', 'product_id');
    }
}
