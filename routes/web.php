<?php

use Illuminate\Support\Facades\Route;



Route::resource('cours', \App\Http\Controllers\CoursController::class);
Route::resource('products', \App\Http\Controllers\ProductController::class);


Route::get('/advisor' , [\App\Http\Controllers\AdvisorController::class, 'show'])
    ->middleware('check-age');
Route::view('/acces-refuse' , 'refuse');
Route::get('/' , [\App\Http\Controllers\HomeController::class, 'index']);



Route::get('/home/{nom}', function ($nom) {
    echo "hello " . $nom; ;
})->where('nom', '[A-Za-z]+');

Route::view('/form', 'form');
