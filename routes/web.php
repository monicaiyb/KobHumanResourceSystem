<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
   return view('welcome');
})->middleware([First::class, Second::class]);


Route::get('/about', function () {
    return view('about');
});
