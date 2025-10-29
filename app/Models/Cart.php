<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'id',
        'owner_id',
        'owner_id_hash',
        'created_at',
        'updated_at',
    ];
}
