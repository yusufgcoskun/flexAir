<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;

use App\Http\Middleware\JwtMiddleware;

Route::get('/admin', function (Request $request) {
    $token = $request->bearerToken() ?: $request->cookie('token');

    if (!$token) {
        $cookieHeader = $request->header('cookie');
        if ($cookieHeader) {
            foreach (explode(';', $cookieHeader) as $cookie) {
                [$name, $value] = array_map('trim', explode('=', $cookie, 2) + [1 => '']);
                if ($name === 'token') {
                    $token = urldecode($value);
                    break;
                }
            }
        }
    }

    if ($token) {
        try {
            $user = JWTAuth::setToken($token)->authenticate();
            if ($user) {
                return redirect('/admin/dashboard');
            }
        } catch (\Exception $e) {
            // Token geçersizse login sayfasını göster
        }
    }

    return view('admin.pages.login');
})->name('login');

Route::get('admin/dashboard', function (Request $request) {
    return view('admin.pages.welcome');
})->middleware(JwtMiddleware::class);

Route::get('/admin/users', function (Request $request) {
    Log::info("users tetiklendi");
    return view('admin.pages.users');
})->middleware(JwtMiddleware::class);