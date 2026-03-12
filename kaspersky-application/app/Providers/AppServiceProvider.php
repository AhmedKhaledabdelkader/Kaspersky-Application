<?php

namespace App\Providers;

use App\Models\User;
use App\Observers\UserObserver;
use App\Repositories\Contracts\ResellerRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquents\ResellerRepository;
use App\Repositories\Eloquents\UserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {


        
         $this->app->bind(
         UserRepositoryInterface::class,
          UserRepository::class
);



         $this->app->bind(
         ResellerRepositoryInterface::class,
          ResellerRepository::class
);

    
    }

    

    public function boot(): void
    {
          User::observe(UserObserver::class);
    }
}
