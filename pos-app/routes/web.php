<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('categories', CategoryController::class);

    Route::resource('products', ProductController::class);

    Route::get('/pos', [PosController::class, 'index'])
        ->name('pos.index');

    Route::post('/pos/add/{product}', [PosController::class, 'addToCart'])
        ->name('pos.add');

    Route::post('/pos/increase/{id}', [PosController::class, 'increaseQty'])
        ->name('pos.increase');

    Route::post('/pos/decrease/{id}', [PosController::class, 'decreaseQty'])
        ->name('pos.decrease');

    Route::post('/pos/remove/{id}', [PosController::class, 'removeFromCart'])
        ->name('pos.remove');

    Route::post('/pos/checkout', [PosController::class, 'checkout'])
        ->name('pos.checkout');

    Route::get('/invoice/{transaction}', [PosController::class, 'invoice'])
        ->name('pos.invoice');

    Route::get('/invoice/{transaction}/print', [PosController::class, 'print'])
    ->name('pos.print');

    Route::get('/transactions', [TransactionHistoryController::class, 'index'])
        ->name('transactions.index');

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

    // Endpoint REST API Publik (di luar middleware auth)
    Route::get('/rest/products', [\App\Http\Controllers\Api\PosApiController::class, 'products']);

    Route::get('/rest/categories', [\App\Http\Controllers\Api\PosApiController::class, 'categories']);

    Route::get('/rest/transactions', [\App\Http\Controllers\Api\PosApiController::class, 'transactions']);

require __DIR__.'/auth.php';



require __DIR__.'/auth.php';