<?php

/**
 * LOCAL DEVELOPMENT ONLY. Do not upload to the live server.
 *
 * Router for PHP's built-in web server. This project keeps index.php in the
 * project root (cPanel style), so `php artisan serve` cannot be used.
 *
 *   php -S 127.0.0.1:8000 local-server.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// Serve real files (theme CSS/JS, images, /public/...) directly.
if ($uri !== '/' && is_file(__DIR__ . $uri)) {
    return false;
}

require __DIR__ . '/index.php';
