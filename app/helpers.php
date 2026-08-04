<?php

/**
 *  project-specific helper functions below.
 */

if (!function_exists('storage_path')) {
    /**
     * Resolve a path relative to the application storage directory.
     */
    function storage_path(string $path = ''): string {
        $base = defined('APP_ROOT') ? APP_ROOT : dirname(__DIR__);
        return rtrim($base, '/\\') . DIRECTORY_SEPARATOR . 'storage' . ($path !== '' ? DIRECTORY_SEPARATOR . ltrim($path, '/\\') : '');
    }
}
