<?php

namespace App\Providers;
// view::share nos permite compartir una variable con todas las vistas, en este caso la variable 'product' con el valor 'Computadora'
use Illuminate\Support\Facades\View;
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
        // matriz de productos
        View::composer('*', function ($view) {
            $products = ['Computadora', 'Celular', 'Tablet'];
            $view->with('products', $products);
        });
    }
}
