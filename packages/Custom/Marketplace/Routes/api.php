<?php

use Illuminate\Support\Facades\Route;
use Custom\Marketplace\Http\Controllers\API\AuthController;
use Custom\Marketplace\Http\Controllers\API\SellerController;
use Custom\Marketplace\Http\Controllers\API\SellerProductController;
use Custom\Marketplace\Http\Controllers\API\SellerOrderController;
use Custom\Marketplace\Http\Controllers\API\CommissionController;
use Custom\Marketplace\Http\Controllers\API\DashboardController;

Route::prefix('api/v1/marketplace')->name('marketplace.api.')->group(function () {

    // ─── Registro público ───────────────────────────────────────────
    Route::post('sellers/register', [AuthController::class, 'register'])
         ->name('sellers.register');

    Route::post('sellers/login', [AuthController::class, 'login'])
         ->name('sellers.login');

    // ─── Rutas protegidas (vendedor autenticado) ────────────────────
    Route::middleware(['auth:sanctum', 'marketplace.seller'])
         ->prefix('seller')
         ->name('seller.')
         ->group(function () {

        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])
             ->name('dashboard');

        // Perfil del vendedor
        Route::get('profile',  [SellerController::class, 'show'])
             ->name('profile.show');
        Route::put('profile',  [SellerController::class, 'update'])
             ->name('profile.update');

        // Productos
        Route::apiResource('products', SellerProductController::class);

        // Pedidos
        Route::get('orders',           [SellerOrderController::class, 'index'])
             ->name('orders.index');
        Route::get('orders/{id}',      [SellerOrderController::class, 'show'])
             ->name('orders.show');
        Route::put('orders/{id}/status', [SellerOrderController::class, 'updateStatus'])
             ->name('orders.status');

        // Comisiones y retiros
        Route::get('commissions',          [CommissionController::class, 'index'])
             ->name('commissions.index');
        Route::get('commissions/summary',  [CommissionController::class, 'summary'])
             ->name('commissions.summary');
        Route::post('commissions/withdraw',[CommissionController::class, 'requestWithdrawal'])
             ->name('commissions.withdraw');

        // Cerrar sesión
        Route::post('logout', [AuthController::class, 'logout'])
             ->name('logout');
    });

    // ─── Rutas de administrador ─────────────────────────────────────
    Route::middleware(['auth:sanctum', 'marketplace.admin'])
         ->prefix('admin')
         ->name('admin.')
         ->group(function () {

        Route::get('sellers',           [SellerController::class, 'index'])
             ->name('sellers.index');
        Route::put('sellers/{id}/approve', [SellerController::class, 'approve'])
             ->name('sellers.approve');
        Route::put('sellers/{id}/suspend', [SellerController::class, 'suspend'])
             ->name('sellers.suspend');

        Route::get('commissions',              [CommissionController::class, 'adminIndex'])
             ->name('commissions.index');
        Route::put('commissions/{id}/pay',     [CommissionController::class, 'markAsPaid'])
             ->name('commissions.pay');
    });
});
