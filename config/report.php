<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Auto Start Engine
    |--------------------------------------------------------------------------
    |
    | If true, the Go report engine will automatically start in the background
    | when the ServiceProvider boots, and configure its DB connection.
    |
    */
    'auto_start' => env('REPORT_ENGINE_AUTO_START', true),

    /*
    |--------------------------------------------------------------------------
    | Service Port
    |--------------------------------------------------------------------------
    |
    | The port on which the embedded Go service will listen.
    |
    */
    'port' => env('REPORT_ENGINE_PORT', 8081),

    /*
    |--------------------------------------------------------------------------
    | Security Key
    |--------------------------------------------------------------------------
    |
    | A shared secret to authenticate internal requests to the Go service.
    |
    */
    'secret_key' => env('REPORT_ENGINE_SECRET', 'laravel-go-sync'),
];
