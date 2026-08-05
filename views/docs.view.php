<?php include_once 'base.view.php'; ?>

<div class="max-w-400 mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <!-- Page heading -->
    <div class="mb-8 border-b border-primary-lighter pb-6">
        <h1 class="text-4xl font-bold text-primary-dark mb-2">Documentation</h1>
        <p class="text-primary-medium">Tabel - a minimal PHP framework for simple projects. (no 3rd-party dependencies)</p>
        <div class="flex flex-wrap gap-2 mt-4">
            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-blue-50 text-primary-dark border border-primary-lighter">PHP &ge; 8.2</span>
            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-blue-50 text-primary-dark border border-primary-lighter">PDO (MySQL / SQLite)</span>
            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-blue-50 text-primary-dark border border-primary-lighter">Composer</span>
            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-yellow-50 text-yellow-800 border border-yellow-200">Experimental</span>
        </div>
    </div>

    <!-- Mobile ToC toggle -->
    <div class="lg:hidden mb-6">
        <button type="button" id="mobileTocToggle"
            class="w-full flex items-center justify-between px-4 py-3 border border-primary-lighter rounded-lg bg-blue-50 text-primary-dark font-semibold text-sm"
            aria-expanded="false" aria-controls="mobileToc">
            <span>On this page</span>
            <svg id="mobileTocChevron" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <nav id="mobileToc" class="hidden mt-2 p-4 border border-primary-lighter rounded-lg bg-white max-h-[60vh] overflow-y-auto"></nav>
    </div>

    <div class="lg:flex lg:gap-10 lg:items-start">

        <!-- Sidebar ToC -->
        <aside class="hidden lg:block w-64 shrink-0 sticky top-8 self-start max-h-[calc(100vh-4rem)] overflow-y-auto pr-2">
            <p class="text-xs font-semibold uppercase tracking-wide text-primary-medium mb-3 px-2">On this page</p>
            <nav id="sidebarToc" class="text-sm space-y-0.5">

                <div class="toc-group">
                    <a href="#requirements" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">Requirements &amp; Installation</a>
                </div>

                <div class="toc-group">
                    <a href="#bootstrapping" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">1. Bootstrapping</a>
                </div>

                <div class="toc-group">
                    <a href="#configuration" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">2. Configuration</a>
                </div>

                <div class="toc-group">
                    <a href="#routing" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">3. Routing</a>
                </div>

                <div class="toc-group">
                    <a href="#controllers" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">4. Controllers</a>
                </div>

                <div class="toc-group">
                    <a href="#database" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">5. Database</a>
                    <div class="ml-3 border-l border-primary-lighter pl-3 space-y-0.5 mt-0.5">
                        <a href="#connection" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">Connection</a>
                        <a href="#querybuilder" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">QueryBuilder</a>
                        <a href="#models" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">Models</a>
                    </div>
                </div>

                <div class="toc-group">
                    <a href="#paginator" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">6. Paginator</a>
                    <div class="ml-3 border-l border-primary-lighter pl-3 space-y-0.5 mt-0.5">
                        <a href="#db-pagination" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">DB-level pagination</a>
                        <a href="#memory-pagination" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">In-memory pagination</a>
                    </div>
                </div>

                <div class="toc-group">
                    <a href="#request" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">7. Request</a>
                    <div class="ml-3 border-l border-primary-lighter pl-3 space-y-0.5 mt-0.5">
                        <a href="#validation" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">Validation</a>
                        <a href="#file-upload" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">File Upload</a>
                    </div>
                </div>

                <div class="toc-group">
                    <a href="#session" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">8. Session</a>
                </div>

                <div class="toc-group">
                    <a href="#auth" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">9. Auth</a>
                </div>

                <div class="toc-group">
                    <a href="#middleware" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">10. Middleware</a>
                </div>

                <div class="toc-group">
                    <a href="#helpers" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">11. Helpers</a>
                </div>

                <div class="toc-group">
                    <a href="#logging" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">12. Logging</a>
                </div>

                <div class="toc-group">
                    <a href="#testing" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">13. Testing</a>
                    <div class="ml-3 border-l border-primary-lighter pl-3 space-y-0.5 mt-0.5">
                        <a href="#current-coverage" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">Current coverage</a>
                        <a href="#writing-a-model-test" class="toc-sublink block px-2 py-1 rounded-md text-xs text-gray-500 hover:bg-blue-50 hover:text-primary-dark transition">Writing a model test</a>
                    </div>
                </div>

                <div class="toc-group">
                    <a href="#roadmap" class="toc-link block px-2 py-1.5 rounded-md text-gray-600 hover:bg-blue-50 hover:text-primary-dark transition">14. Roadmap</a>
                </div>

            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 min-w-0">

            <!-- Requirements & Installation -->
            <section id="requirements" class="mb-16 scroll-mt-24">
                <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">Requirements &amp; Installation</h2>

                <h3 id="requirements-list" class="text-lg font-semibold text-primary-dark mt-4 mb-2 scroll-mt-24">Requirements</h3>
                <ul class="list-disc list-inside text-sm text-gray-600 space-y-1 mb-5">
                    <li>PHP <code class="bg-gray-100 px-1 rounded">&gt;= 8.2</code></li>
                    <li><code class="bg-gray-100 px-1 rounded">PDO</code> extension, with <code class="bg-gray-100 px-1 rounded">pdo_mysql</code> and/or <code class="bg-gray-100 px-1 rounded">pdo_sqlite</code></li>
                    <li>Composer</li>
                </ul>

                <h3 id="installation" class="text-lg font-semibold text-primary-dark mt-4 mb-2 scroll-mt-24">Installation</h3>
                <p class="text-gray-600 text-sm mb-3">There are no tagged releases yet, so require directly from the <code class="bg-gray-100 px-1 rounded">main</code> branch:</p>
                <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>composer require tabel/framework:dev-main</code></pre>

                <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
                    <strong>Note:</strong> Tabel is experimental and intended for small, simple PHP projects. For anything beyond that, the framework's own README recommends sticking with Laravel or Symfony.
                </div>
            </section>

            <!-- Sections -->
            <div class="space-y-16">

                <!-- Bootstrapping -->
                <section id="bootstrapping" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">1. Bootstrapping</h2>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-gray-400">// public/index.php</span>
