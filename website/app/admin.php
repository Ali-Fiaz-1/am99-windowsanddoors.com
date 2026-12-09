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
