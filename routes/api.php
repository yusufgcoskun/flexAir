<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
// Giriş yapmış kullanıcı bilgisi (JWT guard ile)
Route::middleware(['auth:api', 'throttle:jwt'])->get('/me', [AuthController::class, 'me']);