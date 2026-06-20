<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_232183 extends Model
{
    protected $table = 'user_232183';

    protected $fillable = [
        'fullname',
        'username',
        'email',
        'phone',
        'password',
        'birth_day',
        'birth_month',
        'birth_year',

        'otp',
        'otp_expired_at',
        'is_verified'
    ];
}