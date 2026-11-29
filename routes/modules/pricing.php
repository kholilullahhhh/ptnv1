<?php

use App\Http\Controllers\ExchangeRateController;
use App\Http\Controllers\GlobalPriceController;
use App\Http\Controllers\PriceCalculationController;
use App\Http\Controllers\PriceFormulaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Harga Acuan Global Routes (Phase 4 — W4)
|--------------------------------------------------------------------------
| Menu slug: prices.index · rates.index · formulas.index
| Catatan: global price & hasil kalkulasi = INDIKATIF, bukan harga transaksi.
*/

Route::middleware(['auth'])->group(function () {
    Route::resource('prices', GlobalPriceController::class)
        ->except(['show'])
        ->middleware('check.permission:prices.index');

    Route::resource('rates', ExchangeRateController::class)
        ->except(['show'])
        ->middleware('check.permission:rates.index');

    Route::resource('formulas', PriceFormulaController::class)
        ->except(['show'])
        ->middleware('check.permission:formulas.index');

    // Histori kalkulasi indikatif (berbagi menu "Harga Acuan")
    Route::get('calculations', [PriceCalculationController::class, 'index'])
        ->name('calculations.index')
        ->middleware('check.permission:prices.index');
    Route::post('calculations', [PriceCalculationController::class, 'store'])
        ->name('calculations.store')
        ->middleware('check.permission:prices.index');
});
