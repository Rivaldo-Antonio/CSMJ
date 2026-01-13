<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Configuration;
use App\Models\Election;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
    Paginator::useBootstrap();

    $response = [];

    if (Schema::hasTable('configurations')) {
        $response['configuration'] = Configuration::first();
    }

    if (Schema::hasTable('categories')) {
        $response['category'] = Category::get();
    }

    if (!empty($response)) {
        view()->share($response);
    }
}
}
