<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::get('/api/me', [AuthController::class, 'me'])->middleware(JwtMiddleware::class);