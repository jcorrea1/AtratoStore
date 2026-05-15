<?php

namespace Custom\Marketplace\Providers;

use Illuminate\Support\ServiceProvider;
use Custom\Marketplace\Repositories\SellerRepository;
use Custom\Marketplace\Repositories\CommissionRepository;
use Custom\Marketplace\Repositories\SellerOrderRepository;
use Custom\Marketplace\Services\CommissionService;
use Custom\Marketplace\Services\SellerService;

class MarketplaceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../Config/marketplace.php', 'marketplace');

        $this->app->bind(SellerRepository::class);
        $this->app->bind(CommissionRepository::class);
        $this->app->bind(SellerOrderRepository::class);
        $this->app->bind(SellerService::class);
        $this->app->bind(CommissionService::class);
    }

    public function boot(): void
    {
        // Rutas API
        $this->loadRoutesFrom(__DIR__ . '/../../Routes/api.php');

        // Rutas Web (panel del vendedor)
        $this->loadRoutesFrom(__DIR__ . '/../../Routes/web.php');

        // Vistas Blade
       $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'marketplace');


        // Migraciones
        $this->loadMigrationsFrom(__DIR__ . '/../../Database/migrations');

        // Publicar assets
        $this->publishes([
            __DIR__ . '/../../Config/marketplace.php' => config_path('marketplace.php'),
        ], 'marketplace-config');

        $this->publishes([
            __DIR__ . '/../../Database/migrations' => database_path('migrations'),
        ], 'marketplace-migrations');

        // Publicar vistas (para que el proyecto pueda personalizarlas)
        $this->publishes([
            __DIR__ . '/../../resources/views' => resource_path('views/vendor/marketplace'),
        ], 'marketplace-views');

        // Registrar Observer de pedidos
        \Webkul\Sales\Models\Order::observe(
            \Custom\Marketplace\Observers\OrderObserver::class
        );
    }
}
