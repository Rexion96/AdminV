<?php

use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::post('/products', [ProductApiController::class, 'store']);
    Route::delete('/products/bulk-delete', [ProductApiController::class, 'bulkDelete']);
    Route::get('/products/{product}', [ProductApiController::class, 'show']);
    Route::delete('/products/{product}', [ProductApiController::class, 'destroy']);
});
