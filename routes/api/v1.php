<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public auth routes (rate limited)
    Route::middleware('throttle:auth')->group(function () {
        Route::post('/auth/register', [AuthController::class, 'register'])->name('v1.auth.register');
        Route::post('/auth/login', [AuthController::class, 'login'])->name('v1.auth.login');
    });

    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('v1.auth.logout');
        Route::get('/auth/me', [AuthController::class, 'me'])->name('v1.auth.me');

        Route::apiResource('users', UserController::class)->names([
            'index' => 'v1.users.index',
            'store' => 'v1.users.store',
            'show' => 'v1.users.show',
            'update' => 'v1.users.update',
            'destroy' => 'v1.users.destroy',
        ]);
    });
});
