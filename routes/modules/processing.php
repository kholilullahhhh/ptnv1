<?php

use App\Http\Controllers\ProcessingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::resource('processings', ProcessingController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->middleware('check.permission:processings.index');

    Route::post('processings/{processing}/qc', [ProcessingController::class, 'qc'])
        ->name('processings.qc')
        ->middleware('check.permission:processings.index');

    Route::post('processings/{processing}/handover', [ProcessingController::class, 'handover'])
        ->name('processings.handover')
        ->middleware('check.permission:processings.index');
});
