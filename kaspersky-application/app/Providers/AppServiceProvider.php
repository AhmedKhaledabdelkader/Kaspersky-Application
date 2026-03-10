<?php

namespace App\Providers;

use App\Repositories\Contracts\ResellerRepositoryInterface;
use App\Repositories\Eloquents\ResellerRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

         $this->app->bind(
         ResellerRepositoryInterface::class,
          ResellerRepository::class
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
