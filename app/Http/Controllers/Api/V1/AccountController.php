<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\CreateAccountDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\CreateAccountRequest;
use App\Services\AccountService;
use App\Traits\JsonResponseTrait;
use Illuminate\Http\JsonResponse;

class AccountController extends Controller
{
    use JsonResponseTrait;

    public function createAccount(CreateAccountRequest $request): JsonResponse
    {
        $data = $request->validated();
        AccountService::createAccount($data);
        return $this->successResponse(message:"Account created successfully");

    }   

    public function testing():JsonResponse
    {
        return $this->successResponse(message:'Api is working');
    }

    // public function getAccount
}