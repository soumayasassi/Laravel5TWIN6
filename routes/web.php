<?php

use Illuminate\Support\Facades\Route;


/*Route::get('/', function () {
    return view('welcome');
})->name('welcome');*/

Route::get('/advisor' , [\App\Http\Controllers\AdvisorController::class, 'show'])
    ->middleware('check-age');
Route::view('/acces-refuse' , 'refuse');
Route::get('/' , [\App\Http\Controllers\HomeController::class, 'index']);

Route::view('/test', 'home',  []);

Route::get('/home/{nom}', function ($nom) {
    echo "hello " . $nom; ;
})->where('nom', '[A-Za-z]+');


