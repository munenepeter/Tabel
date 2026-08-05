<?php

use Tabel\Core\Router;
use App\Controllers\PagesController;
use Tabel\Controllers\SystemController;

// Pages
Router::get('/', [PagesController::class, 'index']);
Router::get('/docs', [PagesController::class, 'docs']);

// System - log viewer
Router::get('/system/logs',        [SystemController::class, 'index']);
Router::post('/system/logs/delete', [SystemController::class, 'deleteLogs']);
