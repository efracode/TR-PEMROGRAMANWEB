<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->middleware('auth')->name('dashboard');
Route::redirect('/home', '/dashboard');
Route::resource('products', ProductController::class)->middleware('auth');
Route::get('products/{product}/stock', [ProductController::class, 'stockForm'])->middleware('auth');
Route::post('products/{product}/stock', [ProductController::class, 'stockStore'])->middleware('auth');