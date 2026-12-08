<?php

use App\Http\Controllers\CommodityController;
use App\Http\Controllers\FarmerGroupController;
use App\Http\Controllers\FarmerProfileController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\VarietyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Master Data Routes
|--------------------------------------------------------------------------
| Menu slug yang dipakai middleware check.permission:
|   organizations.index · farmers.index · commodities.index
| Varietas dan Grade berbagi menu "Komoditas & Grade" (commodities.index).
*/

Route::middleware(['auth'])->group(function () {
    Route::resource('organizations', OrganizationController::class)
        ->middleware('check.permission:organizations.index');

    Route::resource('farmers', FarmerProfileController::class)
        ->except(['show'])
        ->middleware('check.permission:farmers.index');

    Route::resource('farmer-groups', FarmerGroupController::class)
        ->except(['show'])
        ->middleware('check.permission:farmer-groups.index');

    Route::resource('commodities', CommodityController::class)
        ->except(['show'])
        ->middleware('check.permission:commodities.index');

    Route::resource('varieties', VarietyController::class)
        ->except(['show'])
        ->middleware('check.permission:commodities.index');

    Route::resource('grades', GradeController::class)
        ->except(['show'])
        ->middleware('check.permission:commodities.index');
});
