<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/getpost', [PostController::class,'getPost']);
Route::post('/addPost', [PostController::class,'addPost']);
Route::delete('/deletePost/{id}',[PostController::class,'deletePost']);
Route::put('/updatePost/{id}',[PostController::class,'updatePost']);
