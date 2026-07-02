<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

class CreateAccountDTO
{
    public function __construct(
        public string $firstname,
        public string $lastname,
        public string $email,
        public string $phone_number,
        public string $house_address,
        public string $profession,
        public string $gender,
        public        $passport,
        
    ) {}


}