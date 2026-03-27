<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
             ->prefix('api')
            ->group(base_path('routes/api.php'));
        });
    }

    protected function configureRateLimiting(): void{
        // Genel API limiti
        RateLimiter::for('api', function (Request $request) {
            $userId = $request->user()?->_id ?? $request->ip();
            if (is_object($userId) && method_exists($userId, '__toString')) {
                $userId = (string) $userId;
            }
            return Limit::perMinute(60)->by($userId);
        });

        // Login için daha sıkı limit
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Daha geniş limit
        RateLimiter::for('others', function (Request $request) {
            $userId = $request->user()?->_id ?? $request->ip();
            return Limit::perMinute(60)->by($userId);
        });

        RateLimiter::for('public', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip()); // Public GET'ler
        });

        RateLimiter::for('strict', function (Request $request) {
            $userId = $request->user()?->_id ?? $request->ip();
            return Limit::perMinute(20)->by($userId); // DELETE gibi kritik işlemler
        });
        
        // JWT için özel rate limiter
        RateLimiter::for('jwt', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip()); // JWT işlemleri
        });

        // JWT refresh için daha sıkı limit
        RateLimiter::for('jwt-refresh', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip()); // JWT refresh
        });
    }
}