<?php
/**
 * Converts the "AM99 Web Content" Google Doc export (Markdown) into website/content/pages.json.
 * Run:  php tools/build-content.php
 * Re-run whenever the content doc changes (export the doc again to tools/am99-web-content.md).
 */
declare(strict_types=1);

$src = __DIR__ . '/am99-web-content.md';
$out = dirname(__DIR__) . '/website/content/pages.json';
$lines = preg_split('/\R/', file_get_contents($src));

// Doc page marker (plain "# Title") → site key
$markers = [
    'Home' => 'home', 'About us' => 'about', 'Services' => 'services', 'Windows and Doors' => '_skip_wd_draft',
    'Aluminium Doors & Windows' => 'aluminium-doors-and-windows',
    'Thermal breakdown' => 'aluminium-doors-and-windows-thermal-break-system',
    'UPVC Doors and Windows' => 'upvc-doors-and-windows',
    'Main Entrance Doors' => 'main-entrance-doors',
    'Glass work' => 'cat:glass-work',
    'Double Glazed Glass' => 'double-glazed-glass', 'Laminated Glass' => 'laminated-glass',
    'Decorative Glass' => 'decorative-glass', 'Mirror Glass' => 'mirror-glass',
    'Stained Glass Panels' => 'stained-glass-panels', 'Curtain Wall Glazing' => 'curtain-wall-glazing',
    'Other Installations' => 'cat:other-installations',
    'Construction Services' => 'construction-service',
    'Custom Conservatories & Sunrooms' => 'conservatories-sunrooms',
    'Skylights & Glass Domes' => 'skylights-domes',
    'Office Internal Partitions' => 'office-internal-partitions',
    'Custom Glass & Metal Railings' => 'railings',
    'Custom Glass Shower Cabins' => 'shower-cabins',
];

function clean(string $s): string
{
    $s = str_replace(['\\*', '\\-', '\\&', '\\.', '\\#'], ['*', '-', '&', '.', '#'], $s);
    $s = preg_replace('/\*+/', '', $s);
    $s = preg_replace('/^#+\s*/', '', $s);
    $s = preg_replace('/^\s*-\s+/', '', $s);
    $s = preg_replace('/\s+/', ' ', $s);
    return trim($s, " \t\xC2\xA0");
}
function stripNum(string $s): string { return trim(preg_replace('/^\d{1,2}\.\s*/', '', $s)); }

// 1) split into pages
$pages = []; $cur = null;
foreach ($lines as $ln) {
    if (preg_match('/^#\s+(?!\*)(.+?)\s*$/', $ln, $m)) {
        $name = clean($m[1]);
        if (isset($markers[$name])) { $cur = $markers[$name]; $pages[$cur] = []; continue; }
    }
    if ($cur !== null) $pages[$cur][] = $ln;
}

// 2) tokenise a page into blocks: h1/h2/h3/p/li
function tokens(array $lines): array
{
    $t = [];
    foreach ($lines as $ln) {
        $raw = rtrim($ln);
        if (trim($raw) === '' || trim(clean($raw)) === '') continue;
        if (preg_match('/^#\s/', $raw)) { $t[] = ['h1', clean($raw)]; continue; }
        if (preg_match('/^##\s/', $raw)) { $t[] = ['h2', clean($raw)]; continue; }
        if (preg_match('/^###\s/', $raw)) { $t[] = ['h3', clean($raw)]; continue; }
        if (preg_match('/^\s+-\s/', $raw)) { $t[] = ['li', clean($raw)]; continue; }
        $c = clean($raw);
        // bold-only line = label/heading
        if (preg_match('/^\s*\*\*.+\*\*\s*$/', trim($raw)) || preg_match('/:$/', $c) && mb_strlen($c) < 40) { $t[] = ['b', rtrim($c, ':')]; continue; }
        $t[] = ['p', $c];
    }
    return $t;
}

