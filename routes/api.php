<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CarBrandController;
use App\Http\Controllers\Api\CarModelController;
use App\Http\Controllers\Api\CarController;

Route::get('car-brands', [CarBrandController::class, 'index']);
Route::get('car-models', [CarModelController::class, 'index']);

Route::apiResource('cars', CarController::class);

Route::post('users', [UserController::class, 'store'])->name('.create');

//Route::group(['as' => 'user', 'prefix' => 'user'], function () {
//    Route::post('', [UserController::class, 'store'])->name('.create');
//});
