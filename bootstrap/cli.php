<?php

use Tabel\Core\App;

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

$app = App::getInstance(APP_ROOT)
    ->configure()
    ->withRouting([
        'web'     => APP_ROOT . '/routes/web.php',
        'console' => APP_ROOT . '/routes/console.php',
    ]);

if (php_sapi_name() === 'cli') {
    return $app->create();
}
