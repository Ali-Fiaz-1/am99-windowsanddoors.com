<?php
/** Sections of a service page: defaults, form input and checks. */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const SERVICE_SECTIONS = [
    'overview' => 'Overview', 'why' => 'Why AM99', 'partners' => 'Partner brands (only on pages that have them)',
    'process' => 'Installation process', 'more' => 'More services', 'faq' => 'FAQs', 'cta' => 'Call to action', 'quote' => 'Quote form',
];

function service_content_empty(): array
{
    return [
        'intro' => '',
        'overview' => ['h2' => '', 'paras' => [], 'list_title' => '', 'list' => []],
        'why' => ['h2' => '', 'items' => []],
        'process' => ['h2' => '', 'intro' => '', 'steps' => []],
        'faq' => ['h2' => '', 'items' => []],
        'cta' => ['h2' => '', 'paras' => []],
    ];
}

/** What the editor shows: saved sections, else the site's current built-in text. */
function service_body(array $record): array
{
    $body = $record['body'] !== null ? (json_decode($record['body'], true) ?: []) : [];
    if (!isset($body['content'])) {
        $all = json_decode((string) file_get_contents(ROOT_PATH . '/content/pages.json'), true);
        $c = $all['services'][basename($record['path'])] ?? service_content_empty();
        unset($c['title']);
        $body = ['content' => $c, 'order' => array_keys(SERVICE_SECTIONS), 'hidden' => []];
    }
    return $body;
}

/** Merge the submitted form into the current body (keeps fields the form does not show). */
function service_body_input(array $current, $in): array
{
    if (!is_array($in)) return $current;
    $line = fn($v) => is_string($v) ? mb_substr(trim((string) preg_replace('/\s+/u', ' ', $v)), 0, 2000) : '';
    $split = function ($v, string $by) use ($line) {
        return is_string($v) ? array_values(array_filter(array_map($line, preg_split($by, str_replace("\r", '', $v))), 'strlen')) : [];
    };
    $pairs = function ($rows, string $a, string $b) use ($line) {
        $out = [];
        foreach (is_array($rows) ? array_slice($rows, 0, 30) : [] as $r) {
            $x = $line($r[$a] ?? '');
            $y = $line($r[$b] ?? '');
            if ($x !== '' || $y !== '') $out[] = [$a => $x, $b => $y];
        }
        return $out;
    };
    $c = $current['content'];
    $c['intro'] = $line($in['intro'] ?? '');
    $c['overview']['h2'] = $line($in['overview_h2'] ?? '');
    $c['overview']['paras'] = $split($in['overview_paras'] ?? '', '/\n\s*\n/');
    $c['overview']['list_title'] = $line($in['list_title'] ?? '');
    $c['overview']['list'] = $split($in['list'] ?? '', '/\n/');
    $c['why']['h2'] = $line($in['why_h2'] ?? '');
    $c['why']['items'] = $pairs($in['why'] ?? [], 't', 'd');
    $c['process']['h2'] = $line($in['process_h2'] ?? '');
    $c['process']['intro'] = $line($in['process_intro'] ?? '');
    $c['process']['steps'] = $pairs($in['steps'] ?? [], 't', 'd');
    $c['faq']['items'] = $pairs($in['faq'] ?? [], 'q', 'a');
    $c['cta']['h2'] = $line($in['cta_h2'] ?? '');
    $c['cta']['paras'] = $split($in['cta_paras'] ?? '', '/\n\s*\n/');

    $keys = array_keys(SERVICE_SECTIONS);
    $order = array_values(array_unique(array_intersect(array_filter((array) ($in['order'] ?? []), 'is_string'), $keys)));
    $current['content'] = $c;
    $current['order'] = array_merge($order, array_values(array_diff($keys, $order)));
    $current['hidden'] = array_values(array_intersect($keys, array_filter((array) ($in['hidden'] ?? []), 'is_string')));
    return $current;
}

function service_problems(array $body): array
{
    $c = $body['content'];
    $p = [];
    if ($c['intro'] === '') $p[] = 'The introduction under the H1 is empty.';
    if (!in_array('overview', $body['hidden'], true) && ($c['overview']['h2'] === '' || !$c['overview']['paras'])) {
        $p[] = 'The Overview needs a heading and at least one paragraph (or hide it).';
    }
    return $p;
}

/** Create a new, not yet live, service page. Returns its id, or a message explaining why not. */
function service_create(string $cat, string $name, string $imageFrom): int|string
{
    global $SERVICES;
    $name = mb_substr(trim((string) preg_replace('/\s+/u', ' ', $name)), 0, 80);
    $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(str_replace('&', ' ', $name))), '-');
    if (!isset($SERVICES[$cat])) return 'Choose a service group.';
    if (mb_strlen($name) < 3 || $slug === '') return 'Give the service a name of at least 3 letters.';

    $images = [];
    foreach ($SERVICES as $svc) foreach ($svc['items'] as [, $href]) $images[] = basename($href);
    $images = array_values(array_filter($images, fn($s) => is_file(ROOT_PATH . "/assets/img/svc-$s-banner.webp")));
    if (!in_array($imageFrom, $images, true)) return 'Choose which photos to use.';

    $q = db()->prepare("SELECT COUNT(*) FROM pages WHERE type = 'service' AND path LIKE ?");
    $q->execute(['services/%/' . $slug . '/']);
    if ($q->fetchColumn() > 0 || in_array($slug, $images, true)) return 'A service with that name or address already exists.';

    $body = ['content' => service_content_empty(), 'order' => array_keys(SERVICE_SECTIONS), 'hidden' => [],
             'new' => true, 'cat' => $cat, 'label' => $name, 'image' => $imageFrom];
    db()->prepare("INSERT INTO pages (path, type, h1, seo_title, meta_desc, body, status) VALUES (?, 'service', ?, '', '', ?, 'draft')")
        ->execute(["services/$cat/$slug/", $name, json_encode($body, JSON_UNESCAPED_UNICODE)]);
    return (int) db()->lastInsertId();
}

/** Form input for the home, about and group pages. Wording equal to the built-in text is not stored. */
function texts_input(string $kind, array $current, $in): array
{
    if (!is_array($in)) return $current;
    $texts = [];
    $keys = [];
    foreach (text_sections($kind) as $section => [, $fields]) {
        if ($section !== 'hero') $keys[] = $section;
        foreach ($fields as $key => [, $default]) {
            $v = $in['texts'][$key] ?? '';
            $v = is_string($v) ? mb_substr(trim((string) preg_replace('/\s+/u', ' ', $v)), 0, 2000) : '';
            if ($v !== '' && $v !== $default) $texts[$key] = $v;
        }
    }
    $list = fn($k) => array_values(array_unique(array_intersect(array_filter((array) ($in[$k] ?? []), 'is_string'), $keys)));
    return ['texts' => $texts, 'order' => $list('order'), 'hidden' => $list('hidden')];
}