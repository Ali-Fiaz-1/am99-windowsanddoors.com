<?php
/**
 * Every /admin URL enters here (see index.php). Nothing under /admin is a real file,
 * so there is no way to reach a dashboard screen without passing the login check below.
 */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/pages.php';
require __DIR__ . '/sections.php';
require __DIR__ . '/richtext.php';
require __DIR__ . '/manage.php';
require __DIR__ . '/lists.php';
require __DIR__ . '/media.php';
require __DIR__ . '/redirects.php';
require __DIR__ . '/links.php';
require __DIR__ . '/enquiries.php';
require __DIR__ . '/areas.php';
require __DIR__ . '/suggestions.php';

/** slug => [menu label, phase that builds it] */
const ADMIN_MENU = [
    ''             => ['Overview', 5],
    'pages'        => ['Pages', 2],
    'services'     => ['Services', 2],
    'areas'        => ['Area pages', 5],
    'projects'     => ['Projects', 3],
    'blog'         => ['Blog', 3],
    'faqs'         => ['FAQs', 3],
    'testimonials' => ['Testimonials', 3],
    'media'        => ['Media', 3],
    'blocks'       => ['Blocks', 3],
    'menus'        => ['Menus', 3],
    'redirects'    => ['Redirects & 404s', 4],
    'seo'          => ['SEO tools', 4],
    'links'        => ['Link report', 4],
    'suggestions'  => ['Suggestions', 5],
    'enquiries'    => ['Enquiries', 5],
    'settings'     => ['Settings', 3],
    'activity'     => ['Activity', 1],
];

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'none'; style-src 'self'; script-src 'self'; connect-src 'self'; frame-src 'self'; img-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");

function admin_redirect(string $to = ''): never
{
    header('Location: ' . url('admin/' . $to), true, 303);
    exit;
}

function admin_view(string $view, array $vars = []): void
{
    extract($vars);
    require __DIR__ . '/views/' . $view . '.php';
}

