<?php

namespace LaravelGoReports;

use Illuminate\Support\ServiceProvider;

class LaravelGoReportsServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Register Service Manager
        $this->app->singleton(ServiceManager::class, function ($app) {
            return new ServiceManager();
        });

        // Register HTTP Client Engine
        $this->app->singleton(ReportClient::class, function ($app) {
            return new ReportClient(
                '127.0.0.1',
                config('report.port', 8081),
                config('report.secret_key', 'laravel-go-sync')
            );
        });

        // Register Facade instance
        $this->app->singleton('report.engine', function ($app) {
            return $app->make(ReportClient::class);
        });
    }

    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/report.php' => config_path('report.php'),
        ], 'config');
        
        // Ensure Go Service runs
        if (config('report.auto_start', true)) {
            $manager = $this->app->make(ServiceManager::class);
            if (!$manager->isRunning()) {
                $manager->start();
                // Brief pause to let Go's HTTP server bind
                usleep(500000); // 500ms
            }
            
            // Send /init payload establishing DB connection pool
            $this->app->make(ReportClient::class)->initializeDB();
        }
    }
}
