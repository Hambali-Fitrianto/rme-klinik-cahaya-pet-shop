<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\ObatTindakan\ObatTindakanRepositoryInterface;
use App\Repositories\ObatTindakan\ObatTindakanRepository;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ObatTindakanRepositoryInterface::class, ObatTindakanRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
