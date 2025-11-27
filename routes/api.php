<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SearchHistoryController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/history', [SearchHistoryController::class, 'index']);
    Route::post('/history', [SearchHistoryController::class, 'store']);
    Route::post('/history/delete', [SearchHistoryController::class, 'destroy']);
});
