<?php
/** Addresses, new pages, copies, trash, preview and scheduling. */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const RESERVED_ADDRESSES = ['admin', 'api', 'assets', 'storage', 'includes', 'app', 'pages', 'content', 'database', 'partials', 'sections', 'src', 'node_modules', 'index.php', 'sitemap.xml', 'robots.txt'];

/** "Some/Address" => "some/address/", or null if not allowed. */
function address_clean(string $in): ?string
{
    $a = trim(strtolower(trim($in)), '/');
    if (!preg_match('#^[a-z0-9]+(-[a-z0-9]+)*(/[a-z0-9]+(-[a-z0-9]+)*){0,3}$#', $a) || strlen($a) > 180) return null;
    return in_array(explode('/', $a)[0], RESERVED_ADDRESSES, true) ? null : $a . '/';
}

function address_of(array $row): string
{
    return $row['url_path'] ?? $row['path'];
}

function address_taken(string $address, int $exceptId = 0): bool
{
    $q = db()->prepare('SELECT COUNT(*) FROM pages WHERE id <> ? AND (path = ? OR url_path = ?)');
    $q->execute([$exceptId, $address, $address]);
    return $q->fetchColumn() > 0;
}

/** Move a page (and pages beneath its address). Old addresses 301 to the new one. Returns an error or null. */
function address_change(array $page, string $input): ?string
{
    if ($page['path'] === '') return 'The home page address cannot change.';
    $new = address_clean($input);
    if ($new === null) return 'Use small letters, numbers, hyphens and slashes only, and not a reserved word.';
    $old = address_of($page);
    if ($new === $old) return 'That is already the address.';

    $moves = [(int) $page['id'] => [$page['path'], $old, $new]];
    foreach (db()->query('SELECT id, path, url_path FROM pages')->fetchAll() as $r) {
        $current = address_of($r);
        if ((int) $r['id'] !== (int) $page['id'] && str_starts_with($current, $old)) {
            $moves[(int) $r['id']] = [$r['path'], $current, $new . substr($current, strlen($old))];
        }
    }
    foreach ($moves as $id => [, , $to]) {
        if (address_taken($to, $id)) return "Another page already uses /$to";
    }
    $pdo = db();
    $pdo->beginTransaction();
    foreach ($moves as $id => [$key, $from, $to]) {
        $pdo->prepare('UPDATE pages SET url_path = ? WHERE id = ?')->execute([$to === $key ? null : $to, $id]);
        $pdo->prepare('DELETE FROM redirects WHERE from_path = ?')->execute([$to]);   // no loops
        // Redirects point at the page itself, not at an address, so there are never chains.
        $pdo->prepare('REPLACE INTO redirects (from_path, to_path, code) VALUES (?, ?, 301)')->execute([$from, $key]);
    }
    $pdo->commit();
    published_write();
    return null;
}

