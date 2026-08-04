<?php

use Tabel\Core\App;

return App::getInstance(dirname(__DIR__))
    ->configure()
    ->withRouting([
        'web'     => dirname(__DIR__) . '/routes/web.php',
        'console' => dirname(__DIR__) . '/routes/console.php',
    ])
    ->withMiddleware(function () {
        //
    })
    ->withExceptions(function () {
        //
    })
    ->create();
