<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use App\Models\Page;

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
    return view('admin.pages.users');
})->middleware(JwtMiddleware::class);

//FRONTEND (DYNAMIC PAGES)
Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)->firstOrFail();
    return view('front.page', compact('page'));
});

Route::get('/admin/pages', function () {
    return view('admin.pages.pages');
})->middleware(JwtMiddleware::class);

Route::get('/admin/menus', function () {
    return view('admin.pages.menu');
})->middleware(JwtMiddleware::class);

Route::get('/admin/files', function () {
    return view('admin.pages.files');
})->middleware(JwtMiddleware::class);