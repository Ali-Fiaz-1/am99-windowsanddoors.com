<?php
/** Settings, menus, blocks, FAQs, testimonials and projects: one generic list editor. */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

/** Built-in value of a collection, untouched by anything published. */
function builtin(string $var): array
{
    static $vars = null;
    $vars ??= (static function () {
        require ROOT_PATH . '/includes/data.php';
        return get_defined_vars();
    })();
    return $vars[$var] ?? [];
}

function stored(string $key): ?array
{
    $q = db()->prepare('SELECT v, prev FROM settings WHERE k = ?');
    $q->execute([$key]);
    return $q->fetch() ?: null;
}

function current_value(string $key): array
{
    [, , $var, $shape] = collections()[$key];
    $row = stored($key);
    $value = $row && $row['v'] !== null ? json_decode($row['v'], true) : null;
    if ($shape === 'map') return array_replace(builtin($var), $value ?? []);
    return $value ?? builtin($var);
}

function image_names(): array
{
    $names = array_map(fn($f) => basename($f, '.webp'), glob(ROOT_PATH . '/assets/img/*.webp') ?: []);
    return array_values(array_filter($names, fn($n) => !preg_match('/-(sm|m|thumb)$/', $n)));
}

function clean_field(string $type, $v)
{
    global $SERVICES;
    $text = fn($s, int $max) => is_string($s) ? mb_substr(trim((string) preg_replace('/\s+/u', ' ', $s)), 0, $max) : '';
    switch ($type) {
        case 'check': return !empty($v);
        case 'video': return !empty($v) ? 'video' : '';
        case 'number': return max(0, min(10000000, (int) $text($v, 12)));
        case 'tags': return array_values(array_filter(array_map('trim', explode(',', $text($v, 300))), 'strlen'));
        case 'icon': return in_array($v, ICON_CHOICES, true) ? $v : ICON_CHOICES[0];
        case 'image': return in_array($v, image_names(), true) ? $v : '';
        case 'images': return array_values(array_intersect(array_filter(array_map('trim', explode(',', $text($v, 600))), 'strlen'), image_names()));
        case 'cats': return array_values(array_intersect(array_keys($SERVICES), array_filter((array) $v, 'is_string')));
        case 'long': return $text($v, 2000);
        case 'lines': return is_string($v) ? implode("
", array_slice(array_filter(array_map(fn($l) => mb_substr(trim($l), 0, 200), preg_split('/
||
/', mb_substr($v, 0, 3000))), 'strlen'), 0, 40)) : '';
        default: return $text($v, 600);
    }
}

/** Form input => [value, problems]. */
function collection_input(string $key, $in): array
{
    [, , , $shape, $columns] = collections()[$key];
    $in = is_array($in) ? $in : [];
    $problems = [];

    if ($key === 'seo') return seo_input($columns, $in);

    if ($shape === 'map') {
        $value = [];
        foreach ($columns as $f => [, $type]) $value[$f] = clean_field($type, $in[$f] ?? '');
        foreach (['name', 'address', 'hours', 'phone'] as $f) if ($value[$f] === '') $problems[] = $columns[$f][0] . ' is required.';
        if (!preg_match('/^tel:\+?\d{7,15}$/', $value['phone_href'])) $problems[] = 'Phone link must look like tel:+923001234567.';
        foreach (['whatsapp', 'facebook', 'instagram', 'map_link', 'map_embed'] as $f) {
            if (!preg_match('#^https://\S+$#', $value[$f])) $problems[] = $columns[$f][0] . ' must start with https://';
        }
        if ($value['email'] !== '' && !filter_var($value['email'], FILTER_VALIDATE_EMAIL)) $problems[] = 'The email address is not valid.';
        if ($value['ga4'] !== '' && !preg_match('/^G-[A-Z0-9]{4,20}$/', $value['ga4'])) $problems[] = 'The Analytics ID must look like G-XXXXXXX.';
        if ($value['gtm'] !== '' && !preg_match('/^GTM-[A-Z0-9]{4,12}$/', $value['gtm'])) $problems[] = 'The Tag Manager ID must look like GTM-XXXXXX.';
        return [$value, $problems];
    }

    $rows = [];
    foreach (array_slice(array_values($in), 0, 60) as $n => $r) {
        if (!is_array($r)) continue;
        // A row counts only if something was typed; ticks and drop-downs alone do not make one.
        $typed = false;
        foreach ($columns as $f => [, $type]) {
            if (in_array($type, ['text', 'long', 'tags', 'images'], true) && trim((string) (is_string($r[$f] ?? null) ? $r[$f] : '')) !== '') $typed = true;
            if ($type === 'image' && $shape === 'values' && ($r[$f] ?? '') !== '') $typed = true;
        }
        if (!$typed) continue;
        $row = [];
        foreach ($columns as $f => [$label, $type]) {
            $f = (string) $f;
            $v = clean_field($type, $r[$f] ?? '');
            $optional = in_array($type, ['check', 'video', 'tags', 'number'], true) || in_array($f, ['email'], true)
                || ($key === 'stats' && $f === '1') || (in_array($key, ['nav', 'footer'], true) && $f === '1') || ($key === 'reviews' && $f === '2');
            if (!$optional && ($v === '' || $v === [])) $problems[] = "Row " . (count($rows) + 1) . ": \"$label\" is empty or not valid.";
            if (in_array($key, ['nav', 'footer'], true) && $f === '1' && !preg_match('#^(https://\S+|[a-z0-9/\-]*)$#', (string) $v)) $problems[] = "Row " . (count($rows) + 1) . ': use a page address like about-us/ or a full https:// link.';
            if ($key === 'faq_more' && $f === '2') {
                if (!$v) $problems[] = "Row " . (count($rows) + 1) . ": say which pages should show this question.";
                foreach ((array) $v as $pg) if (!preg_match('#^[a-z0-9/-]*$#', $pg)) $problems[] = "Row " . (count($rows) + 1) . ": \"$pg\" is not a page address like about-us/.";
            }
            if ($key === 'nav' && $f === 'mega') { if ($v) $row['mega'] = true; continue; }
            $row[is_numeric($f) ? (int) $f : $f] = $v;
        }
        if ($key === 'projects' && ($row[5] ?? '') === '') unset($row[5]);
        $rows[] = $shape === 'values' ? $row[0] : $row;
    }
    // Testimonials may be empty (the section then hides); everything else needs at least one row.
    if (!$rows && $key !== 'reviews') $problems[] = 'Keep at least one row.';
    return [$rows, array_slice(array_unique($problems), 0, 6)];
}

function collection_save(string $key, ?array $value): void
{
    $row = stored($key);
    db()->prepare('REPLACE INTO settings (k, v, prev) VALUES (?, ?, ?)')
        ->execute([$key, $value === null ? null : json_encode($value, JSON_UNESCAPED_UNICODE), $row['v'] ?? null]);
    published_write();
}

function collection_undo(string $key): void
{
    $row = stored($key);
    if (!$row) return;
    collection_save($key, $row['prev'] === null ? null : json_decode($row['prev'], true));
}

/** Search settings: simple checks, and robots lines may never open /admin or /api. */
function seo_input(array $columns, array $in): array
{
    $problems = [];
    $value = [];
    foreach ($columns as $f => [, $type]) $value[$f] = clean_field($type, $in[$f] ?? '');
    foreach (['google_verify', 'bing_verify'] as $f) {
        if ($value[$f] !== '' && !preg_match('/^[A-Za-z0-9_-]{10,120}$/', $value[$f])) $problems[] = $columns[$f][0] . ' should be just the code, with no spaces or quote marks.';
    }
    if (mb_strlen($value['title_suffix']) > 60) $problems[] = 'The title ending is too long.';
    foreach (array_filter(explode("\n", $value['robots_extra'])) as $line) {
        if (!preg_match('#^(User-agent|Allow|Disallow|Crawl-delay|Sitemap):\s*\S*$#i', $line)) $problems[] = "robots.txt line not allowed: \"$line\".";
        elseif (preg_match('#^Allow:\s*/(admin|api)#i', $line)) $problems[] = 'The dashboard and /api must stay blocked, so that Allow line is not accepted.';
    }
    return [$value, array_slice($problems, 0, 6)];
}
