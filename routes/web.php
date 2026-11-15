<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::redirect('/home', '/dashboard');
Route::resource('products', ProductController::class)->middleware('auth');
Route::get('products/{product}/stock', [ProductController::class, 'stockForm'])->middleware('auth');
Route::post('products/{product}/stock', [ProductController::class, 'stockStore'])->middleware('auth');

// Report Routes
Route::get('reports/sales', [App\Http\Controllers\ReportController::class, 'sales'])->middleware('auth')->name('reports.sales');
Route::get('reports/sales/pdf', [App\Http\Controllers\ReportController::class, 'salesPdf'])->middleware('auth')->name('reports.sales.pdf');
Route::get('reports/stock', [App\Http\Controllers\ReportController::class, 'stock'])->middleware('auth')->name('reports.stock');
Route::get('reports/stock/pdf', [App\Http\Controllers\ReportController::class, 'stockPdf'])->middleware('auth')->name('reports.stock.pdf');