<?php defined("ROOT_PATH") or exit;
/** /robots.txt */
$origin = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\nAllow: /\nDisallow: /api/\nDisallow: /admin\n\nSitemap: " . $origin . url('sitemap.xml') . "\n";
