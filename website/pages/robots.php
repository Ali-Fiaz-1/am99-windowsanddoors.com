<?php defined("ROOT_PATH") or exit;
/** /robots.txt — made from Search settings. The dashboard and /api are always blocked. */
$origin = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
header('Content-Type: text/plain; charset=utf-8');
if (!empty($SEO['discourage'])) {
    echo "User-agent: *\nDisallow: /\n";
    return;
}
echo "User-agent: *\nAllow: /\nDisallow: /api/\nDisallow: /admin\n";
if (($SEO['robots_extra'] ?? '') !== '') echo $SEO['robots_extra'] . "\n";
echo "\nSitemap: " . $origin . url('sitemap.xml') . "\n";
