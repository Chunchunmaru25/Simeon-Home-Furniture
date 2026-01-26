<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserEvent extends Model
{
   use HasFactory;
    protected $fillable = [
        'user_id',
        'guest_user_id',
        'product_id',
        'visit_id',
        'action',
        'category',
        'weight',
        'migrated_from_guest',
        'created_at',
        'updated_at',
        'expires_at',
    ];
}
