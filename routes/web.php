<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\SitemapController;
use App\Http\Controllers\Api\GoogleAuthController;
use App\Http\Controllers\Api\AppleAuthController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Middleware\JwtMiddleware;
use App\Services\TranslationService;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Public Routes (Ön Yüz)
|--------------------------------------------------------------------------
*/

Route::get('/', function() {
    return (new PageController)->show('home');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    Route::get('/', function (Request $request) {
        $token = $request->bearerToken() ?: $request->cookie('token');
        if ($token) {
            try {
                if ($token) return redirect('/admin/dashboard');
            } catch (\Exception $e) {}
        }
        return view('admin.pages.login');
    })->name('login');

    Route::middleware([JwtMiddleware::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/users',     function () { return view('admin.pages.users'); });
        Route::get('/menus',     function () { return view('admin.pages.menu'); });
        Route::get('/files',     function () { return view('admin.pages.files'); });
        Route::get('/pages',     function () { return view('admin.pages.pages'); });
        Route::get('/pages/{id}/edit', [PageController::class, 'edit'])->name('admin.pages.edit');
        Route::get('/products',  function () { return view('admin.pages.products'); });
        Route::get('/shop-categories',  function () { return view('admin.pages.categories'); });
        Route::get('/shop-coupons',  function () { return view('admin.pages.coupons'); });
        //preview
    
    });
});
Route::post('api/pages/{id}/preview', [PageController::class, 'preview'])->middleware([JwtMiddleware::class]);;
Route::delete('api/pages/{id}/preview/clear', [PageController::class, 'clearPreview'])->middleware([JwtMiddleware::class]);;

Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/shop/login', [ShopController::class, 'login'])->name('shop.login');
Route::get('/shop/account', [ShopController::class, 'account'])->name('shop.account');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->middleware('throttle:20,1')->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:20,1');

Route::get('/auth/apple', [AppleAuthController::class, 'redirect'])->middleware('throttle:20,1')->name('auth.apple');
Route::match(['get', 'post'], '/auth/apple/callback', [AppleAuthController::class, 'callback'])->middleware('throttle:20,1');

/*
|--------------------------------------------------------------------------
| i18n: /{locale}/{slug}
| Desteklenen locale'ler için eşleşir: tr, de, fr, es, ar, zh, ja, ko, ru, pt, it, nl, hi, id, pl
| ÖNEMLİ: /{slug} route'undan ÖNCE tanımlanmalı
|--------------------------------------------------------------------------
*/
$localePattern = implode('|', array_keys(TranslationService::SERVER_LOCALES));

Route::get('/{locale}/shop/login', [ShopController::class, 'login'])->where('locale', $localePattern);
Route::get('/{locale}/shop/account', [ShopController::class, 'account'])->where('locale', $localePattern);
Route::get('/{locale}/shop', [ShopController::class, 'index'])->where('locale', $localePattern);

Route::get('/{locale}/{slug}', [PageController::class, 'showLocalized'])
    ->where('locale', $localePattern)
    ->where('slug', '[A-Za-z0-9\-]+');

/*
|--------------------------------------------------------------------------
| Dinamik Sayfalar — EN / varsayılan
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+');