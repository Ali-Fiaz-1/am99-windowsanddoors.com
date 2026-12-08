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

/** Stored only when it differs from the original, so untouched posts stay byte-for-byte as they were. */
function post_input(string $path, array $current, $in): array
{
    if (!is_array($in) || !is_string($in['html'] ?? null)) return $current;
    $clean = rich_clean(str_replace("\r", '', $in['html']));
    $flat = fn(string $h) => preg_replace('/\s+/u', '', rich_clean($h));
    return $clean === '' || $flat($clean) === $flat(post_default($path)) ? [] : ['html' => $clean];
}

function post_problems(array $body): array
{
    return preg_match('#<img(?![^>]*\salt=)[^>]*>#', $body['html'] ?? '') ? ['Every image needs alt text, or must be marked decorative.'] : [];
}
