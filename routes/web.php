<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\SitemapController;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

/*
|--------------------------------------------------------------------------
| Public Routes (Ön Yüz)
|--------------------------------------------------------------------------
*/

// Ana Sayfa (Slug boşsa veya / ise)
Route::get('/', function() {
    return (new PageController)->show('home');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Panel Görünümleri)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // Giriş Kontrolü / Login Sayfası
    Route::get('/', function (Request $request) {
        $token = $request->bearerToken() ? : $request->cookie('token');
        if ($token) {
            try {
                if ($token) {
                    return redirect('/admin/dashboard');
                }
            } catch (\Exception $e) {}
        }
        
        return view('admin.pages.login');
    })->name('login');

    // Yetki Gerektiren Sayfalar
    Route::middleware([JwtMiddleware::class])->group(function () {
        
        Route::get('/dashboard', function () { return view('admin.pages.welcome'); });
        Route::get('/users', function () { return view('admin.pages.users'); });
        Route::get('/menus', function () { return view('admin.pages.menu'); });
        Route::get('/files', function () { return view('admin.pages.files'); });

        // SAYFA YÖNETİMİ GÖRÜNÜMLERİ
        Route::get('/pages', function () { return view('admin.pages.pages'); }); // Liste
        
        // BURASI ÇOK ÖNEMLİ: Edit metodu view döndürdüğü için web.php'de olmalı
        Route::get('/pages/{id}/edit', [PageController::class, 'edit'])->name('admin.pages.edit');
    });
});

Route::get('/sitemap.xml', [SitemapController::class, 'index']);


// Dinamik Sayfalar (Hakkımızda, İletişim vb.)
Route::get('/{slug}', [PageController::class, 'show']);