// 3) service page parser
function parseService(array $tok): array
{
    $pg = ['title' => '', 'intro' => '', 'overview' => ['h2' => '', 'paras' => [], 'list_title' => '', 'list' => []],
        'why' => ['h2' => '', 'items' => []], 'process' => ['h2' => '', 'intro' => '', 'steps' => []],
        'faq' => ['h2' => 'Frequently Asked Questions', 'items' => []], 'cta' => ['h2' => '', 'paras' => []]];
    $sec = 'hero'; $item = null; $pending = [];
    foreach ($tok as [$k, $v]) {
        if ($sec === 'hero' && ($k === 'h1' || $k === 'b') && $pg['title'] === '') { $pg['title'] = $v; continue; }
        if ($sec === 'hero' && $k === 'p' && $pg['intro'] === '') { $pg['intro'] = $v; continue; }

        if ($k === 'h2' || ($k === 'b' && preg_match('/Frequently Asked/i', $v))) {
            unset($item); $item = null;
            if (preg_match('/Why Choose/i', $v)) { $sec = 'why'; $pg['why']['h2'] = $v; }
            elseif (preg_match('/Process/i', $v)) { $sec = 'process'; $pg['process']['h2'] = $v; }
            elseif (preg_match('/Frequently Asked/i', $v)) { $sec = 'faq'; }
            elseif (preg_match('/^(Looking for|Planning)/i', $v)) { $sec = 'cta'; $pg['cta']['h2'] = $v; }
            else { $sec = 'overview'; if ($pg['overview']['h2'] === '') $pg['overview']['h2'] = $v; }
            continue;
        }
        if ($k === 'h3') {
            if (preg_match('/^0\d\.\s*/', $v) && $sec !== 'process') {
                $sec = 'process';
                if ($pending) { $pg['process']['intro'] = implode(' ', $pending); $pending = []; }
            }
            if ($sec === 'overview') { $pg['overview']['list_title'] = $v; continue; }
            if ($sec === 'why') { $pg['why']['items'][] = ['t' => stripNum($v), 'd' => '']; $item = &$pg['why']['items'][count($pg['why']['items']) - 1]; continue; }
            if ($sec === 'process') { $pg['process']['steps'][] = ['t' => stripNum($v), 'd' => '']; $item = &$pg['process']['steps'][count($pg['process']['steps']) - 1]; continue; }
            if ($sec === 'faq' || $sec === 'cta') { $sec = 'faq'; $pg['faq']['items'][] = ['q' => stripNum($v), 'a' => '']; $item = &$pg['faq']['items'][count($pg['faq']['items']) - 1]; continue; }
        }
        if ($k === 'b' && $sec === 'overview') { $pg['overview']['list_title'] = $v; continue; }
        if ($k === 'li') {
            if (in_array($sec, ['overview', 'hero'], true)) { $pg['overview']['list'][] = $v; }
            elseif ($sec === 'cta') { $pg['cta']['paras'][] = '• ' . $v; }
            continue;
        }
        if ($k === 'p' || $k === 'b') {
            if ($sec === 'overview') { $pg['overview']['paras'][] = $v; continue; }
            if ($sec === 'cta') { $pg['cta']['paras'][] = $v; continue; }
            if ($sec === 'process' && empty($pg['process']['steps'])) { $pg['process']['intro'] .= ($pg['process']['intro'] ? ' ' : '') . $v; continue; }
            if ($sec === 'why' && $item !== null) {
                if ($item['d'] === '') { $item['d'] = $v; } else { $pending[] = $v; }
                continue;
            }
            if ($item !== null) {
                $key = isset($item['a']) ? 'a' : 'd';
                $item[$key] .= ($item[$key] ? ' ' : '') . $v;
            }
        }
    }
    unset($item);
    if ($pending && $pg['process']['intro'] === '') $pg['process']['intro'] = implode(' ', $pending);
    return $pg;
}

// 4) category page parser (Glass work / Other Installations)
function parseCategory(array $tok): array
{
    $pg = ['title' => '', 'intro' => '', 'services' => ['h2' => '', 'intro' => '', 'items' => []], 'process' => ['h2' => '', 'intro' => '', 'steps' => []]];
    $sec = 'hero'; $item = null;
    foreach ($tok as [$k, $v]) {
        if ($sec === 'hero' && ($k === 'h1' || $k === 'b') && $pg['title'] === '') { $pg['title'] = $v; continue; }
        if ($sec === 'hero' && $k === 'p') { $pg['intro'] .= ($pg['intro'] ? ' ' : '') . $v; continue; }
        if ($k === 'h2') { unset($item); $item = null; $sec = preg_match('/Process/i', $v) ? 'process' : 'services'; $pg[$sec]['h2'] = $v; continue; }
        if ($k === 'h3') {
            if ($sec === 'services') { $pg['services']['items'][] = ['t' => $v, 'd' => '']; $item = &$pg['services']['items'][count($pg['services']['items']) - 1]; }
            else { $pg['process']['steps'][] = ['t' => stripNum($v), 'd' => '']; $item = &$pg['process']['steps'][count($pg['process']['steps']) - 1]; }
            continue;
        }
        if ($k === 'p') {
            if ($item === null) { $pg[$sec]['intro'] .= ($pg[$sec]['intro'] ? ' ' : '') . $v; }
            else { $item['d'] .= ($item['d'] ? ' ' : '') . $v; }
        }
    }
    unset($item);
    return $pg;
}

