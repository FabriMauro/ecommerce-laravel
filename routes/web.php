<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/about', function () {
    return view('about');
});

//Ruta opcional, en este caso el parámetro es 'name' y es opcional, si no se pasa se asigna un valor por defecto
Route::get('user/{name?}', function ($name = 'Usuario por defecto') {
    return 'This is the user page with Name: ' . $name;
});
//Ruta alternativa de cualquier dirección que no exista, en este caso se retorna un mensaje de error
Route::fallback(function () {
    return 'Estas persido?';
});
//Ruta con paso de parámetros, en este caso se pasan dos parámetros 'name' y 'precio'
Route::get ('producto', function(){
    $name = 'Producto Estrella';
    $precio = 800;
    return view('products.index', compact('name', 'precio'));
});
//Ruta con paso de parámetros, en este caso se pasan dos parámetros 'name' y 'precio'
//Route::get ('producto/{name}/{precio}', function($name, $precio){
 //   return view('products.index', compact('name', 'precio'));
//});

//Ruta directo a la vista, enviando los parámetros 'name' y 'precio' a la vista
Route::view('producto/{name}/{precio}', 'products.index');
