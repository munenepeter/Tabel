<?php

// Test environment: production-like defaults, in-memory cache and no real mail.
define('APP_ROOT', dirname(__DIR__));

putenv('APP_ENV=testing');
putenv('CACHE_DRIVER=array');
putenv('MAIL_DRIVER=array');

require APP_ROOT . '/vendor/autoload.php';

\Tabel\Core\App::getInstance(APP_ROOT)->configure();
