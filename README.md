# Tabel

A starter application for the **Tabel framework**: a small, dependency-free PHP framework, secure by default.

- PHP **8.2+** (`json`, `mbstring`, `openssl`, `pdo`, `fileinfo`; optional `gd`, `redis`)
- MySQL / MariaDB, SQLite or PostgreSQL
- no runtime packages besides the framework itself

## Quick start

```bash
git clone https://github.com/munenepeter/Tabel.git myapp && cd myapp
rm -rf .git && git init

composer install
php tabel key:generate          # creates .env from .env.example and sets APP_KEY
```

Edit `.env`: set `APP_ENV=local` while developing (detailed error pages), then your database settings
(`DB_CONNECTION=sqlite` needs no server). Then:

```bash
php tabel migrate               # applies database/schema.sql
php tabel serve                 # http://127.0.0.1:8000
```

`composer test` runs the application's tests, `php tabel list` shows every command.

> **Production:** `APP_ENV` defaults to `production`. Point the web server's document root at `public/`.
> See the deployment checklist in the framework guide. `.env` must never be committed or web-accessible.

## Layout

```
app/Controllers  your controllers (extend App\Controllers\Controller)
app/Models       models (declare $fillable!)
app/Console      your commands (register them in routes/console.php)
bootstrap/       app.php (web) and cli.php (console)
database/        schema.sql, SQLite files
public/          document root: index.php, css, js, uploads
routes/          web.php, console.php
storage/         cache, logs, sessions   (writable, never public)
views/           *.view.php
tests/           PHPUnit
```

## Everyday tasks

```php
// routes/web.php
Router::get('/posts/{id}', [PostController::class, 'show'])->name('post')->middleware('auth');

// app/Controllers/PostController.php
public function show(int $id) {
    return view('posts/show', ['post' => Post::findOrFail($id)]);   // 404 when missing
}

// views/posts/show.view.php   (escape output with e())
<h1><?= e($post->title) ?></h1>
<form method="post" action="/posts/<?= e($post->id) ?>/delete"><?= csrf_field() ?>...</form>
```

Styles: Tailwind is compiled, there is no CDN script. After adding classes to a view run `npm install && npm run build`
(`npm run watch` while developing).

## Documentation

The framework guide covers routing, middleware, validation, models, auth, sessions, cache and Redis, mail, uploads,
encryption, logging, errors and deployment: <https://github.com/munenepeter/framework/blob/main/docs/guide.md>.
Every environment option is documented in [`.env.example`](.env.example).
