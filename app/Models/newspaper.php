<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class newspaper extends Model
{
    protected $fillable = [
        'name',
        'email',
        'is_subscribe',
    ];
}
