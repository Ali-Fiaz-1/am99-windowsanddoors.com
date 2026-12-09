<?php
/**
 * Media: upload, replace, alt text, where used, logo and favicon.
 * What the dashboard changes is kept in the settings row "media" (published with everything else):
 *   up  = photos uploaded here   name => [width, height, alt]
 *   dim = sizes of built-in photos that were replaced   name => [width, height]
 *   alt = alt text that replaces the built-in one        name => text
 * The built-in list (content/media.json) is never edited, so a later deploy cannot lose these.
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const MEDIA_MAX_BYTES = 8 * 1024 * 1024;
const MEDIA_MAX_WIDTH = 1600;
const MEDIA_SMALL = 720;

/** Fixed site images: file => [label, width, height (0 = keep the shape), what it must be]. */
const MEDIA_BRAND = [
    'logo-am99.png'        => ['Logo', 707, 346, 'A PNG with the same shape as the current logo (about 2 : 1). A transparent background works best.'],
    'favicon-32.png'       => ['Favicon (browser tab icon)', 32, 32, 'A square PNG. It is shown at 32 × 32 pixels.'],
    'apple-touch-icon.png' => ['Phone home-screen icon', 180, 180, 'A square PNG, at least 180 × 180 pixels.'],
];

function media_state(): array
{
    $row = stored('media');
    $v = $row && $row['v'] !== null ? json_decode($row['v'], true) : [];
    return ['up' => (array) ($v['up'] ?? []), 'dim' => (array) ($v['dim'] ?? []), 'alt' => (array) ($v['alt'] ?? [])];
}

function media_save(array $s): void
{
    $empty = !$s['up'] && !$s['dim'] && !$s['alt'];
    collection_save('media', $empty ? null : $s);
}

/** Built-in list (name => [w, h, alt]) with the dashboard's changes applied. Used by the public site too. */
function media_merge(array $media, array $state): array
{
    foreach ($state['up'] ?? [] as $n => $m) $media[$n] = $m;
    foreach ($state['dim'] ?? [] as $n => $d) if (isset($media[$n])) { $media[$n][0] = $d[0]; $media[$n][1] = $d[1]; }
    foreach ($state['alt'] ?? [] as $n => $a) if (isset($media[$n])) $media[$n][2] = $a;
    return $media;
}

function media_builtin(): array
{
    return json_decode((string) file_get_contents(ROOT_PATH . '/content/media.json'), true) ?: [];
}

/** One row per photo (without the -sm / -m / -thumb copies). */
function media_list(): array
{
    $state = media_state();
    $all = media_merge(media_builtin(), $state);
    $out = [];
    foreach (image_names() as $n) {
        $f = ROOT_PATH . "/assets/img/$n.webp";
        $size = $all[$n] ?? null;
        if ($size === null && ($i = @getimagesize($f))) $size = [$i[0], $i[1], ''];
        $out[$n] = ['name' => $n, 'w' => (int) ($size[0] ?? 0), 'h' => (int) ($size[1] ?? 0), 'alt' => (string) ($size[2] ?? ''), 'kb' => (int) round((@filesize($f) ?: 0) / 1024),
            'uploaded' => isset($state['up'][$n])];
    }
    return $out;
}