require_once __DIR__ . <span class="text-green-400">'/../vendor/autoload.php'</span>;

define(<span class="text-green-400">'APP_ROOT'</span>, dirname(__DIR__));

App::getInstance(APP_ROOT)
    -&gt;configure()           <span class="text-gray-400">// loads .env, boots PDO connection</span>
    -&gt;withRouting([
        <span class="text-green-400">'web'</span>     =&gt; APP_ROOT . <span class="text-green-400">'/routes/web.php'</span>,
        <span class="text-green-400">'console'</span> =&gt; APP_ROOT . <span class="text-green-400">'/routes/console.php'</span>,
    ])
    -&gt;create();</code></pre>
                    <p class="mt-3 text-gray-600 text-sm"><code class="bg-gray-100 px-1 rounded">configure()</code> boots the PDO connection and stores it in the container under <code class="bg-gray-100 px-1 rounded">'pdo'</code>. The <code class="bg-gray-100 px-1 rounded">QueryBuilder</code> singleton is stored under <code class="bg-gray-100 px-1 rounded">'db'</code>.</p>
                </section>

                <!-- Configuration -->
                <section id="configuration" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">2. Configuration</h2>
                    <p class="text-gray-600 mb-3">Tabel reads a <code class="bg-gray-100 px-1 rounded">.env</code> file from <code class="bg-gray-100 px-1 rounded">APP_ROOT</code>. Copy the example to get started:</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>cp .env.example .env</code></pre>
                    <p class="text-gray-600 mt-3 mb-3">The format uses <code class="bg-gray-100 px-1 rounded">SECTION_KEY=value</code> pairs:</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-yellow-400">APP_NAME</span>=MyApp
<span class="text-yellow-400">APP_ENV</span>=development

<span class="text-yellow-400">DB_CONNECTION</span>=mysql
<span class="text-yellow-400">DB_HOST</span>=127.0.0.1
<span class="text-yellow-400">DB_PORT</span>=3306
<span class="text-yellow-400">DB_DATABASE</span>=myapp
<span class="text-yellow-400">DB_USERNAME</span>=root
<span class="text-yellow-400">DB_PASSWORD</span>=secret</code></pre>
                    <p class="text-gray-600 mt-3 text-sm">SQLite is also supported - set <code class="bg-gray-100 px-1 rounded">DB_CONNECTION=sqlite</code> and a file will be created at <code class="bg-gray-100 px-1 rounded">APP_ROOT/database/database.sqlite</code> automatically.</p>
                </section>

                <!-- Routing -->
                <section id="routing" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">3. Routing</h2>
                    <p class="text-gray-600 mb-3">Define routes in <code class="bg-gray-100 px-1 rounded">routes/web.php</code>.</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">use</span> Tabel\Core\Router;

<span class="text-gray-400">// Closure routes</span>
Router::get(<span class="text-green-400">'/'</span>, fn() =&gt; view(<span class="text-green-400">'home'</span>));
Router::post(<span class="text-green-400">'/contact'</span>, fn() =&gt; view(<span class="text-green-400">'contact'</span>));

<span class="text-gray-400">// Controller@method syntax</span>
Router::get(<span class="text-green-400">'/users'</span>,         <span class="text-green-400">'UserController@index'</span>);
Router::get(<span class="text-green-400">'/users/{id}'</span>,   [<span class="text-yellow-300">UserController::class</span>, <span class="text-green-400">'show'</span>]);
Router::post(<span class="text-green-400">'/users'</span>,        <span class="text-green-400">'UserController@store'</span>);
Router::post(<span class="text-green-400">'/users/{id}'</span>,   [<span class="text-yellow-300">UserController::class</span>, <span class="text-green-400">'update'</span>]);

<span class="text-gray-400">// Resource shorthand - registers index, create, show, update, delete</span>
Router::resource(<span class="text-green-400">'/posts'</span>, <span class="text-green-400">'PostController'</span>);
<span class="text-gray-400">// or passing the fully qualified class name</span>
Router::get(<span class="text-green-400">'/posts'</span>,   <span class="text-yellow-300">PostController::class</span>);</code></pre>
                    <p class="text-gray-600 mt-3 text-sm">Route parameters in <code class="bg-gray-100 px-1 rounded">{braces}</code> are passed as positional arguments to the controller method.</p>
                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
                        <strong>Note:</strong> <code class="bg-yellow-100 px-1 rounded">PATCH</code> / <code class="bg-yellow-100 px-1 rounded">PUT</code> / <code class="bg-yellow-100 px-1 rounded">DELETE</code> HTTP verbs and named routes with a <code class="bg-yellow-100 px-1 rounded">route()</code> helper are not implemented yet - currently on the framework roadmap.
                    </div>
                </section>

                <!-- Controllers -->
                <section id="controllers" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">4. Controllers</h2>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">namespace</span> Tabel\Controllers;

<span class="text-blue-400">use</span> Tabel\Core\MainController;

