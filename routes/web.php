<?php

use App\Http\Controllers\AdEntryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TreasuryController;
use Illuminate\Support\Facades\Route;

Route::get('locale/{locale}', LocaleController::class)->name('locale.update');

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('brands', BrandController::class);
    Route::resource('entries', AdEntryController::class)->except('show');
    Route::resource('payments', PaymentController::class)->except('show');
    Route::resource('treasuries', TreasuryController::class)->except('show');
    Route::post('treasuries/{treasury}/transactions', [TreasuryController::class, 'storeTransaction'])
        ->name('treasuries.transactions.store');
    Route::delete('treasuries/{treasury}/transactions/{transaction}', [TreasuryController::class, 'destroyTransaction'])
        ->name('treasuries.transactions.destroy');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('export/entries', [ExportController::class, 'entries'])->name('export.entries');
    Route::get('export/payments', [ExportController::class, 'payments'])->name('export.payments');
    Route::get('export/report', [ExportController::class, 'report'])->name('export.report');
});
