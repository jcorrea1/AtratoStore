<?php

use Illuminate\Support\Facades\Route;
use Custom\Marketplace\Http\Controllers\MarketplaceWebController;

Route::prefix('marketplace')->name('marketplace.')->group(function () {

    // ─── Públicas (sin sesión) ───────────────────────────────────
    Route::middleware('guest.marketplace')->group(function () {
        Route::get('login',            [MarketplaceWebController::class, 'showLogin'])   ->name('login');
        Route::post('login',           [MarketplaceWebController::class, 'login'])       ->name('login.post');
        Route::get('registro',         [MarketplaceWebController::class, 'showRegister'])->name('register');
        Route::post('registro',        [MarketplaceWebController::class, 'register'])    ->name('register.post');
    });

    // ─── Protegidas (requieren sesión) ───────────────────────────
    Route::middleware('auth.marketplace')->group(function () {

        Route::post('logout', [MarketplaceWebController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/',         [MarketplaceWebController::class, 'dashboard'])->name('dashboard');
        Route::get('dashboard', [MarketplaceWebController::class, 'dashboard']);

        // Productos
        Route::get('productos',                  [MarketplaceWebController::class, 'productsIndex'])  ->name('products.index');
        Route::get('productos/nuevo',            [MarketplaceWebController::class, 'productsCreate']) ->name('products.create');
        Route::post('productos',                 [MarketplaceWebController::class, 'productsStore'])  ->name('products.store');
        Route::get('productos/{id}/editar',      [MarketplaceWebController::class, 'productsEdit'])   ->name('products.edit');
        Route::put('productos/{id}',             [MarketplaceWebController::class, 'productsUpdate']) ->name('products.update');
        Route::delete('productos/{id}',          [MarketplaceWebController::class, 'productsDestroy'])->name('products.destroy');

        // Pedidos
        Route::get('pedidos',            [MarketplaceWebController::class, 'ordersIndex'])       ->name('orders.index');
        Route::get('pedidos/{id}',       [MarketplaceWebController::class, 'ordersShow'])        ->name('orders.show');
        Route::put('pedidos/{id}/estado',[MarketplaceWebController::class, 'ordersUpdateStatus'])->name('orders.status');

        // Comisiones
        Route::get('comisiones',          [MarketplaceWebController::class, 'commissionsIndex'])  ->name('commissions.index');
        Route::post('comisiones/retiro',  [MarketplaceWebController::class, 'requestWithdrawal']) ->name('commissions.withdraw');

        // Perfil
        Route::get('perfil',  [MarketplaceWebController::class, 'profile'])       ->name('profile');
        Route::put('perfil',  [MarketplaceWebController::class, 'profileUpdate']) ->name('profile.update');
    });
});
