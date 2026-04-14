<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('web')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware('voucher.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/about', fn () => view('about'))->name('about');
        Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
        Route::get('/vouchers/import', [VoucherController::class, 'importForm'])->name('vouchers.import.form');
        Route::post('/vouchers/import', [VoucherController::class, 'import'])->name('vouchers.import');
        Route::get('/vouchers/ready', [VoucherController::class, 'ready'])->name('vouchers.ready');
        Route::post('/vouchers/{voucher}/sell', [VoucherController::class, 'sell'])->name('vouchers.sell');
        Route::post('/vouchers/{voucher}/mark-used', [VoucherController::class, 'markUsed'])->name('vouchers.markUsed');
        Route::post('/vouchers/{voucher}/mark-ready', [VoucherController::class, 'markReady'])->name('vouchers.markReady');
    });
});
