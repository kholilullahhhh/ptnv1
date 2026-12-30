<?php

use App\Http\Controllers\Calculator\CalculatorDashboardController;
use App\Http\Controllers\Calculator\CalculatorModuleController;
use App\Http\Controllers\Calculator\CalculatorParameterController;
use App\Http\Controllers\Calculator\CalculatorScenarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| KALKULATOR PERDAGANGAN KOPI Routes
|--------------------------------------------------------------------------
| Prefix  : /calculator
| Menu    : calculator.dashboard, calculator.cultivation, calculator.ceri-price,
|           calculator.production, calculator.hpp, calculator.profit-bep,
|           calculator.distribution, calculator.history, calculator.parameters
| Izin kapabilitas (hidden menu is_active=false):
|           calculator.cap.simulate, calculator.cap.edit-parameter,
|           calculator.cap.delete-simulation, calculator.cap.manage-parameters,
|           calculator.cap.view-all-history, calculator.cap.export,
|           calculator.cap.use-in-offer
*/

Route::middleware(['auth'])->prefix('calculator')->name('calculator.')->group(function () {
    // Dashboard
    Route::get('/', [CalculatorDashboardController::class, 'index'])
        ->name('dashboard.index')
        ->middleware('check.permission:calculator.dashboard,read');

    // Modul perhitungan
    $modules = [
        'cultivation' => ['path' => 'biaya-budidaya', 'slug' => 'calculator.cultivation'],
        'ceri-price' => ['path' => 'harga-ceri', 'slug' => 'calculator.ceri-price'],
        'production' => ['path' => 'produksi-green-bean', 'slug' => 'calculator.production'],
        'hpp' => ['path' => 'hpp-harga-jual', 'slug' => 'calculator.hpp'],
        'profit-bep' => ['path' => 'profit-bep', 'slug' => 'calculator.profit-bep'],
        'distribution' => ['path' => 'distribusi-nilai', 'slug' => 'calculator.distribution'],
    ];

    foreach ($modules as $module => $config) {
        Route::get($config['path'], [CalculatorModuleController::class, 'index'])
            ->defaults('module', $module)
            ->name($module . '.index')
            ->middleware('check.permission:' . $config['slug'] . ',read');

        Route::post($config['path'] . '/hitung', [CalculatorModuleController::class, 'calculate'])
            ->defaults('module', $module)
            ->name($module . '.calculate')
            ->middleware('check.permission:calculator.cap.simulate,create');
    }

    // Riwayat & skenario
    Route::get('riwayat', [CalculatorScenarioController::class, 'index'])
        ->name('scenarios.index')
        ->middleware('check.permission:calculator.history,read');

    Route::post('riwayat', [CalculatorScenarioController::class, 'store'])
        ->name('scenarios.store')
        ->middleware('check.permission:calculator.cap.simulate,create');

    Route::post('riwayat/perbandingan', [CalculatorScenarioController::class, 'compare'])
        ->name('scenarios.compare')
        ->middleware('check.permission:calculator.history,read');

    Route::get('riwayat/perbandingan/{comparison}', [CalculatorScenarioController::class, 'showComparison'])
        ->name('comparisons.show')
        ->middleware('check.permission:calculator.history,read');

    Route::get('riwayat/{scenario}', [CalculatorScenarioController::class, 'show'])
        ->name('scenarios.show')
        ->middleware('check.permission:calculator.history,read');

    Route::put('riwayat/{scenario}', [CalculatorScenarioController::class, 'update'])
        ->name('scenarios.update')
        ->middleware('check.permission:calculator.cap.edit-parameter,update');

    Route::post('riwayat/{scenario}/hitung-ulang', [CalculatorScenarioController::class, 'recalculate'])
        ->name('scenarios.recalculate')
        ->middleware('check.permission:calculator.cap.edit-parameter,update');

    Route::post('riwayat/{scenario}/duplikat', [CalculatorScenarioController::class, 'duplicate'])
        ->name('scenarios.duplicate')
        ->middleware('check.permission:calculator.cap.simulate,create');

    Route::delete('riwayat/{scenario}', [CalculatorScenarioController::class, 'destroy'])
        ->name('scenarios.destroy')
        ->middleware('check.permission:calculator.cap.delete-simulation,delete');

    Route::get('riwayat/{scenario}/export/pdf', [CalculatorScenarioController::class, 'exportPdf'])
        ->name('scenarios.export.pdf')
        ->middleware('check.permission:calculator.cap.export,read');

    Route::get('riwayat/{scenario}/export/excel', [CalculatorScenarioController::class, 'exportExcel'])
        ->name('scenarios.export.excel')
        ->middleware('check.permission:calculator.cap.export,read');

    Route::get('riwayat/{scenario}/cetak', [CalculatorScenarioController::class, 'print'])
        ->name('scenarios.print')
        ->middleware('check.permission:calculator.cap.export,read');

    Route::post('riwayat/{scenario}/gunakan-penawaran', [CalculatorScenarioController::class, 'useInOffer'])
        ->name('scenarios.use-in-offer')
        ->middleware('check.permission:calculator.cap.use-in-offer,create');

    // Pengaturan parameter
    Route::get('parameter', [CalculatorParameterController::class, 'index'])
        ->name('parameters.index')
        ->middleware('check.permission:calculator.parameters,read');

    Route::get('parameter/create', [CalculatorParameterController::class, 'create'])
        ->name('parameters.create')
        ->middleware('check.permission:calculator.parameters,read');

    Route::post('parameter', [CalculatorParameterController::class, 'store'])
        ->name('parameters.store')
        ->middleware('check.permission:calculator.cap.manage-parameters,create');

    Route::get('parameter/{parameter}/edit', [CalculatorParameterController::class, 'edit'])
        ->name('parameters.edit')
        ->middleware('check.permission:calculator.parameters,read');

    Route::put('parameter/{parameter}', [CalculatorParameterController::class, 'update'])
        ->name('parameters.update')
        ->middleware('check.permission:calculator.cap.manage-parameters,update');

    Route::delete('parameter/{parameter}', [CalculatorParameterController::class, 'destroy'])
        ->name('parameters.destroy')
        ->middleware('check.permission:calculator.cap.manage-parameters,delete');

    Route::get('parameter/{parameter}/versions', [CalculatorParameterController::class, 'versions'])
        ->name('parameters.versions')
        ->middleware('check.permission:calculator.parameters,read');
});