<span class="text-blue-400">class</span> <span class="text-yellow-300">UserController</span> <span class="text-blue-400">extends</span> MainController {

    <span class="text-blue-400">public function</span> <span class="text-green-300">index</span>() {
        $users = \App\Models\User::all();
        <span class="text-blue-400">return</span> view(<span class="text-green-400">'users/index'</span>, compact(<span class="text-green-400">'users'</span>));
    }

    <span class="text-blue-400">public function</span> <span class="text-green-300">show</span>(string $id) {
        $user = \App\Models\User::findOrFail($id);
        <span class="text-blue-400">return</span> view(<span class="text-green-400">'users/show'</span>, compact(<span class="text-green-400">'user'</span>));
    }

    <span class="text-blue-400">public function</span> <span class="text-green-300">store</span>() {
        $this-&gt;middleware(<span class="text-green-400">'auth'</span>);
        <span class="text-gray-400">// ...</span>
    }
}</code></pre>
                </section>

                <!-- Database -->
                <section id="database" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">5. Database</h2>

                    <h3 id="connection" class="text-lg font-semibold text-primary-dark mt-6 mb-2 scroll-mt-24">Connection</h3>
                    <p class="text-gray-600 text-sm mb-4"><code class="bg-gray-100 px-1 rounded">Connection::make(array $config)</code> returns a raw <code class="bg-gray-100 px-1 rounded">PDO</code> instance. The app bootstrapper calls this automatically - you rarely need it directly. Supports MySQL/MariaDB and SQLite, and sets <code class="bg-gray-100 px-1 rounded">ERRMODE_EXCEPTION</code> with <code class="bg-gray-100 px-1 rounded">ATTR_EMULATE_PREPARES=false</code> on MySQL.</p>

                    <h3 id="querybuilder" class="text-lg font-semibold text-primary-dark mt-6 mb-2 scroll-mt-24">QueryBuilder</h3>
                    <p class="text-gray-600 text-sm mb-3">Available via <code class="bg-gray-100 px-1 rounded">app()->get('db')</code>. Used internally by the Model layer but also accessible directly for custom queries.</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>$qb = app()-&gt;get(<span class="text-green-400">'db'</span>);

<span class="text-gray-400">// SELECT - returns array of stdClass objects</span>
$rows = $qb-&gt;selectAll(<span class="text-green-400">'posts'</span>);
$row  = $qb-&gt;selectById(<span class="text-green-400">'posts'</span>, 42);
$rows = $qb-&gt;selectWhere(<span class="text-green-400">'posts'</span>, <span class="text-green-400">'status'</span>, <span class="text-green-400">'published'</span>);
$rows = $qb-&gt;selectWhere(<span class="text-green-400">'posts'</span>, <span class="text-green-400">'views'</span>, 100, <span class="text-green-400">'&gt;'</span>);

<span class="text-gray-400">// Custom SELECT</span>
$rows = $qb-&gt;select(
    <span class="text-green-400">'SELECT * FROM posts WHERE created_at > :date'</span>,
    [<span class="text-green-400">':date'</span> =&gt; <span class="text-green-400">'2025-01-01'</span>]
);

<span class="text-gray-400">// INSERT - returns last insert id (string)</span>
$id = $qb-&gt;insertRow(<span class="text-green-400">'posts'</span>, [<span class="text-green-400">'title'</span> =&gt; <span class="text-green-400">'Hello'</span>, <span class="text-green-400">'body'</span> =&gt; <span class="text-green-400">'...'</span>]);

<span class="text-gray-400">// UPDATE - returns affected row count</span>
$affected = $qb-&gt;updateWhere(<span class="text-green-400">'posts'</span>, [<span class="text-green-400">'title'</span> =&gt; <span class="text-green-400">'New Title'</span>], <span class="text-green-400">'id'</span>, 42);

<span class="text-gray-400">// DELETE - returns affected row count</span>
$affected = $qb-&gt;deleteWhere(<span class="text-green-400">'posts'</span>, <span class="text-green-400">'id'</span>, 42);

<span class="text-gray-400">// COUNT</span>
$count = $qb-&gt;countWhere(<span class="text-green-400">'posts'</span>, <span class="text-green-400">'status'</span>, <span class="text-green-400">'draft'</span>);

<span class="text-gray-400">// Raw SQL (SELECT → array of objects, anything else → int)</span>
$rows     = $qb-&gt;raw(<span class="text-green-400">'SELECT id, title FROM posts WHERE views > :v'</span>, [<span class="text-green-400">':v'</span> =&gt; 50]);
$affected = $qb-&gt;raw(<span class="text-green-400">'UPDATE posts SET views = 0 WHERE status = :s'</span>, [<span class="text-green-400">':s'</span> =&gt; <span class="text-green-400">'archived'</span>]);

<span class="text-gray-400">// INNER JOIN - returns plain associative arrays</span>
$rows = $qb-&gt;join(<span class="text-green-400">'posts'</span>, <span class="text-green-400">'users'</span>, <span class="text-green-400">'user_id'</span>, <span class="text-green-400">'id'</span>);

<span class="text-gray-400">// Paginated SELECT - two queries: COUNT(*) then LIMIT/OFFSET</span>
$result = $qb-&gt;paginateTable(<span class="text-green-400">'posts'</span>, perPage: 10, currentPage: 1);
<span class="text-gray-400">// ['total' => 120, 'items' => [...]]</span></code></pre>
                    <p class="text-gray-600 text-sm mt-3">All user-supplied values are bound through PDO prepared statements - never interpolated directly into SQL strings.</p>

                    <h3 id="models" class="text-lg font-semibold text-primary-dark mt-6 mb-2 scroll-mt-24">Models</h3>
                    <p class="text-gray-600 text-sm mb-3">Extend <code class="bg-gray-100 px-1 rounded">Tabel\Database\Model</code>, declare <code class="bg-gray-100 px-1 rounded">$table</code>, done.</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">namespace</span> App\Models;

<span class="text-blue-400">use</span> Tabel\Database\Model;

