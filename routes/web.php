<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about',["name"=>"owais"]);
});

Route::get('/contact', function () {
    return view('contact');
});
Route::get('/webpage', function () {
    return view('/webpage');
});
