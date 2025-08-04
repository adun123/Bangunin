<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Blade;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    Route::middleware('api')
        ->prefix('api')
        ->group(base_path('routes/api.php'));
    }

    /**
     * Bootstrap any application services.
     */
    
public function boot()
{
    Blade::component('components.penyedia-layout', 'penyedia-layout');
    Blade::component('components.customer-layout', 'customer-layout');
}
}
