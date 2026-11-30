<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::redirect('/home', '/dashboard');

    // Category Routes (Admin Only)
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Product & Stock Routes (Admin Only)
    Route::get('products/{product}/stock', [ProductController::class, 'stockForm'])->name('products.stock');
    Route::post('products/{product}/stock', [ProductController::class, 'stockStore'])->name('products.stock.store');
    Route::get('products/{product}/stock-history', [ProductController::class, 'stockHistory'])->name('products.stock.history');
    Route::resource('products', ProductController::class);

    // Report Routes (Admin Only)
    Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/sales/pdf', [ReportController::class, 'salesPdf'])->name('reports.sales.pdf');
    Route::get('reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
    Route::get('reports/stock/pdf', [ReportController::class, 'stockPdf'])->name('reports.stock.pdf');

    // POS Transaction Routes (Admin & Kasir)
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);
});
