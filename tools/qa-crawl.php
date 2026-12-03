<?php
// Full-site QA crawl against a running server: php tools/qa-crawl.php http://127.0.0.1:8099
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8099', '/');
$seen = []; $queue = ['/']; $pages = []; $assets = []; $issues = [];
function get(string $url, bool $body = true): array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_NOBODY => !$body, CURLOPT_TIMEOUT => 20, CURLOPT_FOLLOWLOCATION => false]);
    $b = curl_exec($ch); $c = curl_getinfo($ch, CURLINFO_HTTP_CODE); $t = curl_getinfo($ch, CURLINFO_CONTENT_TYPE); curl_close($ch);
    return [$c, (string) $b, (string) $t];
}
while ($queue) {
    $path = array_shift($queue);
    if (isset($seen[$path])) continue; $seen[$path] = 1;
    [$code, $html] = get($base . $path);
    $pages[$path] = $code;
    if ($code >= 300) { $issues[] = "PAGE $code $path"; continue; }
    if (preg_match('/<b>(Warning|Fatal error|Notice|Deprecated)<\/b>/', $html)) $issues[] = "PHP-ERR $path";
    $d = new DOMDocument(); @$d->loadHTML('<?xml encoding="utf-8"?>' . $html); $x = new DOMXPath($d);
    $title = trim($x->evaluate('string(//title)')); $desc = $x->evaluate('string(//meta[@name="description"]/@content)');
    $h1 = $x->query('//h1')->length; $canon = $x->evaluate('string(//link[@rel="canonical"]/@href)');
    if (!$title || strlen($title) > 75) $issues[] = "TITLE-LEN " . strlen($title) . " $path";
    if (!$desc || strlen($desc) > 165) $issues[] = "DESC-LEN " . strlen($desc) . " $path";
    if ($h1 !== 1 && $path !== '/nope/') $issues[] = "H1 x$h1 $path";
    $titles[$title][] = $path;
    foreach ($x->query('//img') as $im) { if (!$im->hasAttribute('alt')) $issues[] = "IMG-NO-ALT " . $im->getAttribute('src') . " on $path"; if (!$im->getAttribute('width')) $issues[] = "IMG-NO-DIM " . $im->getAttribute('src') . " on $path"; }
    $ids = []; foreach ($x->query('//*[@id]') as $e) { $i = $e->getAttribute('id'); if (isset($ids[$i])) $issues[] = "DUP-ID #$i on $path"; $ids[$i] = 1; }
    foreach ($x->query('//a[@href]') as $a) {
        $h = $a->getAttribute('href');
        if ($h === '' || $h === '#') { $issues[] = "EMPTY-HREF on $path"; continue; }
        if ($h[0] === '#') { if (!isset($ids[substr($h, 1)])) $issues[] = "BAD-ANCHOR $h on $path"; continue; }
        if (preg_match('#^(tel:|mailto:)#', $h)) continue;
        if (preg_match('#^https?://#', $h)) { if (strpos($h, 'target') === false && $a->getAttribute('target') === '_blank' && strpos($a->getAttribute('rel'), 'noopener') === false) $issues[] = "NO-NOOPENER $h on $path"; continue; }
        $p = strtok($h, '#'); $p = strtok($p, '?');
        if (str_starts_with($p, '/assets/')) { $assets[$p] = $path; continue; }
        if (!isset($seen[$p])) $queue[] = $p;
        if (str_contains($h, '#') && !str_starts_with($h, '#')) { /* cross-page anchor, checked loosely */ }
    }
    foreach ($x->query('//*[@src or @srcset or @poster or @data-src]') as $e) {
        foreach (['src', 'poster', 'data-src'] as $at) { $v = $e->getAttribute($at); if ($v && $v[0] === '/' && !str_starts_with($v, '//')) $assets[strtok($v, '?')] = $path; }
        foreach (explode(',', $e->getAttribute('srcset')) as $s) { $v = trim(explode(' ', trim($s))[0] ?? ''); if ($v && $v[0] === '/') $assets[strtok($v, '?')] = $path; }
    }
    preg_match_all('#href="(/assets/[^"?]+)#', $html, $m); foreach ($m[1] as $v) $assets[$v] = $path;
}
foreach ($titles ?? [] as $t => $ps) if (count($ps) > 1) $issues[] = "DUP-TITLE '" . $t . "' on " . implode(', ', $ps);
$bad = 0; foreach ($assets as $a => $from) { [$c] = get($base . $a, false); if ($c !== 200) { $issues[] = "ASSET $c $a (from $from)"; $bad++; } }
echo count($pages), " pages, ", count($assets), " assets\n";
foreach ($pages as $p => $c) echo "$c $p\n";
echo $issues ? "\nISSUES (" . count($issues) . "):\n" . implode("\n", $issues) . "\n" : "\nNO ISSUES\n";