/** name => list of places that use it. Looks through the code, the saved lists and the dashboard's own pages. */
function media_usage(array $names): array
{
    $use = [];
    $set = array_flip($names);
    $add = function (string $text, string $where) use (&$use, $set) {
        if (!preg_match_all('/[a-z0-9][a-z0-9-]{3,}/', $text, $m)) return;
        foreach (array_unique($m[0]) as $tok) {
            $base = preg_replace('/-(sm|m|thumb)$/', '', $tok);
            if (isset($set[$base])) $use[$base][$where] = true;
        }
    };
    $dirs = ['sections', 'pages', 'partials', 'includes', 'content'];
    foreach ($dirs as $d) {
        foreach (glob(ROOT_PATH . "/$d/{,*/}*.{php,json}", GLOB_BRACE) ?: [] as $f) {
            if (basename($f) === 'media.json') continue;
            $rel = substr($f, strlen(ROOT_PATH) + 1);
            $label = match (true) {
                str_contains($rel, 'data.php') => 'Lists (blog, projects, services)',
                str_starts_with($rel, 'sections/home') => 'Home page',
                str_starts_with($rel, 'pages/') => 'Page: ' . basename($f, '.php'),
                str_starts_with($rel, 'includes/') => 'Site layout',
                str_starts_with($rel, 'content/') => 'Page content',
                default => 'Template: ' . basename($f, '.php'),
            };
            $add((string) file_get_contents($f), $label);
        }
    }
    foreach (db()->query("SELECT path, h1, body, draft FROM pages WHERE status <> 'trash'") as $p) $add((string) $p['body'] . ' ' . (string) $p['draft'], 'Page: ' . ($p['h1'] ?: $p['path']));
    foreach (db()->query("SELECT k, v FROM settings WHERE v IS NOT NULL AND k <> 'media'") as $s) $add((string) $s['v'], 'Saved list: ' . $s['k']);
    // Service pages build their picture names from the service address (svc-<address>-banner / -feature).
    foreach ($names as $n) {
        if (preg_match('/^svc-(.+)-(banner|feature|card)$/', $n, $m) && empty($use[$n])) $use[$n]['Service page: ' . $m[1]] = true;
        if (preg_match('/^cat-(.+)-banner$/', $n, $m) && empty($use[$n])) $use[$n]['Category page: ' . $m[1]] = true;
    }
    return array_map('array_keys', $use);
}

/** Load an uploaded image and fix its turn (phone photos). Null if it is not a usable picture. */
function media_load(string $tmp): ?GdImage
{
    $info = @getimagesize($tmp);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) return null;
    if ($info[0] < 100 || $info[1] < 100 || $info[0] * $info[1] > 40000000) return null;
    $im = match ($info[2]) { IMAGETYPE_JPEG => @imagecreatefromjpeg($tmp), IMAGETYPE_PNG => @imagecreatefrompng($tmp), default => @imagecreatefromwebp($tmp) };
    if (!$im) return null;
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $o = (int) (@exif_read_data($tmp)['Orientation'] ?? 1);
        $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($angle && ($r = imagerotate($im, $angle, 0))) $im = $r;
    }
    imagepalettetotruecolor($im);
    imagealphablending($im, true);
    imagesavealpha($im, true);
    return $im;
}

function media_scaled(GdImage $im, int $maxW): GdImage
{
    $w = imagesx($im);
    if ($w <= $maxW) return $im;
    return imagescale($im, $maxW, (int) round(imagesy($im) * $maxW / $w), IMG_BICUBIC) ?: $im;
}

/** Checks the upload form field. Returns the temporary file or a message. */
function media_file(string $field): string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || !is_array($f) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return 'Choose a picture first.';
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE || ($f['size'] ?? 0) > MEDIA_MAX_BYTES) return 'That picture is too big. The limit is 8 MB.';
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return 'The upload did not work. Please try again.';
    return $f['tmp_name'];
}

function media_write(GdImage $im, string $name): array
{
    $dir = ROOT_PATH . '/assets/img';
    $big = media_scaled($im, MEDIA_MAX_WIDTH);
    imagewebp($big, "$dir/$name.webp", 82);
    if (imagesx($big) > MEDIA_SMALL) imagewebp(media_scaled($big, MEDIA_SMALL), "$dir/$name-sm.webp", 80);
    elseif (is_file("$dir/$name-sm.webp")) @unlink("$dir/$name-sm.webp");
    return [imagesx($big), imagesy($big)];
}

function media_alt_clean($v): string
{
    return is_string($v) ? mb_substr(trim((string) preg_replace('/\s+/u', ' ', $v)), 0, 200) : '';
}

