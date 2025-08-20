<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TodoController;
use App\Helpers\ResponseHelper;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login'])->middleware('throttle:login');
    Route::post('refresh',  [AuthController::class, 'refresh'])->middleware('auth:sanctum');
    Route::post('logout',   [AuthController::class, 'logout'])->middleware('auth:sanctum');

    // Basic: cek status token saat ini
    Route::get('token-info', [AuthController::class, 'tokenInfo'])->middleware('auth:sanctum');

    // Session management (opsional)
    Route::get('tokens',         [AuthController::class, 'tokens'])->middleware('auth:sanctum');
    Route::delete('tokens/{id}', [AuthController::class, 'revoke'])->middleware('auth:sanctum');
    Route::delete('tokens',      [AuthController::class, 'revokeOthers'])->middleware('auth:sanctum');
});

Route::middleware(['reject.expired','auth:sanctum'])->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::apiResource('todos',    TodoController::class);
});

// Fallback API → JSON (hindari fallback HTML)
Route::fallback(function () {
    return ResponseHelper::error('Endpoint not found', 404);
});