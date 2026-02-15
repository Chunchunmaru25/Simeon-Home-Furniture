<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryAddress extends Model
{
    protected $fillable = [
        'user_id',
        'firstname',
        'lastname',
        'phone',
        'email',
        'region',
        'province',
        'municipality',
        'barangay',
        'postal',
        'address',
        'default',
    ];
}
