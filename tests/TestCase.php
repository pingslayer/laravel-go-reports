<?php

namespace Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use LaravelGoReports\LaravelGoReportsServiceProvider;
use LaravelGoReports\JSONReport;

abstract class TestCase extends Orchestra
{
    /**
     * Get package providers.
     */
    protected function getPackageProviders($app)
    {
        return [
            LaravelGoReportsServiceProvider::class,
        ];
    }

    /**
     * Get package aliases.
     */
    protected function getPackageAliases($app)
    {
        return [
            'JSONReport' => JSONReport::class,
        ];
    }

    /**
     * Define environment setup.
     */
    protected function defineEnvironment($app)
    {
        // Setup default config for testing
        $app['config']->set('report.auto_start', false); // Don't start binary during tests
        $app['config']->set('report.port', 8081);
        $app['config']->set('report.secret_key', 'test-secret');
        
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }
}
