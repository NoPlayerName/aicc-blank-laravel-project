<?php

use App\Http\Livewire\Auth\Login;
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\Invetory\StockForm;
use App\Http\Livewire\Invetory\StockTable;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::prefix('/')->name('')->group(function () {
        Route::get('/', Dashboard::class)->name('dashboard');
        Route::get('/inventory/stock', StockTable::class)->name('inventory.stock.table');
        Route::get('/inventory/stock-form', StockForm::class)->name('inventory.stock.form');
    });
});

require __DIR__ . '/auth.php';
