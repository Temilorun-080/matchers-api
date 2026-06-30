<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

class CreateAccountDTO
{
    public function __construct(
        public string $firstname,
        public string $lastname,
        public string $email,
        public string $phonenumber,
        public string $houseaddress,
        public string $profession,
        public string $gender,
        public        $passport,
        
    ) {}

    public static function fromRequest(array $validated, ?string $firebase_uid = null): self
    {
        return new self(
            firstname:    $validated['firstname'],
            lastname:     $validated['lastname'],
            email:        $validated['email'],
            phonenumber:  $validated['phonenumber'],
            houseaddress: $validated['houseaddress'],
            profession:   $validated['profession'],
            gender:       $validated['gender'],
            passport:     $validated['passport'] ?? null,
            
        );
    }
}