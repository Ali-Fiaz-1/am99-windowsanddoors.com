<?php
/**
 * Values published from the dashboard. Public requests read this small JSON copy and never touch
 * the database, so the site stays up if MySQL is down. No copy = the built-in values are used.
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const PUBLISHED_FILE = '/storage/published-pages.json';

function published_all(): array
{
    static $all = null;
    if ($all === null) {
        $file = ROOT_PATH . PUBLISHED_FILE;
        $all = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    }
    return $all;
}

/** Published values for the page being requested ([] if none). */
function published_page(): array
{
    global $ROUTE;
    if (($ROUTE['status'] ?? 200) !== 200) return [];
    $uri  = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = trim(substr($uri, strlen(BASE_URL)), '/');
    $path = ($path === '' || $path === 'index.php') ? '' : $path . '/';
    return published_all()[$path] ?? [];
}

/** Published service pages that carry edited sections: slug => [path, body]. */
function published_services(): array
{
    $out = [];
    foreach (published_all() as $path => $row) {
        if (!empty($row['body']) && preg_match('#^services/[a-z0-9-]+/([a-z0-9-]+)/$#', (string) $path, $m)) {
            $out[$m[1]] = ['path' => (string) $path, 'body' => $row['body'], 'h1' => (string) ($row['h1'] ?? '')];
        }
    }
    return $out;
}

/** Add services created in the dashboard to the tree that drives menus, grids, the form and the sitemap. */
function published_add_services(array &$services): void
{
    foreach (published_services() as $s) {
        $b = $s['body'];
        if (!empty($b['new']) && isset($services[$b['cat'] ?? ''])) $services[$b['cat']]['items'][] = [$b['label'], $s['path']];
    }
}

/** Image name for a service. A new service borrows the photos of an existing one until Media exists. */
function svc_img(string $slug, string $kind): string
{
    $from = published_services()[$slug]['body']['image'] ?? '';
    return 'svc-' . ($from !== '' ? $from : $slug) . '-' . $kind;
}
