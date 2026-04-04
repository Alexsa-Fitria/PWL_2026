<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PhotoController;

// Route untuk hello

// Route::get('/hello', function () {
//    return 'Hello World';
//}); 

Route::get('/hello', [WelcomeController::class,'hello']);

Route::get('/world', function () {
    return 'World';
});

// Route untuk index

//Route::get('/', function () {
//    return 'Selamat Datang';
//});

//Route::get('/', [PageController::class, 'index']);
Route::get('/', [HomeController::class, 'index']);

// Route untuk about 

//Route::get('/about', function () {
//    return 'NIM: 244107020020 <br> Nama: Alexsa Fitria Ayu Siswoyo';
//});

//Route::get('/about', [PageController::class, 'about']);
Route::get('/about', [AboutController::class, 'about']);


Route::get('/user/{name}', function ($name) {
    return 'Nama Saya ' . $name;
});

Route::get('/posts/{post}/comments/{comment}', function ($postId, $commentId) {
    return 'Pos ke-  ' . $postId. " Komentar ke-: " . $commentId;
});

// Route untuk articles dengan parameter dinamis {id}

//Route::get('/articles/{id}', function ($id) {
//    return 'Halaman Artikel dengan ID ' . $id;
//});

//Route::get('/articles/{id}', [PageController::class, 'articles']);
Route::get('/article/{id}', [ArticleController::class, 'article']);


Route::get('/user/{name?}', function ($name='John') {
    return 'Nama Saya ' . $name;
});

Route::resource('photos', PhotoController::class);