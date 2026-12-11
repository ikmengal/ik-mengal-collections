<?php

use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product:slug}', [ProductController::class, 'show']);

    Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:30,1');
    Route::get('/orders/{orderNumber}', [OrderController::class, 'show'])->middleware('throttle:30,1');

    // Authenticated API routes (Sanctum) - ready for mobile app integration
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', fn (\Illuminate\Http\Request $request) => $request->user());
    });
});
