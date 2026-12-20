<?php

use App\Http\Controllers\Api\PurchasingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    // route auth/me milik orang lain biarkan di sini / sesuai merge mereka

    Route::middleware('branch')->prefix('purchases')->group(function () {
        Route::get('/', [PurchasingController::class, 'index'])->middleware('permission:purchases.view');
        Route::post('/', [PurchasingController::class, 'store'])->middleware('permission:purchases.create');
        Route::get('/{id}', [PurchasingController::class, 'show'])->middleware('permission:purchases.view');
        Route::put('/{id}', [PurchasingController::class, 'update'])->middleware('permission:purchases.update');
        Route::post('/{id}/post', [PurchasingController::class, 'post'])->middleware('permission:purchases.post');
        Route::post('/{id}/void', [PurchasingController::class, 'void'])->middleware('permission:purchases.void');
    });
});
