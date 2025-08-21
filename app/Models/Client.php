<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'id',
        'client_id',
        'client_id_hash',
        'created_at',
        'updated_at',
    ];
}
