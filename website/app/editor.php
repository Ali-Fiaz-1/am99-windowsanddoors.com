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
$readBody = fn(?array $b) => $isPost ? post_input($record['path'], $b, $_POST['body'] ?? null) : ($isService ? service_body_input($b, $_POST['body'] ?? null)
    : ($kind !== null ? texts_input($kind, $b, $_POST['body'] ?? null) : null));
$withBody = fn(array $fields, ?array $b) => $b === null ? $fields : $fields + ['body' => $b];

if ($post) {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $name = '/' . $record['path'];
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
        $problems = array_merge(page_problems($data), $isService ? service_problems($body) : [], $isPost ? post_problems($body) : []);
        if (!$problems) {
            page_publish($record, $data, $body);
            log_activity('page published', $name);
            admin_redirect("pages/$id?done=published");
        }
        page_save_draft($id, $withBody($data, $body));   // keep the typing, publish nothing
    }
    if ($action === 'unpublish' && $isNew) {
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
    'created' => 'Created. It is not on the website until you publish it.',
    'published' => 'Published. The website can take a few minutes to show it.',
    'restored' => 'Earlier version loaded as a draft. Press Publish to put it on the website.',
][is_string($_GET['done'] ?? null) ? $_GET['done'] : ''] ?? null;

admin_view('editor', [
    'page' => 'pages', 'title' => $record['path'] === '' ? 'Home page' : '/' . $record['path'], 'user' => $user,
    'record' => $record, 'data' => $data, 'body' => $body, 'isNew' => $isNew, 'isPost' => $isPost, 'kind' => $kind, 'problems' => $problems, 'done' => $done,
    'revisions' => page_revisions($id), 'hasDraft' => $record['draft'] !== null || $problems !== [],
]);
