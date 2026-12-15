
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about', ["name" => "owais"]);
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/webpage', function () {
    return view('webpage');
});

Route::get('/viewproducts', [ProductController::class, 'viewproducts']);