// 5) services overview parser
function parseServices(array $tok): array
{
    $pg = ['title' => '', 'intro' => '', 'lead' => ['h2' => '', 'paras' => []], 'groups' => []];
    $sec = 'hero'; $g = null; $item = null;
    foreach ($tok as [$k, $v]) {
        if ($sec === 'hero' && ($k === 'h1' || $k === 'b') && $pg['title'] === '') { $pg['title'] = $v; continue; }
        if ($sec === 'hero' && $k === 'p') { $pg['intro'] .= ($pg['intro'] ? ' ' : '') . $v; continue; }
        if ($k === 'h2') {
            unset($item); $item = null;
            if ($pg['lead']['h2'] === '') { $sec = 'lead'; $pg['lead']['h2'] = $v; continue; }
            $sec = 'group'; $pg['groups'][] = ['h2' => $v, 'intro' => '', 'items' => []]; $g = count($pg['groups']) - 1; continue;
        }
        if ($k === 'h3' && $sec === 'group') { $pg['groups'][$g]['items'][] = ['t' => $v, 'd' => '']; $item = count($pg['groups'][$g]['items']) - 1; continue; }
        if ($k === 'p') {
            if ($sec === 'lead') { $pg['lead']['paras'][] = $v; }
            elseif ($sec === 'group' && $item === null) { $pg['groups'][$g]['intro'] .= ($pg['groups'][$g]['intro'] ? ' ' : '') . $v; }
            elseif ($sec === 'group') { $pg['groups'][$g]['items'][$item]['d'] .= ($pg['groups'][$g]['items'][$item]['d'] ? ' ' : '') . $v; }
        }
    }
    return $pg;
}

// 6) about parser — de-duplicate the repeated block in the doc
function parseAbout(array $tok): array
{
    $paras = []; $seen = []; $title = ''; $intro = ''; $sub = ''; $tag = '';
    foreach ($tok as [$k, $v]) {
        if (isset($seen[$v])) continue; $seen[$v] = true;
        if (preg_match('/^About AM99/', $v) && $title === '') { $title = $v; continue; }
        if (preg_match('/^20 Years of Experience/', $v)) { $sub = $v; continue; }
        if (preg_match('/^AM99\s+Experience You Can See/', $v)) { $tag = preg_replace('/\s+/', ' ', $v); continue; }
        if ($intro === '' && $k === 'p') { $intro = $v; continue; }
        if ($k === 'p') $paras[] = $v;
    }
    return ['title' => $title, 'intro' => $intro, 'h2' => $sub, 'paras' => $paras, 'tagline' => $tag];
}

$result = ['services' => [], 'categories' => []];
foreach ($pages as $key => $lns) {
    $tok = tokens($lns);
    if ($key === 'about') $result['about'] = parseAbout($tok);
    elseif ($key === 'services') $result['services_page'] = parseServices($tok);
    elseif (str_starts_with($key, 'cat:')) $result['categories'][substr($key, 4)] = parseCategory($tok);
    elseif ($key === 'home' || $key[0] === '_') continue;
    else $result['services'][$key] = parseService($tok);
}

file_put_contents($out, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

// Report
foreach ($result['services'] as $k => $p) {
    printf("%-50s title:%s intro:%d ov:%d/%d list:%d why:%d proc:%d(%s) faq:%d cta:%d\n", $k, $p['title'] ? 'y' : 'N', strlen($p['intro']),
        count($p['overview']['paras']), strlen($p['overview']['h2']), count($p['overview']['list']), count($p['why']['items']),
        count($p['process']['steps']), $p['process']['intro'] ? 'i' : '-', count($p['faq']['items']), count($p['cta']['paras']));
}
foreach ($result['categories'] as $k => $c) printf("cat %-20s svc:%d proc:%d\n", $k, count($c['services']['items']), count($c['process']['steps']));
printf("services_page groups:%d  about paras:%d\n", count($result['services_page']['groups']), count($result['about']['paras']));
