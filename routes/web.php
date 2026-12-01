<?php

use App\Controllers\PagesController;
use Tabel\Controllers\SystemController;
use Tabel\Core\Router;

// Pages
Router::get('/', [PagesController::class, 'index'])->name('home');
Router::get('/docs', [PagesController::class, 'docs'])->name('docs');

// System: log viewer, admins only (the `admin` middleware also requires a login)
Router::group(['prefix' => 'system', 'middleware' => ['admin']], function () {
    Router::get('/logs', [SystemController::class, 'index']);
    Router::post('/logs/delete', [SystemController::class, 'deleteLogs']);
});

/*
| More examples
|
|   Router::get('/users/{id}', [UserController::class, 'show']);            // {id} = one path segment
|   Router::get('/posts/{id:\d+}', [PostController::class, 'show']);        // custom pattern
|   Router::get('/account', [AccountController::class, 'edit'])->middleware('auth');
|   Router::post('/api/search', [ApiController::class, 'search'])->middleware('throttle:30,1');
|
| Closures work too, but cannot be cached by `php tabel route:cache`.
| Run `php tabel route:list` to see everything that is registered.
*/
