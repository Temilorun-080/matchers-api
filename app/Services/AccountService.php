<?php

namespace App\Services;

use App\Models\Account;
use Illuminate\Support\Facades\Storage;

class AccountService
{
    public static function createAccount(array $data): Bool
    {
      
        Account::create($data);
        return true;
    }
}