<span class="text-blue-400">class</span> <span class="text-yellow-300">Post</span> <span class="text-blue-400">extends</span> Model {
    <span class="text-blue-400">protected static string</span> $table      = <span class="text-green-400">'posts'</span>;
    <span class="text-blue-400">protected static string</span> $primaryKey = <span class="text-green-400">'id'</span>;       <span class="text-gray-400">// default: 'id'</span>
    <span class="text-blue-400">protected static bool</span>   $timestamps = <span class="text-blue-400">true</span>;        <span class="text-gray-400">// auto created_at / updated_at</span>

    <span class="text-gray-400">// Only these columns may be mass-assigned via create() / fill()</span>
    <span class="text-blue-400">protected static array</span>  $fillable   = [<span class="text-green-400">'title'</span>, <span class="text-green-400">'body'</span>, <span class="text-green-400">'status'</span>, <span class="text-green-400">'user_id'</span>];

    <span class="text-gray-400">// These columns are stripped from toArray() / toJson()</span>
    <span class="text-blue-400">protected static array</span>  $hidden     = [<span class="text-green-400">'password'</span>];
}</code></pre>

                    <h4 class="text-base font-semibold text-primary-dark mt-5 mb-2">Static query methods</h4>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>$posts = Post::all();                          <span class="text-gray-400">// all rows, ordered by created_at DESC</span>
$post  = Post::find(1);                        <span class="text-gray-400">// by PK, null if missing</span>
$post  = Post::findOrFail(1);                  <span class="text-gray-400">// throws RuntimeException if missing</span>
$posts = Post::where(<span class="text-green-400">'status'</span>, <span class="text-green-400">'published'</span>);   <span class="text-gray-400">// array of model instances</span>
$posts = Post::where(<span class="text-green-400">'id'</span>, 100, <span class="text-green-400">'&gt;'</span>);    <span class="text-gray-400">// operators: = &lt; &gt; &lt;= &gt;= != LIKE</span>
$post  = Post::firstWhere(<span class="text-green-400">'slug'</span>, <span class="text-green-400">'hello'</span>);    <span class="text-gray-400">// first match or null</span>
$post  = Post::create([<span class="text-green-400">'title'</span> =&gt; <span class="text-green-400">'Hi'</span>, <span class="text-green-400">'status'</span> =&gt; <span class="text-green-400">'draft'</span>]);
$total = Post::count();
$n     = Post::count(<span class="text-green-400">'status'</span>, <span class="text-green-400">'draft'</span>);
$rows  = Post::raw(<span class="text-green-400">'SELECT id, title FROM posts WHERE views > :v'</span>, [<span class="text-green-400">':v'</span> =&gt; 50]);</code></pre>

                    <h4 class="text-base font-semibold text-primary-dark mt-5 mb-2">Instance methods</h4>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>$post = Post::find(1);

$post-&gt;update([<span class="text-green-400">'title'</span> =&gt; <span class="text-green-400">'New'</span>]);   <span class="text-gray-400">// only dirty columns hit the DB</span>
$post-&gt;title = <span class="text-green-400">'Also fine'</span>;
$post-&gt;save();                        <span class="text-gray-400">// insert if new, update if loaded</span>
$post-&gt;delete();

$array = $post-&gt;toArray();            <span class="text-gray-400">// respects $hidden</span>
$json  = $post-&gt;toJson();</code></pre>

                    <h4 class="text-base font-semibold text-primary-dark mt-5 mb-2">Relationships</h4>
                    <p class="text-gray-600 text-sm mb-3">Not yet implemented (<code class="bg-gray-100 px-1 rounded">hasMany</code> / <code class="bg-gray-100 px-1 rounded">belongsTo</code> are on the roadmap). Use <code class="bg-gray-100 px-1 rounded">raw()</code> with a JOIN for now:</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>$rows = Post::raw(<span class="text-green-400">'
    SELECT posts.*, users.name AS author
    FROM posts
    INNER JOIN users ON posts.user_id = users.id
    WHERE posts.status = :status
'</span>, [<span class="text-green-400">':status'</span> =&gt; <span class="text-green-400">'published'</span>]);</code></pre>

                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
                        <strong>Note:</strong> Relationships are not yet implemented. Use <code class="bg-yellow-100 px-1 rounded">raw()</code> with JOINs for now.
                    </div>
                </section>

                <!-- Paginator -->
                <section id="paginator" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">6. Paginator</h2>
                    <p class="text-gray-600 text-sm mb-4">Tabel has two pagination strategies. Pick based on where your data lives.</p>

                    <h3 id="db-pagination" class="text-lg font-semibold text-primary-dark mt-4 mb-2 scroll-mt-24">DB-level pagination (recommended)</h3>
                    <p class="text-gray-600 text-sm mb-3"><code class="bg-gray-100 px-1 rounded">Model::paginate()</code> and <code class="bg-gray-100 px-1 rounded">Model::paginateWhere()</code> push <code class="bg-gray-100 px-1 rounded">LIMIT</code> / <code class="bg-gray-100 px-1 rounded">OFFSET</code> into SQL - only the current page's rows are ever fetched from the database.</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-gray-400">// All users, 15 per page</span>
$result = User::paginate(15);

<span class="text-gray-400">// Filtered - only published posts, 10 per page</span>
$result = Post::paginateWhere(<span class="text-green-400">'status'</span>, <span class="text-green-400">'published'</span>, 10);

<span class="text-gray-400">// Filtered with a custom operator</span>
$result = Post::paginateWhere(<span class="text-green-400">'views'</span>, 100, 10, <span class="text-green-400">'&gt;'</span>);

<span class="text-gray-400">// The page number is resolved from $_GET['page'] automatically</span></code></pre>

                    <h4 class="text-base font-semibold text-primary-dark mt-5 mb-2">Working with the result (<code class="bg-gray-100 px-1 rounded font-normal">LengthAwarePaginator</code>)</h4>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">foreach</span> ($result-&gt;items() <span class="text-blue-400">as</span> $post) {
    echo $post-&gt;title;
}

<span class="text-gray-400">// Metadata</span>
$result-&gt;total;        <span class="text-gray-400">// total rows</span>
$result-&gt;currentPage;
$result-&gt;lastPage;
$result-&gt;perPage;
$result-&gt;from;         <span class="text-gray-400">// first item on this page (1-indexed)</span>
$result-&gt;to;
$result-&gt;hasPrev;      <span class="text-gray-400">// bool</span>
$result-&gt;hasNext;      <span class="text-gray-400">// bool</span>

