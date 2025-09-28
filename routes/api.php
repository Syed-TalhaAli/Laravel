<?php

use App\Http\Controllers\ProductResponseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [UsersController::class, 'register']);
    Route::post('/login', [UsersController::class, 'login']);
});

Route::middleware(['auth:api'])->group(function () {
    Route::post('/logout', [UsersController::class, 'logout']);
    Route::get('/dashboard', [UsersController::class, 'dashboard']);
    Route::post("/cart/add", [ProductResponseController::class, "addToCart"]);
});

Route::get('/products', [ProductResponseController::class, 'index']);
