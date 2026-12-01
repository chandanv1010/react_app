<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\V1\Interfaces\Auth\AuthServiceInterface;
use App\Services\V1\Impls\Auth\AuthService;
// use App\Services\V1\Impls\Auth\AuthFacebookService;
use App\Services\V1\Interfaces\User\UserServiceInterface;
use App\Services\V1\Impls\User\UserService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
