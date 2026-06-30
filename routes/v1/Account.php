<?php

use App\Http\Controllers\Api\V1\AccountController;
use Illuminate\Support\Facades\Route;

Route::controller(AccountController::class)->group(function(){
    Route::post('account','createAccount');
    Route::get('testing','testing');

});