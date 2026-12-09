<?php
/**
 * Redirects (301, 302, 410), CSV import and the 404 log.
 * A redirect points at a page (kept by its fixed key, so it follows later address changes) or at a full https:// address.
 * It can never start at a live page and never end at another redirect, so there are no chains or loops.
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

/** Whatever was typed or pasted for "from" => "old-page/", or null. */
function redirect_from(string $in): ?string
{
    $s = trim($in);
    if (preg_match('#^https?://[^/]+(/.*)?$#i', $s, $m)) $s = $m[1] ?? '';
    $s = strtolower(trim((string) strtok($s, '?#'), '/'));
    if ($s === '' || strlen($s) > 180 || !preg_match('#^[a-z0-9._-]+(/[a-z0-9._-]+){0,5}$#', $s)) return null;
    if (in_array(explode('/', $s)[0], RESERVED_ADDRESSES, true)) return null;
    return $s . '/';
}

/** Where the visitor goes. Returns [key or https address, error]. */
function redirect_target(string $in): array
{
    $s = trim($in);
    if ($s === 'home' || $s === '/' || $s === '') return ['', $s === '' ? 'Choose where visitors should go.' : null];
    if (preg_match('#^https?://\S+$#i', $s)) {
        $own = preg_quote((string) ($_SERVER['HTTP_HOST'] ?? '-'), '#');
        if (!preg_match("#^https?://$own(/|$)#i", $s)) return preg_match('#^https://#i', $s) ? [mb_substr($s, 0, 300), null] : ['', 'Use a full https:// address for other websites.'];
        $s = (string) preg_replace("#^https?://$own#i", '', $s);
    }
    $a = trim((string) strtok($s, '?#'), '/');
    if ($a === '') return ['', null];
    $q = db()->prepare("SELECT path FROM pages WHERE (path = ? OR url_path = ?) AND status = 'published' LIMIT 1");
    $q->execute(["$a/", "$a/"]);
    $key = $q->fetchColumn();
    return $key === false ? ['', 'There is no live page at /' . $a . '/.'] : [(string) $key, null];
}

/** One rule. Returns an error message or null. */
function redirect_add(string $fromIn, string $toIn, int $code): ?string
{
    if (!in_array($code, [301, 302, 410], true)) return 'Choose 301, 302 or 410.';
    $from = redirect_from($fromIn);
    if ($from === null) return '"' . mb_substr($fromIn, 0, 60) . '" is not an address I can redirect (use something like old-page/).';
    $q = db()->prepare("SELECT COUNT(*) FROM pages WHERE (path = ? OR url_path = ?) AND status <> 'trash'");
    $q->execute([$from, $from]);
    if ($q->fetchColumn() > 0) return "/$from is a live page. Change that page's address or delete it instead.";
    $q = db()->prepare('SELECT COUNT(*) FROM redirects WHERE from_path = ?');
    $q->execute([$from]);
    if ($q->fetchColumn() > 0) return "/$from already has a redirect. Delete it first to change it.";
    $to = '';
    if ($code !== 410) {
        [$to, $err] = redirect_target($toIn);
        if ($err) return $err;
        if ($to === $from) return 'That would send visitors in a circle.';
    }
    db()->prepare('INSERT INTO redirects (from_path, to_path, code, owner_path) VALUES (?, ?, ?, NULL)')->execute([$from, $to, $code]);
    return null;
}

function redirect_delete(string $from): bool
{
    $q = db()->prepare('DELETE FROM redirects WHERE from_path = ? AND owner_path IS NULL');
    $q->execute([$from]);
    return $q->rowCount() > 0;
}

/** Everything, with the page title of the target. */
function redirect_list(): array
{
    $rows = db()->query('SELECT r.from_path, r.to_path, r.code, r.owner_path, p.h1 AS target_name FROM redirects r LEFT JOIN pages p ON p.path = r.to_path ORDER BY r.owner_path IS NULL DESC, r.from_path')->fetchAll();
    foreach ($rows as &$r) {
        $r['shown'] = $r['code'] === 410 ? 'Gone (410)' : (str_starts_with($r['to_path'], 'https://') ? $r['to_path'] : '/' . ($r['to_path'] === '' ? '' : (db_address($r['to_path']))));
    }
    return $rows;
}

function db_address(string $key): string
{
    $q = db()->prepare('SELECT url_path FROM pages WHERE path = ?');
    $q->execute([$key]);
    return (string) ($q->fetchColumn() ?: $key);
}

/** CSV text (from,to,code) => [added, [problems]]. A header row is allowed. */
function redirect_import(string $csv): array
{
    $added = 0;
    $problems = [];
    $lines = preg_split('/\r\n|\r|\n/', substr($csv, 0, 300000));
    foreach (array_slice($lines, 0, 1001) as $n => $line) {
        if (trim($line) === '') continue;
        $c = str_getcsv($line, ',', '"', '');
        if ($n === 0 && strtolower(trim((string) $c[0])) === 'from') continue;
        $code = isset($c[2]) && trim($c[2]) !== '' ? (int) $c[2] : 301;
        $err = redirect_add((string) $c[0], (string) ($c[1] ?? ''), $code);
        if ($err === null) $added++;
        else $problems[] = 'Line ' . ($n + 1) . ': ' . $err;
    }
    if (count($lines) > 1001) $problems[] = 'Only the first 1000 lines were read.';
    return [$added, array_slice($problems, 0, 15)];
}

function redirect_csv(): string
{
    $out = "from,to,code\n";
    foreach (redirect_list() as $r) $out .= '/' . $r['from_path'] . ',' . ($r['code'] === 410 ? '' : $r['shown']) . ',' . $r['code'] . "\n";
    return $out;
}

const NOTFOUND_LOG = '/storage/404.log';

/** Most-asked missing addresses: [[path, hits, last, referrer]], newest and busiest first. */
function notfound_top(int $limit = 100): array
{
    $file = ROOT_PATH . NOTFOUND_LOG;
    if (!is_file($file)) return [];
    $by = [];
    foreach (array_slice(file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [], -5000) as $line) {
        [$t, $p, $ref] = array_pad(explode("\t", $line, 3), 3, '');
        $by[$p] ??= ['path' => $p, 'hits' => 0, 'last' => 0, 'ref' => ''];
        $by[$p]['hits']++;
        $by[$p]['last'] = max($by[$p]['last'], (int) $t);
        if ($ref !== '') $by[$p]['ref'] = $ref;
    }
    // Anything that has since been given a redirect, or now exists, is no longer a problem.
    $known = published_all(true)['_redirects'] ?? [];
    foreach ($by as $p => $_) {
        $key = redirect_from($p);
        if ($key === null || isset($known[$key])) unset($by[$p]);
    }
    usort($by, fn($a, $b) => [$b['hits'], $b['last']] <=> [$a['hits'], $a['last']]);
    return array_slice($by, 0, $limit);
}

function notfound_dismiss(string $path): void
{
    $file = ROOT_PATH . NOTFOUND_LOG;
    if (!is_file($file)) return;
    $keep = array_filter(file($file, FILE_IGNORE_NEW_LINES) ?: [], fn($l) => (explode("\t", $l, 3)[1] ?? '') !== $path);
    file_put_contents($file, $keep ? implode("\n", $keep) . "\n" : '', LOCK_EX);
}

function notfound_clear(): void
{
    $file = ROOT_PATH . NOTFOUND_LOG;
    if (is_file($file)) file_put_contents($file, '', LOCK_EX);
}
