<?php
//use App\Http\Controllers\Api\ProductController as ApiProductController;

use App\Http\Controllers\Api\ProductController; 
use Illuminate\Support\Facades\Route;



//Route::apiResource('/apiproducts', ApiProductController::class);
Route::apiResource('apiproducts', ProductController::class);