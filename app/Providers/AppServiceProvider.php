<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
    if (env('APP_ENV') !== 'local') { // Chỉ ép HTTPS khi không phải localhost
        URL::forceScheme('https');
        }
    }
}
