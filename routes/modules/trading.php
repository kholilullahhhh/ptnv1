<?php

use App\Http\Controllers\ContractController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::resource('offers', OfferController::class)->only(['index', 'create', 'store', 'show'])->middleware('check.permission:offers.index');
    Route::post('offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept')->middleware('check.permission:offers.index');
    Route::post('offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject')->middleware('check.permission:offers.index');
    Route::post('offers/{offer}/cancel', [OfferController::class, 'cancel'])->name('offers.cancel')->middleware('check.permission:offers.index');

    Route::resource('transactions', TransactionController::class)->only(['index', 'show'])->middleware('check.permission:transactions.index');

    Route::get('stock-movements', [StockMovementController::class, 'index'])->name('stock.index')->middleware('check.permission:stock.index');

    Route::resource('contracts', ContractController::class)->except(['destroy'])->middleware('check.permission:contracts.index');

    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store'])->middleware('check.permission:payments.index');
    Route::post('payments/{payment}/confirm', [PaymentController::class, 'confirm'])->name('payments.confirm')->middleware('check.permission:payments.index');
    Route::post('payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject')->middleware('check.permission:payments.index');
});
