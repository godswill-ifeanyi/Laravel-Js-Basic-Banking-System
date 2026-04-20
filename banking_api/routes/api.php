<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\AuthController;

Route::prefix('v1')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::post('/login', [App\Http\Controllers\API\V1\Admin\AuthController::class, 'login']);
    });

    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
});