/** New photo. Returns the new name or a message. */
function media_upload(string $altIn, string $nameIn): string
{
    $alt = media_alt_clean($altIn);
    if (mb_strlen($alt) < 5) return 'Describe the picture in a few words (alt text).';
    $tmp = media_file('photo');
    if (!is_file($tmp)) return $tmp;
    $im = media_load($tmp);
    if (!$im) return 'Use a JPG, PNG or WebP picture, at least 100 pixels wide.';
    $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($nameIn !== '' ? $nameIn : pathinfo((string) ($_FILES['photo']['name'] ?? ''), PATHINFO_FILENAME))), '-');
    $name = 'up-' . substr($slug !== '' ? $slug : 'photo', 0, 40) . '-' . bin2hex(random_bytes(2));
    [$w, $h] = media_write($im, $name);
    $s = media_state();
    $s['up'][$name] = [$w, $h, $alt];
    media_save($s);
    return '';
}

function media_backup(string $file): void
{
    if (!is_file($file)) return;
    $dir = ROOT_PATH . '/storage/backups/media';
    if (!is_dir($dir)) mkdir($dir, 0700, true);
    copy($file, $dir . '/' . date('Ymd-His') . '-' . basename($file));
}

/** Put a new picture in place of an existing one (the old files are copied to storage/backups/media). */
function media_replace(string $name): string
{
    if (!in_array($name, image_names(), true)) return 'Unknown picture.';
    $tmp = media_file('photo');
    if (!is_file($tmp)) return $tmp;
    $im = media_load($tmp);
    if (!$im) return 'Use a JPG, PNG or WebP picture, at least 100 pixels wide.';
    $dir = ROOT_PATH . '/assets/img';
    $old = media_list()[$name];
    $warn = '';
    if ($old['h'] > 0 && abs(imagesx($im) / imagesy($im) - $old['w'] / $old['h']) / ($old['w'] / $old['h']) > 0.08) {
        $warn = ' The shape is different from the old picture, so it may be cropped on the page.';
    }
    media_backup("$dir/$name.webp");
    media_backup("$dir/$name-sm.webp");
    [$w, $h] = media_write($im, $name);
    $s = media_state();
    if (isset($s['up'][$name])) { $s['up'][$name][0] = $w; $s['up'][$name][1] = $h; }
    else $s['dim'][$name] = [$w, $h];
    media_save($s);
    return $warn === '' ? '' : "!$warn";
}

function media_set_alt(string $name, string $alt): string
{
    $alt = media_alt_clean($alt);
    if (!in_array($name, image_names(), true)) return 'Unknown picture.';
    $s = media_state();
    if (isset($s['up'][$name])) $s['up'][$name][2] = $alt;
    else {
        $built = (string) (media_builtin()[$name][2] ?? '');
        if ($alt === $built) unset($s['alt'][$name]); else $s['alt'][$name] = $alt;
    }
    media_save($s);
    return '';
}

/** Logo, favicon or phone icon. */
function media_set_brand(string $file): string
{
    if (!isset(MEDIA_BRAND[$file])) return 'Unknown file.';
    [, $w, $h] = MEDIA_BRAND[$file];
    $tmp = media_file('photo');
    if (!is_file($tmp)) return $tmp;
    $info = @getimagesize($tmp);
    if (!$info || $info[2] !== IMAGETYPE_PNG) return 'This one must be a PNG picture.';
    $im = media_load($tmp);
    if (!$im) return 'That picture could not be read.';
    $ratio = imagesx($im) / imagesy($im);
    if (abs($ratio - $w / $h) / ($w / $h) > 0.05) return 'The shape is wrong. ' . MEDIA_BRAND[$file][3];
    if (imagesx($im) < $w) return "That picture is too small. It must be at least $w pixels wide.";
    $out = imagescale($im, $w, $h, IMG_BICUBIC);
    imagesavealpha($out, true);
    $path = ROOT_PATH . "/assets/img/$file";
    media_backup($path);
    imagepng($out, $path, 9);
    return '';
}
