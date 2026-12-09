<?php
/**
 * Check every link between the live pages (same report as the dashboard's Link report screen).
 *   php tools/link-report.php http://localhost:8099
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$base = rtrim($argv[1] ?? '', '/');
if ($base === '') { fwrite(STDERR, "Usage: php link-report.php <site address>\n"); exit(1); }
$root = realpath(__DIR__ . '/../website') ?: realpath(__DIR__ . '/public_html');
require $root . '/includes/config.php';
require $root . '/app/db.php';
require $root . '/app/links.php';
$r = link_report_run($base);
echo "Pages: {$r['pages']}, links: {$r['links']}, page errors: " . count($r['errors']) . ', broken: ' . count($r['broken']) . ', redirected: ' . count($r['redirected']) . ', pages nobody links to: ' . count($r['orphans']) . "\n";