<span class="text-gray-400">// Render links</span>
echo $result-&gt;links();                <span class="text-gray-400">// « Previous  Next »</span>
echo $result-&gt;links(<span class="text-green-400">'/posts'</span>);         <span class="text-gray-400">// explicit base URI</span>
echo $result-&gt;numberedLinks();        <span class="text-gray-400">// «  1  2  [3]  4  …  10  »</span>
echo $result-&gt;numberedLinks(3);       <span class="text-gray-400">// wider window</span>

<span class="text-gray-400">// JSON API</span>
echo $result-&gt;toJson();
<span class="text-gray-400">// {"data":[…],"total":100,"per_page":15,"current_page":2,
//  "last_page":7,"from":16,"to":30}</span></code></pre>

                    <h3 id="memory-pagination" class="text-lg font-semibold text-primary-dark mt-6 mb-2 scroll-mt-24">In-memory pagination</h3>
                    <p class="text-gray-600 text-sm mb-3">Use when the full dataset is already in memory (API responses, CSVs, etc.). Avoid for large DB result sets - it loads every row.</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">use</span> Tabel\Modules\Paginator;

$all    = Post::all();                          <span class="text-gray-400">// loads entire table</span>
$result = Paginator::paginate($all, 10);        <span class="text-gray-400">// slices in PHP</span>

<span class="text-gray-400">// Same LengthAwarePaginator API as above</span>
<span class="text-blue-400">foreach</span> ($result-&gt;items() <span class="text-blue-400">as</span> $post) { ... }
echo $result-&gt;links();</code></pre>
                </section>

                <!-- Request -->
                <section id="request" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">7. Request</h2>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">use</span> Tabel\Core\Request;

$req = Request::getInstance();

$req-&gt;input(<span class="text-green-400">'name'</span>);               <span class="text-gray-400">// sanitised GET/POST value</span>
$req-&gt;input(<span class="text-green-400">'age'</span>, 0);             <span class="text-gray-400">// with default</span>
$req-&gt;get(<span class="text-green-400">'search'</span>);               <span class="text-gray-400">// raw $_REQUEST value</span>
$req-&gt;post(<span class="text-green-400">'email'</span>);               <span class="text-gray-400">// raw $_POST value</span>
$req-&gt;has(<span class="text-green-400">'name'</span>);                 <span class="text-gray-400">// bool - key present?</span>
$req-&gt;has([<span class="text-green-400">'name'</span>, <span class="text-green-400">'email'</span>]);      <span class="text-gray-400">// bool - all keys present?</span>
$req-&gt;only([<span class="text-green-400">'name'</span>, <span class="text-green-400">'email'</span>]);     <span class="text-gray-400">// subset</span>
$req-&gt;except([<span class="text-green-400">'password'</span>]);        <span class="text-gray-400">// all except</span>
$req-&gt;all();                       <span class="text-gray-400">// everything</span>
$req-&gt;header(<span class="text-green-400">'Accept'</span>);
$req-&gt;ip();
$req-&gt;userAgent();
$req-&gt;isAjax();
$req-&gt;isSecure();
Request::method();                 <span class="text-gray-400">// GET, POST, ...</span>
Request::uri();                    <span class="text-gray-400">// current URI path</span>
Request::isCli();                  <span class="text-gray-400">// running in CLI?</span></code></pre>

                    <h3 id="validation" class="text-lg font-semibold text-primary-dark mt-6 mb-2 scroll-mt-24">Validation</h3>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>$valid = $req-&gt;validate([
    <span class="text-green-400">'email'</span>    =&gt; <span class="text-green-400">'required|email'</span>,
    <span class="text-green-400">'password'</span> =&gt; <span class="text-green-400">'required|secure'</span>,
    <span class="text-green-400">'username'</span> =&gt; <span class="text-green-400">'required|alphanumeric|min:3|max:32'</span>,
    <span class="text-green-400">'bio'</span>      =&gt; <span class="text-green-400">'max:500'</span>,
]);

<span class="text-blue-400">if</span> (!$valid) {
    $errors = $req-&gt;validator()-&gt;getErrors();
    <span class="text-gray-400">// ['email' => 'The email is not a valid email address', ...]</span>
}</code></pre>

                    <div class="mt-4 overflow-hidden border border-primary-lighter rounded-lg">
                        <table class="w-full text-sm">
                            <thead class="bg-primary-dark text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">Rule</th>
                                    <th class="px-4 py-2 text-left font-semibold">Description</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-primary-lighter">
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">required</td><td class="px-4 py-2 text-gray-600">Field must be present and non-empty</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">email</td><td class="px-4 py-2 text-gray-600">Valid email format</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">min:n</td><td class="px-4 py-2 text-gray-600">Minimum character length</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">max:n</td><td class="px-4 py-2 text-gray-600">Maximum character length</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">between:n,m</td><td class="px-4 py-2 text-gray-600">Length between n and m</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">same:field</td><td class="px-4 py-2 text-gray-600">Must match another field</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">alphanumeric</td><td class="px-4 py-2 text-gray-600">Letters and numbers only</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">secure</td><td class="px-4 py-2 text-gray-600">8–64 chars, upper, lower, digit, special char</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">string</td><td class="px-4 py-2 text-gray-600">Must be a string</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">disposable</td><td class="px-4 py-2 text-gray-600">Rejects known disposable email domains</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
                        <strong>Note:</strong> An <code class="bg-yellow-100 px-1 rounded">is_unique</code> rule is planned but needs QueryBuilder access wired into the Validator first.
                    </div>

                    <h3 id="file-upload" class="text-lg font-semibold text-primary-dark mt-6 mb-2 scroll-mt-24">File Upload</h3>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>$path = $req-&gt;upload(
    $_FILES[<span class="text-green-400">'avatar'</span>],
    <span class="text-green-400">'uploads/avatars'</span>,                          <span class="text-gray-400">// destination (relative to DOCUMENT_ROOT)</span>
    5,                                            <span class="text-gray-400">// max size in MB</span>
    [<span class="text-green-400">'image/jpeg'</span>, <span class="text-green-400">'image/png'</span>, <span class="text-green-400">'image/webp'</span>]   <span class="text-gray-400">// allowed MIME types</span>
);

