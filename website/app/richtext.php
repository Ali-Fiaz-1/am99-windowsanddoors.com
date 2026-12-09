<?php
/** Rich text: everything not on the allow-list is removed on the server, whatever the browser sends. */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

/** tag => allowed attributes */
const RICH_TAGS = [
    'p' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [], 'ul' => [], 'ol' => [], 'li' => [],
    'blockquote' => [], 'strong' => [], 'em' => [], 'br' => [], 'a' => ['href'], 'img' => ['src', 'alt'],
    'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => [], 'td' => [],
];
/** Removed together with their contents. */
const RICH_DROP = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'svg', 'math', 'template', 'noscript', 'title', 'head'];

function rich_url_ok(string $url): bool
{
    return (bool) preg_match('~^(https?://[^\s]+|mailto:[^\s]+|tel:[+0-9 ()-]+|\#[\w-]*|/(?![/\\\\])[^\s\\\\]*)$~i', $url);
}

function rich_clean(string $html): string
{
    if (trim($html) === '') return '';
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><div id="rt">' . mb_substr($html, 0, 100000) . '</div>', LIBXML_NONET);
    libxml_clear_errors();
    $root = $doc->getElementById('rt');
    if (!$root) return '';

    $walk = function (DOMNode $node) use (&$walk) {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMText && !($child instanceof DOMCdataSection)) continue;
            if (!$child instanceof DOMElement) { $node->removeChild($child); continue; }
            $tag = strtolower($child->nodeName);
            if (in_array($tag, RICH_DROP, true)) { $node->removeChild($child); continue; }
            $walk($child);
            $as = ['b' => 'strong', 'i' => 'em', 'div' => 'p', 'h1' => 'h2'][$tag] ?? $tag;
            if (!isset(RICH_TAGS[$as])) {                       // unknown wrapper: keep its text
                while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                $node->removeChild($child);
                continue;
            }
            $new = $child->ownerDocument->createElement($as);
            foreach (RICH_TAGS[$as] as $attr) {
                if ($child->hasAttribute($attr)) $new->setAttribute($attr, trim($child->getAttribute($attr)));
            }
            while ($child->firstChild) $new->appendChild($child->firstChild);
            $node->replaceChild($new, $child);
            if ($as === 'a' && !rich_url_ok($new->getAttribute('href'))) {
                while ($new->firstChild) $node->insertBefore($new->firstChild, $new);
                $node->removeChild($new);
            }
            // Images: only this site's own files.
            if ($as === 'img' && !preg_match('#^' . preg_quote(BASE_URL, '#') . '/assets/img/[\w.-]+\.(webp|png|jpg)(\?v=\d+)?$#', $new->getAttribute('src'))) {
                $node->removeChild($new);
            }
        }
    };
    $walk($root);

    $out = '';
    foreach ($root->childNodes as $c) $out .= $doc->saveHTML($c);
    return trim((string) preg_replace('#<(p|h[2-6]|li|blockquote)>(\s|&nbsp;|<br>)*</\1>#u', '', $out));
}

/** Built-in body of a blog post. */
function post_default(string $path): string
{
    return trim(str_replace("\r", '', (string) @file_get_contents(ROOT_PATH . '/content/posts/' . basename($path) . '.html')));
}

/** The built-in details of a post (excerpt, date, categories, image, related services). */
function post_builtin(string $path): array
{
    foreach (builtin('POSTS') as $p) {
        if ($p['slug'] === basename(rtrim($path, '/'))) return ['excerpt' => $p['excerpt'], 'iso' => $p['iso'], 'img' => $p['img'], 'cats' => $p['cats'], 'related' => $p['related']];
    }
    return ['excerpt' => '', 'iso' => '', 'img' => '', 'cats' => [], 'related' => []];
}

/** Text of a post as shown in the editor: saved details over the built-in ones. */
function post_meta(string $path, array $body): array
{
    return array_replace(post_builtin($path), $body['meta'] ?? []);
}

/**
 * Form => what is stored. For the four original posts only differences are kept, so untouched posts
 * stay byte-for-byte as they were. Posts made in the dashboard keep everything.
 */
function post_input(string $path, array $current, $in): array
{
    if (!is_array($in)) return $current;
    global $SERVICES;
    $isNew = !empty($current['new']);
    $line = fn($v, int $max) => is_string($v) ? mb_substr(trim((string) preg_replace('/\s+/u', ' ', $v)), 0, $max) : '';
    $labels = [];
    foreach ($SERVICES as $svc) foreach ($svc['items'] as [$label]) $labels[] = $label;

    $meta = [];
    $form = $in['meta'] ?? [];
    $iso = $line($form['iso'] ?? '', 10);
    $meta['iso'] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $iso) && strtotime($iso) ? $iso : '';
    $meta['excerpt'] = $line($form['excerpt'] ?? '', 300);
    $meta['img'] = in_array($form['img'] ?? '', image_names(), true) ? $form['img'] : '';
    $meta['cats'] = array_slice(array_values(array_unique(array_filter(array_map(fn($c) => $line($c, 30), explode(',', $line($form['cats'] ?? '', 200))), 'strlen'))), 0, 5);
    $meta['related'] = array_values(array_intersect($labels, array_filter((array) ($form['related'] ?? []), 'is_string')));

    $out = $isNew ? ['new' => true] : [];
    $built = post_builtin($path);
    $keep = array_filter($meta, fn($v, $k) => $isNew || $v !== $built[$k], ARRAY_FILTER_USE_BOTH);
    if (!$isNew) $keep = array_filter($keep, fn($v) => $v !== '' && $v !== []);   // blank means "unchanged" for original posts
    if ($keep) $out['meta'] = $keep;

    if (is_string($in['html'] ?? null)) {
        $clean = rich_clean(str_replace("\r", '', $in['html']));
        $flat = fn(string $h) => preg_replace('/\s+/u', '', rich_clean($h));
        if ($isNew ? $clean !== '' : ($clean !== '' && $flat($clean) !== $flat(post_default($path)))) $out['html'] = $clean;
    }
    return $out;
}
function post_problems(array $body): array
{
    $p = preg_match('#<img(?![^>]*\salt=)[^>]*>#', $body['html'] ?? '') ? ['Every image needs alt text, or must be marked decorative.'] : [];
    if (!empty($body['new'])) {
        $m = $body['meta'] ?? [];
        if (($body['html'] ?? '') === '') $p[] = 'The article text is empty.';
        foreach (['excerpt' => 'The summary', 'iso' => 'The date', 'img' => 'The featured image'] as $k => $label) if (($m[$k] ?? '') === '') $p[] = "$label is empty.";
    }
    return $p;
}
