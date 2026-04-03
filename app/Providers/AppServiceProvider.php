<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Support Laravel versions where Illuminate\Support\Facades\Str is missing
        if (!class_exists(\Illuminate\Support\Facades\Str::class) && class_exists(\Illuminate\Support\Str::class)) {
            class_alias(\Illuminate\Support\Str::class, \Illuminate\Support\Facades\Str::class);
        }

        View::composer('*', function ($view) {
            if (request()->user) {
                $view->with('user', request()->user);
            }
        });
    }
}
