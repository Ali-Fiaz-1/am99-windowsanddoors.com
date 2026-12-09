<?php
/**
 * Link report: visits every live page the way a visitor would, collects the links on it and checks each
 * address on this website once. The result is kept in storage/link-report.json.
 * (Needs a web server that can answer two requests at once. PHP's built-in test server cannot,
 * so on a computer run it from the command line: php tools/link-report.php http://localhost:8099)
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const LINK_REPORT = '/storage/link-report.json';

function link_report_load(): ?array
{
    $f = ROOT_PATH . LINK_REPORT;
    return is_file($f) ? (json_decode((string) file_get_contents($f), true) ?: null) : null;
}

/** [status, location, body] of one address, without following redirects. */
function link_probe(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 12, CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_HEADER => true, CURLOPT_USERAGENT => 'AM99-link-check', CURLOPT_SSL_VERIFYPEER => true]);
    $raw = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $size = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    $loc = preg_match('/^location:\s*(\S+)/mi', substr($raw, 0, $size), $m) ? $m[1] : '';
    return [$status, $loc, substr($raw, $size)];
}

/** Absolute URL of $href as seen from $base, or null for mailto:, tel:, #… and other schemes. */
function link_resolve(string $href, string $base): ?string
{
    $href = trim(html_entity_decode($href));
    if ($href === '' || $href[0] === '#' || preg_match('#^(mailto:|tel:|javascript:|data:|sms:|whatsapp:)#i', $href)) return null;
    $p = parse_url($base);
    $origin = $p['scheme'] . '://' . $p['host'] . (isset($p['port']) ? ':' . $p['port'] : '');
    if (preg_match('#^https?://#i', $href)) return strtok($href, '#') ?: null;
    if (str_starts_with($href, '//')) return $p['scheme'] . ':' . strtok($href, '#');
    if ($href[0] === '/') return $origin . strtok($href, '#');
    $dir = preg_replace('#[^/]*$#', '', (string) ($p['path'] ?? '/'));
    return $origin . $dir . strtok($href, '#');
}

function link_report_run(string $origin): array
{
    @set_time_limit(240);
    $origin = rtrim($origin, '/');
    $host = (string) parse_url($origin, PHP_URL_HOST);
    $pages = db()->query("SELECT path, url_path, h1 FROM pages WHERE status = 'published' ORDER BY path")->fetchAll();
    $links = [];      // target => [source addresses]
    $inbound = [];    // page address => links from other pages
    $errors = [];
    $addresses = [];
    $info = [];       // page address => [word count, first paragraph]
    foreach ($pages as $pg) {
        $addr = $pg['url_path'] ?? $pg['path'];
        $addresses[$addr] = $pg['h1'] ?: '/' . $addr;
        [$status, , $html] = link_probe($origin . url($addr));
        if ($status !== 200) { $errors[] = ['page' => '/' . $addr, 'status' => $status]; continue; }
        $doc = new DOMDocument();
        @$doc->loadHTML('<?xml encoding="utf-8"?>' . $html);
        $main = $doc->getElementsByTagName('main')->item(0);
        if ($main) {
            $first = '';
            foreach ($main->getElementsByTagName('p') as $p) { $t = trim((string) preg_replace('/\s+/u', ' ', $p->textContent)); if (mb_strlen($t) > 50) { $first = mb_substr($t, 0, 400); break; } }
            $info[$addr] = [str_word_count($main->textContent), $first];
        }
        foreach ($doc->getElementsByTagName('a') as $a) {
            $t = link_resolve((string) $a->getAttribute('href'), $origin . url($addr));
            if ($t === null || strcasecmp((string) parse_url($t, PHP_URL_HOST), $host) !== 0) continue;
            $path = (string) parse_url($t, PHP_URL_PATH);
            if (preg_match('#\.(webp|png|jpe?g|svg|css|js|ico|pdf|xml|txt)$#i', $path) || str_starts_with($path, url('admin'))) continue;
            $links[$origin . $path][$addr] = true;
            $to = ltrim(substr($path, strlen(BASE_URL)), '/');
            if ($to !== $addr) $inbound[$to] = ($inbound[$to] ?? 0) + 1;
        }
    }

    $broken = $redirected = [];
    foreach ($links as $target => $from) {
        [$status, $loc] = link_probe($target);
        $row = ['to' => substr($target, strlen($origin)), 'from' => array_map(fn($a) => '/' . $a, array_slice(array_keys($from), 0, 6)), 'count' => count($from)];
        if (in_array($status, [301, 302, 307, 308], true)) {
            $final = link_resolve($loc, $target);
            [$s2] = $final ? link_probe($final) : [0];
            $redirected[] = $row + ['status' => $status, 'goes' => $final ? substr($final, 0, 300) : $loc, 'chain' => in_array($s2, [301, 302, 307, 308], true)];
        } elseif ($status >= 400 || $status === 0) {
            $broken[] = $row + ['status' => $status];
        }
    }
    $orphans = [];
    foreach ($addresses as $addr => $h1) if ($addr !== '' && empty($inbound[$addr])) $orphans[] = ['page' => '/' . $addr, 'name' => $h1];

    $report = ['at' => time(), 'pages' => count($pages), 'links' => count($links), 'errors' => $errors, 'broken' => $broken, 'redirected' => $redirected, 'orphans' => $orphans, 'info' => $info];
    file_put_contents(ROOT_PATH . LINK_REPORT, json_encode($report, JSON_UNESCAPED_UNICODE), LOCK_EX);
    return $report;
}
