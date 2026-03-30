<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tymon\JWTAuth\Facades\JWTAuth;

use App\Http\Middleware\JwtMiddleware;

Route::get('/admin/login', function (Request $request) {
    return view('admin.pages.login');
})->name('login');

Route::get('admin/dashboard', function (Request $request) {
    return view('admin.pages.welcome', ['user' => $request->user]);
})->middleware(JwtMiddleware::class);