try {
    admin_session_start();
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $page = trim((string) substr($path, strlen(BASE_URL . '/admin')), '/');
    $post = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    $user = admin_user();

    // Every POST needs a valid token, signed in or not.
    if ($post && !admin_csrf_ok()) {
        http_response_code(403);
        admin_view('message', ['text' => 'This form has expired. Go back, reload the page and try again.']);
        exit;
    }

    if ($user === null) {
        if ($page !== 'login') admin_redirect('login');
        $error = null;
        if ($post) {
            $u = is_string($_POST['username'] ?? null) ? mb_substr(trim($_POST['username']), 0, 60) : '';
            $p = is_string($_POST['password'] ?? null) ? substr($_POST['password'], 0, 1024) : '';
            $error = admin_login($u, $p);
            if ($error === null) admin_redirect();
        }
        admin_view('login', ['error' => $error]);
        exit;
    }

    if ($page === 'login') admin_redirect();
    if ($page === 'logout') {
        if (!$post) admin_redirect();
        log_activity('signed out');
        admin_logout();
        admin_redirect('login');
    }

    if ($page === 'pages') {
        $error = null;
        if ($post) {
            $str = fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
            $result = custom_create($str('name'), $str('address'));
            if (is_int($result)) { log_activity('page created', $str('name')); admin_redirect("pages/$result?done=created"); }
            $error = $result;
        }
        $search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '';
        $filter = is_string($_GET['show'] ?? null) ? $_GET['show'] : '';
        admin_view('pages', ['page' => $page, 'title' => 'Pages', 'user' => $user, 'search' => $search, 'filter' => $filter, 'error' => $error, 'list' => page_list($search, $filter)]);
        exit;
    }
    if (preg_match('#^pages/(\d{1,9})/preview$#', $page, $m) && ($record = page_find((int) $m[1]))) {
        admin_view('preview', ['page' => 'pages', 'title' => 'Preview', 'user' => $user, 'record' => $record, 'src' => preview_make($record)]);
        exit;
    }
    if (preg_match('#^pages/(\d{1,9})$#', $page, $m) && ($record = page_find((int) $m[1]))) {
        require __DIR__ . '/editor.php';
        exit;
    }

    if ($page === 'redirects') {
        $error = null;
        $notes = [];
        if (($_GET['export'] ?? '') === '1') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="redirects.csv"');
            echo redirect_csv();
            exit;
        }
        if ($post) {
            $str = fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
            $action = $str('action');
            if ($action === 'add') {
                $code = (int) $str('code');
                $err = redirect_add($str('from'), $str('to_url') !== '' ? $str('to_url') : $str('to'), $code);
                if ($err === null) { published_write(); log_activity('redirect added', $str('from')); admin_redirect('redirects?done=added'); }
                $error = $err;
            } elseif ($action === 'delete') {
                if (redirect_delete($str('from'))) { published_write(); log_activity('redirect deleted', $str('from')); }
                admin_redirect('redirects?done=deleted');
            } elseif ($action === 'import') {
                $f = $_FILES['csv'] ?? null;
                if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name']) || ($f['size'] ?? 0) > 300000) $error = 'Choose a CSV file (up to 300 KB).';
                else {
                    [$n, $notes] = redirect_import((string) file_get_contents($f['tmp_name']));
                    if ($n) { published_write(); log_activity('redirects imported', (string) $n); }
                    $_SESSION['redirect_import'] = [$n, $notes];
                    admin_redirect('redirects?done=imported');
                }
            } elseif ($action === 'fix404') {
                $code = (int) $str('code');
                $err = redirect_add($str('from'), $code === 410 ? '' : $str('to'), $code);
                if ($err === null) { published_write(); notfound_dismiss($str('from')); log_activity('redirect from 404', $str('from')); admin_redirect('redirects?done=added'); }
                $error = $err;
            } elseif ($action === 'dismiss') {
                notfound_dismiss($str('from'));
                admin_redirect('redirects?done=dismissed');
            } elseif ($action === 'clear') {
                notfound_clear();
                admin_redirect('redirects?done=dismissed');
            }
        }
        $imported = null;
        if (($_GET['done'] ?? '') === 'imported' && isset($_SESSION['redirect_import'])) { $imported = $_SESSION['redirect_import']; unset($_SESSION['redirect_import']); }
        $targets = db()->query("SELECT path, url_path, h1 FROM pages WHERE status = 'published' ORDER BY path")->fetchAll();
        admin_view('redirects', ['page' => $page, 'title' => 'Redirects & 404s', 'user' => $user, 'rules' => redirect_list(), 'missing' => notfound_top(), 'targets' => $targets,
            'error' => $error, 'done' => $_GET['done'] ?? null, 'imported' => $imported]);
        exit;
    }
    if ($page === 'links') {
        $error = null;
        if ($post) {
            $origin = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
            try { link_report_run($origin); log_activity('link report run'); admin_redirect('links?done=1'); }
            catch (Throwable $e) { error_log('[AM99 links] ' . $e->getMessage()); $error = 'The check could not finish. Try again in a minute.'; }
        }
        admin_view('links', ['page' => $page, 'title' => 'Link report', 'user' => $user, 'report' => link_report_load(), 'error' => $error, 'done' => isset($_GET['done'])]);
        exit;
    }

    if ($page === 'enquiries') {
        if (($_GET['export'] ?? '') === '1') {
            log_activity('enquiries exported');
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');
            echo enquiry_csv();
            exit;
        }
        if ($post && ($_POST['action'] ?? '') === 'status') {
            if (enquiry_set_status((int) ($_POST['id'] ?? 0), is_string($_POST['status'] ?? null) ? $_POST['status'] : '')) log_activity('enquiry status', (string) (int) $_POST['id']);
            admin_redirect('enquiries?done=1');
        }
        $show = is_string($_GET['show'] ?? null) ? $_GET['show'] : '';
        $q = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 80) : '';
        admin_view('enquiries', ['page' => $page, 'title' => 'Enquiries', 'user' => $user, 'rows' => enquiry_list($show, $q), 'counts' => enquiry_counts(),
            'show' => $show, 'q' => $q, 'done' => isset($_GET['done']), 'unsaved' => enquiry_unsaved_count()]);
        exit;
    }

    if ($page === 'areas') {
        $error = null;
        if ($post) {
            $str = fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
            $result = ($_POST['action'] ?? '') === 'hub' ? area_hub_create() : area_create($str('name'), $str('address'));
            if (is_int($result)) { log_activity('area page created'); admin_redirect("pages/$result?done=created"); }
            $error = $result;
        }
        $areas = area_pages();
        foreach ($areas as &$a) [$a['same'], $a['same_name']] = area_most_similar($a['text'], $a['id']);
        unset($a);
        $hub = db()->query("SELECT id, h1, status FROM pages WHERE path = 'areas/' AND status <> 'trash'")->fetch() ?: null;
        admin_view('areas', ['page' => $page, 'title' => 'Area pages', 'user' => $user, 'areas' => $areas, 'hub' => $hub, 'error' => $error]);
        exit;
    }

    if ($page === 'suggestions') {
        if ($post) {
            $action = $_POST['action'] ?? '';
            $id = is_string($_POST['id'] ?? null) && preg_match('/^[a-f0-9]{16}$/', $_POST['id']) ? $_POST['id'] : '';
            if (($action === 'dismiss' || $action === 'restore') && $id !== '') { suggest_dismiss($id, $action === 'dismiss'); log_activity("suggestion $action"); }
            elseif ($action === 'checklist') {
                $done = array_filter((array) ($_POST['done'] ?? []), 'is_string');
                foreach (array_keys(LOCAL_CHECKLIST) as $k) suggest_tick($k, in_array($k, $done, true));
                log_activity('local checklist saved');
            }
            admin_redirect('suggestions' . (!empty($_GET['dismissed']) ? '?dismissed=1' : ''));
        }
        $all = suggest_all();
        $showDismissed = !empty($_GET['dismissed']);
        $priority = in_array((int) ($_GET['priority'] ?? 0), [1, 2, 3], true) ? (int) $_GET['priority'] : 0;
        $live = array_filter($all, fn($s) => !$s['dismissed']);
        $counts = [0 => count($live), 1 => 0, 2 => 0, 3 => 0, 'hidden' => count($all) - count($live)];
        foreach ($live as $s) $counts[$s['prio']]++;
        $list = array_values($showDismissed ? array_filter($all, fn($s) => $s['dismissed']) : array_filter($live, fn($s) => !$priority || $s['prio'] === $priority));
        admin_view('suggestions', ['page' => $page, 'title' => 'Suggestions', 'user' => $user, 'list' => array_slice($list, 0, 150), 'counts' => $counts, 'priority' => $priority,
            'showDismissed' => $showDismissed, 'ticked' => suggest_state('local_checklist')]);
        exit;
    }
    if ($page === '') {
        $live = array_values(array_filter(suggest_all(), fn($s) => !$s['dismissed']));
        $c = fn(string $sql) => (int) db()->query($sql)->fetchColumn();
        $report = link_report_load();
        $cards = [
            ['New enquiries', enquiry_counts()['new'], 'enquiries'],
            ['Drafts waiting', $c("SELECT COUNT(*) FROM pages WHERE status <> 'trash' AND (status = 'draft' OR draft IS NOT NULL)"), 'pages?show=draft'],
            ['Scheduled', $c("SELECT COUNT(*) FROM pages WHERE publish_at IS NOT NULL"), 'pages'],
            ['High-priority suggestions', count(array_filter($live, fn($s) => $s['prio'] === 1)), 'suggestions'],
            ['Broken links', $report ? count($report['broken']) : 0, 'links'],
            ['Pages nobody links to', $report ? count($report['orphans']) : 0, 'links'],
            ['Missing addresses (404)', count(notfound_top()), 'redirects'],
        ];
        admin_view('overview', ['page' => $page, 'title' => 'Overview', 'user' => $user, 'cards' => $cards, 'top' => array_slice($live, 0, 6),
            'sinceReport' => $report ? date('j M Y, H:i', $report['at']) : null]);
        exit;
    }

    if ($page === 'media') {
        $error = null;
        $note = null;
        if ($post) {
            $str = fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
            $name = $str('name');
            $action = $str('action');
            $result = match ($action) {
                'upload' => media_upload($str('alt'), $str('label')),
                'replace' => media_replace($name),
                'alt' => media_set_alt($name, $str('alt')),
                'brand' => media_set_brand($name),
                default => 'Unknown action.',
            };
            if ($result === '' || $result[0] === '!') {
                log_activity("media $action", $name !== '' ? $name : null);
                admin_redirect('media?done=' . $action . ($result !== '' ? '&warn=1' : '') . (($_GET['show'] ?? '') === 'missing' ? '&show=missing' : ''));
            }
            $error = $result;
        }
        $show = ($_GET['show'] ?? '') === 'missing' ? 'missing' : 'all';
        $q = is_string($_GET['q'] ?? null) ? mb_strtolower(mb_substr(trim($_GET['q']), 0, 60)) : '';
        $items = media_list();
        $usage = media_usage(array_keys($items));
        $missing = count(array_filter($items, fn($i) => $i['alt'] === ''));
        if ($show === 'missing') $items = array_filter($items, fn($i) => $i['alt'] === '');
        if ($q !== '') $items = array_filter($items, fn($i) => str_contains($i['name'], $q) || str_contains(mb_strtolower($i['alt']), $q));
        admin_view('media', ['page' => $page, 'title' => 'Media', 'user' => $user, 'items' => $items, 'usage' => $usage, 'missing' => $missing,
            'show' => $show, 'q' => $q, 'error' => $error, 'done' => $_GET['done'] ?? null, 'warn' => isset($_GET['warn'])]);
        exit;
    }

    if ($page === 'blog') {
        $error = null;
        if ($post) {
            $str = fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
            $result = post_create($str('title'), $str('address'));
            if (is_int($result)) { log_activity('post created', $str('title')); admin_redirect("pages/$result?done=created"); }
            $error = $result;
        }
        $show = ($_GET['show'] ?? '') === 'trash' ? 'trash' : 'live';
        $posts = db()->query("SELECT id, path, url_path, h1, status, publish_at, body, draft IS NOT NULL AS has_draft FROM pages WHERE type = 'post' AND status " . ($show === 'trash' ? "= 'trash'" : "<> 'trash'") . ' ORDER BY id')->fetchAll();
        foreach ($posts as &$p) $p['date'] = post_meta($p['path'], json_decode($p['body'] ?? '', true) ?: [])['iso'];
        unset($p);
        usort($posts, fn($a, $b) => strcmp($b['date'], $a['date']));
        admin_view('blog', ['page' => $page, 'title' => 'Blog', 'user' => $user, 'posts' => $posts, 'error' => $error, 'show' => $show]);
        exit;
    }
    if ($page === 'services') {
        global $SERVICES;
        $error = null;
        if ($post) {
            $str = fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
            $result = service_create($str('cat'), $str('name'), $str('image'));
            if (is_int($result)) {
                log_activity('service created', $str('name'));
                admin_redirect("pages/$result?done=created");
            }
            $error = $result;
        }
        $rows = db()->query("SELECT id, path, h1, status, draft IS NOT NULL AS has_draft FROM pages WHERE type IN ('service','category') ORDER BY path")->fetchAll();
        admin_view('services', ['page' => $page, 'title' => 'Services', 'user' => $user, 'rows' => $rows, 'error' => $error, 'services' => $SERVICES]);
        exit;
    }

    if (in_array($page, array_column(collections(), 0), true)) {
        $mine = array_filter(collections(), fn($d) => $d[0] === $page);
        $problems = [];
        $typed = [];
        if ($post) {
            $key = is_string($_POST['set'] ?? null) ? $_POST['set'] : '';
            $action = $_POST['action'] ?? '';
            if (isset($mine[$key])) {
                if ($action === 'save') {
                    [$value, $problems] = collection_input($key, $_POST['v'] ?? []);
                    if (!$problems) collection_save($key, $value);
                    else $typed[$key] = $value;
                } elseif ($action === 'undo') collection_undo($key);
                elseif ($action === 'reset') collection_save($key, null);
                if (!$problems) { log_activity("$action: " . $mine[$key][1]); admin_redirect("$page?done=1"); }
            }
        }
        $sets = [];
        foreach ($mine as $key => $def) {
            $row = stored($key);
            $sets[$key] = ['def' => $def, 'value' => $typed[$key] ?? current_value($key), 'saved' => $row !== null, 'open' => isset($typed[$key])];
        }
        admin_view('lists', ['page' => $page, 'title' => ADMIN_MENU[$page][0], 'user' => $user, 'sets' => $sets, 'problems' => $problems,
            'done' => isset($_GET['done']) ? 'Saved. The website can take a few minutes to show it.' : null]);
        exit;
    }

    if (!isset(ADMIN_MENU[$page])) {
        http_response_code(404);
        admin_view('layout', ['page' => $page, 'title' => 'Not found', 'user' => $user, 'rows' => null, 'phase' => null]);
        exit;
    }
    [$title, $phase] = ADMIN_MENU[$page];
    $rows = $page === 'activity'
        ? db()->query('SELECT action, ip, created_at FROM activity ORDER BY id DESC LIMIT 100')->fetchAll()
        : null;
    admin_view('layout', compact('page', 'title', 'phase', 'user', 'rows'));
} catch (PDOException $e) {
    error_log('[AM99 admin] ' . $e->getMessage());
    http_response_code(503);
    admin_view('message', ['text' => 'The dashboard cannot reach its database, or it has not been set up yet. The public website is not affected.']);
}
