<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Translation\FileLoader;

class Attendance extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'user_id_hash',
        'date',
        'time_in',
        'time_out',
        'created_at',
        'updated_at',
    ];
}
