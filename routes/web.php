<?php

//use App\Http\Controllers\Api\ProductController as ApiProductController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/products',ProductController::class);
//Route::apiResource('/apiproducts', ApiProductController::class);
