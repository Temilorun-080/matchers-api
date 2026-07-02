<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'accounts';

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'phone_number',
        'house_address',
        'profession',
        'gender',
        'passport',
        
    ];

    
}
