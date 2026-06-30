<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'account';

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'phonenumber',
        'houseaddress',
        'profession',
        'gender',
        'passport',
        
    ];

    
}
