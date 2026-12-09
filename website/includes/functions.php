<?php
declare(strict_types=1);
defined("ROOT_PATH") or exit;

/** HTML-escape. */
function e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Site-relative URL. */
function url(string $path = ''): string
{
    if (preg_match('#^(https?:|tel:|mailto:|\#)#', $path)) {
        return $path;
    }
    $path = ltrim($path, '/');
    $cut = strcspn($path, '?#');
    $base = substr($path, 0, $cut);
    return BASE_URL . '/' . (published_urls()[$base] ?? $base) . substr($path, $cut);
}

/** Asset URL with cache-busting version from file mtime. */
function asset(string $path): string
{
    static $memo = [];
    if (isset($memo[$path])) return $memo[$path];
    $file = ROOT_PATH . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return $memo[$path] = url('assets/' . ltrim($path, '/')) . $v;
}

/**
 * Responsive, lazy-loaded <img>. Uses the "-sm" variant (720w) in srcset when it exists.
 * $opts: class, sizes, eager (bool), priority (bool), attrs (string)
 */
function img(string $name, string $alt, array $opts = []): string
{
    global $MEDIA, $MEDIA_ALT;
    if (!empty($MEDIA_ALT[$name])) $alt = $MEDIA_ALT[$name];   // alt text written in the dashboard wins
    $base = ROOT_PATH . '/assets/img/' . $name;
    $src  = 'img/' . $name . '.webp';
    // Dimensions come from content/media.json (no file read per image); fall back to the file itself.
    [$w, $h] = isset($MEDIA[$name][0], $MEDIA[$name][1]) ? [(int) $MEDIA[$name][0], (int) $MEDIA[$name][1]] : (@getimagesize($base . '.webp') ?: [1280, 720]);

    $srcset = '';
    if (is_file($base . '-sm.webp')) {
        $srcset = ' srcset="' . e(asset('img/' . $name . '-sm.webp')) . ' 720w, ' . e(asset($src)) . ' ' . $w . 'w"'
            . ' sizes="' . e($opts['sizes'] ?? '100vw') . '"';
    }
    $eager = !empty($opts['eager']);
    $load  = $eager ? 'eager' : 'lazy';
    $prio  = !empty($opts['priority']) ? ' fetchpriority="high"' : '';

    return sprintf(
        '<img src="%s"%s alt="%s" width="%d" height="%d" loading="%s" decoding="async"%s class="%s"%s>',
        e(asset($src)), $srcset, e($alt), $w, $h, $load, $prio,
        e($opts['class'] ?? ''), isset($opts['attrs']) ? ' ' . $opts['attrs'] : ''
    );
}

