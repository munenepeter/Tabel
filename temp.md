# Tabel - Documentation

> A minimal PHP framework for simple projects. No Eloquent, no bloat -
> raw PDO, a router, request handling, sessions, validation, and a handful
> of useful modules.

---

## Table of Contents

1. [Bootstrapping](#bootstrapping)
2. [Configuration](#configuration)
3. [Routing](#routing)
4. [Controllers](#controllers)
5. [Database](#database)
   - [Connection](#connection)
   - [QueryBuilder](#querybuilder)
   - [Models](#models)
6. [Paginator](#paginator)
7. [Request](#request)
8. [Session](#session)
9. [Auth](#auth)
10. [Middleware](#middleware)
11. [Helpers](#helpers)
12. [Logging](#logging)
13. [Testing](#testing)

---

## Bootstrapping

```php
// public/index.php
require_once __DIR__ . '/../vendor/autoload.php';

define('APP_ROOT', dirname(__DIR__));

App::getInstance(APP_ROOT)
    ->configure()           // loads .env, boots PDO connection
    ->withRouting([
        'web'     => APP_ROOT . '/routes/web.php',
        'console' => APP_ROOT . '/routes/console.php',
    ])
    ->create();
```

`configure()` boots the PDO connection and stores it in the container under `'pdo'`.
The `QueryBuilder` singleton is stored under `'db'`.

---

## Configuration

Tabel reads a `.env` file from `APP_ROOT`. Copy the example to get started:

```bash
cp .env.example .env
```

The format uses `SECTION_KEY=value` pairs:

```ini
APP_NAME=MyApp
APP_ENV=development

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myapp
DB_USERNAME=root
DB_PASSWORD=secret
```

SQLite is also supported - set `DB_CONNECTION=sqlite` and a file will be created
at `APP_ROOT/database/database.sqlite` automatically.

---

## Routing

Define routes in `routes/web.php`.

```php
use Tabel\Core\Router;

// Closure routes
Router::get('/', fn() => view('home'));
Router::post('/contact', fn() => view('contact'));

// Controller@method syntax
Router::get('/users',         'UserController@index');
Router::get('/users/{id}',    'UserController@show');
Router::post('/users',        'UserController@store');
Router::post('/users/{id}',   'UserController@update');

// Resource shorthand - registers index, create, show, update, delete
Router::resource('/posts', 'PostController');
```

Route parameters in `{braces}` are passed as positional arguments to the
controller method.

---

## Controllers

```php
namespace Tabel\Controllers;

use Tabel\Core\Middleware;

class UserController extends Middleware {

    public function index() {
        $users = \App\Models\User::all();
        return view('users/index', compact('users'));
    }

    public function show(string $id) {
        $user = \App\Models\User::findOrFail($id);
        return view('users/show', compact('user'));
    }

    public function store() {
        $this->middleware('auth');
        // ...
    }
}
```

---

## Database

### Connection

`Connection::make(array $config)` returns a raw `\PDO` instance.
The app bootstrapper calls this automatically - you rarely need it directly.

Supports MySQL/MariaDB and SQLite. Sets `ERRMODE_EXCEPTION` and
`ATTR_EMULATE_PREPARES=false` on MySQL.

### QueryBuilder

Available via `app()->get('db')`. Used internally by the Model layer but also
accessible directly for custom queries.

```php
$qb = app()->get('db');

// SELECT - returns array of stdClass objects
$rows = $qb->selectAll('posts');
$row  = $qb->selectById('posts', 42);
$rows = $qb->selectWhere('posts', 'status', 'published');
$rows = $qb->selectWhere('posts', 'views', 100, '>');   // operator support

// Custom SELECT
$rows = $qb->select(
    'SELECT * FROM posts WHERE created_at > :date',
    [':date' => '2025-01-01']
);

// INSERT - returns last insert id (string)
$id = $qb->insertRow('posts', ['title' => 'Hello', 'body' => '...']);

// UPDATE - returns affected row count
$affected = $qb->updateWhere('posts', ['title' => 'New Title'], 'id', 42);

// DELETE - returns affected row count
$affected = $qb->deleteWhere('posts', 'id', 42);

// COUNT
$count = $qb->countWhere('posts', 'status', 'draft');

// Raw SQL  (SELECT → array of objects, anything else → int)
$rows     = $qb->raw('SELECT id, title FROM posts WHERE views > :v', [':v' => 50]);
$affected = $qb->raw('UPDATE posts SET views = 0 WHERE status = :s', [':s' => 'archived']);

// INNER JOIN - returns plain associative arrays
$rows = $qb->join('posts', 'users', 'user_id', 'id');

// Paginated SELECT - two queries: COUNT(*) then LIMIT/OFFSET
$result = $qb->paginateTable('posts', perPage: 10, currentPage: 1);
// $result = ['total' => 120, 'items' => [...]]
```

All user-supplied values are bound through PDO prepared statements - never
interpolated into SQL strings.

### Models

Extend `Tabel\Database\Model`, declare `$table`, done.

```php
namespace App\Models;

use Tabel\Database\Model;

class Post extends Model {
    protected static string $table      = 'posts';
    protected static string $primaryKey = 'id';       // default: 'id'
    protected static bool   $timestamps = true;        // auto created_at / updated_at

    // Only these columns may be mass-assigned via create() / fill()
    protected static array $fillable = ['title', 'body', 'status', 'user_id'];

    // These columns are stripped from toArray() / toJson()
    protected static array $hidden = ['password'];
}
```

**Static query methods**

```php
$posts = Post::all();                          // all rows, ordered by created_at DESC
$post  = Post::find(1);                        // by PK, null if missing
$post  = Post::findOrFail(1);                  // throws RuntimeException if missing
$posts = Post::where('status', 'published');   // array of model instances
$posts = Post::where('id', 100, '>');          // operators: = < > <= >= != LIKE
$post  = Post::firstWhere('slug', 'hello');    // first match or null
$post  = Post::create(['title' => 'Hi', 'status' => 'draft']);
$total = Post::count();
$n     = Post::count('status', 'draft');
$rows  = Post::raw('SELECT id, title FROM posts WHERE views > :v', [':v' => 50]);
```

**Instance methods**

```php
$post = Post::find(1);

$post->update(['title' => 'New']);   // only dirty columns hit the DB
$post->title = 'Also fine';
$post->save();                        // insert if new, update if loaded
$post->delete();

$array = $post->toArray();            // respects $hidden
$json  = $post->toJson();
```

**Relationships** - not yet implemented. Use `raw()` + JOINs for now:

```php
$rows = Post::raw('
    SELECT posts.*, users.name AS author
    FROM posts
    INNER JOIN users ON posts.user_id = users.id
    WHERE posts.status = :status
', [':status' => 'published']);
```

---

## Paginator

Tabel has two pagination strategies. Pick based on where your data lives.

### DB-level pagination (recommended)

`Model::paginate()` and `Model::paginateWhere()` push `LIMIT` / `OFFSET` into
SQL. Only the rows for the requested page are ever fetched from the database -
the full table is never loaded into PHP.

```php
// All users, 15 per page
$result = User::paginate(15);

// Filtered - only published posts, 10 per page
$result = Post::paginateWhere('status', 'published', 10);

// Filtered with a custom operator
$result = Post::paginateWhere('views', 100, 10, '>');
```

The page number is resolved automatically from `$_GET['page']`.

**Working with the result (`LengthAwarePaginator`)**

```php
// Iterate the current page
foreach ($result->items() as $post) {
    echo $post->title;
}

// Metadata
$result->total;        // total rows in the query
$result->currentPage;
$result->lastPage;
$result->perPage;
$result->from;         // first item number on this page (1-indexed)
$result->to;           // last item number on this page
$result->hasPrev;      // bool
$result->hasNext;      // bool

// Render links in a view
echo $result->links();               // « Previous  Next »
echo $result->links('/posts');       // explicit base URI
echo $result->numberedLinks();       // «  1  2  [3]  4  …  10  »
echo $result->numberedLinks(3);      // wider sliding window

// JSON API
echo $result->toJson();
// {"data":[…],"total":100,"per_page":15,"current_page":2,
//  "last_page":7,"from":16,"to":30}
```

### In-memory pagination

Use `Paginator::paginate()` when the full dataset is already in memory (API
responses, CSVs, etc.). Avoid it for large DB result sets - it loads every row.

```php
use Tabel\Modules\Paginator;

$all    = Post::all();                          // loads entire table
$result = Paginator::paginate($all, 10);        // slices in PHP

// Same LengthAwarePaginator API as above
foreach ($result->items() as $post) { ... }
echo $result->links();
```

---

## Request

```php
use Tabel\Core\Request;

$req = Request::getInstance();

$req->input('name');               // sanitised GET/POST value
$req->input('age', 0);             // with default
$req->get('search');               // raw $_REQUEST value
$req->post('email');               // raw $_POST value
$req->has('name');                 // bool - key present?
$req->has(['name', 'email']);      // bool - all keys present?
$req->only(['name', 'email']);     // subset
$req->except(['password']);        // all except
$req->all();                       // everything
$req->header('Accept');
$req->ip();
$req->userAgent();
$req->isAjax();
$req->isSecure();
Request::method();                 // GET, POST, ...
Request::uri();                    // current URI path
Request::isCli();                  // running in CLI?
```

### Validation

```php
$valid = $req->validate([
    'email'    => 'required|email',
    'password' => 'required|secure',
    'username' => 'required|alphanumeric|min:3|max:32',
    'bio'      => 'max:500',
]);

if (!$valid) {
    $errors = $req->validator()->getErrors();
    // ['email' => 'The email is not a valid email address', ...]
}
```

Available rules:

| Rule | Description |
|---|---|
| `required` | Field must be present and non-empty |
| `email` | Valid email format |
| `min:n` | Minimum character length |
| `max:n` | Maximum character length |
| `between:n,m` | Length between n and m |
| `same:field` | Must match another field |
| `alphanumeric` | Letters and numbers only |
| `secure` | 8–64 chars, upper, lower, digit, special char |
| `string` | Must be a string |
| `disposable` | Rejects known disposable email domains |

### File Upload

```php
$path = $req->upload(
    $_FILES['avatar'],
    'uploads/avatars',                          // destination (relative to DOCUMENT_ROOT)
    5,                                          // max size in MB
    ['image/jpeg', 'image/png', 'image/webp']  // allowed MIME types
);

if ($path === null) {
    $errors = $req->getErrors();
}
```

---

## Session

```php
use Tabel\Modules\Session;

Session::make('key', 'value');   // set (no-op if already set)
Session::get('key');             // get (null if missing)
Session::unset('key');           // remove one key
Session::destroy();              // destroy entire session
```

---

## Auth

```php
use Tabel\Core\Auth;

Auth::login($email, $password);   // bool; locks out after 5 failures (15 min)
Auth::logout($user);
Auth::check();                    // bool - logged in?
Auth::user();                     // User model or null
Auth::hasRole('admin');           // bool
Auth::hasRole(['admin', 'mod']);  // bool - any of these roles
```

Rate-limiting: 5 failed attempts per email triggers a 15-minute session lockout.

The `auth()` helper returns a lightweight proxy object (or `false`) without
touching the DB:

```php
if (auth()) {
    echo auth()->username;
    echo auth()->email;
    auth()->logout();
}
```

---

## Middleware

Call `$this->middleware()` inside any controller method:

```php
$this->middleware('auth');    // redirect to /signin if not logged in
$this->middleware('admin');   // stub - add your own check
```

---

## Helpers

Global functions available after the autoloader runs:

| Helper | Description |
|---|---|
| `view($file, $data)` | Render `APP_ROOT/views/{file}.view.php` |
| `redirect($path)` | HTTP redirect and exit |
| `redirectback()` | Redirect to previous page |
| `abort($message, $code)` | Render error view and halt |
| `app()` | `App` singleton |
| `auth()` | Auth proxy object or `false` |
| `request($key, $default)` | Single request value |
| `session_get($key)` | Single session value |
| `logger($level, $message)` | Write to log file |
| `dd($var)` | Dump and die (highlighted in browser) |
| `asset($path)` | URL to `/public/{path}` |
| `url()` | Current full URL |
| `is_dev()` | `true` when `APP_ENV=development` |
| `truncate($text, $limit)` | Truncate with `…` |
| `time_ago($datetime)` | "3 hours ago" |
| `format_date($date)` | "4th Aug 2026" |
| `slug($string)` | URL-safe slug |
| `plural($word, $count)` | Simple English pluraliser |
| `singularize($word)` | Simple English singulariser |
| `build_table($array)` | Render an HTML table from a 2D array |

---

## Logging

Logs are written to `APP_ROOT/storage/logs/tabel.log` as newline-delimited JSON.
Each entry includes level, timestamp, request info, and your message.

```php
logger('Info',    'User signed in');
logger('Warning', 'Disk space low');
logger('Error',   'Query failed: ' . $e->getMessage());
logger('Debug',   'Cache miss for key: user_42');
```

---

## Testing

Tests use PHPUnit with an in-memory SQLite database - no external services needed.

```bash
# Run all tests
php vendor/phpunit/phpunit/phpunit --colors=always

# Or via the Composer script
composer test
```

Current coverage:

| Suite | File | Tests | What it covers |
|---|---|---|---|
| `QueryBuilderTest` | `tests/Database/QueryBuilderTest.php` | 22 | Core execute methods, all convenience helpers, raw SQL, operator validation |
| `ModelTest` | `tests/Database/ModelTest.php` | 27 | all(), find(), findOrFail(), where(), create(), update(), delete(), save(), count(), raw(), toArray(), magic accessors |
| `PaginationTest` | `tests/Database/PaginationTest.php` | 33 | QueryBuilder::paginateTable(), Model::paginate(), Model::paginateWhere(), LengthAwarePaginator metadata, Paginator in-memory slicing |

**Total: 82 tests, 148 assertions.**

### Writing a model test

The test suite injects PDO directly - no running app needed. Override the
protected `qb()` method in a local stub:

```php
class StubUser extends \Tabel\Database\Model {
    protected static string $table    = 'users';
    protected static array  $fillable = ['name', 'email'];

    protected static function qb(): \Tabel\Database\QueryBuilder {
        return \Tabel\Database\QueryBuilder::getInstance(MyTest::$pdo);
    }
}
```

---

## Todo

### Features
- [ ] Default `users` table migration + Auth UI flow
- [ ] Mailing module (`Mail` class is stubbed - needs SMTP / Mailgun adapter)
- [ ] Model relationships (`hasMany`, `belongsTo`) - use `raw()` + JOINs for now
- [ ] `is_unique` validation rule (needs QueryBuilder access in Validator)
- [ ] `PATCH` / `PUT` / `DELETE` HTTP verb support in Router
- [ ] `App::withMiddleware()` implementation (currently a stub)
- [ ] Named routes and `route()` helper
- [ ] View layout / template inheritance

### Tests still needed
- [ ] `RouterTest` - registration, parameter extraction, callable routes, 404
- [ ] `RequestTest` - sanitisation, `only()`, `except()`, file upload
- [ ] `ValidatorTest` - each rule, custom error messages
- [ ] `SessionTest` - `make`, `get`, `unset`, `destroy`
- [ ] `AuthTest` - login, lockout, `check()`, `user()`, `hasRole()`
- [ ] `ConfigTest` - `.env` parsing, variable interpolation, cache invalidation
- [ ] `LoggerTest` - write, flush, delete
- [ ] `UploadTest` - MIME validation, size check, save path
