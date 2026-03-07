<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomVerifyEmail;
use Illuminate\Database\Eloquent\Model; // Eloquent base
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Auth\MustVerifyEmail;
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'id',
        'user_id',
        'user_id_hash',
        'firstname',
        'firstname_hash',
        'middlename',
        'middlename_hash',
        'lastname',
        'lastname_hash',
        'role',
        'email',
        'email_enc',
        'password',
        'profile_image',
        'image_name',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail());
    }
    public function getUserIDAttribute($value)
    {
        return Crypt::decryptString($value);
    }
    public function getFirstnameAttribute($value)
    {
        return Crypt::decryptString($value);
    }

    public function getMiddlenameAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    public function getLastnameAttribute($value)
    {
        return Crypt::decryptString($value);
    }

    public function getEmailEncAttribute($value)
    {
        return Crypt::decryptString($value);
    }
    public function orders()
{
    return $this->hasMany(Order::class, 'user_id');
}

}
// FOR SEARCH USE THE HASH

// $search = 'borikat';
// $results = User::where('firstname_hash', hash('sha256', strtolower($search)))->get();


// FOR DISPLAY USE THE NORMAL. 

// THIS DISPLAT THE DECRYPTED TEXT
// {{ $user->firstname }} {{ $user->middlename }} {{ $user->lastname }}

// THIS DISPLAY THE ENCRYPTED TEXT
// echo $user->getRawOriginal('firstname'); 

