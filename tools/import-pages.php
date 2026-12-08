<?php
/**
 * Copy the current H1, SEO title and meta description of every page in the sitemap into the database.
 * Safe to repeat: existing rows are never overwritten.
 *   php tools/import-pages.php http://localhost:8099
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$base = rtrim($argv[1] ?? '', '/');
if ($base === '') { fwrite(STDERR, "Usage: php import-pages.php <site address> [website folder]\n"); exit(1); }
$root = null;
foreach ([$argv[2] ?? '', __DIR__ . '/../website', __DIR__ . '/public_html'] as $dir) {
    if ($dir !== '' && is_file($dir . '/includes/config.php')) { $root = realpath($dir); break; }
}
if ($root === null) { fwrite(STDERR, "Cannot find the website folder.\n"); exit(1); }
require $root . '/includes/config.php';
require $root . '/app/db.php';
require $root . '/app/pages.php';

$pdo = db();
$sql = preg_replace('/^\s*--.*$/m', '', (string) file_get_contents($root . '/database/admin.sql'));
foreach (array_filter(array_map('trim', explode(';', $sql))) as $s) $pdo->exec($s);

// Backup first: keep a copy of whatever is already stored.
$existing = $pdo->query('SELECT * FROM pages')->fetchAll();
if ($existing) {
    if (!is_dir("$root/storage/backups")) mkdir("$root/storage/backups", 0700, true);
    $file = "$root/storage/backups/pages-" . date('Ymd-His') . '.json';
    file_put_contents($file, json_encode($existing, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    echo "Backup: $file\n";
}

$get = function (string $url): string {
    $h = @file_get_contents($url);
    if ($h === false) { fwrite(STDERR, "Cannot fetch $url\n"); exit(1); }
    return $h;
};
$text = fn(string $html) => trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

preg_match_all('#<loc>(.*?)</loc>#', $get("$base/sitemap.xml"), $m);
$moved = $pdo->query('SELECT url_path FROM pages WHERE url_path IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN);
$add = $pdo->prepare('INSERT IGNORE INTO pages (path, type, h1, seo_title, meta_desc) VALUES (?, ?, ?, ?, ?)');
$added = 0;
foreach ($m[1] as $loc) {
    $path = ltrim((string) parse_url(html_entity_decode($loc), PHP_URL_PATH), '/');
    if (in_array($path, $moved, true)) continue;
    $html = $get("$base/$path");
    if (!preg_match('#<title>(.*?)</title>#s', $html, $t) || !preg_match('#<meta name="description" content="(.*?)">#s', $html, $d)
        || !preg_match('#<h1\b[^>]*>(.*?)</h1>#s', $html, $h)) { fwrite(STDERR, "Missing title, description or H1: /$path\n"); exit(1); }
    $seg = explode('/', trim($path, '/'));
    $type = $path === '' ? 'home' : match (true) {
        $seg[0] === 'services' && count($seg) === 3 => 'service',
        $seg[0] === 'services' && count($seg) === 2 => 'category',
        $seg[0] === 'blog' && count($seg) === 2 => 'post',
        default => 'page',
    };
    $add->execute([$path, $type, $text($h[1]), $text($t[1]), $text($d[1])]);
    $added += $add->rowCount();
}
published_write();
echo count($m[1]) . " pages found, $added added.\n";
