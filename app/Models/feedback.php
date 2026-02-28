<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class feedback extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'comment',
        'updated_by',
        'is_edited',
        'admin_reply',
        'like',
        'dislike',
    ];
};
