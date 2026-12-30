<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ROUTE WEB
    Route::prefix('web')->group(function () {

        // Route Auth
        Route::post('/auth/login', [App\Http\Controllers\Api\V1\Auth\LoginWebController::class, 'index'])->middleware('throttle:5,1');

        // Route Clone (publik, read-only): daftar klon aman diambil tanpa token
        // untuk dropdown form. Operasi tulis tetap di grup auth:api di bawah.
        Route::get('/clones', [App\Http\Controllers\Api\V1\Web\CloneController::class, 'index']);
        Route::get('/clones/options', [App\Http\Controllers\Api\V1\Web\CloneController::class, 'options']);
        Route::get('/clones/{id}', [App\Http\Controllers\Api\V1\Web\CloneController::class, 'show']);

        // Route Varieties legacy (publik, read-only) — alias lama dari clones.
        Route::get('/varieties', [App\Http\Controllers\Api\V1\Web\VarietyController::class, 'index']);
        Route::get('/varieties/options', [App\Http\Controllers\Api\V1\Web\VarietyController::class, 'options']);
        Route::get('/varieties/{id}', [App\Http\Controllers\Api\V1\Web\VarietyController::class, 'show']);

        Route::group(['middleware' => ['auth:api', 'client:web']], function () {
            // Route Auth
            Route::post('/auth/logout', [App\Http\Controllers\Api\V1\Auth\LoginWebController::class, 'logout']);
            Route::get('/auth/me', [App\Http\Controllers\Api\V1\Auth\LoginWebController::class, 'me']);

            // Route Dashboard
            Route::get('/dashboard', App\Http\Controllers\Api\V1\Web\DashboardController::class);

            // Route Activity Log
            Route::get('/activity-logs', [App\Http\Controllers\Api\V1\Web\ActivityLogController::class, 'index']);
            Route::get('/activity-logs/filters', [App\Http\Controllers\Api\V1\Web\ActivityLogController::class, 'filters']);
            Route::get('/activity-logs/statistics', [App\Http\Controllers\Api\V1\Web\ActivityLogController::class, 'statistics']);

            // Route Assignment
            Route::get('/assignments', [App\Http\Controllers\Api\V1\Web\AssignmentController::class, 'index']);
            Route::get('/assignments/options', [App\Http\Controllers\Api\V1\Web\AssignmentController::class, 'options']);
            Route::post('/assignments', [App\Http\Controllers\Api\V1\Web\AssignmentController::class, 'store']);
            Route::post('/assignments/{id}/start', [App\Http\Controllers\Api\V1\Web\AssignmentController::class, 'start']);
            Route::delete('/assignments/{id}', [App\Http\Controllers\Api\V1\Web\AssignmentController::class, 'destroy']);

            // Route Commodity
            Route::get('/commodities', [App\Http\Controllers\Api\V1\Web\CommodityController::class, 'index']);
            Route::post('/commodities', [App\Http\Controllers\Api\V1\Web\CommodityController::class, 'store']);
            Route::put('/commodities/{id}', [App\Http\Controllers\Api\V1\Web\CommodityController::class, 'update']);
            Route::delete('/commodities/{id}', [App\Http\Controllers\Api\V1\Web\CommodityController::class, 'destroy']);

            // Route Contract
            Route::get('/contracts', [App\Http\Controllers\Api\V1\Web\ContractController::class, 'index']);
            Route::post('/contracts', [App\Http\Controllers\Api\V1\Web\ContractController::class, 'store']);
            Route::get('/contracts/{id}', [App\Http\Controllers\Api\V1\Web\ContractController::class, 'show']);
            Route::get('/contracts/{id}/edit', [App\Http\Controllers\Api\V1\Web\ContractController::class, 'edit']);
            Route::put('/contracts/{id}', [App\Http\Controllers\Api\V1\Web\ContractController::class, 'update']);

            // Route Exchange Rate
            Route::get('/rates', [App\Http\Controllers\Api\V1\Web\ExchangeRateController::class, 'index']);
            Route::get('/rates/create', [App\Http\Controllers\Api\V1\Web\ExchangeRateController::class, 'create']);
            Route::post('/rates', [App\Http\Controllers\Api\V1\Web\ExchangeRateController::class, 'store']);
            Route::get('/rates/{id}/edit', [App\Http\Controllers\Api\V1\Web\ExchangeRateController::class, 'edit']);
            Route::put('/rates/{id}', [App\Http\Controllers\Api\V1\Web\ExchangeRateController::class, 'update']);
            Route::delete('/rates/{id}', [App\Http\Controllers\Api\V1\Web\ExchangeRateController::class, 'destroy']);

            // Farmer Profiles
            Route::get('/farmers', [App\Http\Controllers\Api\V1\Web\FarmerProfileController::class, 'index']);
            Route::get('/farmers/create', [App\Http\Controllers\Api\V1\Web\FarmerProfileController::class, 'create']);
            Route::post('/farmers', [App\Http\Controllers\Api\V1\Web\FarmerProfileController::class, 'store']);
            Route::get('/farmers/{id}/edit', [App\Http\Controllers\Api\V1\Web\FarmerProfileController::class, 'edit']);
            Route::put('/farmers/{id}', [App\Http\Controllers\Api\V1\Web\FarmerProfileController::class, 'update']);
            Route::delete('/farmers/{id}', [App\Http\Controllers\Api\V1\Web\FarmerProfileController::class, 'destroy']);

            // Route Global Price
            Route::get('/prices', [App\Http\Controllers\Api\V1\Web\GlobalPriceController::class, 'index']);
            Route::get('/prices/options', [App\Http\Controllers\Api\V1\Web\GlobalPriceController::class, 'options']);
            Route::post('/prices', [App\Http\Controllers\Api\V1\Web\GlobalPriceController::class, 'store']);
            Route::get('/prices/{id}', [App\Http\Controllers\Api\V1\Web\GlobalPriceController::class, 'show']);
            Route::put('/prices/{id}', [App\Http\Controllers\Api\V1\Web\GlobalPriceController::class, 'update']);
            Route::delete('/prices/{id}', [App\Http\Controllers\Api\V1\Web\GlobalPriceController::class, 'destroy']);

            // Route Grade
            Route::get('/grades', [App\Http\Controllers\Api\V1\Web\GradeController::class, 'index']);
            Route::get('/grades/options', [App\Http\Controllers\Api\V1\Web\GradeController::class, 'options']);
            Route::post('/grades', [App\Http\Controllers\Api\V1\Web\GradeController::class, 'store']);
            Route::get('/grades/{id}', [App\Http\Controllers\Api\V1\Web\GradeController::class, 'show']);
            Route::put('/grades/{id}', [App\Http\Controllers\Api\V1\Web\GradeController::class, 'update']);
            Route::delete('/grades/{id}', [App\Http\Controllers\Api\V1\Web\GradeController::class, 'destroy']);

            // Route Harvest
            Route::get('/harvests', [App\Http\Controllers\Api\V1\Web\HarvestController::class, 'index']);
            Route::get('/harvests/options', [App\Http\Controllers\Api\V1\Web\HarvestController::class, 'options']);
            Route::post('/harvests', [App\Http\Controllers\Api\V1\Web\HarvestController::class, 'store']);
            Route::get('/harvests/{id}', [App\Http\Controllers\Api\V1\Web\HarvestController::class, 'show']);
            Route::put('/harvests/{id}', [App\Http\Controllers\Api\V1\Web\HarvestController::class, 'update']);
            Route::delete('/harvests/{id}', [App\Http\Controllers\Api\V1\Web\HarvestController::class, 'destroy']);

            // Route Impersonate
            Route::post('/impersonate/{id}/start', [App\Http\Controllers\Api\V1\Web\ImpersonateController::class, 'start']);
            Route::post('/impersonate/stop', [App\Http\Controllers\Api\V1\Web\ImpersonateController::class, 'stop']);

            // Route Inspection
            Route::get('/inspections', [App\Http\Controllers\Api\V1\Web\InspectionController::class, 'index']);
            Route::get('/inspections/options', [App\Http\Controllers\Api\V1\Web\InspectionController::class, 'options']);
            Route::post('/inspections', [App\Http\Controllers\Api\V1\Web\InspectionController::class, 'store']);
            Route::post('/inspections/{id}/finalize', [App\Http\Controllers\Api\V1\Web\InspectionController::class, 'finalize']);

            // Route Land
            Route::get('/lands', [App\Http\Controllers\Api\V1\Web\LandController::class, 'index']);
            Route::get('/lands/options', [App\Http\Controllers\Api\V1\Web\LandController::class, 'options']);
            Route::post('/lands', [App\Http\Controllers\Api\V1\Web\LandController::class, 'store']);
            Route::get('/lands/{id}', [App\Http\Controllers\Api\V1\Web\LandController::class, 'show']);
            Route::put('/lands/{id}', [App\Http\Controllers\Api\V1\Web\LandController::class, 'update']);
            Route::delete('/lands/{id}', [App\Http\Controllers\Api\V1\Web\LandController::class, 'destroy']);
            Route::post('/lands/{id}/submit', [App\Http\Controllers\Api\V1\Web\LandController::class, 'submit']);

            // Route Lot
            Route::get('/lots', [App\Http\Controllers\Api\V1\Web\LotController::class, 'index']);
            Route::get('/lots/options', [App\Http\Controllers\Api\V1\Web\LotController::class, 'options']);
            Route::post('/lots', [App\Http\Controllers\Api\V1\Web\LotController::class, 'store']);
            Route::get('/lots/{id}', [App\Http\Controllers\Api\V1\Web\LotController::class, 'show']);
            Route::put('/lots/{id}', [App\Http\Controllers\Api\V1\Web\LotController::class, 'update']);
            Route::delete('/lots/{id}', [App\Http\Controllers\Api\V1\Web\LotController::class, 'destroy']);

            // Route Menu
            Route::get('/menus', [App\Http\Controllers\Api\V1\Web\MenuController::class, 'index']);
            Route::get('/menus/options', [App\Http\Controllers\Api\V1\Web\MenuController::class, 'options']);
            Route::post('/menus', [App\Http\Controllers\Api\V1\Web\MenuController::class, 'store']);
            Route::get('/menus/{id}', [App\Http\Controllers\Api\V1\Web\MenuController::class, 'show']);
            Route::put('/menus/{id}', [App\Http\Controllers\Api\V1\Web\MenuController::class, 'update']);
            Route::delete('/menus/{id}', [App\Http\Controllers\Api\V1\Web\MenuController::class, 'destroy']);

            // Route Notification
            Route::get('/notifications', [App\Http\Controllers\Api\V1\Web\NotificationController::class, 'index']);
            Route::post('/notifications/read-all', [App\Http\Controllers\Api\V1\Web\NotificationController::class, 'markAllRead']);
            Route::post('/notifications/{id}/read', [App\Http\Controllers\Api\V1\Web\NotificationController::class, 'markRead']);

            // Route Offer
            Route::get('/offers', [App\Http\Controllers\Api\V1\Web\OfferController::class, 'index']);
            Route::get('/offers/options', [App\Http\Controllers\Api\V1\Web\OfferController::class, 'options']);
            Route::post('/offers', [App\Http\Controllers\Api\V1\Web\OfferController::class, 'store']);
            Route::get('/offers/{id}', [App\Http\Controllers\Api\V1\Web\OfferController::class, 'show']);
            Route::post('/offers/{id}/accept', [App\Http\Controllers\Api\V1\Web\OfferController::class, 'accept']);
            Route::post('/offers/{id}/reject', [App\Http\Controllers\Api\V1\Web\OfferController::class, 'reject']);
            Route::post('/offers/{id}/cancel', [App\Http\Controllers\Api\V1\Web\OfferController::class, 'cancel']);

            // Route Organization
            Route::get('/organizations', [App\Http\Controllers\Api\V1\Web\OrganizationController::class, 'index']);
            Route::get('/organizations/options', [App\Http\Controllers\Api\V1\Web\OrganizationController::class, 'options']);
            Route::post('/organizations', [App\Http\Controllers\Api\V1\Web\OrganizationController::class, 'store']);
            Route::get('/organizations/{id}', [App\Http\Controllers\Api\V1\Web\OrganizationController::class, 'show']);
            Route::put('/organizations/{id}', [App\Http\Controllers\Api\V1\Web\OrganizationController::class, 'update']);
            Route::delete('/organizations/{id}', [App\Http\Controllers\Api\V1\Web\OrganizationController::class, 'destroy']);

            // Route Payment
            Route::get('/payments', [App\Http\Controllers\Api\V1\Web\PaymentController::class, 'index']);
            Route::get('/payments/options', [App\Http\Controllers\Api\V1\Web\PaymentController::class, 'options']);
            Route::post('/payments', [App\Http\Controllers\Api\V1\Web\PaymentController::class, 'store']);
            Route::post('/payments/{id}/confirm', [App\Http\Controllers\Api\V1\Web\PaymentController::class, 'confirm']);
            Route::post('/payments/{id}/reject', [App\Http\Controllers\Api\V1\Web\PaymentController::class, 'reject']);

            // Route Permission
            Route::get('/permissions', [App\Http\Controllers\Api\V1\Web\PermissionController::class, 'index']);
            Route::put('/permissions', [App\Http\Controllers\Api\V1\Web\PermissionController::class, 'update']);

            // Route Price Calculation
            Route::get('/price-calculations', [App\Http\Controllers\Api\V1\Web\PriceCalculationController::class, 'index']);
            Route::post('/price-calculations', [App\Http\Controllers\Api\V1\Web\PriceCalculationController::class, 'store']);

            // Route Price Formula
            Route::get('/price-formulas', [App\Http\Controllers\Api\V1\Web\PriceFormulaController::class, 'index']);
            Route::get('/price-formulas/options', [App\Http\Controllers\Api\V1\Web\PriceFormulaController::class, 'options']);
            Route::post('/price-formulas', [App\Http\Controllers\Api\V1\Web\PriceFormulaController::class, 'store']);
            Route::get('/price-formulas/{id}', [App\Http\Controllers\Api\V1\Web\PriceFormulaController::class, 'show']);
            Route::put('/price-formulas/{id}', [App\Http\Controllers\Api\V1\Web\PriceFormulaController::class, 'update']);
            Route::delete('/price-formulas/{id}', [App\Http\Controllers\Api\V1\Web\PriceFormulaController::class, 'destroy']);

            // Route Products
            Route::get('/products', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'index']);
            Route::get('/products/options', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'options']);
            Route::post('/products', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'store']);
            Route::get('/products/export/excel', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'exportExcel']);
            Route::get('/products/export/pdf', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'exportPdf']);
            Route::post('/products/import/excel', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'importExcel']);
            Route::get('/products/{id}', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'show']);
            Route::get('/products/{id}/edit', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'edit']);
            Route::put('/products/{id}', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'update']);
            Route::delete('/products/{id}', [App\Http\Controllers\Api\V1\Web\ProductsController::class, 'destroy']);

            // Route Profile
            Route::get('/profile', [App\Http\Controllers\Api\V1\Web\ProfileController::class, 'index']);
            Route::put('/profile', [App\Http\Controllers\Api\V1\Web\ProfileController::class, 'update']);
            Route::put('/profile/password', [App\Http\Controllers\Api\V1\Web\ProfileController::class, 'updatePassword']);

            // Route Public Landing
            Route::get('/home', [App\Http\Controllers\Api\V1\Web\PublicLandingController::class, 'home']);
            Route::get('/about', [App\Http\Controllers\Api\V1\Web\PublicLandingController::class, 'about']);
            Route::get('/pricing', [App\Http\Controllers\Api\V1\Web\PublicLandingController::class, 'pricing']);
            Route::get('/ecosystem', [App\Http\Controllers\Api\V1\Web\PublicLandingController::class, 'ecosystem']);
            Route::get('/workflow', [App\Http\Controllers\Api\V1\Web\PublicLandingController::class, 'workflow']);
            Route::get('/traceability', [App\Http\Controllers\Api\V1\Web\PublicLandingController::class, 'traceability']);
            Route::get('/faq', [App\Http\Controllers\Api\V1\Web\PublicLandingController::class, 'faq']);
            Route::get('/sitemap', [App\Http\Controllers\Api\V1\Web\PublicLandingController::class, 'sitemap']);

            // Route Report
            Route::get('/reports', [App\Http\Controllers\Api\V1\Web\ReportController::class, 'index']);
            Route::get('/reports/export/excel', [App\Http\Controllers\Api\V1\Web\ReportController::class, 'exportExcel']);
            Route::get('/reports/export/pdf', [App\Http\Controllers\Api\V1\Web\ReportController::class, 'exportPdf']);

            // Route Role
            Route::get('/roles', [App\Http\Controllers\Api\V1\Web\RoleController::class, 'index']);
            Route::post('/roles', [App\Http\Controllers\Api\V1\Web\RoleController::class, 'store']);
            Route::get('/roles/{id}', [App\Http\Controllers\Api\V1\Web\RoleController::class, 'show']);
            Route::put('/roles/{id}', [App\Http\Controllers\Api\V1\Web\RoleController::class, 'update']);
            Route::delete('/roles/{id}', [App\Http\Controllers\Api\V1\Web\RoleController::class, 'destroy']);

            // Route Setting
            Route::get('/settings', [App\Http\Controllers\Api\V1\Web\SettingController::class, 'index']);
            Route::put('/settings', [App\Http\Controllers\Api\V1\Web\SettingController::class, 'update']);
            Route::post('/settings/clear-cache', [App\Http\Controllers\Api\V1\Web\SettingController::class, 'clearCache']);

            // Route Stock Movement
            Route::get('/stock-movements', [App\Http\Controllers\Api\V1\Web\StockMovementController::class, 'index']);

            // Route System
            Route::get('/system/health', [App\Http\Controllers\Api\V1\Web\SystemController::class, 'health']);
            Route::get('/system/backup', [App\Http\Controllers\Api\V1\Web\SystemController::class, 'backup']);

            // Route Transaction
            Route::get('/transactions/options', [App\Http\Controllers\Api\V1\Web\TransactionController::class, 'options']);
            Route::get('/transactions/{id}', [App\Http\Controllers\Api\V1\Web\TransactionController::class, 'show']);
            Route::get('/transactions', [App\Http\Controllers\Api\V1\Web\TransactionController::class, 'index']);

            // Route User
            Route::get('/users/options', [App\Http\Controllers\Api\V1\Web\UserController::class, 'options']);
            Route::get('/users/{id}/edit', [App\Http\Controllers\Api\V1\Web\UserController::class, 'edit']);
            Route::apiResource('/users', App\Http\Controllers\Api\V1\Web\UserController::class);

            // Route Clone (tulis — JWT web)
            Route::post('/clones', [App\Http\Controllers\Api\V1\Web\CloneController::class, 'store']);
            Route::get('/clones/{id}/edit', [App\Http\Controllers\Api\V1\Web\CloneController::class, 'edit']);
            Route::put('/clones/{id}', [App\Http\Controllers\Api\V1\Web\CloneController::class, 'update']);
            Route::delete('/clones/{id}', [App\Http\Controllers\Api\V1\Web\CloneController::class, 'destroy']);

            // Route Varieties legacy (tulis — JWT web)
            Route::post('/varieties', [App\Http\Controllers\Api\V1\Web\VarietyController::class, 'store']);
            Route::get('/varieties/{id}/edit', [App\Http\Controllers\Api\V1\Web\VarietyController::class, 'edit']);
            Route::put('/varieties/{id}', [App\Http\Controllers\Api\V1\Web\VarietyController::class, 'update']);
            Route::delete('/varieties/{id}', [App\Http\Controllers\Api\V1\Web\VarietyController::class, 'destroy']);

            // Route Verification
            Route::get('/verifications/options', [App\Http\Controllers\Api\V1\Web\VerificationController::class, 'options']);
            Route::get('/verifications/{id}', [App\Http\Controllers\Api\V1\Web\VerificationController::class, 'show']);
            Route::post('/verifications', [App\Http\Controllers\Api\V1\Web\VerificationController::class, 'store']);
            Route::get('/verifications', [App\Http\Controllers\Api\V1\Web\VerificationController::class, 'index']);
        });
    });

    // ROUTE MOBILE
    Route::prefix('mobile')->group(function () {

        // Route Auth
        Route::post('/auth/login', [App\Http\Controllers\Api\V1\Auth\LoginMobileController::class, 'index'])
            ->middleware('throttle:5,1');

        Route::group(['middleware' => ['auth:collector', 'client:mobile']], function () {
            // Route Logout
            Route::post('/auth/logout', [App\Http\Controllers\Api\V1\Auth\LoginMobileController::class, 'logout']);

            // Route Farmer
            Route::get('/farmers/by-group/{groupId}', [App\Http\Controllers\Api\V1\Mobile\FarmerController::class, 'byGroup']);
            Route::get('/farmers/all', [App\Http\Controllers\Api\V1\Mobile\FarmerController::class, 'all']);
            Route::post('/farmers', [App\Http\Controllers\Api\V1\Mobile\FarmerController::class, 'store']);
            Route::get('/farmers/{id}', [App\Http\Controllers\Api\V1\Mobile\FarmerController::class, 'show']);

            // Route Farmer Group
            Route::get('/farmer-groups', [App\Http\Controllers\Api\V1\Mobile\FarmerGroupController::class, 'index']);
            Route::post('/farmer-groups', [App\Http\Controllers\Api\V1\Mobile\FarmerGroupController::class, 'store']);
            Route::get('/farmer-groups/{id}', [App\Http\Controllers\Api\V1\Mobile\FarmerGroupController::class, 'show']);

            // Route Clone (daftar klon untuk form survei collector)
            Route::get('/clones', [App\Http\Controllers\Api\V1\Mobile\CloneController::class, 'index']);

            // Route Farmer Land
            Route::get('/farmer-lands/stats', [App\Http\Controllers\Api\V1\Mobile\FarmerLandController::class, 'stats']);
            Route::get('/farmer-lands/by-farmer/{farmerId}', [App\Http\Controllers\Api\V1\Mobile\FarmerLandController::class, 'byFarmer']);
            Route::post('/farmer-lands', [App\Http\Controllers\Api\V1\Mobile\FarmerLandController::class, 'store']);
            Route::get('/farmer-lands/{id}', [App\Http\Controllers\Api\V1\Mobile\FarmerLandController::class, 'show']);
            Route::get('/farmer-lands', [App\Http\Controllers\Api\V1\Mobile\FarmerLandController::class, 'index']);
            Route::post('/farmer-lands/{id}/confirm', [App\Http\Controllers\Api\V1\Mobile\FarmerLandController::class, 'confirm']);
            Route::patch('/farmer-lands/{id}/status', [App\Http\Controllers\Api\V1\Mobile\FarmerLandController::class, 'updateStatus']);
            Route::put('/farmer-lands/{id}', [App\Http\Controllers\Api\V1\Mobile\FarmerLandController::class, 'update']);
        });
    });
});
