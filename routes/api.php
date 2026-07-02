<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Runner\Filter\IncludeNameFilterIterator;

Route::prefix('v1')->group(function () {
     Route::prefix('account')->group(function(){
         include base_path('routes/v1/Account.php');

     });
});
    

