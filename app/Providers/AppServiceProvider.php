<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind the AuthServiceInterface to its implementation
        $this->app->bind(
            \App\Contracts\V1\Auth\AuthServiceInterface::class,
            \App\Services\V1\Auth\AuthService::class
        );

        // Bind the HttpClientInterface to its implementation
        $this->app->bind(
            \App\Contracts\V1\HttpClient\HttpClientServiceInterface::class,
            \App\Services\V1\HttpClient\HttpClientService::class
        );

        // Bind the FsdhServiceInterface to its implementation
        $this->app->bind(
            \App\Contracts\V1\Fsdh\FsdhServiceInterface::class,
            \App\Services\V1\Fsdh\FsdhService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