/** Remember a missing address for the dashboard (a small file; the database is never used by visitors). */
function notfound_log(): void
{
    $path = substr((string) preg_replace('/[^ -~]/', '', (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH)), 0, 190);
    if ($path === '' || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') return;
    $file = ROOT_PATH . '/storage/404.log';
    if ((@filesize($file) ?: 0) > 400000) @file_put_contents($file, implode("
", array_slice(file($file, FILE_IGNORE_NEW_LINES) ?: [], -1500)) . "
", LOCK_EX);
    $ref = (string) parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_HOST);
    @file_put_contents($file, time() . "	" . $path . "	" . substr(preg_replace('/[^a-z0-9.-]/i', '', $ref), 0, 80) . "
", FILE_APPEND | LOCK_EX);
}

/** Questions the dashboard placed on the page being shown: [[question, answer], …]. */
function faq_for_page(): array
{
    global $FAQ_MORE, $ROUTE;
    if (($ROUTE['status'] ?? 200) !== 200) return [];
    $here = trim((string) ($ROUTE['path'] ?? ''), '/');
    $out = [];
    foreach ($FAQ_MORE as $r) {
        foreach ((array) ($r[2] ?? []) as $p) if (trim((string) $p, '/') === $here) { $out[] = [$r[0], $r[1]]; break; }
    }
    return $out;
}

/** Inline SVG icon set (stroke icons, 24px grid). */
function icon(string $name, string $class = 'h-5 w-5'): string
{
    $p = [
        'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-ur' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'pin'      => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'chev'     => '<path d="m6 9 6 6 6-6"/>',
        'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
        'up'       => '<path d="M12 19V5M6 11l6-6 6 6"/>',
        'design'   => '<path d="M3 21h18M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/>',
        'fabric'   => '<rect x="3" y="3" width="18" height="18" rx="1"/><path d="M12 3v18M3 12h18"/>',
        'install'  => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>',
        'support'  => '<path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M19 19a3 3 0 0 1-3 3h-3"/>',
        'play'     => '<path d="M8 5v14l11-7z"/>',
        'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z" fill="currentColor" stroke="none"/>',
        'check'    => '<path d="m5 12 4.5 4.5L19 7"/>',
    ];
    if ($name === 'facebook') {
        return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4a21 21 0 0 0-2.3-.1c-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21z"/></svg>';
    }
    if ($name === 'instagram') {
        return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>';
    }
    if ($name === 'whatsapp') {
        return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>';
    }
    if ($name === 'google') {
        return '<svg class="' . e($class) . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M21.6 12.2c0-.7-.1-1.4-.2-2H12v3.8h5.4a4.6 4.6 0 0 1-2 3v2.5h3.2c1.9-1.7 3-4.3 3-7.3z"/><path fill="#34A853" d="M12 22c2.7 0 5-.9 6.6-2.4l-3.2-2.5c-.9.6-2 1-3.4 1-2.6 0-4.8-1.8-5.6-4.1H3.1v2.6A10 10 0 0 0 12 22z"/><path fill="#FBBC05" d="M6.4 14c-.2-.6-.3-1.3-.3-2s.1-1.4.3-2V7.4H3.1a10 10 0 0 0 0 9.2z"/><path fill="#EA4335" d="M12 6c1.5 0 2.8.5 3.8 1.5l2.9-2.9A10 10 0 0 0 3.1 7.4L6.4 10C7.2 7.7 9.4 6 12 6z"/></svg>';
    }
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

/** Split a heading into masked lines/words for GSAP reveal. Words wrap naturally. */
function split_words(string $text): string
{
    $out = [];
    foreach (preg_split('/\s+/', trim($text)) as $w) {
        $out[] = '<span class="split-line inline-block align-top"><span>' . e($w) . '</span></span>';
    }
    return implode(' ', $out);
}

/** Wrap each word for scroll-scrubbed colour fill. */
function fill_words(string $text): string
{
    return implode(' ', array_map(fn($w) => '<span class="fill-word">' . e($w) . '</span>', preg_split('/\s+/', trim($text))));
}

/** Secret for signing form tokens: config.local.php 'secret', else a random key kept in storage/. */
function form_secret(): string
{
    global $CONFIG;
    static $secret = null;
    if ($secret !== null) return $secret;
    if (!empty($CONFIG['secret'])) return $secret = (string) $CONFIG['secret'];
    $file = ROOT_PATH . '/storage/.form-secret';
    $secret = is_file($file) ? trim((string) @file_get_contents($file)) : '';
    if (strlen($secret) < 32) {
        $secret = bin2hex(random_bytes(32));
        if (!is_dir(dirname($file))) @mkdir(dirname($file), 0750, true);
        @file_put_contents($file, $secret, LOCK_EX);
        @chmod($file, 0600);
    }
    return $secret;
}

/** Stateless CSRF token for forms: "<issued-at>.<hmac>". Same for everyone within the hour, so pages stay cacheable. */
function csrf_token(): string
{
    $ts = (string) (intdiv(time(), 3600) * 3600);
    return $ts . '.' . hash_hmac('sha256', $ts, form_secret());
}

/** Valid, and issued within the last 24 hours. */
function csrf_valid(string $token): bool
{
    [$ts, $sig] = array_pad(explode('.', $token, 2), 2, '');
    if (!ctype_digit($ts) || time() - (int) $ts > 86400 || (int) $ts > time()) return false;
    return hash_equals(hash_hmac('sha256', $ts, form_secret()), $sig);
}

/** Is this the current page? Used for aria-current in the menu. */
function is_current(string $path): bool
{
    $req = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $req = '/' . trim(substr($req, strlen(BASE_URL)), '/');
    $path = '/' . trim(substr(url(trim($path, '/') === '' ? '' : trim($path, '/') . '/'), strlen(BASE_URL)), '/');
    return $path === '/' ? ($req === '/' || $req === '/index.php') : str_starts_with($req, $path);
}