<span class="text-blue-400">if</span> ($path === <span class="text-blue-400">null</span>) {
    $errors = $req-&gt;getErrors();
}</code></pre>
                </section>

                <!-- Session -->
                <section id="session" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">8. Session</h2>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">use</span> Tabel\Modules\Session;

Session::make(<span class="text-green-400">'key'</span>, <span class="text-green-400">'value'</span>);   <span class="text-gray-400">// set (no-op if already set)</span>
Session::get(<span class="text-green-400">'key'</span>);             <span class="text-gray-400">// get (null if missing)</span>
Session::unset(<span class="text-green-400">'key'</span>);           <span class="text-gray-400">// remove one key</span>
Session::destroy();              <span class="text-gray-400">// destroy entire session</span></code></pre>
                </section>

                <!-- Auth -->
                <section id="auth" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">9. Auth</h2>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">use</span> Tabel\Core\Auth;

Auth::login($email, $password);   <span class="text-gray-400">// bool; locks out after 5 failures (15 min)</span>
Auth::logout($user);
Auth::check();                    <span class="text-gray-400">// bool - logged in?</span>
Auth::user();                     <span class="text-gray-400">// User model or null</span>
Auth::hasRole(<span class="text-green-400">'admin'</span>);            <span class="text-gray-400">// bool</span>
Auth::hasRole([<span class="text-green-400">'admin'</span>, <span class="text-green-400">'mod'</span>]);  <span class="text-gray-400">// bool - any of these roles</span></code></pre>
                    <p class="text-gray-600 text-sm mt-3">Rate-limiting: 5 failed attempts per email triggers a 15-minute session lockout.</p>
                    <p class="text-gray-600 text-sm mt-3 mb-3">The <code class="bg-gray-100 px-1 rounded">auth()</code> helper returns a lightweight proxy object (or <code class="bg-gray-100 px-1 rounded">false</code>) without touching the DB:</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">if</span> (auth()) {
    echo auth()-&gt;username;
    echo auth()-&gt;email;
    auth()-&gt;logout();
}</code></pre>
                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
                        <strong>Note:</strong> There's no default <code class="bg-yellow-100 px-1 rounded">users</code> table migration or Auth UI flow bundled yet - you'll need to create your own <code class="bg-yellow-100 px-1 rounded">users</code> table and sign-in views.
                    </div>
                </section>

                <!-- Middleware -->
                <section id="middleware" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">10. Middleware</h2>
                    <p class="text-gray-600 text-sm mb-3">Call <code class="bg-gray-100 px-1 rounded">$this->middleware()</code> inside any controller method:</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>$this-&gt;middleware(<span class="text-green-400">'auth'</span>);    <span class="text-gray-400">// redirect to /signin if not logged in</span>
$this-&gt;middleware(<span class="text-green-400">'admin'</span>);   <span class="text-gray-400">// stub - add your own check</span></code></pre>
                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
                        <strong>Note:</strong> Global middleware registration via <code class="bg-yellow-100 px-1 rounded">App::withMiddleware()</code> is currently a stub - only per-method middleware inside controllers works today.
                    </div>
                </section>

                <!-- Helpers -->
                <section id="helpers" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">11. Helpers</h2>
                    <p class="text-gray-600 text-sm mb-4">Global functions available after the autoloader runs:</p>
                    <div class="overflow-hidden border border-primary-lighter rounded-lg">
                        <table class="w-full text-sm">
                            <thead class="bg-primary-dark text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">Helper</th>
                                    <th class="px-4 py-2 text-left font-semibold">Description</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-primary-lighter">
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">view($file, $data)</td><td class="px-4 py-2 text-gray-600">Render <code class="bg-gray-100 px-1 rounded">APP_ROOT/views/{file}.view.php</code></td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">redirect($path)</td><td class="px-4 py-2 text-gray-600">HTTP redirect and exit</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">redirectback()</td><td class="px-4 py-2 text-gray-600">Redirect to previous page</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">abort($message, $code)</td><td class="px-4 py-2 text-gray-600">Render error view and halt</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">app()</td><td class="px-4 py-2 text-gray-600">App singleton</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">auth()</td><td class="px-4 py-2 text-gray-600">Auth proxy object or <code class="bg-gray-100 px-1 rounded">false</code></td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">request($key, $default)</td><td class="px-4 py-2 text-gray-600">Single request value</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">session_get($key)</td><td class="px-4 py-2 text-gray-600">Single session value</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">logger($level, $message)</td><td class="px-4 py-2 text-gray-600">Write to log file</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">dd($var)</td><td class="px-4 py-2 text-gray-600">Dump and die (highlighted in browser)</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">asset($path)</td><td class="px-4 py-2 text-gray-600">URL to <code class="bg-gray-100 px-1 rounded">/public/{path}</code></td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">url()</td><td class="px-4 py-2 text-gray-600">Current full URL</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">is_dev()</td><td class="px-4 py-2 text-gray-600"><code class="bg-gray-100 px-1 rounded">true</code> when <code class="bg-gray-100 px-1 rounded">APP_ENV=development</code></td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">truncate($text, $limit)</td><td class="px-4 py-2 text-gray-600">Truncate with <code class="bg-gray-100 px-1 rounded">…</code></td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">time_ago($datetime)</td><td class="px-4 py-2 text-gray-600">"3 hours ago"</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">format_date($date)</td><td class="px-4 py-2 text-gray-600">"4th Aug 2026"</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">slug($string)</td><td class="px-4 py-2 text-gray-600">URL-safe slug</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">plural($word, $count)</td><td class="px-4 py-2 text-gray-600">Simple English pluraliser</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">singularize($word)</td><td class="px-4 py-2 text-gray-600">Simple English singulariser</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">build_table($array)</td><td class="px-4 py-2 text-gray-600">Render an HTML table from a 2D array</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Logging -->
                <section id="logging" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">12. Logging</h2>
                    <p class="text-gray-600 text-sm mb-3">Logs are written to <code class="bg-gray-100 px-1 rounded">APP_ROOT/storage/logs/tabel.log</code> as newline-delimited JSON. Each entry includes level, timestamp, request info, and your message.</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code>logger(<span class="text-green-400">'Info'</span>,    <span class="text-green-400">'User signed in'</span>);
