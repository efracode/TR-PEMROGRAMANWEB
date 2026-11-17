<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::redirect('/home', '/dashboard');

    // Transaction Routes
    Route::resource('transactions', TransactionController::class)
        ->only(['index', 'create', 'store', 'show']);

    // Product & Stock Routes
    Route::get('products/{product}/stock', [ProductController::class, 'stockForm'])->name('products.stock');
    Route::post('products/{product}/stock', [ProductController::class, 'stockStore'])->name('products.stock.store');
    Route::get('products/{product}/stock-history', [ProductController::class, 'stockHistory'])->name('products.stock.history');
    Route::resource('products', ProductController::class);

    // Report Routes
    Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/sales/pdf', [ReportController::class, 'salesPdf'])->name('reports.sales.pdf');
    Route::get('reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
    Route::get('reports/stock/pdf', [ReportController::class, 'stockPdf'])->name('reports.stock.pdf');
});
