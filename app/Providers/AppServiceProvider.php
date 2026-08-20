<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

use App\Modules\User\Contracts\UserRepositoryInterface;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\Product\Contracts\ProductRepositoryInterface;
use App\Modules\Product\Repositories\ProductRepository;
use App\Modules\Kategori\Contracts\KategoriRepositoryInterface;
use App\Modules\Kategori\Repositories\KategoriRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(KategoriRepositoryInterface::class, KategoriRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Passport::enablePasswordGrant();
    }
}