/** A new draft page written in the dashboard. Returns its id or an error message. */
function custom_create(string $name, string $address): int|string
{
    $name = mb_substr(trim((string) preg_replace('/\s+/u', ' ', $name)), 0, 120);
    if (mb_strlen($name) < 3) return 'Give the page a name of at least 3 letters.';
    $path = address_clean($address !== '' ? $address : trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-'));
    if ($path === null) return 'That address is not allowed.';
    if (str_starts_with($path, 'services/') || str_starts_with($path, 'blog/')) return 'Services and blog posts have their own screens.';
    if (address_taken($path)) return 'Another page already uses that address.';
    $body = ['custom' => true, 'intro' => '', 'image' => 'page-services-banner', 'html' => ''];
    db()->prepare("INSERT INTO pages (path, type, h1, seo_title, meta_desc, body, status) VALUES (?, 'custom', ?, '', '', ?, 'draft')")
        ->execute([$path, $name, json_encode($body, JSON_UNESCAPED_UNICODE)]);
    return (int) db()->lastInsertId();
}

/** Only pages made in the dashboard can be copied or trashed; the built-in ones are wired into menus. */
function page_is_own(array $page): bool
{
    $body = json_decode($page['body'] ?? '', true) ?: [];
    return $page['type'] === 'custom' || !empty($body['new']);
}

function page_duplicate(array $page): int|string
{
    if (!page_is_own($page)) return 'This page cannot be duplicated.';
    $body = json_decode($page['body'] ?? '', true) ?: [];
    $label = $body['label'] ?? null;
    for ($n = 2; $n < 50; $n++) {
        $path = rtrim($page['path'], '/') . "-copy-$n/";
        if (address_taken($path)) continue;
        if ($label !== null) $body['label'] = "$label (copy $n)";
        db()->prepare("INSERT INTO pages (path, type, h1, seo_title, meta_desc, body, status) VALUES (?, ?, ?, ?, ?, ?, 'draft')")
            ->execute([$path, $page['type'], $page['h1'] . " (copy $n)", $page['seo_title'], $page['meta_desc'], json_encode($body, JSON_UNESCAPED_UNICODE)]);
        return (int) db()->lastInsertId();
    }
    return 'Too many copies already.';
}

/** $target: "410", "home" or the internal path of a live page. */
function page_trash(array $page, string $target): ?string
{
    if (!page_is_own($page)) return 'This page cannot be deleted.';
    $gone = $target === '410';
    $key = $target === 'home' ? '' : $target;
    if (!$gone) {
        $q = db()->prepare("SELECT COUNT(*) FROM pages WHERE path = ? AND status = 'published' AND id <> ?");
        $q->execute([$key, $page['id']]);
        if ($target === '' || !$q->fetchColumn()) return 'Choose where visitors should go, or "Gone".';
    }
    db()->prepare("UPDATE pages SET status = 'trash', publish_at = NULL WHERE id = ?")->execute([$page['id']]);
    // Redirect only if the page was ever on the website.
    $q = db()->prepare('SELECT COUNT(*) FROM revisions WHERE page_id = ?');
    $q->execute([$page['id']]);
    if ($page['status'] === 'published' || $q->fetchColumn()) {
        $to = $gone ? '' : $key;
        $code = $gone ? 410 : 301;
        db()->prepare('REPLACE INTO redirects (from_path, to_path, code, owner_path) VALUES (?, ?, ?, ?)')
            ->execute([address_of($page), $to, $code, $page['path']]);
        db()->prepare('UPDATE redirects SET to_path = ?, code = ? WHERE to_path = ? AND code IN (301, 302)')->execute([$to, $code, $page['path']]);
    }
    published_write();
    return null;
}

function page_untrash(array $page): void
{
    db()->prepare("UPDATE pages SET status = 'draft' WHERE id = ?")->execute([$page['id']]);
    db()->prepare('DELETE FROM redirects WHERE owner_path = ?')->execute([$page['path']]);
    published_write();
}

/** Publish drafts whose time has come. Each row is claimed first so it runs once. */
function run_scheduled(): void
{
    $q = db()->prepare('SELECT * FROM pages WHERE publish_at IS NOT NULL AND publish_at <= ?');
    $q->execute([time()]);
    foreach ($q->fetchAll() as $page) {
        $claim = db()->prepare('UPDATE pages SET publish_at = NULL WHERE id = ? AND publish_at IS NOT NULL');
        $claim->execute([$page['id']]);
        $draft = json_decode($page['draft'] ?? '', true);
        if (!$claim->rowCount() || !$draft || $page['status'] === 'trash') continue;
        $fields = page_input($draft);
        if (page_problems($fields)) continue;
        page_publish($page, $fields, $draft['body'] ?? null);
        log_activity('scheduled publish', '/' . address_of($page));
    }
    published_write();
}

function custom_input(array $current, $in): array
{
    if (!is_array($in)) return $current;
    $intro = is_string($in['intro'] ?? null) ? mb_substr(trim((string) preg_replace('/\s+/u', ' ', $in['intro'])), 0, 600) : '';
    $image = is_string($in['image'] ?? null) && preg_match('/^[\w-]+$/', $in['image']) && is_file(ROOT_PATH . "/assets/img/{$in['image']}.webp") ? $in['image'] : 'page-services-banner';
    $out = ['custom' => true, 'intro' => $intro, 'image' => $image, 'html' => rich_clean(is_string($in['html'] ?? null) ? $in['html'] : '')];
    if (!empty($current['area'])) $out = ['area' => true] + $out + area_extra_input($in);
    if (!empty($current['areas_hub'])) $out['areas_hub'] = true;
    return $out;
}

function custom_problems(array $body): array
{
    return array_merge(($body['html'] ?? '') === '' ? ['The page text is empty.'] : [], post_problems($body));
}

/** Write a temporary copy of the published values with this page's draft applied; return its address. */
function preview_make(array $page): string
{
    $dir = ROOT_PATH . '/storage/preview';
    if (!is_dir($dir)) mkdir($dir, 0700, true);
    foreach (glob("$dir/*.json") ?: [] as $old) if (time() - filemtime($old) > 900) @unlink($old);
    $draft = json_decode($page['draft'] ?? '', true) ?: [];
    $row = array_replace(array_intersect_key($page, PAGE_FIELDS), array_intersect_key($draft, PAGE_FIELDS));
    $body = $draft['body'] ?? (json_decode($page['body'] ?? '', true) ?: null);
    if ($body) $row['body'] = $body;
    $all = published_all();
    $all[$page['path']] = $row;
    if ($page['url_path'] !== null) $all['_urls'][$page['path']] = $page['url_path'];
    unset($all['_next'], $all['_redirects'][address_of($page)]);
    $token = bin2hex(random_bytes(16));
    file_put_contents("$dir/$token.json", json_encode($all, JSON_UNESCAPED_UNICODE));
    return url($page['path']) . '?preview=' . $token;
}

/** A new draft blog post. Returns its id or a message. */
function post_create(string $title, string $slug): int|string
{
    $title = mb_substr(trim((string) preg_replace('/\s+/u', ' ', $title)), 0, 120);
    if (mb_strlen($title) < 5) return 'Give the post a title of at least 5 letters.';
    $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($slug !== '' ? $slug : $title)), '-');
    $path = address_clean('blog/' . substr($slug, 0, 80));
    if ($path === null || substr_count($path, '/') !== 2) return 'That address is not allowed.';
    if (address_taken($path)) return 'Another page already uses that address.';
    $body = ['new' => true, 'meta' => ['iso' => date('Y-m-d'), 'excerpt' => '', 'cats' => [], 'img' => 'blog-choose-windows', 'related' => []], 'html' => ''];
    db()->prepare("INSERT INTO pages (path, type, h1, seo_title, meta_desc, body, status) VALUES (?, 'post', ?, '', '', ?, 'draft')")
        ->execute([$path, $title, json_encode($body, JSON_UNESCAPED_UNICODE)]);
    return (int) db()->lastInsertId();
}