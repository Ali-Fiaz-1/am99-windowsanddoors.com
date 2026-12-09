<?php
/** Page records: validation, draft, publish, revisions. */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

/** field => max length (0 = checkbox) */
const PAGE_FIELDS = [
    'h1' => 200, 'seo_title' => 200, 'meta_desc' => 400, 'canonical' => 300,
    'noindex' => 0, 'nofollow' => 0, 'in_sitemap' => 0, 'focus_keyword' => 120,
    'og_title' => 200, 'og_desc' => 400, 'og_image' => 300,
];

function page_find(int $id): ?array
{
    $q = db()->prepare('SELECT * FROM pages WHERE id = ?');
    $q->execute([$id]);
    return $q->fetch() ?: null;
}

function page_list(string $search, string $filter): array
{
    $sql = 'SELECT id, path, url_path, publish_at, type, h1, seo_title, meta_desc, noindex, draft IS NOT NULL AS has_draft, status, updated_at FROM pages WHERE ' . ($filter === 'trash' ? "status = 'trash'" : "status <> 'trash'");
    $args = [];
    if ($search !== '') {
        $like = '%' . addcslashes($search, '%_\\') . '%';
        $sql .= ' AND (h1 LIKE ? OR path LIKE ? OR seo_title LIKE ?)';
        $args = [$like, $like, $like];
    }
    if ($filter === 'draft') $sql .= ' AND draft IS NOT NULL';
    if ($filter === 'noindex') $sql .= ' AND noindex = 1';
    if ($filter === 'long') $sql .= ' AND (CHAR_LENGTH(seo_title) > 60 OR CHAR_LENGTH(meta_desc) > 160)';
    $q = db()->prepare($sql . ' ORDER BY COALESCE(url_path, path)');
    $q->execute($args);
    return $q->fetchAll();
}

/** Only the editable fields, cleaned. */
function page_input(array $post): array
{
    $out = [];
    foreach (PAGE_FIELDS as $field => $max) {
        if ($max === 0) { $out[$field] = empty($post[$field]) ? 0 : 1; continue; }
        $v = is_string($post[$field] ?? null) ? $post[$field] : '';
        $out[$field] = mb_substr(trim((string) preg_replace('/\s+/u', ' ', $v)), 0, $max);
    }
    return $out;
}

/** Reasons this cannot be published (empty = fine). */
function page_problems(array $d): array
{
    $p = [];
    if ($d['h1'] === '') $p[] = 'The H1 is empty.';
    if ($d['seo_title'] === '') $p[] = 'The SEO title is empty.';
    if ($d['meta_desc'] === '') $p[] = 'The meta description is empty.';
    foreach (['canonical' => 'Canonical', 'og_image' => 'Share image'] as $f => $label) {
        if ($d[$f] !== '' && !preg_match('#^https?://\S+$#i', $d[$f])) $p[] = $label . ' must be a full address starting with https://';
    }
    return $p;
}

function page_save_draft(int $id, array $d): void
{
    db()->prepare('UPDATE pages SET draft = ?, updated_at = updated_at WHERE id = ?')
        ->execute([json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $id]);
}

function page_publish(array $page, array $d, ?array $body = null): void
{
    $old = array_intersect_key($page, PAGE_FIELDS);
    if ($body !== null) {
        $old['body'] = $page['type'] === 'service' ? service_body($page)
            : (json_decode($page['body'] ?? '', true) ?: ['texts' => [], 'order' => [], 'hidden' => []]);
    }
    $pdo = db();
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO revisions (page_id, data) VALUES (?, ?)')
        ->execute([$page['id'], json_encode($old, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    $set = implode(', ', array_map(fn($f) => "$f = ?", array_keys(PAGE_FIELDS)));
    $values = array_map(fn($f) => $d[$f], array_keys(PAGE_FIELDS));
    $pdo->prepare("UPDATE pages SET $set, draft = NULL, publish_at = NULL, status = 'published', updated_at = NOW() WHERE id = ?")
        ->execute([...$values, $page['id']]);
    if ($body !== null) {
        $pdo->prepare('UPDATE pages SET body = ? WHERE id = ?')->execute([json_encode($body, JSON_UNESCAPED_UNICODE), $page['id']]);
    }
    $pdo->commit();
    published_write();
}

/** Rewrite the public copy from the database (atomic: write aside, then rename). */
function published_write(): void
{
    $all = [];
    $urls = [];
    foreach (db()->query('SELECT path, url_path, body, ' . implode(', ', array_keys(PAGE_FIELDS)) . " FROM pages WHERE status = 'published'") as $row) {
        $path = $row['path'];
        if ($row['url_path'] !== null) $urls[$path] = $row['url_path'];
        unset($row['path'], $row['url_path']);
        if ($row['body'] !== null) $row['body'] = json_decode($row['body'], true);
        else unset($row['body']);
        $all[$path] = $row;
    }
    if ($urls) $all['_urls'] = $urls;
    foreach (db()->query('SELECT from_path, to_path, code FROM redirects') as $x) $all['_redirects'][$x['from_path']] = [$x['to_path'], (int) $x['code']];
    $next = db()->query('SELECT MIN(publish_at) FROM pages')->fetchColumn();
    if ($next !== null) $all['_next'] = (int) $next;
    foreach (db()->query('SELECT k, v FROM settings WHERE v IS NOT NULL') as $x) $all['_data'][$x['k']] = json_decode($x['v'], true);
    $file = ROOT_PATH . PUBLISHED_FILE;
    $tmp = $file . '.tmp';
    if (file_put_contents($tmp, json_encode($all, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false || !rename($tmp, $file)) {
        throw new RuntimeException('Cannot write the published copy in storage/.');
    }
}

function page_revisions(int $id): array
{
    $q = db()->prepare('SELECT id, data, created_at FROM revisions WHERE page_id = ? ORDER BY id DESC LIMIT 20');
    $q->execute([$id]);
    return $q->fetchAll();
}
