<?php

use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\SimController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function (): void {
    Route::get('/categories', CategoryController::class)->name('api.v1.categories.index');
    Route::apiResource('/sims', SimController::class)->only(['index', 'show'])->names('api.v1.sims');
    Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:checkout')->name('api.v1.orders.store');
});
