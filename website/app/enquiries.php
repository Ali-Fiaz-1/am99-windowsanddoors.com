<?php
/** Messages from the quote form: list, status and CSV export. (The form itself is api/contact.php.) */
declare(strict_types=1);
defined('ROOT_PATH') or exit;

const ENQUIRY_STATUS = ['new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed'];

function enquiry_list(string $status, string $q): array
{
    $where = [];
    $args = [];
    if (isset(ENQUIRY_STATUS[$status])) { $where[] = 'status = ?'; $args[] = $status; }
    if ($q !== '') {
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR message LIKE ?)';
        array_push($args, $like, $like, $like, $like);
    }
    $st = db()->prepare('SELECT id, name, phone, email, service, message, source, status, created_at FROM enquiries' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC LIMIT 300');
    $st->execute($args);
    return $st->fetchAll();
}

function enquiry_counts(): array
{
    $out = array_fill_keys(array_keys(ENQUIRY_STATUS), 0);
    foreach (db()->query('SELECT status, COUNT(*) FROM enquiries GROUP BY status')->fetchAll(PDO::FETCH_NUM) as [$s, $n]) if (isset($out[$s])) $out[$s] = (int) $n;
    return $out;
}

function enquiry_set_status(int $id, string $status): bool
{
    if (!isset(ENQUIRY_STATUS[$status])) return false;
    $q = db()->prepare('UPDATE enquiries SET status = ? WHERE id = ?');
    $q->execute([$status, $id]);
    return true;
}

/** Spreadsheets run text starting with = + - @ as a formula, so those cells get a leading apostrophe. */
function csv_cell(string $v): string
{
    if ($v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) $v = "'" . $v;
    return '"' . str_replace('"', '""', $v) . '"';
}

function enquiry_csv(): string
{
    $out = "\xEF\xBB\xBF" . implode(',', ['Number', 'Date', 'Name', 'Phone', 'Email', 'Service', 'Message', 'From page', 'Status']) . "\r\n";
    foreach (db()->query('SELECT id, created_at, name, phone, email, service, message, source, status FROM enquiries ORDER BY id') as $r) {
        $out .= implode(',', array_map(fn($v) => csv_cell((string) $v), [$r['id'], $r['created_at'], $r['name'], $r['phone'], $r['email'], $r['service'], $r['message'], $r['source'], $r['status']])) . "\r\n";
    }
    return $out;
}

/** Enquiries the form had to keep in a file because the database was down. */
function enquiry_unsaved_count(): int
{
    $f = ROOT_PATH . '/storage/enquiries.log';
    return is_file($f) ? count(file($f, FILE_SKIP_EMPTY_LINES) ?: []) : 0;
}
