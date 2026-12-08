<?php defined("ROOT_PATH") or exit;
/** /sitemap.xml — generated from the same data that drives the menus, so it never goes stale. */
$origin = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$urls = [['', 1.0], ['about-us/', .8], ['services/', .9], ['projects/', .7], ['blog/', .6], ['faqs/', .5], ['contact-us/', .8]];
foreach ($SERVICES as $svc) {
    $urls[] = [$svc['url'], .8];
    foreach ($svc['items'] as [, $href]) $urls[] = [$href, .8];
}
foreach ($POSTS as $p) $urls[] = [$p['url'], .5, $p['iso']];

foreach (published_all() as $path => $row) {
    if (!empty($row['body']['custom'])) $urls[] = [(string) $path, .5];
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    $p = published_all()[$u[0]] ?? [];
    if (!empty($p['noindex']) || (isset($p['in_sitemap']) && !$p['in_sitemap'])) continue;
    echo '  <url><loc>' . e($origin . url($u[0])) . '</loc>' . (isset($u[2]) ? '<lastmod>' . e($u[2]) . '</lastmod>' : '') . '<priority>' . number_format($u[1], 1) . '</priority></url>' . "\n";
}
echo '</urlset>' . "\n";
