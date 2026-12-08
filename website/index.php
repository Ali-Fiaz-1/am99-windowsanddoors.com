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

// The dashboard has its own login, headers and views; it never touches the public routing below.
$adminPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (preg_match('#^' . preg_quote(BASE_URL, '#') . '/admin(/|$)#', $adminPath)) {
    require __DIR__ . '/app/admin.php';
    exit;
}

// A scheduled page is due: publish it now (the only time a public visit touches the database).
if ((published_all()['_next'] ?? PHP_INT_MAX) <= time()) {
    try {
        foreach (['db', 'pages', 'sections', 'richtext', 'manage'] as $part) require __DIR__ . "/app/$part.php";
        run_scheduled();
        published_all(true);
    } catch (Throwable $e) {
        error_log('[AM99 schedule] ' . $e->getMessage());
    }
}

require __DIR__ . '/includes/content.php';

$ROUTE = route_resolve();
http_response_code($ROUTE['status']);

// Plain page views are identical for every visitor, so the CDN may keep them for a few minutes
// (browsers always revalidate). Anything with a query string (?sent=1, ?service=…) is never shared.
header(
    $ROUTE['status'] === 200 && ($_SERVER['QUERY_STRING'] ?? '') === ''
        ? 'Cache-Control: public, max-age=0, s-maxage=300, stale-while-revalidate=600'
        : 'Cache-Control: private, no-cache'
);
require __DIR__ . '/pages/' . $ROUTE['page'] . '.php';
