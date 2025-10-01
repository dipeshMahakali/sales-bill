<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BillController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('layout.app');
});

// Product Form
Route::get('/product', [ProductController::class, 'index'])->name('product.index');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
Route::get('/product/search', [ProductController::class, 'search'])->name('product.search');
// Customer Form
Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
Route::post('/customer/store', [CustomerController::class, 'store'])->name('customer.store');
Route::get('/customer/search', [CustomerController::class, 'search'])->name('customer.search');
// Bill Form
Route::get('/bill', [BillController::class, 'index'])->name('bill.index');
Route::post('/bill/store', [BillController::class, 'store'])->name('bill.store');
Route::get('/bill/show', [BillController::class, 'show'])->name('bill.show');
Route::get('/bill/list', [BillController::class, 'getdata'])->name('bill.list');
Route::get('/bill/json', [BillController::class, 'sendjson'])->name('bill.json');