logger(<span class="text-green-400">'Warning'</span>, <span class="text-green-400">'Disk space low'</span>);
logger(<span class="text-green-400">'Error'</span>,   <span class="text-green-400">'Query failed: '</span> . $e-&gt;getMessage());
logger(<span class="text-green-400">'Debug'</span>,   <span class="text-green-400">'Cache miss for key: user_42'</span>);</code></pre>
                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800">
                        <strong>Note:</strong> The mailing module (<code class="bg-yellow-100 px-1 rounded">Mail</code>) is stubbed and needs an SMTP/Mailgun-style adapter before it's usable.
                    </div>
                </section>

                <!-- Testing -->
                <section id="testing" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">13. Testing</h2>
                    <p class="text-gray-600 text-sm mb-3">Tests use PHPUnit with an in-memory SQLite database - no external services needed.</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-gray-400"># Run all tests</span>
php vendor/phpunit/phpunit/phpunit --colors=always

<span class="text-gray-400"># Or via the Composer script</span>
composer test</code></pre>

                    <h3 id="current-coverage" class="text-lg font-semibold text-primary-dark mt-6 mb-3 scroll-mt-24">Current coverage</h3>
                    <div class="overflow-hidden border border-primary-lighter rounded-lg">
                        <table class="w-full text-sm">
                            <thead class="bg-primary-dark text-white">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">Suite</th>
                                    <th class="px-4 py-2 text-left font-semibold">File</th>
                                    <th class="px-4 py-2 text-left font-semibold">Tests</th>
                                    <th class="px-4 py-2 text-left font-semibold">What it covers</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-primary-lighter">
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">QueryBuilderTest</td><td class="px-4 py-2 font-mono text-xs text-gray-500">tests/Database/QueryBuilderTest.php</td><td class="px-4 py-2 text-gray-600">22</td><td class="px-4 py-2 text-gray-600">Core execute methods, all convenience helpers, raw SQL, operator validation</td></tr>
                                <tr class="bg-blue-50"><td class="px-4 py-2 font-mono text-primary-medium">ModelTest</td><td class="px-4 py-2 font-mono text-xs text-gray-500">tests/Database/ModelTest.php</td><td class="px-4 py-2 text-gray-600">27</td><td class="px-4 py-2 text-gray-600">all(), find(), findOrFail(), where(), create(), update(), delete(), save(), count(), raw(), toArray(), magic accessors</td></tr>
                                <tr class="bg-white"><td class="px-4 py-2 font-mono text-primary-medium">PaginationTest</td><td class="px-4 py-2 font-mono text-xs text-gray-500">tests/Database/PaginationTest.php</td><td class="px-4 py-2 text-gray-600">33</td><td class="px-4 py-2 text-gray-600">QueryBuilder::paginateTable(), Model::paginate(), Model::paginateWhere(), LengthAwarePaginator metadata, in-memory slicing</td></tr>
                            </tbody>
                            <tfoot class="bg-primary-dark text-white">
                                <tr>
                                    <td class="px-4 py-2 font-semibold" colspan="2">Total</td>
                                    <td class="px-4 py-2 font-semibold">82 tests</td>
                                    <td class="px-4 py-2 text-gray-200">148 assertions</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <h3 id="writing-a-model-test" class="text-lg font-semibold text-primary-dark mt-6 mb-2 scroll-mt-24">Writing a model test</h3>
                    <p class="text-gray-600 text-sm mb-3">The test suite injects PDO directly - no running app needed. Override the protected <code class="bg-gray-100 px-1 rounded">qb()</code> method in a local stub:</p>
                    <pre class="bg-gray-900 text-gray-100 rounded-lg p-4 overflow-x-auto text-sm"><code><span class="text-blue-400">class</span> <span class="text-yellow-300">StubUser</span> <span class="text-blue-400">extends</span> \Tabel\Database\Model {
    <span class="text-blue-400">protected static string</span> $table    = <span class="text-green-400">'users'</span>;
    <span class="text-blue-400">protected static array</span>  $fillable = [<span class="text-green-400">'name'</span>, <span class="text-green-400">'email'</span>];

    <span class="text-blue-400">protected static function</span> <span class="text-green-300">qb</span>(): \Tabel\Database\QueryBuilder {
        <span class="text-blue-400">return</span> \Tabel\Database\QueryBuilder::getInstance(MyTest::$pdo);
    }
}</code></pre>
                </section>

                <!-- Roadmap (from framework README Todo) -->
                <section id="roadmap" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold text-primary-dark mb-4 pb-2 border-b border-primary-lighter">14. Roadmap</h2>
                    <p class="text-gray-600 text-sm mb-4">Tabel is actively evolving. Below is what's tracked as not-yet-implemented in the framework's own README.</p>

                    <h3 class="text-lg font-semibold text-primary-dark mt-4 mb-2">Planned features</h3>
                    <ul class="list-disc list-inside text-sm text-gray-600 space-y-1 mb-5">
                        <li>Default <code class="bg-gray-100 px-1 rounded">users</code> table migration + Auth UI flow</li>
                        <li>Mailing module - <code class="bg-gray-100 px-1 rounded">Mail</code> class is stubbed, needs an SMTP/Mailgun adapter</li>
                        <li>Model relationships (<code class="bg-gray-100 px-1 rounded">hasMany</code>, <code class="bg-gray-100 px-1 rounded">belongsTo</code>) - use <code class="bg-gray-100 px-1 rounded">raw()</code> + JOINs for now</li>
                        <li><code class="bg-gray-100 px-1 rounded">is_unique</code> validation rule (needs QueryBuilder access in Validator)</li>
                        <li><code class="bg-gray-100 px-1 rounded">PATCH</code> / <code class="bg-gray-100 px-1 rounded">PUT</code> / <code class="bg-gray-100 px-1 rounded">DELETE</code> HTTP verb support in the Router</li>
                        <li><code class="bg-gray-100 px-1 rounded">App::withMiddleware()</code> implementation (currently a stub)</li>
                        <li>Named routes and a <code class="bg-gray-100 px-1 rounded">route()</code> helper</li>
                        <li>View layout / template inheritance</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-primary-dark mt-6 mb-2">Tests still needed</h3>
                    <ul class="list-disc list-inside text-sm text-gray-600 space-y-1 mb-5">
                        <li><code class="bg-gray-100 px-1 rounded">RouterTest</code> - registration, parameter extraction, callable routes, 404</li>
                        <li><code class="bg-gray-100 px-1 rounded">RequestTest</code> - sanitisation, <code class="bg-gray-100 px-1 rounded">only()</code>, <code class="bg-gray-100 px-1 rounded">except()</code>, file upload</li>
                        <li><code class="bg-gray-100 px-1 rounded">ValidatorTest</code> - each rule, custom error messages</li>
                        <li><code class="bg-gray-100 px-1 rounded">SessionTest</code> - <code class="bg-gray-100 px-1 rounded">make</code>, <code class="bg-gray-100 px-1 rounded">get</code>, <code class="bg-gray-100 px-1 rounded">unset</code>, <code class="bg-gray-100 px-1 rounded">destroy</code></li>
                        <li><code class="bg-gray-100 px-1 rounded">AuthTest</code> - login, lockout, <code class="bg-gray-100 px-1 rounded">check()</code>, <code class="bg-gray-100 px-1 rounded">user()</code>, <code class="bg-gray-100 px-1 rounded">hasRole()</code></li>
                        <li><code class="bg-gray-100 px-1 rounded">ConfigTest</code> - <code class="bg-gray-100 px-1 rounded">.env</code> parsing, variable interpolation, cache invalidation</li>
                        <li><code class="bg-gray-100 px-1 rounded">LoggerTest</code> - write, flush, delete</li>
                        <li><code class="bg-gray-100 px-1 rounded">UploadTest</code> - MIME validation, size check, save path</li>
                    </ul>

                    <div class="p-4 bg-blue-50 border border-primary-lighter rounded-lg text-sm text-primary-dark">
                        <strong>License:</strong> Be free, you can do anything with the code.
                    </div>
                </section>

            </div><!-- /space-y-16 -->

            <!-- Back to top -->
            <div class="mt-16 pt-6 border-t border-primary-lighter text-center">
                <a href="#" class="text-sm text-primary hover:text-primary-dark hover:underline transition">↑ Back to top</a>
            </div>

        </div><!-- /main content -->

    </div><!-- /lg:flex -->

