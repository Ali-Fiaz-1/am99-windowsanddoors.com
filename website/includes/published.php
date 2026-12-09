<?php
/**
 * Values published from the dashboard. Public requests read this small JSON copy and never touch
 * the database, so the site stays up if MySQL is down. No copy = the built-in values are used.
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const PUBLISHED_FILE = '/storage/published-pages.json';

function published_all(bool $reload = false): array
{
    static $all = null;
    if ($all === null || $reload) {
        $file = ROOT_PATH . PUBLISHED_FILE;
        // Preview: a short-lived copy made by a signed-in admin, found only by its random name.
        $token = $_GET['preview'] ?? '';
        if (is_string($token) && preg_match('/^[a-f0-9]{32}$/', $token)) {
            $draft = ROOT_PATH . "/storage/preview/$token.json";
            if (is_file($draft) && time() - filemtime($draft) < 900) {
                $file = $draft;
                if (!defined('AM99_PREVIEW')) define('AM99_PREVIEW', true);
            }
        }
        $all = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    }
    return $all;
}

/** Published values for the page being requested ([] if none). */
function published_page(): array
{
    global $ROUTE;
    if (($ROUTE['status'] ?? 200) !== 200) return [];
    return published_all()[$ROUTE['path'] ?? ''] ?? [];
}

/** Internal path => public address, only for pages whose address was changed. */
function published_urls(): array
{
    return published_all()['_urls'] ?? [];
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

/** Blog posts written or adjusted in the dashboard are merged into $POSTS (newest first). */
function published_add_posts(array &$posts): void
{
    $slugs = array_column($posts, 'slug');
    $changed = false;
    foreach (published_all() as $path => $row) {
        if (!is_string($path) || !preg_match('#^blog/([a-z0-9-]+)/$#', $path, $m) || empty($row['body'])) continue;
        $b = $row['body'];
        $meta = $b['meta'] ?? [];
        $i = array_search($m[1], $slugs, true);
        if ($i === false) {
            if (empty($b['new'])) continue;
            $posts[] = ['title' => $row['h1'], 'excerpt' => '', 'date' => '', 'iso' => '', 'img' => 'blog-choose-windows', 'slug' => $m[1], 'cats' => [], 'read' => 1, 'related' => [], 'url' => $path];
            $i = array_key_last($posts);
            $slugs[$i] = $m[1];
        }
        foreach (['excerpt', 'img', 'cats', 'related'] as $k) if (isset($meta[$k])) $posts[$i][$k] = $meta[$k];
        if (!empty($meta['iso'])) { $posts[$i]['iso'] = $meta['iso']; $posts[$i]['date'] = date('F j, Y', strtotime($meta['iso'])); }
        if (!empty($b['html'])) $posts[$i]['read'] = max(1, (int) ceil(str_word_count(strip_tags($b['html'])) / 200));
        $changed = true;
    }
    if ($changed) usort($posts, fn($a, $b) => strcmp((string) $b['iso'], (string) $a['iso']));   // stable: ties keep their order
}