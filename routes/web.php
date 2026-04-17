<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
Route::middleware('auth')->group(function () {

 Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class);

    Route::get('purchase/create', [PurchaseController::class, 'create'])->name('purchase.create');
    Route::post('purchase/store', [PurchaseController::class, 'store'])->name('purchase.store');

    Route::get('sale/create', [SaleController::class, 'create'])->name('sale.create');
    Route::post('sale/store', [SaleController::class, 'store'])->name('sale.store');
Route::resource('suppliers', SupplierController::class);
Route::get('/purchase/items', [PurchaseController::class, 'items'])->name('purchase.items');
 Route::resource('users', UserController::class);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('sale/create', [SaleController::class, 'create'])->name('sale.create');
Route::post('sale/store', [SaleController::class, 'store'])->name('sale.store');
Route::resource('sales', SaleController::class)->only(['index', 'create', 'store','show']);

Route::get('/reports/stock', [ReportController::class, 'stockReport'])
    ->name('reports.stock');
});
Route::post('/login', [AuthController::class, 'login']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
