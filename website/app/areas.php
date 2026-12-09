<?php
/**
 * Area (location) pages: /areas/<area>/ and the hub /areas/.
 * They are "custom" pages with extra fields. Every new one starts as a draft and noindex; nothing is published automatically.
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

function area_create(string $name, string $slug): int|string
{
    $name = mb_substr(trim((string) preg_replace('/\s+/u', ' ', $name)), 0, 80);
    if (mb_strlen($name) < 3) return 'Give the area a name of at least 3 letters.';
    $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($slug !== '' ? $slug : $name)), '-');
    $path = address_clean('areas/' . substr($slug, 0, 60));
    if ($path === null || substr_count($path, '/') !== 2) return 'That address is not allowed.';
    if (address_taken($path)) return 'Another page already uses that address.';
    $body = ['custom' => true, 'area' => true, 'intro' => '', 'image' => 'page-services-banner', 'html' => '', 'services' => [], 'projects' => [], 'faqs' => [], 'nearby' => []];
    db()->prepare("INSERT INTO pages (path, type, h1, seo_title, meta_desc, body, status, noindex, in_sitemap) VALUES (?, 'custom', ?, '', '', ?, 'draft', 1, 1)")
        ->execute([$path, $name, json_encode($body, JSON_UNESCAPED_UNICODE)]);
    return (int) db()->lastInsertId();
}

function area_hub_create(): int|string
{
    if (address_taken('areas/')) return 'The areas page already exists.';
    $body = ['custom' => true, 'areas_hub' => true, 'intro' => '', 'image' => 'page-services-banner', 'html' => ''];
    db()->prepare("INSERT INTO pages (path, type, h1, seo_title, meta_desc, body, status, noindex, in_sitemap) VALUES ('areas/', 'custom', 'Areas We Serve', '', '', ?, 'draft', 1, 1)")
        ->execute([json_encode($body, JSON_UNESCAPED_UNICODE)]);
    return (int) db()->lastInsertId();
}

/** The extra fields of an area page (everything is checked against what exists). */
function area_extra_input($in): array
{
    $in = is_array($in) ? $in : [];
    $line = fn($v, int $max) => is_string($v) ? mb_substr(trim((string) preg_replace('/\s+/u', ' ', $v)), 0, $max) : '';
    $slugs = array_keys(area_services());
    $titles = array_column(builtin('PROJECT_LIST'), 0);
    $nearby = db()->query("SELECT path FROM pages WHERE type = 'custom' AND path LIKE 'areas/_%/' AND status <> 'trash'")->fetchAll(PDO::FETCH_COLUMN);
    $faqs = [];
    foreach (array_slice((array) ($in['faqs'] ?? []), 0, 6) as $f) {
        $q = $line($f['q'] ?? '', 200);
        $a = $line($f['a'] ?? '', 1500);
        if ($q !== '' && $a !== '') $faqs[] = [$q, $a];
    }
    return [
        'services' => array_values(array_intersect($slugs, array_filter((array) ($in['services'] ?? []), 'is_string'))),
        'projects' => array_values(array_intersect($titles, array_filter((array) ($in['projects'] ?? []), 'is_string'))),
        'faqs' => $faqs,
        'nearby' => array_values(array_intersect($nearby, array_filter((array) ($in['nearby'] ?? []), 'is_string'))),
    ];
}

function area_words(string $html): array
{
    $t = mb_strtolower(html_entity_decode(strip_tags($html)));
    return preg_split('/[^\p{L}\p{N}]+/u', $t, -1, PREG_SPLIT_NO_EMPTY) ?: [];
}

/** Share (0–1) of three-word phrases two texts have in common. */
function area_overlap(string $a, string $b): float
{
    $sh = function (array $w): array {
        $s = [];
        for ($i = 0; $i + 2 < count($w); $i++) $s[$w[$i] . ' ' . $w[$i + 1] . ' ' . $w[$i + 2]] = true;
        return $s;
    };
    $x = $sh(area_words($a));
    $y = $sh(area_words($b));
    if (count($x) < 10 || count($y) < 10) return 0.0;
    return count(array_intersect_key($x, $y)) / min(count($x), count($y));
}

/** All area pages: id, path, name, status, text (the newest draft text if there is one). */
function area_pages(): array
{
    $out = [];
    foreach (db()->query("SELECT id, path, h1, status, body, draft, noindex FROM pages WHERE type = 'custom' AND path LIKE 'areas/_%/' AND status <> 'trash' ORDER BY path") as $r) {
        $b = json_decode($r['draft'] ?? '', true)['body'] ?? json_decode($r['body'] ?? '', true) ?: [];
        if (empty($b['area'])) continue;
        $out[] = ['id' => (int) $r['id'], 'path' => $r['path'], 'name' => $r['h1'], 'status' => $r['status'], 'noindex' => (bool) $r['noindex'], 'has_draft' => $r['draft'] !== null,
            'text' => ($b['intro'] ?? '') . ' ' . ($b['html'] ?? ''), 'body' => $b];
    }
    return $out;
}

/** The most similar other area page: [share, name] or [0, '']. */
function area_most_similar(string $text, int $exceptId): array
{
    $best = [0.0, ''];
    foreach (area_pages() as $p) {
        if ($p['id'] === $exceptId) continue;
        $s = area_overlap($text, $p['text']);
        if ($s > $best[0]) $best = [$s, $p['name']];
    }
    return $best;
}

/** Service pages by short name: slug => [label, address]. (The dashboard does not load the public content layer.) */
function area_services(): array
{
    global $SERVICES;
    $out = [];
    foreach ($SERVICES as $svc) foreach ($svc['items'] as [$label, $href]) $out[basename(rtrim($href, '/'))] = [$label, $href];
    return $out;
}
