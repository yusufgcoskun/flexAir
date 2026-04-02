<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\JwtMiddleware;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::get('/api/me', [AuthController::class, 'me'])->middleware(JwtMiddleware::class);

Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->middleware(JwtMiddleware::class);
    Route::post('/', [UserController::class, 'store'])->middleware(JwtMiddleware::class);
    Route::patch('/{id}', [UserController::class, 'update'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}', [UserController::class, 'destroy'])->middleware(JwtMiddleware::class);
});

