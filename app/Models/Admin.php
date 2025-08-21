<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = [
        'id',
        'admin_id',
        'admin_id_hash',
        'created_at',
        'updated_at',
    ];
}