</div>

<style>
    .toc-link.is-active,
    .toc-sublink.is-active {
        color: var(--color-primary-dark, #1e3a8a);
        background-color: var(--color-blue-50, #eff6ff);
        font-weight: 600;
    }
</style>

<script>
(function () {
    var sidebarNav = document.getElementById('sidebarToc');
    var mobileNav = document.getElementById('mobileToc');
    var toggleBtn = document.getElementById('mobileTocToggle');
    var chevron = document.getElementById('mobileTocChevron');

    // Mirror the sidebar ToC markup into the mobile drawer so there's one source of truth.
    if (sidebarNav && mobileNav) {
        mobileNav.innerHTML = sidebarNav.innerHTML;
    }

    // Mobile toggle behaviour
    if (toggleBtn && mobileNav) {
        toggleBtn.addEventListener('click', function () {
            var isHidden = mobileNav.classList.contains('hidden');
            mobileNav.classList.toggle('hidden');
            toggleBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            if (chevron) chevron.classList.toggle('rotate-180');
        });

        // Close the mobile drawer after a link is tapped
        mobileNav.addEventListener('click', function (e) {
            var link = e.target.closest('a');
            if (link) {
                mobileNav.classList.add('hidden');
                toggleBtn.setAttribute('aria-expanded', 'false');
                if (chevron) chevron.classList.remove('rotate-180');
            }
        });
    }

    // Scrollspy: highlight the active ToC entry as sections/sub-headings scroll into view
    var allLinks = document.querySelectorAll('.toc-link, .toc-sublink');
    var targets = [];
    allLinks.forEach(function (link) {
        var id = link.getAttribute('href').slice(1);
        var el = document.getElementById(id);
        if (el) targets.push({ id: id, el: el, link: link });
    });

    var mobileLinks = mobileNav ? mobileNav.querySelectorAll('.toc-link, .toc-sublink') : [];

    function setActive(id) {
        allLinks.forEach(function (l) { l.classList.remove('is-active'); });
        mobileLinks.forEach(function (l) { l.classList.remove('is-active'); });

        var selector = 'a[href="#' + id + '"]';
        document.querySelectorAll(selector).forEach(function (l) {
            if (l.classList.contains('toc-link') || l.classList.contains('toc-sublink')) {
                l.classList.add('is-active');
            }
        });
    }

    if ('IntersectionObserver' in window && targets.length) {
        var observer = new IntersectionObserver(function (entries) {
            var visible = entries
                .filter(function (e) { return e.isIntersecting; })
                .sort(function (a, b) { return a.boundingClientRect.top - b.boundingClientRect.top; });

            if (visible.length > 0) {
                setActive(visible[0].target.id);
            }
        }, {
            rootMargin: '-90px 0px -70% 0px',
            threshold: 0
        });

        targets.forEach(function (t) { observer.observe(t.el); });
    }
})();
</script>

<?php include_once 'sections/footer.view.php' ?>