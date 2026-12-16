<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('about', function () {
    return 'This is the about page.';
});
//prefix sirve para agrupar rutas bajo un mismo prefijo, en este caso 'product'
Route::prefix('product')->group(function () {
    Route::get('details', function () {
        return 'This is the product details page.';
    });
    Route::get('view', function () {
        return 'This is the product view page.';
    });
});
