<?php

namespace Farabi\GtmLoadLogger;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class GtmLoadLoggerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/gtm-load-logger.php', 'gtm-load-logger');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'gtm-load-logger');

        $this->publishes([
            __DIR__ . '/../config/gtm-load-logger.php' => config_path('gtm-load-logger.php'),
        ], 'gtm-load-logger-config');

        $this->publishes([
            __DIR__ . '/../database/migrations/create_gtm_load_logs_table.php.stub' =>
                database_path('migrations/' . date('Y_m_d_His') . '_create_gtm_load_logs_table.php'),
        ], 'gtm-load-logger-migrations');

        if (config('gtm-load-logger.routes.enabled', true)) {
            $this->registerRoutes();
        }
    }

    protected function registerRoutes(): void
    {
        Route::group([
            'prefix' => config('gtm-load-logger.routes.prefix', 'gtm-load-logger'),
            'middleware' => config('gtm-load-logger.routes.middleware', ['web']),
        ], function (): void {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        });
    }
}
