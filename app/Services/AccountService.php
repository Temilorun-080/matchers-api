<?php

namespace App\Services;

use App\DTOs\CreateAccountDTO;
use App\Models\Account;
use App\Traits\JsonResponseTrait;
use Illuminate\Support\Facades\Storage;

class AccountService
{
    use JsonResponseTrait;
    public static function createAccount(CreateAccountDTO $dto): Account
    {
        $passportPath = null;

        if ($dto->passport !== null) {
            $passportPath = $dto->passport->store('passports', 'public');
        }

        $account = Account::create([
            'firstname'    => $dto->firstname,
            'lastname'     => $dto->lastname,
            'email'        => $dto->email,
            'phonenumber'  => $dto->phone_number,
            'houseaddress' => $dto->house_address,
            'profession'   => $dto->profession,
            'gender'       => $dto->gender,
            'passport'     => $passportPath,
            
        ]);

        return $account;
    }
}