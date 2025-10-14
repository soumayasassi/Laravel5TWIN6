<?php

use Illuminate\Support\Facades\Route;



Route::resource('cours', \App\Http\Controllers\CoursController::class);
Route::group(['middleware' => 'auth'], function () {

    Route::resource('products', \App\Http\Controllers\ProductController::class);
}) ;



Route::get('/advisor' , [\App\Http\Controllers\AdvisorController::class, 'show'])
    ->middleware('check-age');
Route::view('/acces-refuse' , 'refuse');
Route::view('/' , 'welcome');



Route::get('/home/{nom}', function ($nom) {
    echo "hello " . $nom; ;
})->where('nom', '[A-Za-z]+');

Route::view('/form', 'form');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
