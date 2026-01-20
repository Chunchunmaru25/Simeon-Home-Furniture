<?php

namespace App\Providers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        Route::middleware('web') // or 'api'
        ->group(base_path('routes/admin.php'));
        Route::middleware('web') // or 'api'
        ->group(base_path('routes/client.php'));
        Route::middleware('web') // or 'api'
        ->group(base_path('routes/AR.php'));
    if (request()->header('x-forwarded-proto') === 'https') {
        URL::forceScheme('https');
    }
    //     parent::boot();

    // $this->routes(function () {
    //     Route::middleware('web')
    //         ->group(base_path('routes/web.php'));

    //     Route::middleware('web')
    //         ->group(base_path('routes/client.php')); // this must be added
    // });
    }
}
