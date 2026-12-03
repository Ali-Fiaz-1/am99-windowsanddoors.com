<?php
/**
 * Front controller — every page URL is routed here (see .htaccess).
 */
declare(strict_types=1);

// PHP built-in dev server: serve real files (assets, api) directly.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . urldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
    if (is_file($file) && $file !== __FILE__) {
        if (str_ends_with($file, '.php')) { require $file; return true; }
        return false;
    }
}

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/content.php';

$ROUTE = route_resolve();
http_response_code($ROUTE['status']);
require __DIR__ . '/pages/' . $ROUTE['page'] . '.php';
