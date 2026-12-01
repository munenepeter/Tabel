<?php

use Tabel\Core\App;

return App::getInstance(dirname(__DIR__))
    ->configure()
    ->withRouting([
        'web'     => dirname(__DIR__) . '/routes/web.php',
        'console' => dirname(__DIR__) . '/routes/console.php',
    ])
    // Global middleware, run before routing on every request. Return null to continue,
    // or anything else to answer the request yourself
    
    //e.g when in maintenance mode, return a 503 response
    ->withMiddleware(function (\Tabel\Core\Request $request) {
        if (file_exists(dirname(__DIR__) . '/storage/maintenance.flag')) {
            throw new \Tabel\Core\HttpException(503, 'Back in a few minutes.');
        }
    })
    //
    // Take over error rendering (return true once you have sent a response):
    //
    // ->withExceptions(function (\Throwable $e): bool {
    //     return false;
    // })
    ->create();
