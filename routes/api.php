<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CarBrandController;
use App\Http\Controllers\Api\CarModelController;
use App\Http\Controllers\Api\CarController;

Route::get('car-brands', [CarBrandController::class, 'index']);
Route::get('car-models', [CarModelController::class, 'index']);

Route::apiResource('cars', CarController::class);
