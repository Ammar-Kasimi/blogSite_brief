<?php

use App\Models\category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Post_TagController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TagController;

Route::get('/', function () {
    return view('posts/index');
});


Route::resource('posts', PostController::class);
Route::resource('tags', TagController::class);
Route::resource('user',UserController::class);
Route::resource('category', CategoryController::class);
Route::resource('posts_Tag', Post_TagController::class);
