<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Categorie;
use Illuminate\Pagination\Paginator;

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
        Schema::defaultStringLength(191);
        //Paginator::useBootstrapFive();
        Paginator::defaultView('paginate.custom');

     // Partage des catégories dans toutes les vues
    view()->composer('*', function ($view) {
        $categories = Categorie::all();
        $view->with('categories', $categories);
    });
    }




}
