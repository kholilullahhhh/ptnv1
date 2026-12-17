<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\FarmerProfileController;
use App\Http\Controllers\HarvestController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\LandController;
use App\Http\Controllers\LotController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Lahan, Verifikasi, Panen & Lot Routes (Phase 4)
|--------------------------------------------------------------------------
| Menu slug yang dipakai middleware check.permission:
|   lands.index · assignments.index · verifications.index
|   harvests.index · lots.index · inspections.index
*/

Route::middleware(['auth'])->group(function () {
    // W1 — Lahan & verifikasi
    Route::resource('lands', LandController::class)->middleware('check.permission:lands.index');
    Route::get('lands/{land}/survey', [LandController::class, 'survey'])
        ->name('lands.survey')
        ->middleware('check.permission:lands.index');
    Route::post('lands/{land}/survey', [LandController::class, 'completeSurvey'])
        ->name('lands.survey.store')
        ->middleware('check.permission:lands.index');
    Route::post('lands/{land}/submit', [LandController::class, 'submit'])
        ->name('lands.submit')
        ->middleware('check.permission:lands.index');

    Route::resource('assignments', AssignmentController::class)
        ->except(['show', 'edit', 'update'])
        ->middleware('check.permission:assignments.index');
    Route::post('assignments/{assignment}/start', [AssignmentController::class, 'start'])
        ->name('assignments.start')
        ->middleware('check.permission:assignments.index');

    Route::resource('verifications', VerificationController::class)
        ->only(['index', 'create', 'store'])
        ->middleware('check.permission:verifications.index');

    // W2 awal — Panen → Lot
    Route::resource('harvests', HarvestController::class)
        ->except(['show'])
        ->middleware('check.permission:harvests.index');

    Route::resource('lots', LotController::class)->middleware('check.permission:lots.index');

    // W3 — Inspeksi kualitas
    Route::resource('inspections', InspectionController::class)
        ->only(['index', 'create', 'store'])
        ->middleware('check.permission:inspections.index');
    Route::post('inspections/{inspection}/finalize', [InspectionController::class, 'finalize'])
        ->name('inspections.finalize')
        ->middleware('check.permission:inspections.index');

    // W-Gudang — pemantauan stok fisik oleh petugas gudang.
    Route::get('warehouse', [WarehouseController::class, 'index'])
        ->name('warehouse.index')
        ->middleware('check.permission:warehouse.index');
});
