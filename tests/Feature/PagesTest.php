<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use Tabel\Core\HttpException;
use Tabel\Core\Router;

/**
 * Smoke tests: every page of the skeleton renders. (A scaffold whose home page
 * threw "Call to a member function user() on false" once shipped without this.)
 */
class PagesTest extends TestCase {

    protected function setUp(): void {
        $_SESSION = [];
        Router::flush();
        Router::load(APP_ROOT . '/routes/web.php');
    }

    private function get(string $uri): string {
        ob_start();
        try {
            $result = (new Router)->direct($uri, 'GET');
            return ob_get_clean() . (is_string($result) ? $result : '');
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }

    public function testHomePageRenders(): void {
        $html = $this->get('/');
        $this->assertStringContainsString('<h1', $html);
        $this->assertStringContainsString('Tabel', $html);
        $this->assertStringContainsString('css/main.css', $html, 'compiled CSS, not a CDN script');
        $this->assertStringNotContainsString('cdn.tailwindcss.com', $html);
    }

    public function testDocsPageRenders(): void {
        $this->assertStringContainsString('Documentation', $this->get('/docs'));
    }

    public function testUnknownPageIs404(): void {
        $this->expectException(HttpException::class);
        $this->expectExceptionCode(404);
        $this->get('/no-such-page');
    }

    public function testLogViewerRequiresAnAdmin(): void {
        // guests are redirected / refused; the `admin` middleware must be on these routes
        $rows = array_column(Router::listing(), null, 'uri');
        $this->assertStringContainsString('admin', $rows['/system/logs']['middleware']);
        $this->assertStringContainsString('admin', $rows['/system/logs/delete']['middleware']);
    }

    public function testEveryRouteHandlerExists(): void {
        foreach (Router::listing() as $row) {
            if ($row['action'] === 'Closure') {
                continue;
            }
            [$class, $method] = explode('@', $row['action']);
            $this->assertTrue(class_exists($class), "{$row['uri']}: {$class} is missing");
            $this->assertTrue(method_exists($class, $method), "{$row['uri']}: {$class}::{$method}() is missing");
        }
    }
}
