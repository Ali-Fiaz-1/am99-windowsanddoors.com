<?php
/**
 * Content layer: parsed doc content (content/pages.json), media alt text (content/media.json),
 * service lookups and the URL router.
 */
declare(strict_types=1);
defined("ROOT_PATH") or exit;

$CONTENT = json_decode((string) file_get_contents(ROOT_PATH . '/content/pages.json'), true) ?: [];
$MEDIA   = json_decode((string) file_get_contents(ROOT_PATH . '/content/media.json'), true) ?: [];
// Photos uploaded, replaced or re-described in the dashboard (alt text written there beats the built-in one).
$MEDIA_ALT = [];
if ($__m = published_all()['_data']['media'] ?? null) {
    foreach ($__m['up'] ?? [] as $__n => $__v) $MEDIA[$__n] = $__v;
    foreach ($__m['dim'] ?? [] as $__n => $__d) if (isset($MEDIA[$__n])) { $MEDIA[$__n][0] = $__d[0]; $MEDIA[$__n][1] = $__d[1]; }
    $MEDIA_ALT = $__m['alt'] ?? [];
    foreach ($MEDIA_ALT as $__n => $__a) if (isset($MEDIA[$__n])) $MEDIA[$__n][2] = $__a;
    unset($__n, $__v, $__d, $__a);
}
unset($__m);

// Sections edited in the dashboard replace the built-in text everywhere it is used (page, cards, grids).
foreach (published_services() as $slug => $s) {
    $CONTENT['services'][$slug] = array_replace($CONTENT['services'][$slug] ?? ['title' => $s['h1']], $s['body']['content'] ?? []);
}

/** Flat index of every service: slug => [cat, label, url]. */
function service_index(): array
{
    global $SERVICES;
    static $idx = null;
    if ($idx !== null) return $idx;
    $idx = [];
    foreach ($SERVICES as $cat => $svc) {
        foreach ($svc['items'] as [$label, $href]) {
            $slug = basename(rtrim($href, '/'));
            $idx[$slug] = ['cat' => $cat, 'label' => $label, 'url' => $href, 'slug' => $slug];
        }
    }
    return $idx;
}

function service_by_label(string $label): ?array
{
    foreach (service_index() as $s) if ($s['label'] === $label) return $s;
    return null;
}

/** <img> for a prepared media item, alt text from the client's placement sheet unless overridden. */
function media(string $name, array $opts = []): string
{
    global $MEDIA;
    $alt = $opts['alt'] ?? ($MEDIA[$name][2] ?? '');
    return img($name, $alt, $opts);
}

function media_alt(string $name): string
{
    global $MEDIA;
    return (string) ($MEDIA[$name][2] ?? '');
}

/** The banner photo of the current page — shown blurred behind the misted-glass loader. */
function loader_image(bool $full = false): string
{
    global $ROUTE, $POSTS;
    $p = $ROUTE['params'] ?? [];
    $name = match ($ROUTE['page'] ?? 'home') {
        'service'  => svc_img($p['slug'], 'banner'),
        'category' => 'cat-' . $p['cat'] . '-banner',
        'about'    => 'page-about-banner',
        'services' => 'page-services-banner', 'faqs' => 'page-faqs-banner',
        'projects', '404'  => 'page-projects-banner',
        'blog'     => 'page-blog-banner',
        'post'     => $POSTS[$p['i']]['img'],
        'contact'  => 'page-contact-banner',
        default    => 'hero-1',
    };
    $sm = ROOT_PATH . '/assets/img/' . $name . '-sm.webp';
    return asset('img/' . $name . (!$full && is_file($sm) ? '-sm' : '') . '.webp');
}

/** Resolve the current request to a page template. */
function route_resolve(): array
{
    global $SERVICES, $POSTS;
    $uri  = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = trim(substr($uri, strlen(BASE_URL)), '/');
    if ($path === 'index.php') $path = '';

    // Changed and removed addresses (made in the dashboard).
    $all = published_all();
    $asked = $path === '' ? '' : $path . '/';
    $byAddress = array_flip(published_urls());
    $redirect = $all['_redirects'][$asked] ?? null;
    if ($redirect && !isset($byAddress[$asked])) {
        if ($redirect[1] === 410) return ['page' => '404', 'params' => [], 'status' => 410, 'path' => null];
        header('Location: ' . (str_starts_with($redirect[0], 'https://') ? $redirect[0] : url($redirect[0])), true, $redirect[1] === 302 ? 302 : 301);
        exit;
    }

    // Canonical trailing slash
    if ($path !== '' && !str_ends_with($uri, '/') && !preg_match('/\.[a-z0-9]{2,4}$/i', $uri)) {
        $qs = $_SERVER['QUERY_STRING'] ?? '';
        header('Location: ' . url($path . '/') . ($qs ? '?' . $qs : ''), true, 301);
        exit;
    }

    if (isset($byAddress[$asked])) $path = rtrim($byAddress[$asked], '/');   // serve the page under its new address
    $key = $path === '' ? '' : $path . '/';
    $seg = $path === '' ? [] : explode('/', $path);
    $ok = fn(string $page, array $params = []) => ['page' => $page, 'params' => $params, 'status' => 200, 'path' => $key];
    if (!empty($all[$key]['body']['custom'])) return $ok('custom');

    switch (true) {
        case $seg === []: return $ok('home');
        case $seg === ['about-us']: return $ok('about');
        case $seg === ['services']: return $ok('services');
        case count($seg) === 2 && $seg[0] === 'services' && isset($SERVICES[$seg[1]]): return $ok('category', ['cat' => $seg[1]]);
        case count($seg) === 3 && $seg[0] === 'services' && isset($SERVICES[$seg[1]]):
            $s = service_index()[$seg[2]] ?? null;
            if ($s && $s['cat'] === $seg[1]) return $ok('service', ['slug' => $seg[2]]);
            break;
        case $seg === ['projects']: return $ok('projects');
        case $seg === ['blog']: return $ok('blog');
        case count($seg) === 2 && $seg[0] === 'blog':
            foreach ($POSTS as $i => $p) if ($p['slug'] === $seg[1]) return $ok('post', ['i' => $i]);
            break;
        case $seg === ['contact-us']: return $ok('contact');
        case $seg === ['faqs']: return $ok('faqs');
        case $seg === ['sitemap.xml']: return $ok('sitemap');
        case $seg === ['robots.txt']: return $ok('robots');
        case $seg === ['favicon.ico']:
            header('Location: ' . asset('img/favicon-32.png'), true, 301);
            exit;
    }
    return ['page' => '404', 'params' => [], 'status' => 404, 'path' => null];
}
