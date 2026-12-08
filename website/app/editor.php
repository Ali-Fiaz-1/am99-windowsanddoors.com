<?php
/** Page editor controller. Reached only from app/admin.php, after the login and CSRF checks. */
declare(strict_types=1);
defined('ROOT_PATH') or exit;
/** @var array $record @var bool $post @var string $user */

$id = (int) $record['id'];
$problems = [];
$data = array_intersect_key($record, PAGE_FIELDS);
$draft = $record['draft'] !== null ? (json_decode($record['draft'], true) ?: []) : [];
$data = array_replace($data, array_intersect_key($draft, PAGE_FIELDS));
$isService = $record['type'] === 'service';
$body = $isService ? ($draft['body'] ?? service_body($record)) : null;
$isNew = !empty($body['new']);
$kind = $isService ? null : text_kind($record['path']);
if ($kind !== null) {
    $saved = $record['body'] !== null ? (json_decode($record['body'], true) ?: []) : [];
    $body = $draft['body'] ?? $saved + ['texts' => [], 'order' => [], 'hidden' => []];
}
$isPost = $record['type'] === 'post';
if ($isPost) $body = $draft['body'] ?? (json_decode($record['body'] ?? '', true) ?: []);
$isCustom = $record['type'] === 'custom';
if ($isCustom) $body = $draft['body'] ?? (json_decode($record['body'] ?? '', true) ?: []);
$readBody = fn(?array $b) => $isCustom ? custom_input($b, $_POST['body'] ?? null) : ($isPost ? post_input($record['path'], $b, $_POST['body'] ?? null) : ($isService ? service_body_input($b, $_POST['body'] ?? null)
    : ($kind !== null ? texts_input($kind, $b, $_POST['body'] ?? null) : null)));
$allProblems = fn(array $fields, ?array $b) => array_merge(page_problems($fields), $isService ? service_problems($b) : [], $isPost ? post_problems($b) : [], $isCustom ? custom_problems($b) : []);
$withBody = fn(array $fields, ?array $b) => $b === null ? $fields : $fields + ['body' => $b];

if ($post) {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $name = '/' . $record['path'];
    $str = fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
    if ($record['status'] === 'trash' && $action !== 'untrash') admin_redirect("pages/$id");
    if ($action === 'autosave' || $action === 'preview') {
        page_save_draft($id, $withBody(page_input($_POST), $readBody($body)));
        if ($action === 'preview') admin_redirect("pages/$id/preview");
        http_response_code(204);
        exit;
    }
    if ($action === 'address') {
        $err = address_change($record, $str('address'));
        if ($err === null) { log_activity('address changed', $name); admin_redirect("pages/$id?done=address"); }
        $problems = [$err];
    }
    if ($action === 'duplicate') {
        $copy = page_duplicate($record);
        if (is_int($copy)) { log_activity('page duplicated', $name); admin_redirect("pages/$copy?done=created"); }
        $problems = [$copy];
    }
    if ($action === 'trash') {
        $err = page_trash($record, $str('target'));
        if ($err === null) { log_activity('page trashed', $name); admin_redirect("pages/$id?done=trashed"); }
        $problems = [$err];
    }
    if ($action === 'untrash') {
        page_untrash($record);
        log_activity('page restored from trash', $name);
        admin_redirect("pages/$id?done=untrashed");
    }
    if ($action === 'schedule') {
        $data = page_input($_POST);
        $body = $readBody($body);
        $when = DateTime::createFromFormat('Y-m-d\TH:i', $str('publish_at'), new DateTimeZone('Asia/Karachi'));
        $problems = $allProblems($data, $body);
        if ($problems) array_unshift($problems, 'Not published.');
        if (!$when || $when->getTimestamp() <= time()) $problems[] = 'Choose a time in the future.';
        page_save_draft($id, $withBody($data, $body));
        if (!$problems) {
            db()->prepare('UPDATE pages SET publish_at = ? WHERE id = ?')->execute([$when->getTimestamp(), $id]);
            published_write();
            log_activity('publish scheduled', $name);
            admin_redirect("pages/$id?done=scheduled");
        }
    }
    if ($action === 'unschedule') {
        db()->prepare('UPDATE pages SET publish_at = NULL WHERE id = ?')->execute([$id]);
        published_write();
        admin_redirect("pages/$id");
    }
    if ($action === 'draft') {
        page_save_draft($id, $withBody(page_input($_POST), $readBody($body)));
        log_activity('draft saved', $name);
        admin_redirect("pages/$id?done=draft");
    }
    if ($action === 'discard') {
        db()->prepare('UPDATE pages SET draft = NULL, updated_at = updated_at WHERE id = ?')->execute([$id]);
        log_activity('draft discarded', $name);
        admin_redirect("pages/$id?done=discarded");
    }
    if ($action === 'publish') {
        $data = page_input($_POST);
        $body = $readBody($body);
        $problems = $allProblems($data, $body);
        if ($problems) array_unshift($problems, 'Not published.');
        if (!$problems) {
            page_publish($record, $data, $body);
            log_activity('page published', $name);
            admin_redirect("pages/$id?done=published");
        }
        page_save_draft($id, $withBody($data, $body));   // keep the typing, publish nothing
    }
    if ($action === 'unpublish' && ($isNew || $isCustom)) {
        db()->prepare("UPDATE pages SET status = 'draft' WHERE id = ?")->execute([$id]);
        published_write();
        log_activity('page unpublished', $name);
        admin_redirect("pages/$id?done=unpublished");
    }
    if ($action === 'restore') {
        // An earlier version becomes a draft; nothing changes on the site until Publish.
        foreach (page_revisions($id) as $rev) {
            if ((string) $rev['id'] === (string) ($_POST['revision'] ?? '')) {
                $old = json_decode($rev['data'], true) ?: [];
                page_save_draft($id, $withBody(page_input($old), $old['body'] ?? null));
                log_activity('earlier version restored to draft', $name);
                admin_redirect("pages/$id?done=restored");
            }
        }
        admin_redirect("pages/$id");
    }
}

$done = [
    'draft' => 'Draft saved. The website has not changed.',
    'discarded' => 'Draft discarded.',
    'unpublished' => 'Taken off the website. It is kept here as a draft.',
    'address' => 'Address changed. The old address now redirects to the new one.',
    'trashed' => 'Moved to the trash.',
    'untrashed' => 'Restored as a draft. Publish to put it back.',
    'scheduled' => 'Scheduled.',
    'created' => 'Created. It is not on the website until you publish it.',
    'published' => 'Published. The website can take a few minutes to show it.',
    'restored' => 'Earlier version loaded as a draft. Press Publish to put it on the website.',
][is_string($_GET['done'] ?? null) ? $_GET['done'] : ''] ?? null;

admin_view('editor', [
    'page' => 'pages', 'title' => $record['path'] === '' ? 'Home page' : '/' . address_of($record), 'isCustom' => $isCustom,
    'targets' => db()->query("SELECT path, h1 FROM pages WHERE status = 'published' ORDER BY path")->fetchAll(), 'user' => $user,
    'record' => $record, 'data' => $data, 'body' => $body, 'isNew' => $isNew, 'isPost' => $isPost, 'kind' => $kind, 'problems' => $problems, 'done' => $done,
    'revisions' => page_revisions($id), 'hasDraft' => $record['draft'] !== null || $problems !== [],
]);
