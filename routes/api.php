<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\TransaksiApiController;

// Public
Route::post('/login', [AuthApiController::class, 'login']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',       [AuthApiController::class, 'logout']);
    Route::get('/products',      [ProductApiController::class, 'index']);
    Route::get('/products/{id}', [ProductApiController::class, 'show']);
    Route::post('/checkout',     [TransaksiApiController::class, 'store']);
    Route::get('/riwayat',       [TransaksiApiController::class, 'index']);
});