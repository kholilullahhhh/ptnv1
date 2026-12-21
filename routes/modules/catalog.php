<?php

use App\Http\Controllers\Catalog\CartController;
use App\Http\Controllers\Catalog\CheckoutController;
use App\Http\Controllers\Catalog\MidtransNotificationController;
use App\Http\Controllers\Catalog\OrderController;
use App\Http\Controllers\Catalog\PublicCatalogController;
use App\Http\Controllers\CatalogOrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Katalog publik, keranjang, checkout, dan notifikasi Midtrans
|--------------------------------------------------------------------------
*/

Route::get('katalog', [PublicCatalogController::class, 'index'])->name('public.catalog.index');
Route::get('katalog/{slug}', [PublicCatalogController::class, 'show'])->name('public.catalog.show');

Route::get('keranjang', [CartController::class, 'index'])->name('public.cart.index');
Route::post('keranjang/{product}', [CartController::class, 'add'])->name('public.cart.add');
Route::patch('keranjang/{product}', [CartController::class, 'update'])->name('public.cart.update');
Route::delete('keranjang/{product}', [CartController::class, 'remove'])->name('public.cart.remove');
Route::delete('keranjang', [CartController::class, 'clear'])->name('public.cart.clear');

Route::get('checkout', [CheckoutController::class, 'index'])->name('public.checkout.index');
Route::post('checkout', [CheckoutController::class, 'store'])->name('public.checkout.store');
Route::get('checkout/selesai/{order}', [CheckoutController::class, 'finish'])->name('public.checkout.finish');
Route::get('checkout/simulasi/{order}', [CheckoutController::class, 'simulate'])->name('public.checkout.simulate');
Route::post('checkout/simulasi/{order}/bayar', [CheckoutController::class, 'simulatePay'])->name('public.checkout.simulate.pay');
Route::post('checkout/simulasi/{order}/batal', [CheckoutController::class, 'simulateCancel'])->name('public.checkout.simulate.cancel');

Route::get('pesanan/{order}', [OrderController::class, 'show'])->name('public.order.show');

// Webhook Midtrans (CSRF dikecualikan di bootstrap/app.php).
Route::post('midtrans/notification', MidtransNotificationController::class)->name('public.midtrans.notification');

/*
|--------------------------------------------------------------------------
| Admin: pesanan katalog
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('catalog-orders', [CatalogOrderController::class, 'index'])
        ->name('catalog-orders.index')
        ->middleware('check.permission:catalog-orders.index');
    Route::get('catalog-orders/{order}', [CatalogOrderController::class, 'show'])
        ->name('catalog-orders.show')
        ->middleware('check.permission:catalog-orders.index');
    Route::put('catalog-orders/{order}', [CatalogOrderController::class, 'update'])
        ->name('catalog-orders.update')
        ->middleware('check.permission:catalog-orders.index');
    Route::post('catalog-orders/{order}/sync', [CatalogOrderController::class, 'sync'])
        ->name('catalog-orders.sync')
        ->middleware('check.permission:catalog-orders.index');
});
