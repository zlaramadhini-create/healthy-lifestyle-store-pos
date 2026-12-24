<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PosApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route REST API untuk Aplikasi Mobile (APK)
Route::get('/v1/products', [PosApiController::class, 'products']);
Route::get('/v1/categories', [PosApiController::class, 'categories']);