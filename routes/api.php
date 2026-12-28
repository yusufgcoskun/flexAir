<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\JwtMiddleware;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\FileController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ShopProductController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Middleware\CustomerAuth;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::get('/api/me', [AuthController::class, 'me'])->middleware(JwtMiddleware::class);

// Müşteri Auth
Route::prefix('customer')->group(function () {
    Route::post('register/start',    [CustomerAuthController::class, 'registerStart'])->middleware('throttle:10,1');
    Route::post('register/complete', [CustomerAuthController::class, 'registerComplete'])->middleware('throttle:10,1');
    Route::post('login',             [CustomerAuthController::class, 'login'])->middleware('throttle:login');
    Route::post('password/forgot',   [CustomerAuthController::class, 'passwordForgot'])->middleware('throttle:10,1');
    Route::post('password/reset',    [CustomerAuthController::class, 'passwordReset'])->middleware('throttle:10,1');

    Route::middleware(CustomerAuth::class)->group(function () {
        Route::get('me',                [CustomerAuthController::class, 'me']);
        Route::patch('me',              [CustomerAuthController::class, 'updateProfile']);
        Route::post('me/password/code', [CustomerAuthController::class, 'sendPasswordCode'])->middleware('throttle:10,1');
        Route::post('me/password',      [CustomerAuthController::class, 'changePassword'])->middleware('throttle:10,1');
        Route::post('logout',           [CustomerAuthController::class, 'logout']);
        Route::post('coupons/check',    [CouponController::class, 'check'])->middleware('throttle:20,1');
    });
});

Route::prefix('users')->group(function () {
    Route::get('/',       [UserController::class, 'index'])->middleware(JwtMiddleware::class);
    Route::post('/',      [UserController::class, 'store'])->middleware(JwtMiddleware::class);
    Route::patch('/updatepassword', [UserController::class, 'updatePassword']);
    Route::patch('/{id}', [UserController::class, 'update'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}',[UserController::class, 'destroy'])->middleware(JwtMiddleware::class);
});

Route::prefix('menus')->group(function () {
    Route::get('/',          [MenuController::class, 'index'])->middleware(JwtMiddleware::class);
    Route::post('/',         [MenuController::class, 'store'])->middleware(JwtMiddleware::class);
    Route::patch('/{id}',    [MenuController::class, 'update'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}',   [MenuController::class, 'destroy'])->middleware(JwtMiddleware::class);
    Route::post('/order',    [MenuController::class, 'updateOrder'])->middleware(JwtMiddleware::class);
});

Route::prefix('pages')->group(function () {
    Route::get('/',                       [PageController::class, 'index'])->middleware(JwtMiddleware::class);
    Route::post('/',                      [PageController::class, 'store'])->middleware(JwtMiddleware::class);
    Route::put('/{id}',                   [PageController::class, 'update'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}',                [PageController::class, 'destroy'])->middleware(JwtMiddleware::class);
    Route::patch('/{id}/toggle-active',   [PageController::class, 'toggleActive'])->middleware(JwtMiddleware::class);
    // i18n: çeviri durumu + manuel yeniden çeviri
    Route::get('/{id}/translations',      [PageController::class, 'translationsStatus'])->middleware(JwtMiddleware::class);
    Route::post('/{id}/retranslate',      [PageController::class, 'retranslate'])->middleware(JwtMiddleware::class);
});

Route::prefix('files')->group(function () {
    Route::get('/',     [FileController::class, 'index']);
    Route::post('/',    [FileController::class, 'store'])->middleware(JwtMiddleware::class);
    Route::post('/slide', [FileController::class, 'storeSlide'])->middleware(JwtMiddleware::class);
    Route::get('/{id}', [FileController::class, 'show'])->middleware(JwtMiddleware::class);
    Route::put('/{id}',[FileController::class, 'update'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}',[FileController::class, 'destroy'])->middleware(JwtMiddleware::class);
});

Route::prefix('products/categories')->group(function () {
    Route::get('/',        [CategoryController::class, 'index'])->middleware(JwtMiddleware::class);
    Route::get('/{id}',    [CategoryController::class, 'show'])->middleware(JwtMiddleware::class);
    Route::post('/',       [CategoryController::class, 'store'])->middleware(JwtMiddleware::class);
    Route::patch('/{id}',  [CategoryController::class, 'update'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}', [CategoryController::class, 'destroy'])->middleware(JwtMiddleware::class);
});
Route::prefix('products/coupons')->group(function () {
    Route::get('/',        [CouponController::class, 'index'])->middleware(JwtMiddleware::class);
    Route::get('/{id}',    [CouponController::class, 'show'])->middleware(JwtMiddleware::class);
    Route::post('/',       [CouponController::class, 'store'])->middleware(JwtMiddleware::class);
    Route::patch('/{id}',  [CouponController::class, 'update'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}', [CouponController::class, 'destroy'])->middleware(JwtMiddleware::class);
});

Route::prefix('products')->group(function () {
    Route::get('/',          [ProductController::class, 'index'])->middleware(JwtMiddleware::class);
    Route::get('/{id}',      [ProductController::class, 'show'])->middleware(JwtMiddleware::class);
    Route::post('/',         [ProductController::class, 'store'])->middleware(JwtMiddleware::class);
    Route::patch('/{id}',    [ProductController::class, 'update'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}',   [ProductController::class, 'destroy'])->middleware(JwtMiddleware::class);

    Route::post('/{id}/images',             [ProductController::class, 'storeImage'])->middleware(JwtMiddleware::class);
    Route::patch('/{id}/images/{imageId}',  [ProductController::class, 'updateImage'])->middleware(JwtMiddleware::class);
    Route::delete('/{id}/images/{imageId}', [ProductController::class, 'destroyImage'])->middleware(JwtMiddleware::class);
});

Route::prefix('shop/products')->middleware('throttle:public')->group(function () {
    Route::get('/',       [ShopProductController::class, 'index']);
    Route::get('/{slug}', [ShopProductController::class, 'show']);
});

Route::prefix('contact')->group(function () {
    Route::post('/', [ContactController::class, 'send']);
});

// i18n: client-side ad-hoc çeviri (egzotik diller için, JWT gerektirmez)
Route::post('/translate-adhoc', [PageController::class, 'translateAdhoc']);
Route::post('/pages/translate-all', [PageController::class, 'translateAll']);