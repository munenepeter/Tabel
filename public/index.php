<?php

/**
 * Front controller: every web request starts here.
 * Borrowed from Laravel: load the autoloader and the app, then handle the request.
 */

if (PHP_VERSION_ID < 80200) {
    http_response_code(500);
    exit('This application needs PHP 8.2 or newer.');
}

if (!defined('APP_ROOT')) {
    // the project root, one level above public/ (no trailing slash)
    define('APP_ROOT', dirname(__DIR__));
}

require APP_ROOT . '/vendor/autoload.php';

// Bootstrap the application and handle the request...
(require_once APP_ROOT . '/bootstrap/app.php');
